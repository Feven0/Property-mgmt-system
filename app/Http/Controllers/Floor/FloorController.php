<?php

namespace App\Http\Controllers\Floor;

use App\Http\Controllers\Controller;
use App\Models\Floor\Floor;
use App\Models\Building\Building;
use Illuminate\Http\Request;

class FloorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search ?? '';

        $data = Floor::select('floors.*', 'buildings.name as building_name')
            ->leftJoin('buildings', 'floors.building_id', '=', 'buildings.id')
            ->where(function ($query) use ($search) {
                foreach (Floor::$searchable as $searchField) {
                    $query->orWhere($searchField, 'LIKE', '%' . $search . '%');
                }
            })
            ->paginate(10)
            ->withQueryString();

        \Log::info($data);

        return view('floor.index', compact('data', 'search'));
    }


    public function create()
    {
        $buildings = Building::all(['id', 'name']);
        return view('floor.create', compact('buildings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'building_id' => 'required|exists:buildings,id',
            'floor_number' => 'required|integer|unique:floors,floor_number,NULL,id,building_id,' . $request->building_id,
            'total_blocks' => 'required|integer',
            'size_in_kare' => 'required|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $existingFloorCount = Floor::where('building_id', $request->building_id)->count();

        $building = Building::find($request->building_id);

        if ($existingFloorCount >= $building->total_floors) {
            return redirect()->back()->withErrors(['floor_limit' => 'Cannot create more floors than the total allowed for this building.']);
        }

        $imagePath = null;
        if ($request->hasFile('image_path')) {
            $imagePath = $request->file('image_path')->store('floor', 'public'); 
        }

        Floor::create([
            'building_id' => $request->building_id,
            'floor_number' => $request->floor_number,
            'total_blocks' => $request->total_blocks,
            'size_in_kare' => $request->size_in_kare,
            'image_path' => $imagePath,
        ]);

        return redirect()->route('floor.index')->with('success', 'Floor created successfully');
    }

    public function edit(Floor $floor)
    {
        $buildings = Building::all(['id', 'name']);
        return view('floor.edit', compact('floor', 'buildings'));
    }


    public function update(Request $request, Floor $floor)
    {
        $request->validate([
            'building_id' => 'required|exists:buildings,id',
            'floor_number' => 'required|integer|unique:floors,floor_number,' . $floor->floor_id . ',floor_id,building_id,' . $request->building_id,
            'total_blocks' => 'required|integer',
            'size_in_kare' => 'required|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $existingFloorCount = Floor::where('building_id', $request->building_id)
            ->where('floor_id', '!=', $floor->floor_id)
            ->count();


            $building = Building::find($request->building_id);

        if ($existingFloorCount >= $building->total_floors) {
            return redirect()->back()->withErrors(['floor_limit' => 'Cannot create more floors than the total allowed for this building.']);
        }

        if ($request->hasFile('image_path')) {
            if ($floor->image_path) {
                \Storage::disk('public')->delete($floor->image_path);
            }

            $floor->image_path = $request->file('image_path')->store('floor', 'public');
        }

        $floor->update($request->except('image_path') + ['image_path' => $floor->image_path]);

        return redirect()->route('floor.index')->with('success', 'Floor updated successfully');
    }


    public function destroy(Floor $floor)
    {

        if ($floor->image_path) {
            \Storage::disk('public')->delete($floor->image_path);
        }

        $floor->delete();

        return redirect()->route('floor.index')->with('success', 'Floor deleted successfully');
    }
}
