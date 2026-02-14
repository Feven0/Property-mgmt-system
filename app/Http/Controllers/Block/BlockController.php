<?php

namespace App\Http\Controllers\Block;

use App\Http\Controllers\Controller;
use App\Models\Block\Block;
use App\Models\Floor\Floor;
use App\Models\Building\Building;
use Illuminate\Http\Request;

class BlockController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');
    $buildingName = $request->input('building_name');
    $floorNumber = $request->input('floor_number');
    $blockNumber = $request->input('block_number');
    $type = $request->input('type');

    $blocks = Block::leftJoin('floors', 'blocks.floor_id', '=', 'floors.floor_id')
        ->leftJoin('buildings', 'blocks.building_id', '=', 'buildings.id')
        ->select('blocks.*', 'floors.floor_number', 'buildings.name as building_name')
        ->when($search, function ($query, $search) {
            $query->where('blocks.block_number', 'like', "%$search%");
        })
        ->when($buildingName, function ($query, $buildingName) {
            $query->where('buildings.name', $buildingName);
        })
        ->when($floorNumber, function ($query, $floorNumber) {
            $query->where('floors.floor_number', $floorNumber);
        })
        ->when($blockNumber, function ($query, $blockNumber) {
            $query->where('blocks.block_number', $blockNumber);
        })
        ->paginate(10)
        ->withQueryString();

    $buildingNames = Building::pluck('name', 'id')->toArray();
    $floorNumbers = Floor::pluck('floor_number', 'floor_id')->toArray();
    $blockNumbers = Block::pluck('block_number', 'block_id')->toArray();

    return view('blocks.index', compact('blocks', 'search', 'type', 'buildingName', 'floorNumber', 'blockNumber', 'buildingNames', 'floorNumbers', 'blockNumbers'));
}

    
    

    public function create()
    {
        $floors = Floor::all();
        $buildings = Building::all();

        return view('blocks.create', compact('floors', 'buildings'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'building_id' => 'required|integer',
            'floor_id' => 'required|integer',
            'block_number' => 'required|integer|unique:blocks,block_number,NULL,id,floor_id,' . $request->floor_id . ',building_id,' . $request->building_id,
            'size_in_kare' => 'required|numeric|min:0',
            'type' => 'required|string',
            'price_per_kare'=>'numeric|nullable'
        ]);
    

        $existingBlockCount = Block::where('floor_id', $request->floor_id)
            ->where('building_id', $request->building_id)
            ->count();
    

            $floor = Floor::find($request->floor_id);
    

        if ($existingBlockCount >= $floor->total_blocks) {
            return redirect()->back()->withErrors(['block_limit' => 'Cannot create more blocks than the total allowed for this floor.']);
        }
    

        $totalSizeInKare = Block::where('floor_id', $request->floor_id)
            ->where('building_id', $request->building_id)
            ->sum('size_in_kare');
    

            $totalSizeInKare += $validated['size_in_kare'];
    

            if ($totalSizeInKare > $floor->size_in_kare) {
            return redirect()->back()->withErrors(['size_in_kare' => 'The total size of blocks exceeds the available size in kare for this floor.']);
        }
    
        Block::create($validated);
        return redirect()->route('blocks.index')->with('success', 'Block created successfully!');
    }
    

    public function getFloorsByBuilding($buildingId)
    {
        $floors = Floor::where('building_id', $buildingId)->get();
        return response()->json($floors);
    }
    
   

    public function edit(Block $block)
    {
        $floors = Floor::all();
        $buildings = Building::all();
        return view('blocks.edit', compact('block', 'floors', 'buildings'));
    }

    public function update(Request $request, Block $block)
    {
        $validated = $request->validate([
            'building_id' => 'required|integer',
            'floor_id' => 'required|integer',
            'block_number' => 'required|integer|unique:blocks,block_number,' . $block->block_id . ',block_id,floor_id,' . $request->floor_id . ',building_id,' . $request->building_id,
            'size_in_kare' => 'required|numeric|min:0',
            'type' => 'required|string',
            'price_per_kare'=>'numeric|nullable'
        ]);
    

        $existingBlockCount = Block::where('floor_id', $request->floor_id)
            ->where('building_id', $request->building_id)
            ->where('block_id', '!=', $block->block_id)
            ->count();
    

            $floor = Floor::find($request->floor_id);
    

        if ($existingBlockCount >= $floor->total_blocks) {
            return redirect()->back()->withErrors(['block_limit' => 'Cannot create more blocks than the total allowed for this floor.']);
        }
    
        $totalSizeInKare = Block::where('floor_id', $request->floor_id)
            ->where('building_id', $request->building_id)
            ->where('block_id', '!=', $block->block_id) 
            ->sum('size_in_kare');
    

            $totalSizeInKare += $validated['size_in_kare'];
    
        if ($totalSizeInKare > $floor->size_in_kare) {
            return redirect()->back()->withErrors(['size_in_kare' => 'The total size of blocks exceeds the available size in kare for this floor.']);
        }
    
        $block->update($validated);
        return redirect()->route('blocks.index')->with('success', 'Block updated successfully!');
    }
    

    public function show(Block $block)
    {
        return view('blocks.show', compact('block'));
    }


    public function getFloors(Request $request)
    {
        $buildingId = $request->input('building_id');
        $floors = Floor::where('building_id', $buildingId)->get(['floor_id', 'floor_number']); 
        return response()->json($floors);
    }
    

    public function destroy(Block $block)
    {
        $block->delete();
    
        return redirect()->route('blocks.index')->with('success', 'Block deleted successfully');
    }
    
}


