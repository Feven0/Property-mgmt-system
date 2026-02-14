<?php

namespace App\Exports;

use App\Models\Properties\ItemLedgerEntry;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ItemLedgerEntryExport implements FromView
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
        $query = ItemLedgerEntry::query()
            ->leftJoin('items', 'item_ledger_entry.item_id', '=', 'items.id')
            ->leftJoin('store_locations', 'item_ledger_entry.location', '=', 'store_locations.id')
            ->select(
                'item_ledger_entry.posting_date',
                'item_ledger_entry.document_no',
                'item_ledger_entry.entry_type',
                'item_ledger_entry.document_type',
                'item_ledger_entry.quantity',
                'item_ledger_entry.unit_cost',
                'item_ledger_entry.unit_price',
                'item_ledger_entry.amount_including_vat',
                'items.description as item_description',
                'store_locations.description as location_description'
            );

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('item_ledger_entry.posting_date', [
                Carbon::parse($this->startDate)->startOfDay(),
                Carbon::parse($this->endDate)->endOfDay()
            ]);
        }

        if ($this->search) {
            $query->where('items.description', 'like', '%' . $this->search . '%');
        }

        $entries = $query->get();

        return view('exports.item-ledger', [
            'entries' => $entries
        ]);
    }
}
