<?php

namespace App\Http\Controllers\Tenant\Reports;

use App\Models\Tenant\Tenant;
use App\Models\Tenant\TenantLedgerEntry;
use App\Models\Finance\AccountingPeriodMonth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\TenantLedgerEntryExport;
use Maatwebsite\Excel\Facades\Excel;

class TenantLedgerEntryController extends Controller
{
 
    public function index(Request $request)
    {
        $search = $request->input('search');
 
        $dateFilter = $request->input('date_filter');
        $monthFilter = $request->monthFilter ?? AccountingPeriodMonth::where('is_current_month', 1)->first()->id;
        $accounting_month = AccountingPeriodMonth::where('id', $monthFilter)->first();
        $current_month_start = $request->input('start_date') ?? $accounting_month->month_start_date;
        $current_month_end = $request->input('end_date') ?? $accounting_month->month_end_date;
        $startDate = $request->input('from_date') ?? $current_month_start;
        $endDate = $request->input('to_date') ?? $current_month_end;
        if(auth()->user()->hasRole('tenant')){
        $query = TenantLedgerEntry::query()
            ->leftJoin('tenants', 'tenant_ledger_entry.tenant_id', '=', 'tenants.id')
            ->where('tenants.id',auth()->user()->tenant_id)
            ->leftJoin('employees', 'tenant_ledger_entry.approver_id', '=', 'employees.id')
            ->select(
                'tenant_ledger_entry.invoice_id',
                'tenants.full_name as tenant_name',
                'tenant_ledger_entry.amount',
                'tenant_ledger_entry.document_type',
                'tenant_ledger_entry.document_no',
                'tenant_ledger_entry.payment_date',
                'employees.f_name',
                'employees.l_name'
            );
        }
        else{
            $query = TenantLedgerEntry::query()
            ->leftJoin('tenants', 'tenant_ledger_entry.tenant_id', '=', 'tenants.id')
            ->leftJoin('employees', 'tenant_ledger_entry.approver_id', '=', 'employees.id')
            ->select(
                'tenant_ledger_entry.invoice_id',
                'tenants.full_name as tenant_name',
                'tenant_ledger_entry.amount',
                'tenant_ledger_entry.document_type',
                'tenant_ledger_entry.document_no',
                'tenant_ledger_entry.payment_date',
                'employees.f_name',
                'employees.l_name'
            ); 
        }
        
        if ($search) {
            $query->where('tenants.full_name', 'like', "%$search%");
        }

        if ($startDate && $endDate) {
            $query->whereBetween('tenant_ledger_entry.payment_date', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        }

        $entries = $query->paginate(10)->withQueryString();

        return view('Tenants.Reports.tenant-ledger', [
            'entries' => $entries,
            'search' => $search,
            'from_date' => $startDate,
            'to_date' => $endDate,
        ]);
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



public function export(Request $request)
{
    $startDate = $request->input('from_date');
    $endDate = $request->input('to_date');
    $search = $request->input('search');

    return Excel::download(new TenantLedgerEntryExport($startDate, $endDate, $search), 'tenant-ledger.xlsx');
}





}
