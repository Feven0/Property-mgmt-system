<?php

namespace App\Http\Controllers\Properties;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Procurement\Purchase;
use App\Models\Properties\StoreLocation;

class StoreLocationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $storelocation = StoreLocation::where([['code', '!=', Null], [function ($query) use ($request) {
            if (($search = $request->search)) {
                foreach (StoreLocation::$searchable as $search_field) {
                    $query->orWhere($search_field, 'LIKE', '%' . $search . '%')->get();
                }
            }
        }]])->orderBy('id', 'desc')->paginate(10);
        // $storelocation = StoreLocation::orderBy('id', 'desc')->paginate(10);

        return view('properties.location.index', compact('storelocation'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('properties.location.create');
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
        StoreLocation::create($input);
        return redirect()->route('locations.index')->with('success','Store created successfully');

      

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
        $storeLocation = StoreLocation::find($id);

        return view('properties.location.edit',compact('storeLocation'));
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
    $store =StoreLocation::findOrFail($id);
        $request['is_active']=$request->is_active=='on' ? true : false;
        $validated = $request->validate([
            'code' => 'required',
            'description' => 'required',


        ]);
        $request = request()->all();
        $store->update(
            array_merge(
                $request
            )
        );


    return redirect()->route('locations.index')->with('success', 'Store location updated successfully');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
      
          StoreLocation::find($id)->delete();
           return redirect()->back()
           ->with('success', 'Store Location deleted successfully');

        

    }
}
