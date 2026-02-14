<?php

namespace App\Http\Controllers\Properties;

use App\Exports\PurchaseExport;
use App\Http\Controllers\Controller;
use App\Models\Commons\ItemLedgerEntry;
use App\Models\Commons\SupplierLedgerEntry;
use App\Models\User;
use App\Models\Approval;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Finance\AccountingPeriodMonth;
use App\Models\Properties\Item;
use App\Models\Properties\PurchaseHeader;
use App\Models\Properties\PurchaseRequestHeader;

use App\Models\Properties\PurchaseLine;
use App\Models\Properties\StoreLocation;
use App\Models\Properties\Suppliers;
use App\Models\Properties\UnitOfMeasure ;
use PhpParser\PrettyPrinter\Standard;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
        $search = $request->input('search') ?? "";
        $purchases =
            PurchaseHeader::select('purchase_headers.*', 'suppliers.tin_number', 'suppliers.supplier_name as supplier_name')
                ->join('suppliers', 'purchase_headers.supplier_id', '=', 'suppliers.id')
                ->orderBy('id', 'desc')
                ->where([
                    ['purchase_headers.po_number', '!=', null],
                    [
                        function ($query) use ($request) {
                            if (($search = $request->search)) {
                                foreach (PurchaseHeader::$searchable as $search_field) {
                                    $query->orWhere($search_field, 'LIKE', '%' . $search . '%')->get();
                                }
                            }
                        }
                    ]
                ])
                ->paginate(10);
        $purchase_types = config('enums.purchase_status');
        $user = Auth::user();
        $current_month_start = $accounting_month->month_start_date;
        $current_month_end = $accounting_month->month_end_date;
        return view('properties.purchase.index', compact('purchases', 'purchase_types', 'user', 'current_month_start', 'current_month_end'));
    }
    public function purchasereport(Request $request)
    {

        $fromDate = $request->input('from_date') ?? Carbon::now()->startOfYear();
        $toDate = $request->input('to_date') ?? Carbon::now()->endOfMonth();
        $search = $request->input('search') ?? "";
        $filter = $request->input('filter') ?? "";

        $suppliers = Suppliers::orderBy('supplier_name', 'ASC')->get();

        $purchasereport = DB::table('purchase_headers')
            ->leftjoin('suppliers', 'purchase_headers.supplier_id', '=', 'suppliers.id')
            ->select('purchase_headers.*', 'suppliers.supplier_name as suppliers_name')
            ->where([
                ['po_number', '!=', null],
                [
                    function ($query) use ($request) {
                        if (($search = $request->search)) {
                            foreach (PurchaseHeader::$searchable as $search_field) {
                                $query->orWhere($search_field, 'LIKE', '%' . $search . '%')->get();
                            }
                        }if ($filter = $request->filter) {
                            $query->orWhere("purchase_headers.supplier_id", 'LIKE', '%' . $filter . '%')->get();
                        }
                    }
                ]
            ])->whereBetween('purchase_headers.order_date', [$fromDate, $toDate])->paginate(10);

        return view('pages.procurement.reports.purchase', compact('purchasereport', 'suppliers'));
    }

    public function purchasereportdetail($id)
    {

        $purchaseheader = PurchaseHeader::find($id);
        $user = User::find($purchaseheader->user_id);
        $purchaseline = PurchaseLine::WHERE([
            ['purchase_id', $id],
        ])
            ->leftjoin('items', 'purchase_lines.item_id', '=', 'items.id')
            ->leftjoin('purchase_headers', 'purchase_lines.purchase_id', '=', 'purchase_headers.id')
            ->leftjoin('unit_of_measures', 'purchase_lines.unit_of_measure_id', '=', 'unit_of_measures.id')
            ->leftjoin('users', 'purchase_headers.user_id', '=', 'users.id')
            ->leftjoin('store_locations', 'purchase_lines.location_id', '=', 'store_locations.id')
            ->select(
                'purchase_lines.*',
                'items.item_no as items_item_no',
                'items.description as items_description',
                'unit_of_measures.code as unit_of_measures_code',
                'unit_of_measures.description as unit_of_measures_description',
                'unit_of_measures.id as unit_of_measures_id',
                'users.id as user_id',
                'store_locations.code as store_locations_code',
                'store_locations.description as store_locations_description'
            )->get();

        return view('pages.procurement.reports.purchase-detail', compact('user', 'purchaseheader', 'purchaseline'));
    }

    // public function exportPurchaseReportToExel(Request $request)
    // {
    //     $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
    //     $from_date = $request->input('from_date') ?? $accounting_month->month_start_date;
    //     $to_date = $request->input('to_date') ?? $accounting_month->month_end_date;

    //     return Excel::download(new PurchaseExport($from_date, $to_date), 'purchasereports.xlsx');
    // }

    public function getItems(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'data' => 'required|string',
        ]);
    
        // Split the input data
        $data = explode("-", $request['data']);
        
        // Fetch the item based on the description
        $item_data = Item::where('description', 'LIKE', '%' . $data[0] . '%')->first();
    
        // Check if the item exists
        if (!$item_data) {
            return response()->json(['error' => 'Item not found'], 404);
        }
    
        // Prepare the item data for response
        $item = [];
        $item[] = $item_data->description; // Description
        $item[] = $item_data->id; // ID
        $item[] = $item_data->item_no; // Item Number
        $item[] =UnitOfMeasure::where('id',$item_data->uom_id)->pluck('code'); // Unit of Measure
    
        // Fetch the unit of measure description
        $unitDescription = UnitOfMeasure::where('id', $item_data->unit_of_measure)->pluck('description')->first();
        $item[] = $unitDescription; // Add the unit description
        $item[] = $item_data->uom_id; 
        // Return the item data as a JSON response
        return response()->json($item);
    }
    

    public function itemPurchaseData($id)
    {
        $item_purchase_data = PurchaseLine::where('purchase_id', $id)->get();
        foreach ($item_purchase_data as $key => $value) {
            $item = Item::find($value->item_id);
            $item_ledget_entry_quantity_sum = ItemLedgerEntry::where('document_no', $id)
                ->where('item_id', $value->item_id)
                ->where('entry_type', 'purchase_receive')->get()->sum('quantity');

            $item_purchase[0][$key] = $item->description;
            $item_purchase[1][$key] = number_format($value->quantity, 2);
            $item_purchase[2][$key] = number_format($value->unit_cost, 2);
            $item_purchase[3][$key] = number_format($value->amount_including_vat / 1.15, 2);
            $item_purchase[4][$key] = UnitOfMeasure::find($value->unit_of_measure_id)->pluck('description');
            $item_purchase[5][$key] = number_format($value->quantity - $item_ledget_entry_quantity_sum);
            $item_purchase[6][$key] = number_format($item_ledget_entry_quantity_sum);
            $item_purchase[7][$key] = $item->item_no;
        }
        return $item_purchase;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */


     private function addWorkingDays(Carbon $date, int $workingDays): Carbon
     {
         $daysAdded = 0;

         while ($daysAdded < $workingDays) {
             $date->addDay();

             if ($date->isSaturday()) {
                 $daysAdded += 0.5;
             } elseif (!$date->isSunday()) {
                 $daysAdded++;
             }
         }

         return $date;
     }


     private function getDiffInDays(Carbon $orderDate, Carbon $deliveyDate)
     {
         $daysSubtracted = 0;

         while ($deliveyDate > $orderDate) {
             $deliveyDate->subDay();

             if ($deliveyDate->isSaturday()) {
                $daysSubtracted += 0.5;

             } elseif (!$deliveyDate->isSunday()) {
                 $daysSubtracted++;
             }
         }

         return $daysSubtracted;
     }

     public function create()
     {
         $suppliers = Suppliers::orderBy('id', 'desc')->get();
         $items = Item::orderBy('id', 'desc')
             ->get();
         $units = UnitOfMeasure::orderBy('id', 'desc')->get();
         $locations = StoreLocation::orderBy('id', 'desc')->get();

         // Define expected delivery date options
         $expectedDeliveryDateOptions = [
             Carbon::now()->addDays(15)->format('Y-m-d') => '15 days',
             Carbon::now()->addDays(30)->format('Y-m-d') => '30 days',
             Carbon::now()->addDays(45)->format('Y-m-d') => '45 days',
             Carbon::now()->addDays(60)->format('Y-m-d') => '60 days',
         ];

         return view('properties.purchase.create', compact(
             'suppliers', 'items', 'units', 'locations', 'expectedDeliveryDateOptions'
         ));
     }


     public function store(Request $request)
     {

        $request->validate([
             'order_date' => 'required|date',
             'supplier_id' => 'required|exists:suppliers,id',
             'location_id' => 'required|exists:store_locations,id',
             'qty' => 'required|array',
             'product_id' => 'required|array',
             'product_cost' => 'required|array',
             'remark' => 'nullable|string',
         ]);
     
         $data = $request->all();
         
         $data['reference_no'] = 'po-yegna-' . date("Ymd") . '-' . date("His");
         $data['po_number'] = $data['reference_no'];
         $data['total_quantity'] = array_sum($request->qty); 
         $data['user_id'] = Auth::id();
         $orderDate = Carbon::parse($data['order_date']);
         $totalCost = 0;
         foreach ($request->qty as $key => $quantity) {
             if (isset($request->product_cost[$key])) {
                 $totalCost += $quantity * $request->product_cost[$key];
             }
         }
         $data['total_cost'] = $totalCost; 
         $data['grand_total'] = $totalCost; 
         $data['is_withhold'] = false; 

         $purchaseHeader = PurchaseHeader::create($data);
     

         foreach ($request->product_id as $key => $id) {
             if (isset($request->qty[$key]) && isset($request->product_cost[$key]) && isset($request->unit[$key])) {
                 $unitOfMeasureId = DB::table('unit_of_measures')
                     ->where('description', $request->unit[$key])
                     ->value('id'); 
     
                 if (!$unitOfMeasureId) {
                     return redirect()->back()->withErrors(['unit' => 'Invalid unit of measure: ' . $request->unit[$key]]);
                 }
     
                 PurchaseLine::create([
                     'purchase_id' => $purchaseHeader->id,
                     'item_id' => $id,
                     'purchase_type' => 'item',
                     'vat_percentage' => 0.15,
                     'quantity' => $request->qty[$key],
                     'quantity_received' => 0,
                     'quantity_to_receive' => $request->qty[$key],
                     'unit_of_measure_id' => $unitOfMeasureId,
                     'discount' => 0,
                     'location_id' => $data['location_id'],
                     'unit_cost' => $request->product_cost[$key],
                     'amount_including_vat' => $request->product_cost[$key] * 1.15,
                 ]);
             }
         }
     

         PurchaseRequestHeader::where('id', $request->id) // Assuming you pass this ID from the form
             ->update(['status' => 'Converted']); // Update with your desired status
     
         return redirect()->route('purchase.index')->with('success', 'Purchase created successfully.');
     }
     


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $purchases = PurchaseHeader::select(
            'purchase_headers.*',
            'suppliers.tin_number',
            'suppliers.supplier_name as supplier_name',
            'users.name as user_name',
        )
            ->join('suppliers', 'purchase_headers.supplier_id', '=', 'suppliers.id')
            ->leftjoin('users', 'purchase_headers.user_id', '=', 'users.id')
            ->where('purchase_headers.id', $id)
            ->first();

        $total_amount_with_vat = $purchases->grand_total;
        //total price before vat
        $total_amount_before_vat = ($purchases->grand_total) / 1.15;
        //vat
        $vat = ($purchases->grand_total) - ($purchases->grand_total / 1.15);
        $purchase_line = PurchaseLine::WHERE([
            ['purchase_id', $id],
        ])
            ->leftjoin('items', 'purchase_lines.item_id', '=', 'items.id')
            ->leftjoin('purchase_headers', 'purchase_lines.purchase_id', '=', 'purchase_headers.id')
            ->leftjoin('unit_of_measures', 'purchase_lines.unit_of_measure_id', '=', 'unit_of_measures.id')
            ->leftjoin('store_locations', 'purchase_lines.location_id', '=', 'store_locations.id')
            ->select(
                'purchase_lines.*',
                'items.description as items_description',
                'unit_of_measures.code as unit_of_measures_code',
                'unit_of_measures.description as unit_of_measures_description',
                'unit_of_measures.id as unit_of_measures_id',
                'store_locations.code as store_locations_code',
                'store_locations.description as store_locations_description'
            )->get();

        $location = $purchase_line->pluck('store_locations_description')->first();


        return view('properties.purchase.show', compact(
            'purchases',
            'purchase_line',
            'total_amount_with_vat',
            'total_amount_before_vat',
            'vat',
            'location'
        ));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $purchaseheader = PurchaseHeader::find($id);
        $purchase_lines = PurchaseLine::where('purchase_id', $id)
            ->leftJoin('items', 'items.id', 'purchase_lines.item_id')
            ->leftJoin('unit_of_measures', 'purchase_lines.unit_of_measure_id', 'unit_of_measures.id')
            ->leftjoin('store_locations', 'purchase_lines.location_id', '=', 'store_locations.id')
            ->select(
                'purchase_lines.*',
                'store_locations.description as store_locations_description',
                'unit_of_measures.description as unit_description',
                'unit_of_measures.id as unit_id',
                'items.description',
                'items.id as item_no',
            )
            ->get();
        $store_location = $purchase_lines->pluck('store_locations_description')->first();
        $suppliers = Suppliers::orderBy('id', 'desc')->get();
        $items = Item::get();
        $units = UnitOfMeasure::orderBy('id', 'desc')->get();
        $locations = StoreLocation::orderBy('id', 'desc')->get();

        // $selectedDeliveryDate = $purchaseheader->expected_delivery_date;
        // $diff_in_days = $this->getDiffInDays(Carbon::parse($purchaseheader->order_date), Carbon::parse($selectedDeliveryDate));

        return view('properties.purchase.edit', compact('suppliers', 'store_location', 'purchaseheader', 'purchase_lines', 'items', 'units', 'locations'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

   public function update(Request $request, $id)
{
    $data = $request->all();
    // preg_match('/\d+/', $request->input('date_range'), $matches);
    // $numberOfDays = isset($matches[0]) ? (int)$matches[0] : 0;
    $data['total_quantity'] = $data['total_qty'];
    $item_id = $data['product_id'];
    $qty = $data['qty'];
    $unit = $data['unit'];
    $item_cost = $data['product_cost'];
    $total = $data['subtotal'];
    $ItemStandard = $data['standard'];
    PurchaseHeader::find($id)->update($data);
    $PurchaseHeader = PurchaseHeader::find($id);
    PurchaseLine::whereNotIn('item_id', $item_id)
        ->where('purchase_id', $id)
        ->delete();
    $purchase_id = $id;
    $item_purchase = [];

    foreach ($item_id as $key => $id) {
        $item_purchase[] = [
            'purchase_id'=> $purchase_id,
            'item_id'=> $id,
            'purchase_type'=> $data['purchase_type'],
            'vat_percentage'=> $data['vat_percentage'],
            'quantity'=> $qty[$key],
            // 'quantity_received'=> PurchaseReceiveHeader::where('order_id',$purchase_id)
            // ->leftJoin('purchase_receive_lines', 'purchase_receive_headers.id', 'purchase_receive_lines.purchase_receive_id')->where('item_id', $id)->sum('purchase_receive_lines.quantity'),
             'quantity_to_receive'=> $qty[$key],
            'unit_of_measure_id'=> $unit[$key],
            'discount'=> 0,
            'location_id'=> $data['location_id'],
            'unit_cost' => $item_cost[$key],
            'amount_including_vat' => $total[$key] * 1.15,
        ];
    }

    foreach ($item_purchase as $purchaseline) {
        PurchaseLine::updateOrCreate(
            ['purchase_id' => $purchase_id, 'item_id' => $purchaseline['item_id']],
            $purchaseline
        );
    }
    if($PurchaseHeader->status !='submitted' && $PurchaseHeader->status!='scm_approved'){
        self::UpdateStock($purchase_id);
    }
    return redirect()->route('purchase.index')
        ->with('success', 'Purchase Order updated successfully.');
}

    private function UpdateStock($purchase_id)
    {
        $purchase_header = PurchaseHeader::find($purchase_id);
        $purchase_line = PurchaseLine::where('purchase_id', $purchase_id)->get();
        $item_ids = $purchase_line->pluck('item_id')->toArray();
        StockBalance::whereNotIn('item_id', $item_ids)
            ->where('document_no', $purchase_header->po_number)
            ->delete();
        $data = [];
        foreach ($purchase_line as $purchase) {
            $data[] = [
                'item_id' => $purchase->item_id,
                'document_no' => $purchase_header->po_number,
                'posting_date' => $purchase_header->order_date,
                'quantity' => $purchase->quantity,
                'entry_type' => 'purchase',
                'unit_cost' => $purchase->unit_cost,
                'unit_price' => 0.0,
                'amount_including_vat' => $purchase->amount_including_vat,
                'location_id' => $purchase->location_id,
                'external_document_number' => $purchase_header->external_document_no
            ];
        }
        foreach ($data as $datas) {
            StockBalance::updateOrCreate(
                ['document_no' => $purchase_header->po_number, 'item_id' => $datas['item_id']],
                $datas
            );
        }
    }
    public function approve($id)
    {
        $purchaseRequest = PurchaseHeader::findOrFail($id);
    
        if ($purchaseRequest->status === 'Approved') {
            return redirect()->route('purchase.index')->with('error', 'This request is already approved.');
        }
        $purchaseRequest->status = 'finance_approved';
        $purchaseRequest->save();
    
        return redirect()->route('purchase.index')->with('success', 'Purchase approved successfully.');
    }

    public function purchaseApproval(Request $request)
    {
        $data = $request->all();

        $purchase_id = $data['purchase_id'];
        $next_status = $data['status'];
        $type = 'purchase';
        $status = PurchaseHeader::where('id', $purchase_id)->pluck('status')->first();

        if ($next_status == 'scm_approved') {

            if ($status == 'submitted') {
                self::setPurchaseApproval($next_status, $purchase_id, $type);
                PurchaseHeader::where('id', '=', $purchase_id)
                    ->update(['status' => 'scm_approved']);
                return redirect()->route('purchases.index')
                    ->with('success', 'Purchase approved successfully.');
            } else {
                return redirect()->route('purchases.index')
                    ->with('error', 'Something went wrong.');
            }
        } elseif ($next_status == 'scm_rejected') {
            if ($status == 'submitted' || $status == 'scm_approved') {
                self::setPurchaseApproval($next_status, $purchase_id, $type);
                PurchaseHeader::where('id', '=', $purchase_id)
                    ->update(['status' => 'scm_rejected']);
                return redirect()->route('purchases.index')
                    ->with('success', 'Purchase rejected by SCM successfully.');
            } else {
                return redirect()->route('purchases.index')
                    ->with('error', 'Something went wrong.');
            }
        } elseif ($next_status == 'scd_approved') {
            if ($status == 'scm_approved') {
                $this->addToStock($purchase_id);
                self::setPurchaseApproval($next_status, $purchase_id, $type);
                PurchaseHeader::where('id', '=', $purchase_id)
                    ->update(['status' => 'scd_approved']);
                $this->addToSupplierledgerEntry($purchase_id);

                return redirect()->route('purchases.index')
                    ->with('success', 'Purchase approved successfully.');
            } else {
                return redirect()->route('purchases.index')
                    ->with('error', 'Something went wrong.');
            }
        } elseif ($next_status == 'scd_rejected') {
            if ($status == 'scm_approved' || $status == 'scd_approved') {
                self::setPurchaseApproval($next_status, $purchase_id, $type);
                PurchaseHeader::where('id', '=', $purchase_id)
                    ->update(['status' => 'scd_rejected']);
                $this->removeToSupplierledgerEntry($purchase_id);
                $this->removeFromStock($purchase_id);
                return redirect()->route('purchases.index')
                    ->with('success', 'Purchase rejected by tbum successfully.');
            } else {
                return redirect()->route('purchases.index')
                    ->with('error', 'Something went wrong.');
            }
        } elseif ($next_status == 'finace_approved') {
            if ($status == 'scd_approved') {

                self::setPurchaseApproval($next_status, $purchase_id, $type);
                PurchaseHeader::where('id', '=', $purchase_id)
                    ->update(['status' => 'finace_approved']);
                return redirect()->route('purchases.index')
                    ->with('success', 'Purchase approved successfully.');
            } else {
                return redirect()->route('purchases.index')
                    ->with('error', 'Something went wrong.');
            }
        } elseif ($next_status == 'finace_rejected') {
            if ($status == 'scd_approved' || $status == 'finace_approved') {
                self::setPurchaseApproval($next_status, $purchase_id, $type);
                PurchaseHeader::where('id', '=', $purchase_id)
                    ->update(['status' => 'finace_rejected']);
                $this->removeFromStock($purchase_id);
                $this->removeToSupplierledgerEntry($purchase_id);

                return redirect()->route('purchases.index')
                    ->with('success', 'Purchase rejected by finance successfully.');
            } else {
                return redirect()->route('purchases.index')
                    ->with('error', 'Something went wrong.');
            }
        } else {
            return redirect()->route('purchases.index')
                ->with('error', 'Something went wrong.');
        }
    }

    private function addToSupplierledgerEntry($purchase_id)
    {
        $purchaseheader = PurchaseHeader::where('id', $purchase_id)->first();
        $supplier_ledger_entry['posting_date'] = $purchaseheader->order_date;
        $supplier_ledger_entry['supplier_id'] = $purchaseheader->supplier_id;
        $supplier_ledger_entry['document_no'] = $purchaseheader->id;
        $supplier_ledger_entry['document_type'] = 'invoice';
        $supplier_ledger_entry['amount'] = $purchaseheader->total_cost;
        $supplier_ledger_entry['remaining_amount'] = $purchaseheader->total_cost;
        $user = Auth::user();
        $supplier_ledger_entry['user_id'] = $user->id;
        SupplierLedgerEntry::create($supplier_ledger_entry);
        $supplier_balance = Supplier::where('id', $supplier_ledger_entry['supplier_id'])->first();

        $data['balance'] = ($supplier_ledger_entry['amount']) + ($supplier_balance->balance);

        $supplier_balance->update($data);
        return $supplier_balance;
    }

    private function removeToSupplierledgerEntry($purchase_id)
    {
        $purchaseheader = PurchaseHeader::where('id', $purchase_id)->first();
        $supplier_ledger_entry['supplier_id'] = $purchaseheader->supplier_id;
        $supplier_ledger_entry['amount'] = '-' . $purchaseheader->total_cost;
        $supplier_balance = Supplier::where('id', $supplier_ledger_entry['supplier_id'])->first();
        $data['balance'] = ($supplier_balance->balance) - ($supplier_ledger_entry['amount']);
        $supplier_balance->update($data);
        SupplierLedgerEntry::where('document_no', $purchase_id)->delete();
    }
    private function removeFromStock($purchase_id)
    {
        $po_number = PurchaseHeader::where('id', $purchase_id)->select('po_number')->first();
        StockBalance::where('document_no', $po_number->po_number)->delete();
    }

    private function addToStock($purchase_id)
    {
        $purchase_header = PurchaseHeader::where('id', $purchase_id)->select('external_document_no', 'po_number', 'order_date')->first();
        $purchase_data = PurchaseLine::where('purchase_id', $purchase_id)->get();
        foreach ($purchase_data as $purchase) {
            $this->updateWac($purchase->item_id, $purchase->quantity, $purchase->unit_cost);
            $data['item_id'] = $purchase->item_id;
            $data['document_no'] = $purchase_header->po_number;
            $data['posting_date'] = $purchase_header->order_date;
            $data['quantity'] = $purchase->quantity;
            $data['entry_type'] = 'purchase';
            $data['unit_cost'] = $purchase->unit_cost;
            $data['unit_price'] = 0.0;
            $data['amount_including_vat'] = $purchase->amount_including_vat;
            $data['location_id'] = $purchase->location_id;
            $data['external_document_number'] = $purchase_header->external_document_no;
            StockBalance::create($data);
        }
    }

    private function updateWac($item_id, $qty, $cost)
    {

        // $stock = StockBalance::where('item_id', $item_id)->sum('quantity');

        $factory_outstanding = DB::table('purchase_lines')
            ->leftjoin('purchase_headers', 'purchase_lines.purchase_id', '=', 'purchase_headers.id')
            ->where('purchase_lines.quantity_to_receive', '<>', 0)
            ->where('purchase_headers.status', '=', 'finace_approved')
            ->where('purchase_lines.item_id', '=', $item_id)
            ->pluck('quantity_to_receive')
            ->first();

        $factory_outstanding = $factory_outstanding == null ? 0 : $factory_outstanding;

        $bincard = ItemLedgerEntry::where('item_id', $item_id)->sum('quantity');

        $customer_outstanding = DB::table('sales_line')
            ->leftjoin('sales_header', 'sales_line.sales_header_id', '=', 'sales_header.id')
            ->where('sales_line.quantity_to_ship', '!=', 0)
            ->where('sales_header.status', 'payment_finished')
            ->where('sales_line.item_id', '=', $item_id)
            ->pluck('quantity_to_ship')
            ->first();

        $customer_outstanding = $customer_outstanding == null ? 0 : $customer_outstanding;
        $total_qty = ($bincard - $customer_outstanding) + $factory_outstanding;

        $wac = Item::where('id', $item_id)->pluck('wac')->first();
        $stock_qty = Item::where('id', $item_id)->pluck('stock')->first();

        $f_wac = round(((($cost * $qty) + ($wac * $total_qty)) / ($total_qty + $qty)), 3);

        // update stock
        Item::where('id', $item_id)->update(['stock' => $stock_qty + $qty]);
        Item::where('id', $item_id)->update(['wac' => $f_wac]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $purchases = PurchaseHeader::find($id)->count();
        $purchase_po = PurchaseHeader::where('id', $id)->pluck('po_number')->first();
        if ($purchases < 0) {
            return redirect()->route('purchases.index')
                ->with('error', 'Purchase can\'t be deleted');
        } else {
            // StockBalance::where('document_no', $purchase_po)
            //     ->where('entry_type', 'purchase')->delete();

            // ItemLedgerEntry::where('document_no', $id)
            //     ->where('entry_type', 'purchase_receive')->delete();

            // $purchase_receive_id = PurchaseReceiveHeader::where('order_id', $id)->select('id')->get();
            // foreach ($purchase_receive_id as $value) {
            //     PurchaseReceiveLine::where('purchase_receive_id', $value->id)->delete();
            // }

            // PurchaseReceiveHeader::where('order_id', $id)->delete();

            PurchaseLine::where('purchase_id', $id)->delete();
            PurchaseHeader::where('id', $id)->delete();



            return redirect()->route('purchase.index')
                ->with('success', 'Purchase deleted successfully.');

        }
    }

    public function purchaseReturn(Request $request)
    {
        $data = $request->all();

        $purchase_id = $data['purchase_id'];
        $remark = $data['remark'];
        $purchase_count = PurchaseLine::where('quantity_received', '>', 0)
            ->where('purchase_id', $purchase_id)->count();

        if ($purchase_count > 0) {
            return redirect()->route('purchases.index')
                ->with('error', 'Some items are already shipped.');
        }

        $purchases = PurchaseLine::where('purchase_id', $purchase_id)->get();

        foreach ($purchases as $purchase) {
            $item_purchase['purchase_return_id'] = $purchase->purchase_id;
            $item_purchase['item_id'] = $purchase->item_id;
            $item_purchase['purchase_type'] = $purchase->purchase_type;
            $item_purchase['prepayment'] = $purchase->prepayment;
            $item_purchase['vat_percentage'] = $purchase->vat_percentage;
            $item_purchase['quantity'] = $purchase->quantity;
            $item_purchase['quantity_received'] = $purchase->quantity_received;
            $item_purchase['quantity_to_receive'] = $purchase->quantity_to_receive;
            $item_purchase['unit_of_measure_id'] = $purchase->unit_of_measure_id;
            $item_purchase['discount'] = 0;
            $item_purchase['location_id'] = $purchase->location_id;
            $item_purchase['unit_cost'] = $purchase->unit_cost;
            $item_purchase['amount_including_vat'] = $purchase->amount_including_vat;
            PurchaseReturnLine::create($item_purchase);

        }

        $purchase_header = PurchaseHeader::where('id', $purchase_id)->get()->first();

        $purchase_return['purchase_header_id'] = $purchase_header->id;
        $purchase_return['po_number'] = $purchase_header->po_number;
        $purchase_return['order_date'] = $purchase_header->order_date;
        $purchase_return['supplier_id'] = $purchase_header->supplier_id;
        $purchase_return['total_quantity'] = $purchase_header->total_quantity;
        $purchase_return['reference_no'] = $purchase_header->reference_no;
        $purchase_return['total_cost'] = $purchase_header->total_cost;
        $purchase_return['shipping_cost'] = $purchase_header->shipping_cost;
        $purchase_return['is_withhold'] = $purchase_header->is_withhold;
        $purchase_return['payment_type'] = $purchase_header->payment_type;
        $purchase_return['expected_payment_date'] = $purchase_header->expected_payment_date;
        $purchase_return['remark'] = $remark;
        $purchase_return['user_id'] = $purchase_header->user_id;
        $purchase_return['status'] = $purchase_header->status;
        $purchase_return['external_document_no'] = $purchase_header->external_document_no;

        $this->removeFromStock($purchase_id);
        $this->minusFromSupplierledgerEntry($purchase_id);
        PurchaseReturnHeader::create($purchase_return);
        PurchaseHeader::where('id', $purchase_id)->update(['status' => 'purchase_return']);
        return redirect()->route('purchases.index')
            ->with('success', 'Return purchase done.');
    }

    private function minusFromSupplierledgerEntry($purchase_id)
    {
        $purchaseheader = PurchaseHeader::where('id', $purchase_id)->first();
        $supplier_ledger_entry['posting_date'] = $purchaseheader->order_date;
        $supplier_ledger_entry['supplier_id'] = $purchaseheader->supplier_id;
        $supplier_ledger_entry['document_no'] = $purchaseheader->id;
        $supplier_ledger_entry['document_type'] = 'invoice';
        $supplier_ledger_entry['amount'] = $purchaseheader->total_cost * -1;
        $supplier_ledger_entry['remaining_amount'] = $purchaseheader->total_cost * -1;
        $user = Auth::user();
        $supplier_ledger_entry['user_id'] = $user->id;

        SupplierLedgerEntry::create($supplier_ledger_entry);
        $supplier_balance = Supplier::where('id', $supplier_ledger_entry['supplier_id'])->first();
        $data['balance'] = ($supplier_balance->balance - $supplier_ledger_entry['amount']);
        $supplier_balance->update($data);
    }

    public function purchaseReturnView($id)
    {
        $purchase_count = PurchaseLine::where('quantity_received', '>', 0)
            ->where('purchase_id', $id)->count();

        if ($purchase_count > 0) {
            return redirect()->route('purchases.index')
                ->with('error', 'Some items are already shipped.');
        }
        $purchase = PurchaseHeader::where('id', $id)->get()->first();
        return view('pages.procurement.purchase.return', compact('purchase'));
    }

    public function setPurchaseApproval($next_status, $purchase_id, $type)
    {

        $approvalstatus = ['user_id' => Auth::id(), 'doc_id' => $purchase_id,];
        Approval::updateOrCreate($approvalstatus, ['no' => 0, 'status' => $next_status, 'type' => $type]);
    }

    public function generatePurchasePDF($id)
    {
        $purchases = PurchaseHeader::where('purchase_headers.id', $id)
            ->leftjoin('suppliers', 'purchase_headers.supplier_id', '=', 'suppliers.id')
            ->leftjoin('users', 'purchase_headers.user_id', '=', 'users.id')
            ->select('purchase_headers.*', 'suppliers.tin_number', 'suppliers.supplier_name', 'users.name')
            ->first();


        //total price with vat detail
        $total_amount = PurchaseHeader::select('grand_total')->where('id', $id)->first();
        $total_amount_with_vat = $total_amount->grand_total;
        //total price before vat
        $total_amount_before_vat = ($total_amount_with_vat) / 1.15;        //vat
        $vat = $total_amount_with_vat - $total_amount_before_vat;


        $purchaseline = PurchaseLine::WHERE([
            ['purchase_id', $id],
        ])
            ->leftjoin('items', 'purchase_lines.item_id', '=', 'items.id')
            ->select(
                'purchase_lines.*',
                'items.item_no as items_item_no',
                'items.description as items_description',
            )->get();
        // fetch the users that approve the sales oredr
        $approval = Approval::where([
            ['doc_id', '=', $id],
            ['approval.type', '=', 'purchase']
        ])
            ->leftJoin('users', 'approval.user_id', '=', 'users.id')
            ->select(
                'users.name as user_name',
                'approval.status as approval_status'
            )->get();
        $approval_finance = '0';
        $approval_tbum = '0';

        foreach ($approval as $approvals)
            if ($approvals->approval_status == 'finace_approved') {
                $approval_finance = $approvals->user_name;
            } elseif ($approvals->approval_status == 'tbum_approved') {
                $approval_tbum = $approvals->user_name;
            }

        $pdf = PDF::loadView('pages.procurement.purchase.purchase_print', compact('purchaseline', 'purchases', 'total_amount_with_vat', 'total_amount_before_vat', 'vat', 'approval_finance', 'approval_tbum'));

        return $pdf->download('purchaseOrder.pdf');

    }
    public function purchaseedit(Request $request, $id)
    {
        $data = $request->all();
        PurchaseHeader::where('id', '=', $id)->update(['external_document_no' => $data['external_document_no']]);
        return redirect()->back()->with('success', 'lp number edited successfully');

    }
    public function getAutocompleteResults(Request $request)
    {
        $search_value = $request->search_value;
        $supplier = DB::table('purchase_headers')
            ->where(function ($query) use ($search_value) {
                if ($search_value) {
                    foreach (PurchaseHeader::$searchable as $searchField) {
                        $query->orWhere($searchField, 'LIKE', '%' . $search_value . '%');
                    }
                }
            })
            ->select(PurchaseHeader::$searchable)
            ->orderBy('purchase_headers.suppliers_name')
            ->get()
            ->map(function ($item) {
                return implode(', ', array_values((array) $item));
            })
            ->toArray();
        return response()->json($supplier);
    }
}
