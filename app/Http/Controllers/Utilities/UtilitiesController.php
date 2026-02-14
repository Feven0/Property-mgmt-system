<?php

namespace App\Http\Controllers\Utilities;

use App\Http\Controllers\Controller;
use App\Models\Utilities\Utilities;
use App\Models\Utility;
use App\Models\Building\Building;
use App\Models\Finance\AccountingPeriodMonth;
use App\Models\Finance\AccountingPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UtilitiesController extends Controller
{
    public function index(Request $request)
{
    $utilities = Utilities::leftJoin('buildings', 'utilities.building_id', '=', 'buildings.id')
        ->leftJoin('accounting_period_month', 'utilities.month_id', '=', 'accounting_period_month.id')
        ->leftJoin('accounting_period', 'utilities.year_id', '=', 'accounting_period.id')
        ->select(
            'utilities.*',
            'buildings.name as building_name',
            'accounting_period_month.name as month_name',
            'accounting_period.year as year_name'
        )
        ->get();

    return view('utilities.index', compact('utilities'));
}


    public function create()
    {
        $buildings = Building::all();
        $months = AccountingPeriodMonth::all();
        $years = AccountingPeriod::all();
        return view('utilities.create', compact('buildings', 'months', 'years'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'utility_type' => 'required',
            'amount' => 'required|numeric',
            'building_id' => 'required|exists:buildings,id',
            'month_id' => 'required|exists:accounting_period_month,id',
            'remark' => 'nullable|string',
        ]);
    
        $month = AccountingPeriodMonth::findOrFail($request->month_id);
        $yearId = $month->accounting_period_id; 
    
        $duplicate = Utilities::where('building_id', $request->building_id)
            ->where('month_id', $request->month_id)
            ->where('year_id', $yearId) // Use the retrieved yearId
            ->where('utility_type', $request->utility_type)
            ->exists();
    
        if ($duplicate) {
            return redirect()->back()->withErrors(['utility_type' => 'This utility entry already exists for the specified month and year.']);
        }
    

        Utilities::create(array_merge($request->all(), ['year_id' => $yearId]));
    
        return redirect()->route('utilities.index')->with('success', 'Utility created successfully.');
    }
    
    public function edit($id)
    {
        $utility = Utilities::findOrFail($id);
        $buildings = Building::all();
        $months = AccountingPeriodMonth::all();
        $years = AccountingPeriod::all();
    
        return view('utilities.edit', compact('utility', 'buildings', 'months', 'years'));
    }
    
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'utility_type' => 'required',
            'amount' => 'required|numeric',
            'building_id' => 'required|exists:buildings,id',
            'month_id' => 'required|exists:accounting_period_month,id',
            'remark' => 'nullable|string',
        ]);
    

        $month = AccountingPeriodMonth::findOrFail($request->month_id);
        $yearId = $month->accounting_period_id; // Assuming this is how you get the year ID
    

        $duplicate = Utilities::where('building_id', $request->building_id)
            ->where('month_id', $request->month_id)
            ->where('year_id', $yearId) // Use the retrieved yearId
            ->where('utility_type', $request->utility_type)
            ->where('id', '!=', $id) 
            ->exists();
    
        if ($duplicate) {
            return redirect()->back()->withErrors(['utility_type' => 'This utility entry already exists for the specified month and year.']);
        }
    
        $utility = Utilities::findOrFail($id);
        $utility->update(array_merge($request->all(), ['year_id' => $yearId]));
        return redirect()->route('utilities.index')->with('success', 'Utility updated successfully.');
    }    

    public function destroy($id)
    {
        $utility = Utilities::findOrFail($id);
        $utility->delete();
        return redirect()->route('utilities.index')->with('success', 'Utility deleted successfully.');
    }
}
