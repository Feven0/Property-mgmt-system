<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Block\Block;
use App\Models\Finance\AccountingPeriodMonth;
use App\Models\Properties\StoreIssueHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    //
    function maintainanceCost(Request $request){
        $month=AccountingPeriodMonth::where('is_current_month',1)->first();
        $from_date=$request->from_date ?? $month->month_start_date;
        $to_date=$request->to_date ?? $month->month_end_date;

        $data = StoreIssueHeader::whereBetween('issue_date', [$from_date, $to_date])
        ->leftjoin('store_issue_lines', 'store_issue_lines.store_issue_id', 'store_issue_headers.id')
        ->leftJoin('maintenance_requests', 'maintenance_requests.request_id', '=', 'store_issue_headers.maintainance_id') 
        ->leftjoin('purchase_lines', 'purchase_lines.item_id', 'store_issue_lines.item_id')
        ->leftjoin('items', 'items.id', 'store_issue_lines.item_id')
        ->where('maintenance_requests.status','=','completed')
        ->select(
            'items.description',
            DB::raw('AVG(purchase_lines.amount_including_vat) as average_cost'),
            'store_issue_headers.siv_number',
            'store_issue_headers.issue_date',
            'store_issue_lines.quantity'
        )
        ->groupBy('items.description', 'store_issue_headers.siv_number','store_issue_lines.quantity',   'store_issue_headers.issue_date')
        ->paginate(10)->withQueryString();
        return view('finance.reports.maintainance-cost',compact('data'));
    }
    public function maintainanceCostAnalysis() {
        $data = StoreIssueHeader::leftjoin('store_issue_lines', 'store_issue_lines.store_issue_id', 'store_issue_headers.id')
            ->leftjoin('purchase_lines', 'purchase_lines.item_id', 'store_issue_lines.item_id')
            ->leftjoin('maintenance_requests', 'maintenance_requests.request_id', 'store_issue_headers.maintainance_id')
            ->leftjoin('tenants', 'maintenance_requests.tenant_id', 'tenants.id')
            ->leftjoin('rentals','rentals.tenant_id','tenants.id')
            ->leftjoin('items', 'items.id', 'store_issue_lines.item_id')        
            ->leftjoin('floors', 'floors.floor_id', 'rentals.floor_id')
            ->whereNotNull('store_issue_headers.maintainance_id')
            ->select('floors.floor_number','store_issue_headers.*', 'store_issue_lines.*', 'purchase_lines.*', 'maintenance_requests.*', 'tenants.full_name', 'items.*') // Added tenants.full_name
            ->get();

        // Calculate totals
        $tenantCosts = $data->groupBy('tenant_id')->map(function ($items) {
            return [
                'cost' => $items->sum('amount_including_vat'),
                'full_name' => $items->first()->full_name ,
                'floor_id'=> $items->first()->floor_number ,
                'block_id'=>Block::where('block_id',$items->first()->block_id)->pluck('block_number')->first() ,
            ];
        });
   
        $blockCosts = $data->groupBy('block_id')->map(function ($items) {
            $totalCost = $items->sum('amount_including_vat');
            
            $blockNumber = Block::where('block_id', $items->first()->block_id)->pluck('block_number')->first();
            
            return [
                'total_cost' => $totalCost,
                'block_number' => $blockNumber,
            ];
        });
      
    
        $floorCosts = $data->groupBy('floor_number')->map(function ($items) {
            return $items->sum('amount_including_vat');
        });
    
        return view('finance.reports.maintainance-cost-analysis', compact('tenantCosts', 'blockCosts', 'floorCosts'));
    }
    
    
}
