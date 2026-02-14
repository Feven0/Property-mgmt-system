<?php

namespace App\Http\Controllers\Properties;

use App\Http\Controllers\Controller;
use App\Models\Properties\Category;
use App\Models\Procurement\Item;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
    $category = Category::where([['code', '!=', Null], [function ($query) use ($request) {
        if (($search = $request->search)) {
            foreach (Category::$searchable as $search_field) {
                $query->orWhere($search_field, 'LIKE', '%' . $search . '%')->get();
            }
        }
    }]])->orderBy('id', 'desc')->paginate(10);
       return view('properties.category.index', compact('category'));
    }
    public function create()
    {
        return view('properties.category.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required',
            'description' => 'required',
        ]);

        $input = $request->all();
        $category = Category::create($input);
        print_r($category);
        return redirect()->route('categories.index')
            ->with('success', 'Category created successfully.');
    }
    public function show($id)
    {
    }
    public function edit($id)
    {
        $categories = Category::find($id);
        return view('properties.category.edit', compact('categories'));

    }
    public function update(Request $request, $id)
    {

        $validated = $request->validate([
            'code' => 'required',
            'description' => 'required',

        ]);

        $input = $request->all();
        $category = Category::find($id);
        $category->update($input);
        return redirect()->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }
    public function destroy($id)
    {
      
            Category::find($id)->delete();
            return redirect()->route('categories.index')
                ->with('success', 'Category deleted successfully');

        
    }
}
