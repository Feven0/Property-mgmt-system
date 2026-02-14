<?php

namespace App\Http\Controllers\Properties;

use App\Http\Controllers\Controller;
use App\Models\Properties\Category;
use App\Models\Properties\Item;
use App\Models\Properties\ProductGroup;
use App\Models\Properties\UnitOfMeasure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
  

    public function index(Request $request)
    {
        $item = Item::orderBy('id', 'desc')
        ->paginate(10); 
     
        $unitofmeasure = UnitOfMeasure::all();
         $product_groups = ProductGroup::all();
        $item_category = Category::all();
        // $last_item_no = Item::max('item_no') + 1;
        $items = DB::table('items')
            ->leftjoin('item_categories', 'items.item_category_code', '=', 'item_categories.id')
            ->leftjoin('unit_of_measures', 'items.uom_id', '=', 'unit_of_measures.id')
            ->leftjoin('product_groups', 'items.product_group_code', '=', 'product_groups.id')
            ->select(
                'items.*',
                'item_categories.code as item_categories_code',
                'item_categories.id as item_category_id',
                'unit_of_measures.code as unit_of_measures_code',
                'unit_of_measures.code as unit_of_measures_code',
                'unit_of_measures.id as unit_of_measures_id',
                'product_groups.code as product_groups_code',
                'product_groups.id as product_groups_id',
            )
            ->where([['items.id', '!=', null], [function ($query) use ($request) {
                if (($search = $request->search)) {
                    foreach (Item::$searchable as $search_field) {
                        $query->orWhere($search_field, 'LIKE', '%' . $search . '%')->get();
                    }
                }
            }]])->latest()
            ->paginate(10);
        return view('properties.item.index', compact('item', 'unitofmeasure', 'product_groups', 'item_category', 'items'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $unitofmeasure = UnitOfMeasure::all();
        $product_groups = ProductGroup::all();
        $item_category = Category::all();
        $last_item_no = Item::max('id') + 1;
        return view('properties.item.create',compact('unitofmeasure','product_groups','item_category','last_item_no'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'uom_id' => 'required|numeric',
            'item_category_code' => 'required|numeric',
            'product_group_code' => 'required|numeric',
            'description' => 'required',
        ]);
        $input = $request->all();
        $category = item::create($input);

        return redirect()->route('item.index')
            ->with('success', 'Item created successfully.');
    }
    // public function ledgerReport(Request $request)
    // {   
    //     $search=$request->input('search') ?? "";
    //     $accounting_month = AccountingPeriodMonth::where('is_current_month', 1)->first();
    //     $fromDate = $request->input('from_date') ?? $accounting_month->month_start_date;
    //     $toDate = $request->input('to_date') ?? $accounting_month->month_end_date;

    //     $item_ledger = DB::table('item_ledger_entry')->leftJoin('items', 'items.id', '=', 'item_ledger_entry.item_id')
    //     ->where('item_id', '!=', null)
    //     ->select('items.*','item_ledger_entry.*','item_ledger_entry.document_type as document_type')
    //     ->where('items.description','LIKE',"%{$search}%")
    //     ->orWhere('item_ledger_entry.document_type','LIKE',"%{$search}%")
    //     ->paginate(10);
    //     return view('pages.procurement.item.ledger', compact('item_ledger'));
    // }

    // public function ledgerReportExport(Request $request)
    // {


    //     $mytime = Carbon::now()->toDateTimeString();
    //     return Excel::download(new ItemLedgerExport(), $mytime . '_item_ledger_report.csv');
    // }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $item=Item::where('items.id',$id)
        ->leftjoin('item_categories', 'items.item_category_code', '=', 'item_categories.id')
        ->leftjoin('product_groups', 'items.product_group_code', '=', 'product_groups.id')
        ->select(
            'items.*',
            'item_categories.code as item_categories_code',
            'item_categories.id as item_category_id',
            'product_groups.code as product_groups_code',
            'product_groups.id as product_groups_id',
        )->first();
        $unitofmeasure = UnitOfMeasure::all();
        $product_groups = ProductGroup::all();
        $item_category = Category::all(); 
        return view('properties.item.edit',compact('item', 'product_groups', 'item_category','unitofmeasure'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function update(Request $request, $id)
    // {
    //     //
    // }

    public function update(Request $request, $id)
    {
       
        if($request->is_active == 'on'){
            $request['is_active'] = true; 
        }else{
            $request['is_active'] = false; 

        }
        $itemstandard = item::findOrFail($id);
        $validated = $request->validate([
            'uom_id' => 'required|numeric',
            'item_category_code' => 'required|numeric',
            'product_group_code' => 'required|numeric',
            'description' => 'required',

        ]);
        $request = request()->all();
        $itemstandard->update(
            array_merge(
                $request
            )
        );

        return redirect()->route('item.index')
            ->with('success', 'Item updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Item::find($id)->delete();
        return redirect()->route('item.index')
                 ->with('success', 'Item deleted successfully');
        // $purchases = PurchaseLine::where('item_id', $id)->count();
        // $sales = ItemLedgerEntry::where('item_id', $id)->count();

        // if ($purchases > 0 || $sales > 0) {
        //     return redirect()->route('item.index')
        //         ->with('error', 'Item can\'t be deleted, used in sales and purchase');
        // } else {
        //     Item::find($id)->delete();
        //     return redirect()->route('item.index')
        //         ->with('success', 'Item deleted successfully');
        // }
    }
 //Item import
//    public function import()
//     {
//      Excel::import(new ItemImport, request()->file('file'));
//      return back()->with('success', 'Import successfully!');
//     }
//     public function getAutocompleteResults(Request $request){
//         $search_value = $request->search_value;    
//         $supplier =   DB::table('items')
//         ->where(function ($query) use ($search_value) {
//             if ($search_value) {
//                 foreach (Item::$searchable as $searchField) {
//                     $query->orWhere($searchField, 'LIKE', '%' . $search_value . '%');
//                 }
//             }
//         })
//         ->select(Item::$searchable)
//         ->get()
//         ->map(function ($item) {
//             return implode(', ', array_values((array) $item));
//         })
//         ->toArray();
//         return response()->json($supplier);
//     }
}
