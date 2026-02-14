<?php

namespace App\Http\Controllers\Finance\Reports;

use App\Http\Controllers\Controller;
use App\Models\Properties\Invoice;
use App\Models\Properties\PurchaseHeader;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Finance\AccountingPeriodMonth;

class IncomeStatementController extends Controller
{
    public function index(Request $request)
    {
        $dateFilter = $request->input('date_filter');
        $search = $request->input('search');
    
        $monthFilter = $request->monthFilter ?? AccountingPeriodMonth::where('is_current_month', 1)->first()->id;
        $accounting_month = AccountingPeriodMonth::where('id', $monthFilter)->first();
        $current_month_start = $request->input('start_date') ?? $accounting_month->month_start_date;
        $current_month_end = $request->input('end_date') ?? $accounting_month->month_end_date;
        $startDate = $request->input('from_date') ?? $current_month_start;
        $endDate = $request->input('to_date') ?? $current_month_end;
    
        $query = Invoice::query()
            ->where('invoices.status', 'complete')
            ->where('invoices.paid_amount', '>', 0) // Add this line
            ->join('rentals', 'invoices.tenant_id', '=', 'rentals.tenant_id')
            ->join('tenants', 'rentals.tenant_id', '=', 'tenants.id')
            ->join('buildings', 'rentals.building_id', '=', 'buildings.id')
            ->join('blocks', 'rentals.block_id', '=', 'blocks.block_id')
            ->join('floors', 'rentals.floor_id', '=', 'floors.floor_id')
            ->select(
                'invoices.tenant_id',
                'invoices.paid_amount',
                'tenants.full_name as tenant_name',
                'buildings.name as building_name',
                'blocks.block_number as block_name',
                'floors.floor_number as floor_name',
                'invoices.created_at as payment_date'
            );

        if ($dateFilter) {
            if ($dateFilter == 'today') {
                $query->whereDate('invoices.created_at', Carbon::today());
            } elseif ($dateFilter == 'this_week') {
                $query->whereBetween('invoices.created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek(),
                ]);
            } elseif ($dateFilter == 'this_month') {
                $query->whereMonth('invoices.created_at', Carbon::now()->month)
                    ->whereYear('invoices.created_at', Carbon::now()->year);
            }
        }
    
        if ($startDate && $endDate) {
            $query->whereBetween('invoices.created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
        }
    
        $incomes = Invoice::where('paid_amount', '>', 0) // Add this line
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('SUM(paid_amount) as total_income')
            ->first();
    
        $expenses = PurchaseHeader::whereBetween('order_date', [$startDate, $endDate])
            ->select('po_number', 'grand_total', 'order_date', 'remark')
            ->get();
    
        $netIncome = ($incomes->total_income ?? 0) - ($expenses->sum('grand_total') ?? 0);
    
        $reports = $query->paginate(10)->withQueryString();
    
        return view('finance.report.income-statement', compact(
            'reports',
            'expenses',
            'startDate',
            'endDate',
            'search',
            'dateFilter',
            'current_month_start',
            'current_month_end',
            'netIncome'
        ));
    }
}
