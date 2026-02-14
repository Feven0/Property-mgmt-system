<?php

namespace App\Http\Controllers\Rental;

use App\Http\Controllers\Controller;
use App\Models\Rental\RentalAttachements; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class RentalAttachmentsController extends Controller
{
    public function index()
    {
        // Logic to display all attachments
    }

    public function create()
    {
        // Logic to show form for creating a new attachment
    }

    public function store(Request $request)
    {
        $rules = [
            'tenant_id' => 'required|exists:tenants,id',
            'attachment_type' => 'required|string',
            'file' => 'required|file|max:30720',
            'remark' => 'nullable|string',
        ];
    
        $messages = [
            'file.max' => 'File must be less than 30MB.',
        ];
    
        $validator = Validator::make($request->all(), $rules, $messages);
    
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        } else {
            $fileName = str_replace(' ', '', $request->file->getClientOriginalName());
            $request->file->move(public_path('storage/attachment/'), $fileName);
    
            $data = [
                'invoice_id' => $request->invoice_id,
                'tenant_id' => $request->tenant_id,
                'attachment_type' => $request->attachment_type, 
                'file_path' => 'attachment/' . $fileName,
                'remark' => $request->remark,
            ];
    
            RentalAttachements::create($data); 
    
            return redirect()->back()->with('success', 'Rental attachment added successfully');
        }
    }
    

    public function show(RentalAttachements $rentalAttachment)
    {
        // Logic to display a specific attachment
    }

    public function edit(RentalAttachements $rentalAttachment)
    {
        // Logic to show form for editing an attachment
    }

    public function update(Request $request, $id)
    {
        $attachment = RentalAttachements::find($id);
        if (!$attachment) {
            return redirect()->back()->with('error', 'Attachment not found');
        }

        $validatedData = $request->validate([
            'attachment_type' => 'required',
            'file' => 'nullable|file|max:30000',
            'remark' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('file')) {
            if ($attachment->file_path) {
                Storage::delete($attachment->file_path);
            }
            $fileName = str_replace(' ', '', $request->file->getClientOriginalName());
            $request->file->move(public_path('storage/attachment/'), $fileName);
            $validatedData['file_path'] = 'attachment/' . $fileName;
        }

        $attachment->update($validatedData);
        return redirect()->back()->with('success', 'Attachment updated successfully');
    }

    public function destroy($id)
    {
        $attachment = RentalAttachements::find($id);
        if ($attachment) {
            Storage::delete($attachment->file_path);
            $attachment->delete();
            return redirect()->back()->with('success', 'Attachment deleted successfully');
        }
        return redirect()->back()->with('error', 'Attachment not found');
    }
}
