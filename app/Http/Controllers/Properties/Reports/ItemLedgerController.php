<?php


namespace App\Http\Controllers\Properties\Reports;

use App\Http\Controllers\Controller;
use App\Models\Properties\Item;
use App\Models\Properties\ItemLedgerEntry;

use App\Exports\ItemLedgerEntryExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ItemLedgerController extends Controller
{
    public function index(Request $request)
    {
    
        $search = $request->input('search');
        $startDate = $request->input('from_date');
        $endDate = $request->input('to_date');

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
                'item_ledger_entry.location',
                'item_ledger_entry.external_document_number',
                'items.description as item_description',
                'store_locations.description as location_description'
            );

        if ($startDate && $endDate) {
            $query->whereBetween('item_ledger_entry.posting_date', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        }

        if ($search) {
            $query->where('items.description', 'like', '%' . $search . '%');
        }

        $entries = $query->paginate(10)->withQueryString(); 

        return view('properties.reports.item-ledger', [
            'entries' => $entries,
            'search' => $search,
            'from_date' => $startDate,
            'to_date' => $endDate,
        ]);
    }

    public function autocomplete(Request $request)
    {
        $query = $request->get('query', '');
        $items = Item::where('description', 'like', "%$query%")
            ->select('id', 'description')
            ->get();

        return response()->json($items);
    }


public function export(Request $request)
{
    $startDate = $request->input('from_date');
    $endDate = $request->input('to_date');
    $search = $request->input('search');

    return Excel::download(new ItemLedgerEntryExport($startDate, $endDate, $search), 'item-ledger.xlsx');
}

}
