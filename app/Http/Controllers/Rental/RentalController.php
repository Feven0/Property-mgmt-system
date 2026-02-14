<?php
namespace App\Http\Controllers\Rental;
use App\Http\Controllers\Controller;

use App\Models\Building\BuildingSettings;
use Illuminate\Http\Request;
use App\Models\Rental\Rental;
use App\Models\Tenant\Tenant;
use App\Models\Building\Building;
use App\Models\Block\Block;
use App\Models\Floor\Floor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        if(auth()->user()->hasRole('tenant')){
        $query = Rental::query()
            ->leftJoin('tenants', 'rentals.tenant_id', '=', 'tenants.id')
            ->leftJoin('buildings', 'rentals.building_id','=', 'buildings.id')
            ->leftJoin('blocks', 'rentals.block_id', '=', 'blocks.block_id')
            ->leftJoin('floors', 'rentals.floor_id', '=', 'floors.floor_id')
            ->where('rentals.tenant_id', auth()->user()->tenant_id)
            ->select(
                'blocks.block_number',
                'floors.floor_number',
                'blocks.size_in_kare as area',
                'floors.floor_id',
                'tenants.full_name',
                'rentals.*',
                'buildings.*'
            );
        }
        else{
            $query = Rental::query()
            ->leftJoin('tenants', 'rentals.tenant_id', '=', 'tenants.id')
            ->leftJoin('buildings', 'rentals.building_id','=', 'buildings.id')
            ->leftJoin('blocks', 'rentals.block_id', '=', 'blocks.block_id')
            ->leftJoin('floors', 'rentals.floor_id', '=', 'floors.floor_id')
            ->select(
                'blocks.block_number',
                'floors.floor_number',
                'blocks.size_in_kare as area',
                'floors.floor_id',
                'tenants.full_name',
                'rentals.*',
                'buildings.*'
            );
        }
        $search = $request->input('search');
        $buildingId = $request->input('building_id');
        if ($search) {
            $query->where('tenants.full_name', 'LIKE', "%{$search}%");
        }

        if ($buildingId) {
            $query->where('rentals.building_id', $buildingId);
        }

        $buildings = Building::all();

        $rentals = $query->get();
       
        foreach ($rentals as $rental) {
            $buildingSetting = BuildingSettings::where('floor_id', $rental->floor_id)
            ->where('block_id', $rental->block_id)
         ->where(function($query) use ($rental) {
             $query->where('start_date', '<=', $rental->contract_end_date)
                      ->where('end_date', '>=', $rental->contract_start_date);
            })
            ->orderBy('start_date', 'desc')
            ->first();
        
                // dd($buildingSetting,$rental);
            $rental['monthly_rent'] = $buildingSetting 
                ? $rental->area * $buildingSetting->price_per_square_kare 
                : 0;  
        }
        
        return view('Rental.index', compact('rentals', 'search', 'buildings', 'buildingId'));
    }


    public function create()
    {
        $tenants = Tenant::all();
        $buildings = Building::all();
        $blocks = Block::all();
        $floors = Floor::all();

        return view('Rental.create-rental', compact('tenants', 'buildings', 'blocks', 'floors'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'building_id' => 'required|exists:buildings,id',
            'block_id' => 'required|exists:blocks,block_id',
            'floor_id' => 'required|exists:floors,floor_id',
            'contract_start_date' => 'required|date',
            'contract_end_date' => 'required|date|after:contract_start_date',
        ]);
    
        $blockId = $request->block_id;
        $floorId = $request->floor_id;
        $startDate = $request->contract_start_date;
        $endDate = $request->contract_end_date;
    
        $exists = Rental::where('block_id', $blockId)
            ->where('floor_id', $floorId)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('contract_start_date', [$startDate, $endDate])
                      ->orWhereBetween('contract_end_date', [$startDate, $endDate])
                      ->orWhere(function ($query) use ($startDate, $endDate) {
                          $query->where('contract_start_date', '<=', $startDate)
                                ->where('contract_end_date', '>=', $endDate);
                      });
            })
            ->exists();
    
        if ($exists) {
            return redirect()->back()->with('error', 'Block already rented by another tenant during this period.');
        }
        if ($request->file()) {
            $rules = array(
                'file' => 'mimes:jpeg,png,jpg,pdf,docx|max:30000',
            );
            $messages = array(
                'file' => ' File need Less then 30Mb.',
            );

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {              
                return redirect()->back()->withErrors($validator);
            } else {
                $fileName = $request->file->getClientOriginalName();
                $fileName = str_replace(' ', '', $fileName);
                $request->file->move(public_path('storage/attachment/'), $fileName);
                $data['file_path'] = 'attachment/' . $fileName;
            }
        }
    
        Rental::create($request->all());
    
        return redirect()->route('rentals.index')->with('success', 'Rental created successfully.');
    }
    


    public function getFloorsByBuilding($buildingId)
    {
        $floors = Floor::where('building_id', $buildingId)->get(['floor_id', 'floor_number']);
        return response()->json($floors);
    }

    public function getBlocksByFloor($floorId)
    {
        $blocks = Block::where('floor_id', $floorId)->get(['block_id', 'block_number']);
        return response()->json($blocks);
    }
    public function edit($id)
    {
        $rental = Rental::where('rental_id', $id)->firstOrFail();
    
        $tenants = Tenant::all();
        $buildings = Building::all();
        $floors = Floor::where('building_id', $rental->building_id)->get();
        $blocks = Block::where('floor_id', $rental->floor_id)->get();
    
        return view('Rental.edit-rental', compact('rental', 'tenants', 'buildings', 'blocks', 'floors'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'building_id' => 'required|exists:buildings,id',
            'block_id' => 'required|exists:blocks,block_id',
            'floor_id' => 'required|exists:floors,floor_id',
            'contract_start_date' => 'required|date',
            'contract_end_date' => 'required|date|after:contract_start_date',
        ]);
    
        $blockId = $request->block_id;
        $floorId = $request->floor_id;
        $startDate = $request->contract_start_date;
        $endDate = $request->contract_end_date;
    
        // Check for rental conflicts
        $check = Rental::where('rental_id', '!=', $id)
            ->where('block_id', $blockId)
            ->where('floor_id', $floorId)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('contract_start_date', [$startDate, $endDate])
                      ->orWhereBetween('contract_end_date', [$startDate, $endDate])
                      ->orWhere(function ($query) use ($startDate, $endDate) {
                          $query->where('contract_start_date', '<=', $startDate)
                                ->where('contract_end_date', '>=', $endDate);
                      });
            })
            ->exists();
    
        if ($check) {
            return redirect()->back()->with('error', 'Block already rented by another tenant during this period.');
        }
    
        // Retrieve the existing rental record
        $rental = Rental::where('rental_id', $id)->firstOrFail();
    
        // Handle file upload
        if ($request->file()) {
            $rules = [
                'file' => 'mimes:jpeg,png,jpg,pdf,docx|max:30000',
            ];
            $messages = [
                'file' => 'File must be less than 30MB.',
            ];
    
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator);
            } else {
                // Delete the old file if it exists
                if ($rental->file) {
                    $oldFilePath = public_path($rental->file);
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath); // Delete the old file
                    }
                }
    
                // Upload the new file
                $fileName = $request->file->getClientOriginalName();
                $fileName = str_replace(' ', '', $fileName);
                $request->file->move(public_path('storage/attachment/'), $fileName);
                $data['file_path'] = 'attachment/' . $fileName;
            }
        }
        // Update the rental record
        $rental->update($request->except(['_token', '_method']));
    
        return redirect()->route('rentals.index')->with('success', 'Rental updated successfully.');
    }
    
    

    public function destroy($id)
    {
        $rental = Rental::where('rental_id',$id);
        $rental->delete();

        return redirect()->route('rentals.index')->with('success', 'Rental deleted successfully.');
    }
}
