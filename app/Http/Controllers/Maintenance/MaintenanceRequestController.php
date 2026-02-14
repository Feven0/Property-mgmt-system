<?php

namespace App\Http\Controllers\Maintenance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Maintenance\MaintenanceRequests;
use App\Models\Floor\Floor;
use App\Models\Building\Building;
use App\Models\Tenant\Tenant;
use App\Models\Block\Block;
use App\Models\Finance\AccountingPeriodMonth;
use App\Models\HR\Employee;
use App\Models\Rental\Rental;
use App\Models\User;
use App\Utils\TelegramNotification;

class MaintenanceRequestController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->input('search');
        $buildingId = $request->input('building_id', '');
        $from_date = $request->input('from_date') ?? AccountingPeriodMonth::where('is_current_month',1)->pluck('month_start_date')->first();
        $to_date = $request->input('to_date') ?? AccountingPeriodMonth::where('is_current_month',1)->pluck('month_end_date')->first();;
        $status = $request->input('status', '');
    
        $maintenanceRequests = MaintenanceRequests::query()
            ->leftJoin('tenants', 'maintenance_requests.tenant_id', '=', 'tenants.id') 
            ->leftJoin('buildings', 'maintenance_requests.building_id', '=', 'buildings.id')
            ->leftJoin('floors', 'maintenance_requests.floor_id', '=', 'floors.floor_id')
            ->leftJoin('blocks', 'maintenance_requests.block_id', '=', 'blocks.block_id')
            ->leftJoin('employees', 'employees.id', '=', 'maintenance_requests.maintainer_id')
            ->select(
                'maintenance_requests.*',
                'tenants.full_name as tenant_full_name', 
                'employees.f_name', 
                'employees.l_name', 
                'buildings.name as building_name',
                'floors.floor_number as floor_number',
                'blocks.block_number as block_number',
                'maintenance_requests.maintenance_request_types as maintenance_request_types'
            )
            ->when($buildingId, fn($query) => $query->where('maintenance_requests.building_id', $buildingId))
            ->when($from_date && $to_date, fn($query) => $query->whereBetween('maintenance_requests.request_date', [$from_date, $to_date]))
            ->when($status, fn($query) => $query->where('maintenance_requests.status', $status))
            ->when($search, fn($query) => $query->where('tenants.full_name', 'like', "%$search%"));
    
        if (auth()->user()->hasRole('tenant')) {
            $maintenanceRequests = $maintenanceRequests
                ->leftJoin('users', 'users.tenant_id', '=', 'tenants.id')
                ->where('users.id', auth()->id());
        }
    
        if (auth()->user()->hasRole('maintainer')) {
            $maintenanceRequests = $maintenanceRequests
                ->where('maintenance_requests.maintainer_id', auth()->id()); 
        }
    
        $maintenanceRequests = $maintenanceRequests
            ->orderBy('maintenance_requests.request_date', 'desc')
            ->paginate(10);
    
        return view('maintenance.index', compact('maintenanceRequests', 'search', 'from_date', 'to_date', 'status'));
    }
    
    

    public function create()
    {
        $tenants = Tenant::select('id', 'full_name')->get();

        return view('maintenance.create', compact('tenants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'maintenance_request_types' => 'required',
            'description' => 'required|string',
        ]);
    
        $tenant =Rental::leftjoin('tenants','tenants.id','rentals.tenant_id')
        ->leftjoin('users','users.tenant_id','tenants.id')
        ->where('users.id',auth()->id())
        ->first(); 
        if (!auth()->user()->hasRole('tenant')) {
            return back()->withErrors('only tenant can reequest maintainance')->withInput();
        }
    
        MaintenanceRequests::create([
            'tenant_id' => $tenant->tenant_id,
            'block_id' => $tenant->block_id,
            'floor_id' => $tenant->floor_id,
            'building_id' => $tenant->building_id,
            'maintenance_request_types' => $request->maintenance_request_types,
            'description' => $request->description,
            'status' => 'pending',
            'request_date' => now(),
            'maintainer_id' => null, 
        ]);
    
        return redirect()->route('maintenance_requests.index')->with('success', 'Maintenance request created successfully.');
    }
    
    public function edit($id)
    {
        $maintenanceRequest = MaintenanceRequests::findOrFail($id);
        $tenants = Tenant::select('id', 'full_name')->get();
    
        return view('maintenance.edit', compact('maintenanceRequest', 'tenants'));
    }
    

    public function update(Request $request, $id)
    {
        $request->validate([
            'maintenance_request_types' => 'required' ,
            'description' => 'required|string',
           
        ]);

        $maintenanceRequest = MaintenanceRequests::where('request_id',$id);

        $maintenanceRequest->update([
            'maintenance_request_types' => $request->maintenance_request_types,
            'description' => $request->description,
        ]);

        return redirect()->route('maintenance_requests.index')->with('success', 'Maintenance request updated successfully.');
    }

    public function show($id)
    {
        $maintenanceRequest = MaintenanceRequests::query()
            ->leftJoin('tenants', 'maintenance_requests.tenant_id', '=', 'tenants.id') 
            ->leftJoin('buildings', 'maintenance_requests.building_id', '=', 'buildings.id')
            ->leftJoin('floors', 'maintenance_requests.floor_id', '=', 'floors.floor_id')
            ->leftJoin('blocks', 'maintenance_requests.block_id', '=', 'blocks.block_id')
            ->select(
                'maintenance_requests.*',
                'tenants.full_name as tenant_full_name', 
                'tenants.full_name as maintainer_name',
                'buildings.name as building_name',
                'floors.floor_number as floor_number',
                'blocks.block_number as block_number',
                'maintenance_requests.maintenance_request_types as maintenance_request_types'
            )
            ->where('maintenance_requests.request_id', $id)
            ->firstOrFail();
    
        $employees = User::whereHas('roles', function ($query) {
            $query->where('name', 'maintainer');
        })->get();
        $buildings = Building::select('id', 'name')->get();
        $floors = Floor::select('floor_id', 'floor_number')->get();
        $blocks = Block::select('block_id', 'block_number')->get();
    $maintainer=MaintenanceRequests::where('request_id',$id)
    ->leftjoin('employees','employees.id','maintenance_requests.maintainer_id')->first();
        return view('maintenance.show', compact(
            'maintenanceRequest', 
            'employees', 
            'buildings', 
            'floors', 
            'blocks',
            'maintainer'
        ));
    }
    

public function approve(Request $request,$id)
{
    $maintenanceRequest = MaintenanceRequests::findOrFail($id);
    $maintenanceRequest->status = 'in_progress';
    $maintenanceRequest->maintainer_id = $request->maintainer_id;
    $maintenanceRequest->save();
    $chat_id=User::where('id',$request->maintainer_id)->pluck('chat_id')->first();
    TelegramNotification::notifyMaintainanceAssignation($chat_id);
    return redirect()->route('maintenance_requests.show', $id)
                     ->with('success', 'Maintenance request approved successfully.');
}
public function complete($id)
{
    $maintenanceRequest = MaintenanceRequests::findOrFail($id);
    $chat_id=User::where('tenant_id',$maintenanceRequest->tenant_id)->pluck('chat_id')->first();
    $maintenanceRequest->status = 'Completed'; 
    $maintenanceRequest->completion_date = now(); 
    $maintenanceRequest->save();
  
    TelegramNotification::notifyTenantCompletion($chat_id);

    return redirect()->route('maintenance_requests.index')
                     ->with('success', 'Maintenance request marked as completed.');
}


    
    public function destroy($id)
    {
        MaintenanceRequests::findOrFail($id)->delete();

        return redirect()->route('maintenance_requests.index')->with('success', 'Maintenance request deleted successfully.');
    }

 


}
