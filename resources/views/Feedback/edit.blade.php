@extends('layouts.app')
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class=" mt-4 mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-sm-0 mb-4">
                        <div class="w-50 text-start">
                            <a class="btn btn-primary" href="{{ route('employee.index') }}"> Back </a>
                        </div>
                        <div class="w-50 text-end">
                            <a class="btn btn-primary" href="{{ route('employee.edit', $employee->id) }}"> Reload </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
           
        
                <div class="card mt-4" id="employee-info">
                    <div class="card-header">
                        <h5>Employee Info</h5>
                    </div>
                    <div class="card-body pt-0">
                        <form action="{{ route('employee.update', $employee->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="row">
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>First Name</label>
                                        <input type="text" name="f_name" value="{{ $employee->f_name }}"
                                            class="form-control" onfocus="focused(this)" onfocusout="defocused(this)">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Last Name</label>
                                        <input type="text" name="l_name"
                                            value="{{ $employee->l_name }}" class="form-control"
                                            onfocus="focused(this)" onfocusout="defocused(this)">
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Department</label>
                                        <select name="department_id" class="form-control">
                                            <option value="{{ $employee->department_id }}">{{ $employee->department_name }}</option>
                                       
                                            @foreach ($department as $key => $departments) 
                                            <option value="{{ $departments->id }}">{{ $departments->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Job Position</label>
                                        
                                        <select name="position_id" class="form-control">
                                            <option value="{{ $employee->position_id }}">{{ $employee->position_name }}</option>
                                       
                                            @foreach ($jobposition as $key => $jobpositions) 
                                            <option value="{{ $jobpositions->id }}">{{ $jobpositions->name }}</option>
                                         @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Personal Phone</label>
                                        <input name="personal_phone" type="number"
                                            value="{{ $employee->personal_phone }}" class="form-control"
                                            onfocus="focused(this)" onfocusout="defocused(this)">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Company Phone</label>
                                        <input name="company_phone" type="number"
                                            value="{{ $employee->company_phone }}" class="form-control"
                                            onfocus="focused(this)" onfocusout="defocused(this)">
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Email</label>
                                        <input type="email" value="{{ $employee->email }}"
                                            name="email" class="form-control disabled"
                                             onfocus="focused(this)" onfocusout="defocused(this)">
                                    </div>
                                </div>
                                 <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Branch</label>
                                        <select name="branch_id" class="form-control">
                                            <option value="{{ $employee->branch_id }}">{{ $employee->branch_name }}</option>

                                            @foreach ($branch as $key => $branchs) 
                                            <option value="{{ $branchs->id }}">{{ $branchs->name }}</option>
                                         @endforeach
                                        </select>
                                        </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Birth Date</label>
                                        <input name="birth_date" type="date"
                                            value="{{ $employee->birth_date }}" class="form-control"
                                            onfocus="focused(this)" onfocusout="defocused(this)">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Place of Birth</label>
                                        <input name="place_of_birth" type="text"
                                            value="{{ $employee->place_of_birth }}" class="form-control"
                                            onfocus="focused(this)" onfocusout="defocused(this)">
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Employeement Date</label>
                                        <input name="employment_date" type="date"
                                            value="{{ $employee->employment_date }}" class="form-control"
                                            onfocus="focused(this)" onfocusout="defocused(this)">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Address</label>
                                        <input name="address" type="text"
                                            value="{{ $employee->address }}" class="form-control"
                                            onfocus="focused(this)" onfocusout="defocused(this)">
                                    </div>
                                </div>
                            </div>

                            <div class="button-row d-flex mt-4">
                                <button class="btn bg-gradient-dark ms-auto mb-0 js-btn-next"
                                    type="submit">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
