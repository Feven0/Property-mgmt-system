<?php

namespace App\Http\Controllers\Properties;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Procurement\ProductGroup as ProcurementProductGroup;
use App\Models\Properties\Category;
use App\Models\Properties\ProductGroup;

class ProductGroupController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('id', 'desc')->get();
        $product_groups = DB::table('product_groups')
            ->leftjoin('item_categories as ic', 'product_groups.category_id', '=', 'ic.id')
            ->select('product_groups.*', 'ic.description as item_category_des', 'ic.id as item_category_id')
            ->where([['product_groups.category_id', '!=', Null], [function ($query) use ($request) {
                if (($search = $request->search)) {
                    foreach (ProductGroup::$searchable as $search_field) {
                        $query->orWhere($search_field, 'LIKE', '%' . $search . '%')->get();
                    }
                }
            }]])->paginate(10);
        return view('properties.product-group.index', compact('product_groups', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('id', 'desc')->get();
        return view('properties.product-group.create', compact('categories'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required',
            'description' => 'required',
            'category_id' => 'required|numeric',
        ]);

        $input = $request->all();
        $product_groups = ProductGroup::create($input);
        return redirect()->route('product-groups.index')
            ->with('success', 'Product group created successfully.');
    }
    public function show($id)
    {
        //
    }
    public function edit($id)
    {
        $product_group = ProductGroup::find($id);
        $categories = Category::orderBy('id', 'desc')->get();
        return view('properties.product-group.edit', compact('categories','product_group'));

    }
    public function update(Request $request, $id)
    {

        $validated = $request->validate([
            'code' => 'required',
            'description' => 'required',
            'category_id' => 'required|numeric',

        ]);
        $request['is_active']=$request->is_active=='on' ? true : false;

        $input = $request->all();
        $product_groups = ProductGroup::find($id);
        $product_groups->update($input);
        return redirect()->route('product-groups.index')
            ->with('success', 'Product group updated successfully.');
    }
    public function destroy($id)
    {
       
            ProductGroup::find($id)->delete();
            return redirect()->route('product-groups.index')
                ->with('success', 'Product group deleted successfully.');
        
    }
}
