<?php


namespace App\Http\Controllers\HR; 

use App\Http\Controllers\Controller;

use App\Models\HR\Employee;
use App\Models\HR\EmployeeAttachments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $employees = Employee::when($search, function ($query, $search) {
            $query->where('f_name', 'LIKE', "%{$search}%")
                  ->orWhere('l_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
        })
        ->leftJoin('employee_attachments', 'employees.id', '=', 'employee_attachments.employee_id')
        ->select('employees.*', 'employee_attachments.file_path', 'employees.phone as phone', 'employees.birth_date as birth_date', 'employees.email as email','employees.years_of_experience as years', 'employees.martial_status as martial_status')
        ->get();

        return view('HR.Employees.index', compact('employees', 'search'));
    }

    public function create()
    {
        return view('HR.Employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'f_name' => 'required|string|max:255',
            'l_name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'required|email|unique:employees,email',
            'birth_date' => 'required|date',
            'years_of_experience' => 'required|integer',
            'employment_date' => 'required|date',
        ]);

        $employee = Employee::create($request->all());

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        return view('HR.Employees.edit', compact('employee'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'f_name' => 'required|string|max:255',
            'l_name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'required|email|unique:employees,email,' . $id,
            'birth_date' => 'required|date',
            'years_of_experience' => 'required|integer',
            'employment_date' => 'required|date',
        ]);

        $employee = Employee::findOrFail($id);
        $employee->update($request->all());

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }



    public function show($id)
    {
        $employee = Employee::findOrFail($id); 
        $attachements=EmployeeAttachments::where('employee_id',$id)->get();
        return view('HR.Employees.employee-details', compact('employee','attachements')); 
    }
    public function destroy($id)
    {
        Employee::findOrFail($id)->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}