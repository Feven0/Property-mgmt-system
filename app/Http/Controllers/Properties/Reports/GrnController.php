<?php
namespace App\Http\Controllers\Properties\Reports;

use App\Http\Controllers\Controller;
use App\Models\Properties\PurchaseReceiveHeader;
use App\Models\Properties\Item;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class GrnController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $startDate = $request->input('from_date');
        $endDate = $request->input('to_date');
    
        $grnDataQuery = DB::table('purchase_receive_headers as prh')
            ->leftJoin('purchase_headers as ph', 'prh.order_id', '=', 'ph.id')
            ->leftJoin('suppliers as s', 'ph.supplier_id', '=', 's.id')
            ->leftJoin('purchase_receive_lines as prl', 'prh.id', '=', 'prl.purchase_receive_id')
            ->leftJoin('purchase_lines as pl', 'prl.item_id', '=', 'pl.item_id')
            ->select(
                'prh.grn_unmber',
                'prh.received_date',
                's.supplier_name',
                DB::raw('SUM(prl.quantity * pl.unit_cost) as grand_total')
            )
            ->groupBy('prh.grn_unmber', 'prh.received_date', 's.supplier_name');
    
        if ($search) {
            $grnDataQuery->where('prh.grn_unmber', 'like', '%' . $search . '%');
        }
    
        if ($startDate && $endDate) {
            $grnDataQuery->whereBetween('prh.received_date', [$startDate, $endDate]);
        }
    
        $grns = $grnDataQuery->paginate(10);
    
        $totalAmount = $grns->sum('grand_total');
    
        return view('properties.reports.grn-report', compact('grns', 'totalAmount'));
    }
    
    public function show($grnNumber)
    {
        $grnDetails = DB::table('purchase_receive_headers as prh')
            ->leftJoin('purchase_headers as ph', 'prh.order_id', '=', 'ph.id')
            ->leftJoin('suppliers as s', 'ph.supplier_id', '=', 's.id')
            ->leftJoin('purchase_receive_lines as prl', 'prh.id', '=', 'prl.purchase_receive_id')
            ->leftJoin('items as i', 'prl.item_id', '=', 'i.id')
            ->leftJoin('purchase_lines as pl', 'prl.item_id', '=', 'pl.item_id')
            ->select(
                'i.description as item_description',
                'prl.quantity',
                'pl.unit_cost',
                DB::raw('prl.quantity * pl.unit_cost as grand_total'),
                's.supplier_name'
            )
            ->where('prh.grn_unmber', '=', $grnNumber)
            ->get();
        
        $grandTotal = $grnDetails->sum('grand_total');
    
        return view('properties.reports.grn-show', compact('grnDetails', 'grandTotal', 'grnNumber'));
    }
    

    public function autocomplete(Request $request)
    {
        $query = $request->get('query', '');
        $items = Item::where('description', 'like', "%$query%")
            ->select('id', 'description')
            ->get();

        return response()->json($items);
    }


    public function print($grnNumber)
    {
        // Fetch the specific GRN details for the given GRN number
        $grnData = DB::table('purchase_receive_headers as prh')
            ->leftJoin('purchase_headers as ph', 'prh.order_id', '=', 'ph.id')
            ->leftJoin('suppliers as s', 'ph.supplier_id', '=', 's.id')
            ->leftJoin('purchase_receive_lines as prl', 'prh.id', '=', 'prl.purchase_receive_id')
            ->leftJoin('items as i', 'prl.item_id', '=', 'i.id')
            ->leftJoin('purchase_lines as pl', function ($join) {
                $join->on('prl.item_id', '=', 'pl.item_id')
                     ->on('ph.id', '=', 'pl.purchase_id');
            })
            ->select(
                'prh.grn_unmber',
                'prh.received_date',
                'i.description as item_description',
                'prh.plate_no',
                'prh.reference_no',
                DB::raw('SUM(prl.quantity * pl.unit_cost) as grand_total'),
                's.supplier_name',
                'prl.quantity',
                'pl.unit_cost'
            )
            ->where('prh.grn_unmber', '=', $grnNumber)  // Filter by the GRN number
            ->groupBy(
                'prh.grn_unmber',
                'prh.received_date',
                'i.description',
                'prh.plate_no',
                'prh.reference_no',
                's.supplier_name',
                'prl.quantity',
                'pl.unit_cost'
            )
            ->get();
    
        // Check if the GRN data is found
        if ($grnData->isEmpty()) {
            return redirect()->back()->with('error', 'No GRN found.');
        }
    
        // Load the GRN print view and pass the data
        $pdf = Pdf::loadView('properties.reports.grn-print', compact('grnData'));
        return $pdf->download('grn-report.pdf');
    }
    
    


}
