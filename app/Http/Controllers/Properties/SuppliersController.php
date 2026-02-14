<?php

namespace App\Http\Controllers\Properties;

use App\Http\Controllers\Controller;
use App\Models\Properties\Suppliers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuppliersController extends Controller
{
    // function __construct()
    // {
    //     $this->middleware('permission:supplier-list|supplier-create|supplier-edit|supplier-delete', ['only' => ['index', 'store']]);
    //     $this->middleware('permission:supplier-create', ['only' => ['create', 'store']]);
    //     $this->middleware('permission:supplier-edit', ['only' => ['edit', 'update']]);
    //     $this->middleware('permission:supplier-delete', ['only' => ['destroy']]);
    // }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = Suppliers::where([['supplier_name', '!=', Null], [function ($query) use ($request) {
            if (($search = $request->search)) {
                foreach (Suppliers::$searchable as $search_field) {
                    $query->orWhere($search_field, 'LIKE', '%' . $search . '%')->get();
                }
            }
        }]])->orderBy('id', 'desc')->paginate(10);

        return view('properties.suppliers.index', compact('data'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('properties.suppliers.create');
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
            'tin_number' => 'required|numeric',
            'supplier_name' => 'required',
            'address' => 'required',
            'email' => 'required|email',

        ]);
        $input = $request->all();
        $supplier = Suppliers::create($input);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $supplier = Suppliers::find($id);




        return view('properties.suppliers.show', compact('supplier'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $supplier = Suppliers::find($id);

       return view('properties.suppliers.edit',compact('supplier'));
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
        $this->validate($request, [
            'tin_number' => 'required|numeric',
            'supplier_name' => 'required',
            'address' => 'required',
            'email' => 'required|email',

        ]);
        $input = $request->all();

        $supplier = Suppliers::find($id);


        $supplier->update($input);

        //$supplier->save();

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Suppliers::find($id)->delete();
        return redirect()->route('suppliers.index')
           ->with('success', 'Supplier deleted successfully.');
    }



   
    public function getAutocompleteResults(Request $request){
        $search_value = $request->search_value;
        $supplier =   DB::table('suppliers')
        ->where(function ($query) use ($search_value) {
            if ($search_value) {
                foreach (Suppliers::$searchable as $searchField) {
                    $query->orWhere($searchField, 'LIKE', '%' . $search_value . '%');
                }
            }
        })
        ->select(Suppliers::$searchable)
        ->orderBy('suppliers.supplier_name')
        ->get()
        ->map(function ($item) {
            return implode(', ', array_values((array) $item));
        })
        ->toArray();

        return response()->json($supplier);
    }

    public function autocomplete(Request $request)
{
    $term = $request->get('term');
    $suppliers = Suppliers::where('supplier_name', 'LIKE', '%' . $term . '%')->pluck('supplier_name');
    return response()->json($suppliers);
}

}
