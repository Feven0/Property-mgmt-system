<?php

namespace App\Http\Controllers\Properties;

use App\Http\Controllers\Controller;
use App\Models\Properties\PurchaseRequest;
use App\Models\Properties\Item;
use App\Models\HR\Employee;
use App\Models\Properties\PurchaseRequestHeader;
use App\Models\Properties\PurchaseRequestLine;
use App\Models\Properties\StoreLocation;
use App\Models\Properties\PurchaseHeader;
use App\Models\Properties\PurchaseLine;
use App\Models\Properties\Suppliers;
use App\Models\Properties\UnitOfMeasure;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 

class PurchaseRequestController extends Controller
{
    private const DEFAULT_STATUS = 'Pending';

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $purchaseRequests = PurchaseRequestHeader::select(
                'purchase_request_headers.id',
                'purchase_request_headers.request_date',
                'purchase_request_headers.status',
                DB::raw('GROUP_CONCAT(items.description SEPARATOR ", ") as item_description'),
                DB::raw('SUM(purchase_request_lines.quantity) as total_quantity'),
                'users_requester.name as requester_name',
                'users_approver.name as approver_name'
            )
            ->leftJoin('purchase_request_lines', 'purchase_request_lines.purchase_id', '=', 'purchase_request_headers.id')
            ->leftJoin('items', 'items.id', '=', 'purchase_request_lines.item_id')
            ->leftJoin('users as users_requester', 'users_requester.id', '=', 'purchase_request_headers.requester_id')
            ->leftJoin('users as users_approver', 'users_approver.id', '=', 'purchase_request_headers.approver_id')
            ->groupBy('purchase_request_headers.id', 'purchase_request_headers.request_date', 'purchase_request_headers.status', 'users_requester.name', 'users_approver.name')
            ->get();
    
        return view('purchase-requests.index', compact('purchaseRequests'));
    }
    
    

    /**
     * Show the form for creating a new resource.
     */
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
    
        return view('purchase-requests.create', compact(
            'suppliers', 'items', 'units', 'locations', 'expectedDeliveryDateOptions'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {

        $request->validate([
            'remark' => 'nullable|string',
            'order_date' => 'nullable|date',
            'request_date' => 'required|date',
            'product_id' => 'required|array',
            'qty' => 'required|array',
            'qty.*' => 'required|numeric|min:1',
            'product_id.*' => 'required|exists:items,id',
        ]);
    

        DB::beginTransaction();
        try {

            $data = [
                'remark' => $request->remark,
                'order_date' => $request->order_date,
                'request_date' => $request->request_date,
                'status' => 'Pending', 
                'requester_id' => Auth::id(),
            ];
    

            $purchaseRequestHeader = PurchaseRequestHeader::create($data);
    

            foreach ($request['product_id'] as $key => $id) {
                PurchaseRequestLine::create([
                    'purchase_id' => $purchaseRequestHeader->id,
                    'item_id' => $id,
                    'quantity' => $request->qty[$key],
                ]);
            }
    

            $purchaseRequestHeader->status = 'Pending';
            $purchaseRequestHeader->save();
    

            DB::commit();
    
            return redirect()->route('purchase_requests.index')->with('success', 'Purchase Request Created Successfully.');
        } catch (\Exception $e) {

            DB::rollBack();
            return redirect()->back()->withErrors('Error creating purchase request: ' . $e->getMessage());
        }
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {

        $purchaseRequest = PurchaseRequestHeader::findOrFail($id);
        $purchaseRequestLines = DB::table('purchase_request_lines')
            ->select(
                'purchase_request_lines.*',
                'items.description as item_description',
                'items.uom_id',
                'unit_of_measures.code'
            )
            ->leftJoin('items', 'items.id', '=', 'purchase_request_lines.item_id')
            ->leftjoin('unit_of_measures','unit_of_measures.id','items.uom_id')
            ->where('purchase_request_lines.purchase_id', $id)
            ->get();
    
        $suppliers = Suppliers::orderBy('id', 'desc')->get();
        $items = Item::orderBy('id', 'desc')->get();
        $units = UnitOfMeasure::orderBy('id', 'desc')->get();
        $locations = StoreLocation::orderBy('id', 'desc')->get();
    
        $expectedDeliveryDateOptions = [
            Carbon::now()->addDays(15)->format('Y-m-d') => '15 days',
            Carbon::now()->addDays(30)->format('Y-m-d') => '30 days',
            Carbon::now()->addDays(45)->format('Y-m-d') => '45 days',
            Carbon::now()->addDays(60)->format('Y-m-d') => '60 days',
        ];
    
        return view('purchase-requests.edit', compact(
            'purchaseRequest',
            'purchaseRequestLines',
            'suppliers',
            'items',
            'units',
            'locations',
            'expectedDeliveryDateOptions'
        ));
    }
    
    

public function update(Request $request, $id)
{

    $request->validate([
        'request_date' => 'required|date',
        'remark' => 'nullable|string',
        'qty' => 'required|array',
        'qty.*' => 'required|numeric|min:1',
        'product_id' => 'required|array',
        'product_id.*' => 'required|exists:items,id',
    ]);


    $purchaseRequest = PurchaseRequestHeader::findOrFail($id);
    $purchaseRequest->update([
        'request_date' => $request->request_date,
        'remark' => $request->remark,
        'status' => 'Pending', 

    ]);


    DB::table('purchase_request_lines')->where('purchase_id', $id)->delete();


    $lines = [];
    foreach ($request->product_id as $index => $productId) {
        $lines[] = [
            'purchase_id' => $id,
            'item_id' => $productId,
            'quantity' => $request->qty[$index],
        ];
    }
    DB::table('purchase_request_lines')->insert($lines);


   
    return redirect()->route('purchase_requests.index')->with('success', 'Purchase Request updated successfully.');
}


    /**
     * Remove the specified resource from storage.
     */

    
    
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $purchases = PurchaseRequestHeader::select(
            'purchase_request_headers.*',
        )->where('purchase_request_headers.id', $id)
            ->first();

      
        $purchase_line = PurchaseRequestLine::WHERE([
            ['purchase_id', $id],
        ])
            ->leftjoin('items', 'purchase_request_lines.item_id', '=', 'items.id')
            ->leftjoin('unit_of_measures', 'items.uom_id', '=', 'unit_of_measures.id')
            ->select(
                'purchase_request_lines.*',
                'items.description as items_description',
                'unit_of_measures.code as unit_of_measures_code',
                'unit_of_measures.description as unit_of_measures_description',
                'unit_of_measures.id as unit_of_measures_id'
            )->get();

        $location = $purchase_line->pluck('store_locations_description')->first();
        return view('purchase-requests.show', compact(
            'purchases',
            'purchase_line'
        )); // Pass item to the view
    }


    /**
     * Show the form for making an order based on the purchase request.
     */
  

    public function approve($id)
    {
        $purchaseRequest = PurchaseRequestHeader::findOrFail($id);
    
        if ($purchaseRequest->status === 'Approved') {
            return redirect()->route('purchase-requests.index')->with('error', 'This request is already approved.');
        }
    
        $purchaseRequest->approver_id = auth()->user()->id; 
        $purchaseRequest->status = 'finance_approved';
        $purchaseRequest->save();
    
        return redirect()->route('purchase-requests.index')->with('success', 'Purchase request approved successfully.');
    }


    public function ownerApprove($id)
    {
        $request = PurchaseRequestHeader::findOrFail($id);
        $request->status = 'owner_approved';
        $request->save();

        return redirect()->back()->with('success', 'Purchase request approved successfully.');
    }
    
    public function reject($id)
    {
        $purchaseRequest = PurchaseRequestHeader::findOrFail($id);
    
        if ($purchaseRequest->status !== 'Rejected') {
            $purchaseRequest->update(['status' => 'Rejected']);
        }
    
        return redirect()->route('purchase_requests.index')->with('success', 'Purchase request rejected successfully.');
    }
    



    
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

/**
 * Remove the specified resource from storage.
 */
public function makeOrder($id)
{

    $purchaseRequest = PurchaseRequestHeader::findOrFail($id);
    

    $purchaseRequestLines = DB::table('purchase_request_lines as prl')
    ->leftJoin('items as i', 'prl.item_id', '=', 'i.id')
    ->leftJoin('unit_of_measures as uom', 'i.uom_id', '=', 'uom.id') // Join with unit_of_measures
    ->select('prl.*', 'i.description as item_description', 'i.uom_id as uom_id', 'uom.description as uom_description') // Select UOM ID and description
    ->where('prl.purchase_id', $id)
    ->get();


    $suppliers = Suppliers::orderBy('id', 'desc')->get();
    $units = UnitOfMeasure::orderBy('id', 'desc')->get();
    $locations = StoreLocation::orderBy('id', 'desc')->get();


    $items = DB::table('items')->select('id', 'description')->get();


    $expectedDeliveryDateOptions = [
        Carbon::now()->addDays(15)->format('Y-m-d') => '15 days',
        Carbon::now()->addDays(30)->format('Y-m-d') => '30 days',
        Carbon::now()->addDays(45)->format('Y-m-d') => '45 days',
        Carbon::now()->addDays(60)->format('Y-m-d') => '60 days',
    ];



    return view('purchase-requests.makeOrder', compact(
        'purchaseRequest',
        'purchaseRequestLines', 
        'suppliers',
        'units',
        'locations',
        'expectedDeliveryDateOptions',
        'items' 
    ));
}

                public function destroy($id): \Illuminate\Http\RedirectResponse
                {
                
                    
                        $purchaseRequestHeader = PurchaseRequestHeader::findOrFail($id);
                        
                        PurchaseRequestLine::where('purchase_id', $id)->delete();
                        
                        $purchaseRequestHeader->delete();
                        
                        DB::commit();
                        
                        return redirect()->route('purchase_requests.index')->with('success', 'Purchase Request Deleted Successfully.');
                

                        
                    }
}


