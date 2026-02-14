<?php
namespace App\Http\Controllers\HR;


use App\Http\Controllers\Controller; 
use App\Models\HR\EmployeeAttachments;
use App\Models\HR\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;


class EmployeeAttachementsController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->all();
    
        $existingAttachment = EmployeeAttachments::where('file_path', 'attachment/' . str_replace(' ', '', $request->file->getClientOriginalName()))->first();
    
        if ($existingAttachment) {
            return redirect()->back()->withErrors(['file' => 'An attachment with this file already exists.']);
        }
    
        if ($request->file()) {
            $rules = [
                'file' => 'mimes:jpeg,png,jpg,pdf,docx|max:30000',
            ];
            $messages = [
                'file.mimes' => 'The file must be a type of jpeg, png, jpg, pdf, or docx.',
                'file.max' => 'The file must be less than 30MB.',
            ];
    
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator);
            } else {
                $fileName = str_replace(' ', '', $request->file->getClientOriginalName());
                $request->file->move(public_path('storage/attachment/'), $fileName);
                $data['file_path'] = 'attachment/' . $fileName;
            }
        }
    
        EmployeeAttachments::create($data);
        return redirect()->back()->with('success', 'Attachment added successfully');
    }
    

    public function update(Request $request, $id)
    {
        $attachement = EmployeeAttachments::find($id);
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
    public function destroy($id)
    {
       EmployeeAttachments::find($id)->delete();
       return redirect()->back()->with('success', 'attachement deleted successfully');
    }
    }