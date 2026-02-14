<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\TenantAttachements;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TenantAttachementsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data  = $request->all();
         if ($request->file()) {
             $rules = array(
                 'file' => 'mimes:jpeg,png,jpg,pdf,docx|max:30000',
             );
             $messages = array(
                 'file' => ' File need Less then 30Mb.',
             );
 
             $validator = Validator::make($request->all(), $rules, $messages);
             if ($validator->fails()) {              
                 return redirect()->back()->withErrors($validator);
             } else {
                 $fileName = $request->file->getClientOriginalName();
                 $fileName = str_replace(' ', '', $fileName);
                 $request->file->move(public_path('storage/attachment/'), $fileName);
                 $data['file_path'] = 'attachment/' . $fileName;
             }
         }
         
         TenantAttachements::create($data);
         return redirect()->back()
         ->with('success', 'attachement added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(TenantAttachements $tenantAttachements)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TenantAttachements $tenantAttachements)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $attachement = TenantAttachements::find($id);
        $validatedData = $request->validate([
            'attachement_type' => 'required',
            'file' => 'nullable|file|max:30000', 
            'remark' => 'nullable|string|max:255',
        ]);
        
        if ($request->hasFile('file')) {
            if ($attachement->file_path) {
                Storage::delete($attachement->file_path);
            }
                        $fileName = $request->file->getClientOriginalName();
            $fileName = str_replace(' ', '', $fileName);
            $request->file->move(public_path('storage/attachment/'), $fileName);
            $validatedData['file_path'] = 'attachment/' . $fileName;
        }
        
        $attachement->update($validatedData);
       return redirect()->back()->with('success','attachement updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
       TenantAttachements::find($id)->delete();
       return redirect()->back()->with('success', 'attachement deleted successfully');
    }
}
