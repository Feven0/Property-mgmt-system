<?php

namespace App\Http\Controllers\Properties;

use Illuminate\Http\Request;
use App\Models\Procurement\Item;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Properties\ItemLedgerEntry;
use App\Models\Properties\PurchaseReceiveLine;
use App\Models\Properties\PurchaseReceiveHeader;
use App\Exports\PurchaseReceiveExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Finance\AccountingPeriodMonth;
use App\Models\Procurement\PurchaseReturnHeader;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Properties\PurchaseHeader;
use App\Models\Properties\PurchaseLine;
use App\Models\Properties\StoreLocation;
use App\Models\Properties\Suppliers;

class PurchaseReceiveController extends Controller
{


    public function index(Request $request)
    {
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();

        $fromDate =  Carbon::parse($request->input('from_date'))->toDateString() ?? $accounting_month->month_start_date;
        $toDate =  Carbon::parse($request->input('to_date'))->toDateString() ?? $accounting_month->month_end_date;
        $search = $request->input('search') ?? "";

        $purchase_receive = PurchaseReceiveHeader::
        leftjoin('purchase_headers', 'purchase_receive_headers.order_id', '=', 'purchase_headers.id')
        ->select('purchase_receive_headers.*','purchase_headers.external_document_no')
        ->orderBy('purchase_receive_headers.id', 'desc')
        ->where('purchase_receive_headers.grn_unmber','LIKE',"%{$search}%")
        ->orWhere('purchase_receive_headers.total_quantity','LIKE',"%{$search}%")->paginate(10);

        $purchase_receive->appends(request()->query())->links();     //


        return view('pages.procurement.purchase.receive.index', compact('purchase_receive','accounting_month'))->with('i', (request()->input('page', 1) - 1) * 5);
    }
    public function create()
    {

    }

    public function store(Request $request)
{
    $validated = $request->validate([

    ]);

    $data = $request->all();
    $item_id = $data['item_id'];
    $qty = $data['quantity_to_receive'];
    $data['grn_unmber']= 'GRN'.$data['grn_unmber'];
    $grn_number = $data['grn_unmber'];
    $check_grn_number= PurchaseReceiveHeader::
    where('grn_unmber', $grn_number)->count();
    $quantity_to_recive_sum = 0;
    foreach ($item_id as $key => $id){
        $quantity_to_recive_sum= $quantity_to_recive_sum+$qty[$key];
    }

    if($check_grn_number>0)
    {
        return redirect()->back()
        ->with('error', 'Sorry you are trying to use duplicate GRN number, please try to use different GRN number');
    }
    elseif($quantity_to_recive_sum==0)
   {
    return redirect()->back()
    ->with('error', 'Sorry you are trying to insert null value, please try to use insert some value');
   }
    else{
        $data['user_id'] = Auth::id();
       $purchase_receive= PurchaseReceiveHeader::create($data);
        $basic_quantity = $data['basic_quantity'];
        // $item_cost = $data['product_cost'];
        $total = $data['subtotal'];
        $order_id = $data['order_id'];
// dd($data);
        foreach ($item_id as $key => $id) {

            //data for item ledger entry
            $purchase_line = PurchaseLine::where('purchase_id', '=', $order_id)
            ->where('item_id', '=', $id)->first();
            if($qty[$key]>0){
            $item_ledger_entry['item_id'] = $id;
            $item_ledger_entry['posting_date'] = $data['received_date'];
            $item_ledger_entry['document_no'] = $order_id;
            $item_ledger_entry['entry_type'] ='purchase_receive';
            $item_ledger_entry['document_type'] ='purchase_receipt';
            $item_ledger_entry['quantity'] = $qty[$key];
            $item_ledger_entry['unit_cost'] = $data['product_cost'][$key];
            $item_ledger_entry['unit_price'] ='0';
            $item_ledger_entry['amount_including_vat'] = $data['grand_total'];
            $item_ledger_entry['location'] =$data['location_id'];
            $item_ledger_entry['external_document_number'] = $order_id;
            $item_ledger_entry['user_id'] = Auth::id();

                ItemLedgerEntry::create($item_ledger_entry);

                $item_receive['purchase_receive_id'] = $purchase_receive->id;
                $item_receive['item_id'] = $id;
                $item_receive['quantity'] = $qty[$key];
                $item_receive['unit_of_measure_id'] = 1;
                // $item_receive['unit_price'] = $data['product_cost'][$key];
                $item_receive['location_id'] = $data['location_id'];
                PurchaseReceiveLine::create($item_receive);

                $item_ledget_entry_quantity_sum = ItemLedgerEntry::where('document_no', $order_id)
                    ->where('item_id', $id)
                    ->where('entry_type', 'purchase_receive')
                    ->sum('quantity');

                PurchaseLine::where('purchase_id', '=', $order_id)
                    ->where('item_id', '=', $id)
                    ->update(['quantity_received' => $item_ledget_entry_quantity_sum]);

             
            }
        }
        return redirect()->route('purchase.index')
            ->with('success', 'Items received successfully.');
    }
}

        public function show($id)
    {

    }

    public function itemPurchaseData($id)
    {

        $item_purchase =[];
        $order_id = PurchaseReceiveHeader::where('id',$id)->pluck('order_id');
        $purchase = PurchaseHeader::where('id',$order_id)->first(['po_number', 'supplier_id']);
        $po_number = $purchase["po_number"];
        $supplier_name = Supplier::where('id',$purchase["supplier_id"])->first('supplier_name');

        $item_purchase_data = PurchaseReceiveLine::where('purchase_receive_id', $id)->get();
        foreach ($item_purchase_data as $key => $value) {
            $item = Item::find($value->item_id);

            $item_ledget_entry_quantity_sum = ItemLedgerEntry::where('document_no',$order_id)
            ->where('item_id', $value->item_id)
            ->where('entry_type', 'purchase_receive')->get()->sum('quantity');

            $basic_quantity = PurchaseLine::where('purchase_id',$order_id)
            ->where('item_id', $value->item_id)
            ->pluck('quantity')->first();

            $item_purchase[0][$key] = $item->item_no;
            $item_purchase[1][$key] = $value->quantity;
            $item_purchase[2][$key] = '0.0';
            $item_purchase[3][$key] = StoreLocation::where('id',$value->location_id)->pluck('description');
            $item_purchase[4][$key] = UnitOfMeasure::where('id', $value->unit_of_measure_id)->pluck('description');
            $item_purchase[5][$key] = $item->description;

        }
        $item_purchase[6]['po_number'] = $po_number;
        $item_purchase[7]['supplier_name'] = $supplier_name['supplier_name'];
        return $item_purchase;
    }


    public function edit($id)
    {
        $item_purchase_header = PurchaseHeader::where('id', $id)->first();
        $supplier = Suppliers::find($item_purchase_header->supplier_id);
        $locations = StoreLocation::orderBy('id', 'desc')->get();

        $item_purchase_line = PurchaseLine::join('items', 'items.id', '=', 'purchase_lines.item_id')
                ->where('purchase_id', $id)
                ->get(['purchase_lines.*', 'items.id','items.description','items.id as item_id']);
        return view('properties.purchase.receive.create', compact('item_purchase_header','item_purchase_line','supplier','locations'));
    }
    public function update(Request $request, $id)
    {

        $validated = $request->validate([
            'code' => 'required',
            'description' => 'required',

        ]);
        return redirect()->route('receive.index')
            ->with('success', 'Receive updated successfully.');
    }
    public function deletegrn($id)
    {

        $purchase_id=PurchaseReceiveHeader::where('id',$id)->first();

        $purchase_Recieve_line =  PurchaseReceiveLine::where('purchase_receive_id',$id)->get();
        foreach($purchase_Recieve_line as $purchase){
        $item_ledget_entry_quantity_sum = ItemLedgerEntry::where('document_no',$id)
        ->where('entry_type', 'purchase_receive')
        ->where('item_id',  $purchase->item_id)
        ->get()->SUM('quantity');
        $purchase_line=PurchaseLine::where('purchase_id', '=', $purchase_id->order_id)
        ->where('item_id',  $purchase->item_id)->first();
        $total_amount=$purchase_line->quantity_received-$item_ledget_entry_quantity_sum;
        $purchase_line->update(['quantity_received' => $total_amount]);
        }
        ItemLedgerEntry::where('document_no',$id)
        ->where('entry_type','purchase_receive')->delete();

        PurchaseReceiveLine::where('purchase_receive_id',$id)->delete();
        $purchase_id->delete();
        return redirect()->back()

            ->with('error', 'GRN deleted successfully');

}
    public function print($id){

        $grn_print = PurchaseReceiveHeader::where('id',$id)->first();
        $order_id = PurchaseReceiveHeader::where('id',$id)->pluck('order_id');
        $purchase = PurchaseHeader::where('id',$order_id)->first(['po_number', 'supplier_id']);
        $po_number = $purchase["po_number"];
        $supplier_name = Supplier::where('id',$purchase["supplier_id"])->first('supplier_name');
        $location_id = PurchaseReceiveLine::where('purchase_receive_id', $id)->pluck('location_id')->first();
        $store_location=StoreLocation::find($location_id)->pluck('description')->first();

        $item_purchase_data = PurchaseReceiveLine::where('purchase_receive_id', $id)
        ->leftjoin('unit_of_measures','purchase_receive_lines.unit_of_measure_id','unit_of_measures.id','cost')
        ->leftjoin('items','purchase_receive_lines.item_id','items.id')
        ->select('items.description as item_type','purchase_receive_lines.unit_price','purchase_receive_lines.quantity as quantity','unit_of_measures.description as unit_of_measure')

        ->get();


        $printtime=Carbon::now();
        $pdf = PDF::loadView('pages.procurement.purchase.receive.grnprint',
        compact('printtime','grn_print','supplier_name','po_number','item_purchase_data','store_location'));

        return $pdf->download('grndetail.pdf');

    }

    public function get_purchase_receive(Request $request)
    {
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $from_date= Carbon::parse($request->input('from_date'))->toDateString() ?? $accounting_month->month_start_date;
        $to_date =  Carbon::parse($request->input('to_date'))->toDateString() ?? $accounting_month->month_end_date;

        return Excel::download(new PurchaseReceiveExport($from_date, $to_date), 'received_purchases.xlsx');
    }
    public function editgrn($id)
    {
        $purcahseheader = PurchaseReceiveHeader::where('purchase_receive_headers.id',$id)
        ->leftjoin('purchase_headers','purchase_headers.id','=','purchase_receive_headers.order_id')
        ->leftjoin('suppliers','suppliers.id','=','purchase_headers.supplier_id')
        ->select('purchase_headers.po_number',
                'purchase_headers.order_date',
                'suppliers.supplier_name',
                'purchase_receive_headers.*')->first();

        $purchase_grn = PurchaseReceiveHeader::where('purchase_receive_headers.id',$id)
        ->leftjoin('purchase_receive_lines','purchase_receive_lines.purchase_receive_id','=','purchase_receive_headers.id')
        ->leftjoin('items','items.id','=','purchase_receive_lines.item_id')
        ->leftjoin('unit_of_measures','unit_of_measures.id','purchase_receive_lines.unit_of_measure_id')
        ->leftjoin('store_locations','store_locations.id','=','purchase_receive_lines.location_id')
        ->select('purchase_receive_headers.*',
                 'purchase_receive_lines.quantity',
                 'purchase_receive_lines.location_id',
                 'items.description',
                 'unit_of_measures.code',
                 'store_locations.description as descriptions')->get();

         $location = StoreLocation::get();
      return view('pages.procurement.purchase.receive.edit-grn', compact('purchase_grn','purcahseheader','location'));
    }
    public function updategrn(Request $request)
    {
        $input = $request->all();
      ItemLedgerEntry::where('item_ledger_entry.document_id',$input['purchase_receive_id'])
        ->update(['posting_date'=>$input['received_date'],'location'=>$input['location_id']]);
        PurchaseReceiveHeader::where('purchase_receive_headers.id',$input['purchase_receive_id'])
        ->update(['grn_unmber'=>$input['grn_unmber'],'received_date'=>$input['received_date'],'plate_no'=>$input['plate_no']]);
        PurchaseReceiveLine::where('purchase_receive_lines.purchase_receive_id',$input['purchase_receive_id'])
        ->update(['location_id'=>$input['location_id']]);

        return redirect()->route('receive.index')
        ->with('success', 'grn edited successfully.');

    }

}
