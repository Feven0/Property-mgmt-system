<?php
namespace App\Http\Controllers\Building;

use App\Http\Controllers\Controller;
use App\Models\Block\Block;
use Illuminate\Http\Request;
use App\Models\Building\BuildingSettings;
use App\Models\Building\Building;
use App\Models\Floor\Floor;
use Illuminate\Validation\ValidationException;

class BuildingSettingController extends Controller
{
    public function index(Request $request)
    {
        $query = BuildingSettings::query()
            ->leftJoin('buildings', 'building_settings.building_id', '=', 'buildings.id')
            ->leftJoin('floors', 'building_settings.floor_id', '=', 'floors.floor_id')
            ->leftJoin('blocks', 'building_settings.block_id', '=', 'blocks.block_id')
            ->select(
                'building_settings.*',
                'buildings.name as building_name',
                'floors.floor_number',
                'blocks.block_number',
            );

        $search = $request->input('search');
        $buildingId = $request->input('building_id');

        if ($search) {
            $query->where('buildings.name', 'LIKE', "%{$search}%");
        }

        if ($buildingId) {
            $query->where('building_settings.building_id', $buildingId);
        }

        $buildingSettings = $query->paginate(10)->withQueryString();
        $buildings = Building::all();

        return view('building-settings.index', compact('buildingSettings', 'search', 'buildings', 'buildingId'));
    }

    public function create()
    {
        $buildings = Building::all();
        $floors = [];
        
        return view('building-settings.create', compact('buildings', 'floors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'building_id' => 'required|exists:buildings,id',
            'floor_id' => 'required',
            'block_id' => 'required',
            'price_per_square_kare' => 'required|numeric',
        ]);
    
        $overlapExists = BuildingSettings::where('building_id', $request->building_id)
            ->where('floor_id', $request->floor_id)
            ->where('block_id', $request->block_id)
            ->where(function ($query) use ($request) {
                $query->where('start_date', '<=', $request->end_date)
                      ->where('end_date', '>=', $request->start_date);
            })
            ->exists();
    
        if ($overlapExists) {
            throw ValidationException::withMessages([
                'floor_id' => 'A setting for this block already exists within the specified date range.',
            ]);
        }
    
        BuildingSettings::create($request->all());
    
        return redirect()->route('building-settings.index')->with('success', 'Building setting created successfully.');
    }
    

    public function getFloorsByBuilding($buildingId)
    {
        $floors = Floor::where('building_id', $buildingId)->get();
        return response()->json($floors);
    }

    public function edit($id)
    {
        $buildingSetting = BuildingSettings::findOrFail($id);
        $buildings = Building::all();
        $floors = Floor::where('building_id', $buildingSetting->building_id)->get();
        $blocks = Block::where('floor_id', $buildingSetting->floor_id)->get();

        return view('building-settings.edit', compact('buildingSetting', 'buildings', 'floors','blocks'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'building_id' => 'required|exists:buildings,id',
            'floor_id' => 'required',
            'block_id' => 'required',
            'price_per_square_kare' => 'required|numeric',
        ]);
    
        $overlapExists = BuildingSettings::where('building_id', $request->building_id)
            ->where('floor_id', $request->floor_id)
            ->where('block_id', $request->block_id)
            ->where('id', '!=', $id)
            ->where(function ($query) use ($request) {
                $query->where('start_date', '<=', $request->end_date)
                      ->where('end_date', '>=', $request->start_date);
            })
            ->exists();
    
        if ($overlapExists) {
            throw ValidationException::withMessages([
                'block_id' => 'A setting for this block and building already exists within the specified date range.',
            ]);
        }
    
        $buildingSetting = BuildingSettings::findOrFail($id);
        $buildingSetting->update($request->except(['_token', '_method']));
    
        return redirect()->route('building-settings.index')->with('success', 'Building setting updated successfully.');
    }
    
    public function destroy($id)
    {
        $buildingSetting = BuildingSettings::findOrFail($id);
        $buildingSetting->delete();

        return redirect()->route('building-settings.index')->with('success', 'Building setting deleted successfully.');
    }
}
