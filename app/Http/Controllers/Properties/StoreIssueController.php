<?php

namespace App\Http\Controllers\Properties;

use App\Http\Controllers\Controller;
use App\Models\HR\Employee;
use App\Models\Properties\Item;
use App\Models\Properties\ItemLedgerEntry;
use App\Models\Properties\PurchaseReceiveLine;
use App\Models\Properties\StoreIssueHeader;
use App\Models\Properties\StoreIssueLine;
use App\Models\Properties\StoreLocation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StoreIssueController extends Controller
{
    //
    public function index(){
        $data=StoreIssueHeader::leftjoin('users','users.id','store_issue_headers.requester_id')
        ->select('users.name','store_issue_headers.*')
        ->get();
        return view('properties.siv.index',compact('data'));
    }
    public function create(){
        $employees=Employee::all();
        $locations = StoreLocation::orderBy('id', 'desc')->get();
        return view('properties.siv.create',compact('employees','locations'));
    }
    public function createForMaintainers($id){
      
        $employees=Employee::all();
        $locations = StoreLocation::orderBy('id', 'desc')->get();
        return view('properties.siv.create',compact('employees','id','locations'));
    }
    public function edit($id){
        $storeIssue=StoreIssueLine::where('store_issue_id',$id)
        ->leftjoin('items','items.id','store_issue_lines.item_id')
        ->get();
        $employees=Employee::all();
        $data=StoreIssueHeader::find($id);
        $locations = StoreLocation::orderBy('id', 'desc')->get();
        return view('properties.siv.edit',compact('storeIssue','employees','locations','id','data'));
    }
    public function show($id){
        
        $storeIssueHeader=StoreIssueHeader::where('store_issue_headers.id',$id)
        ->leftjoin('employees','employees.id','store_issue_headers.requester_id')
        ->select('employees.f_name','employees.l_name','store_issue_headers.*')
        ->first();
        $storeIssueLine = StoreIssueLine::where('store_issue_id', $id)
        ->leftJoin('items', 'items.id', '=', 'store_issue_lines.item_id')
        ->leftJoin('purchase_lines', 'purchase_lines.item_id', '=', 'items.id')
        ->select(
            DB::raw('SUM(quantity_received) as remaining'),
            'items.description',
            'store_issue_lines.quantity'
        )
        ->groupBy('items.description','items.id', 'store_issue_lines.quantity') 
        ->get();
        $approver=StoreIssueHeader::where('store_issue_headers.id',$id)
        ->leftjoin('users','users.id','store_issue_headers.approver_id')->first();
        return view('properties.siv.show',compact('storeIssueHeader','storeIssueLine','approver'));
    }
    public function store(Request $request)
    { 
        $request->validate([
            'siv_number' => 'required|string',
            'issue_date' => 'required|date',
        ]);
        $data = $request->all();
    $data = [
        'siv_number' => (string) $request->siv_number,
        'issue_date' =>  $request->issue_date, 
        'requester_id' => Auth::id(),
        'maintainance_id'=>$request->maintainance_id,
        'location'=>$request->location
    ];
 $siv=StoreIssueHeader::create($data);
 
          foreach($request->item_id as $key=>$value){
            StoreIssueLine::create([
                'store_issue_id'=>$siv->id,
                'item_id'=>$value,
                'quantity'=>$request->requested_quantity[$key],
                'location'=>$request->location,
            ]);         
          } 
    
        return redirect()->route('store-issue.index')->with('success', 'Store issue created successfully.');
    }

    public function update(Request $request,$id)
    {
        $request->validate([
            'siv_number' => 'required|string',
            'issue_date' => 'required|date'
        ]);

    $data = [
        'siv_number' => (string) $request->siv_number,
        'issue_date' =>  $request->issue_date, 
        'requester_id' => Auth::id(),
    ];
    StoreIssueHeader::find($id)->update($data);

    foreach ($request->item_id as $key => $value) {
        $item_siv[] = [
            'store_issue_id'=> $id,
            'item_id'=> $value,
            'quantity'=> $request->requested_quantity[$key],
        ];
    }

    foreach ($item_siv as $siv) {
        StoreIssueLine::updateOrCreate(
            ['store_issue_id' => $id, 'item_id' => $siv['item_id']],
            $siv
        );
    }
    
        return redirect()->route('store-issue.index')->with('success', 'Store issue updated successfully.');
    }

    public function destroy($id){
        StoreIssueHeader::find($id)->delete();
        StoreIssueLine::where('store_issue_id',$id)->delete();
        return redirect()->route('store-issue.index')->with('success', 'Store issue deleted successfully.');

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
        $item_data = Item::where('description', 'LIKE', '%' . $data[0] . '%')
        ->leftjoin('purchase_receive_lines','purchase_receive_lines.item_id','items.id')
        ->select('items.id','items.description')
        ->first();
        // Check if the item exists
        if (!$item_data) {
            return response()->json(['error' => 'Item not found'], 404);
        }
    
        // Prepare the item data for response
        $item[] = $item_data->id; // Item Number
        $item[] = $item_data->description; // Description
        $item[] = ItemLedgerEntry::where('item_id',$item_data->id)->sum('quantity'); 

        // Return the item data as a JSON response
        return response()->json($item);
    }

    public function approve($id){ 
    $storeIssue=StoreIssueHeader::where('id',$id)->first();
    StoreIssueHeader::where('id',$id)->update(['approver_id'=>auth()->id()]);

    $items=StoreIssueLine::where('store_issue_id',$storeIssue->id)->get();
//dd($items->location);
    foreach($items as $item){
       ItemLedgerEntry::create([
        'item_id'=>$item->item_id,
        'quantity'=>$item->quantity*-1,
        'document_no'=>$id,
        'entry_type'=>'store_issue',
        'document_type'=>'store_issue',
        'posting_date'=>Carbon::now(),
        'external_document_number'=>$storeIssue->id,
        'unit_cost'=>0,
        'unit_price'=>0,
        'amount_including_vat'=>0,
        'location'=>$item->location,
        'user_id'=>auth()->id()
       ]);
    }
    return redirect()->route('store-issue.index')->with('success','Store Issue Approved Successfully');

    }
    
}
