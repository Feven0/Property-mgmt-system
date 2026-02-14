<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tenant\Tenant;
use App\Models\Tenant\TenantAttachements;

class TenantController extends Controller
{
    public function index(Request $request)
    {
       
        $search = $request->input('search');

        $tenants = Tenant::when($search, function ($query, $search) {
            $query->where('full_name', 'LIKE', "%{$search}%");
        })->get();

        return view('Tenants.index', compact('tenants', 'search'));
    }


    public function create()
    {
        return view('Tenants.create-tenants');
    }

    

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'full_name_amharic' => 'nullable|string|max:255',
            'email' => 'required|email|unique:tenants,email',
            'phone_number' => 'required|string|max:15',
            'phone_number_2' => 'nullable|string|max:15',
            'address' => 'required|string|max:255',
            'id_passport_no' => 'required|string|max:50',
            'gender' => 'required|string',
            'tin_number' => 'nullable|string|max:50', 
            'primary_account_number' => 'required|string|max:50',
        ]);
    
        $tenant = new Tenant();
        $tenant->fill($request->only([
            'full_name',
            'full_name_amharic',
            'email',
            'phone_number',
            'phone_number_2',
            'address',
            'id_passport_no',
            'gender',
            'tin_number', 
            'primary_account_number'
        ]));
        $tenant->save();
    
        return redirect()->route('tenants.index')->with('success', 'Tenant created successfully.');
    }
    
    public function edit($id)
    {
        $tenant = Tenant::findOrFail($id);
        return view('Tenants.edit-tenants', compact('tenant'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'full_name_amharic' => 'nullable|string|max:255',
            'email' => 'required|email|unique:tenants,email,' . $id,
            'phone_number' => 'required|string|max:15',
            'phone_number_2' => 'nullable|string|max:15',
            'address' => 'required|string|max:255',
            'id_passport_no' => 'required|string|max:50',
            'gender' => 'required|string',
            'tin_number' => 'nullable|string|max:50',
            'primary_account_number' => 'required|string|max:50',
        ]);
    
        $tenant = Tenant::findOrFail($id);
        $tenant->update($request->only([
            'full_name',
            'full_name_amharic',
            'email',
            'phone_number',
            'phone_number_2',
            'address',
            'id_passport_no',
            'gender',
            'tin_number', 
            'primary_account_number'
        ]));
        
        $tenant->save();
    
        return redirect()->route('tenants.index')->with('success', 'Tenant updated successfully.');
    }
    

    public function show($id)
    {
        $tenant = Tenant::findOrFail($id); 
        $attachements=TenantAttachements::where('tenant_id',$id)->get();
        return view('Tenants.tenant-details', compact('tenant','attachements')); 
    }
    public function destroy($id){
        Tenant::find($id)->delete();
        return redirect()->back()->with('success','tenant deleted successfully');
    }

}
