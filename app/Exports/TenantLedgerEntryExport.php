<?php

namespace App\Exports;

use App\Models\Tenant\TenantLedgerEntry;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromView;

class TenantLedgerEntryExport implements FromView
{
    protected $startDate;
    protected $endDate;
    protected $search;

    public function __construct($startDate, $endDate, $search)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->search = $search;
    }

    public function view(): View
    {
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

        if ($this->search) {
            $query->where('tenants.full_name', 'like', "%{$this->search}%");
        }

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('tenant_ledger_entry.payment_date', [
                Carbon::parse($this->startDate)->startOfDay(),
                Carbon::parse($this->endDate)->endOfDay()
            ]);
        }

        $entries = $query->get();

        return view('exports.tenant-ledger', [
            'entries' => $entries
        ]);
    }
}
