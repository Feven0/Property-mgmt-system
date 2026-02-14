<?php

namespace App\Http\Controllers\Properties;

use App\Http\Controllers\Controller;
use App\Models\Properties\UnitOfMeasure;
use Illuminate\Http\Request;

class UnitOfMeasureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $unitofmeasure = UnitOfMeasure::where([['code', '!=', Null], [function ($query) use ($request) {
            if (($search = $request->search)) {
                foreach (UnitOfMeasure::$searchable as $search_field) {
                    $query->orWhere($search_field, 'LIKE', '%' . $search . '%')->get();
                }
            }
        }]])->orderBy('id', 'desc')->paginate(10);

        return view('properties.unit-of-measure.index', compact('unitofmeasure'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
            'code' => 'required',
            'description' => 'required'
        ]);
        $input = $request->all();
        UnitOfMeasure::create($input);
        return redirect()->back()
        ->with('success', 'Unit of Measure created successfully');
    }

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
        $contact =UnitOfMeasure::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required',
            'description' => 'required',


        ]);
        $request = request()->all();

        $contact->update(
            array_merge(
                $request
            )
        );

        return redirect()->back()
            ->with('success', 'Unit Of measure updated successfully');
    }
   


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        UnitOfMeasure::find($id)->delete();
        return redirect()->back()->with('success', 'Unit of Measure deleted successfully');
        // $products = Item::where('unit_of_measure', $id)->count();
        // if($products > 0){
        //     return redirect()->route('product-groups.index')
        //     ->with('error', 'Unit of Measure can\'t be deleted, used in product');
        // }else {
        //     UnitOfMeasure::find($id)->delete();
        //     return redirect()->back()
        //     ->with('success', 'Unit of Measure deleted successfully');

        // }

    }
}
