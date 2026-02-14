<?php

namespace App\Http\Controllers\Rental\Reports;

use App\Http\Controllers\Controller;
use App\Models\Finance\AccountingPeriodMonth;
use App\Models\Rental\Rental;
use App\Models\Tenant\Tenant;
use App\Models\Building\Building;
use App\Models\Properties\Invoice;
use App\Models\Block\Block;
use App\Models\Floor\Floor;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RentalReportsController extends Controller
{
    public function index(Request $request)
    {
        // dd($request);
        $buildingId = $request->input('building_id');
        $dateFilter = $request->input('date_filter');
      
        $search = $request->input('search');
        $monthFilter = $request->monthFilter ?? AccountingPeriodMonth::where('is_current_month', 1)->first()->id;
        $accounting_month = AccountingPeriodMonth::where('id', $monthFilter)->first();
        $current_month_start = AccountingPeriodMonth::where('is_current_month', 1)->pluck('month_start_date')->first();
        $current_month_end = AccountingPeriodMonth::where('is_current_month', 1)->pluck('month_end_date')->first();
        $startDate = $request->input('from_date') ?? $current_month_start;
        $endDate = $request->input('to_date') ?? $current_month_end;
        if(auth()->user()->hasRole('tenant')){
        $query = Invoice::query()
            ->leftJoin('tenants', 'invoices.tenant_id', '=', 'tenants.id')
            ->leftJoin('rentals', 'rentals.tenant_id', '=', 'tenants.id')
            ->leftJoin('buildings', 'rentals.building_id', '=', 'buildings.id')
            ->leftJoin('blocks', 'rentals.block_id', '=', 'blocks.block_id')
            ->leftJoin('floors', 'rentals.floor_id', '=', 'floors.floor_id')
            ->leftjoin('tenant_ledger_entry','tenant_ledger_entry.invoice_id','invoices.id')
            ->where('tenants.id',auth()->user()->tenant_id)
            ->where('invoices.status', 'complete')
            ->select(
                'invoices.tenant_id',
                'invoices.total_amount',
                'invoices.paid_amount',
                'tenants.full_name as tenant_name',
                'buildings.name as building_name',
                'blocks.block_number as block_name',
                'floors.floor_number as floor_name',
                'invoices.created_at as payment_date',
                'tenant_ledger_entry.amount as due_amount'
            );
        }
        else{
            $query = Invoice::query()
            ->leftJoin('tenants', 'invoices.tenant_id', '=', 'tenants.id')
            ->leftJoin('rentals', 'rentals.tenant_id', '=', 'tenants.id')
            ->leftJoin('buildings', 'rentals.building_id', '=', 'buildings.id')
            ->leftJoin('blocks', 'rentals.block_id', '=', 'blocks.block_id')
            ->leftJoin('floors', 'rentals.floor_id', '=', 'floors.floor_id')
            ->where('invoices.total_amount','>',0)
            ->where('invoices.status', 'complete')
            ->select(
                'invoices.tenant_id',
                'invoices.total_amount',
                'invoices.paid_amount',
                'tenants.full_name as tenant_name',
                'buildings.name as building_name',
                'blocks.block_number as block_name',
                'floors.floor_number as floor_name',
                'invoices.created_at as payment_date',
            );   
        }
    
        if (!empty($buildingId)) {
            $query->where('rentals.building_id', $buildingId);
        }
    
        if ($dateFilter) {
            if ($dateFilter == 'today') {
                $query->whereDate('invoices.created_at', Carbon::today());
            } elseif ($dateFilter == 'this_week') {
                $query->whereBetween('invoices.created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ]);
            } elseif ($dateFilter == 'this_month') {
                $query->whereMonth('invoices.created_at', Carbon::now()->month)
                      ->whereYear('invoices.created_at', Carbon::now()->year);
            }
        }

        if ($startDate && $endDate) {
            $query->whereBetween('invoices.created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        }

        if ($search) {
            $query->where('tenants.full_name', 'like', "%$search%");
        }
    
        $reports = $query->paginate(2)->withQueryString();
        $buildings = Building::all();

    
        return view('Rental.Reports.report', compact('reports', 'buildings', 'buildingId',
         'startDate', 'endDate', 'search', 'dateFilter','current_month_start','current_month_end'));
    }


    public function autocomplete(Request $request)
    {
        $query = $request->get('query', '');
        $tenants = Tenant::where('full_name', 'like', "%$query%")
            ->select('id', 'full_name')
            ->limit(10)
            ->get();

        return response()->json($tenants);
    }

}
