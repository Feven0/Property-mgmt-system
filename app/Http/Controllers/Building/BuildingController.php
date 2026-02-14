<?php

namespace App\Http\Controllers\Building;

use App\Http\Controllers\Controller;
use App\Models\Building\Building;
use Illuminate\Http\Request;

class BuildingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search ?? '';
        $data = Building::where(function ($query) use ($search) {
            foreach (Building::$searchable as $searchField) {
                $query->orWhere($searchField, 'LIKE', '%' . $search . '%');
            }
        })->paginate(10)->withQueryString(); 
    
        return view('building.index', compact('data', 'search'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('building.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:buildings,name',
            'address' => 'nullable|string|max:255',
            'total_floors' => 'required|integer|min:1',
        ]);

        Building::create($request->all());

        return redirect()->route('buildings.index')->with('success', 'Building created successfully');
    }

    public function show(Building $building)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Building $building)
    {
        return view('building.edit', compact('building'));
    }

    public function update(Request $request, Building $building)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:buildings,name,' . $building->id,
            'address' => 'nullable|string|max:255',
            'total_floors' => 'required|integer|min:1',
        ]);

        $building->update($request->all());

        return redirect()->route('buildings.index')->with('success', 'Building updated successfully');
    }

    public function destroy(Building $building)
    {
        $building->delete();
        return redirect()->route('buildings.index')->with('success', 'Building deleted successfully');
    }

    public function autocomplete(Request $request)
    {
        $query = $request->get('query', '');
    
        $buildings = Building::where('name', 'LIKE', "%{$query}%")
            ->select('id', 'name')
            ->limit(10)
            ->get();
    
        return response()->json($buildings);
    }
    

}
