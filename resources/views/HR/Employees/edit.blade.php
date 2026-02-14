@extends('layouts.app')

@section('content')

<div class="row m-3">

   
   
 
        <div class="card h-100 bg-white shadow-sm  ps-3 pt-4">

            @can('edit-employees')
                <div>
                    <strong>
                        <h4 class="mb-2 me-3 ps-4">Edit Employee Information
                    </strong>

                    <a href="{{ route('employees.index') }}" class="btn btn-sm mb-2 me-3 ps-4" style="color: black;">
                        <i class="fa fa-arrow-left"></i>
                    </a>
                    </h4>
                </div>
                <div class="section-title">Primary Information</div>
                <form action="{{ route('employees.update', $employee->id) }}" method="POST">
                    @csrf
                    @method('PUT') <!-- Use PUT method for updates -->
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <input type="text" name="f_name" class="form-control" value="{{ $employee->f_name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="l_name" class="form-control" value="{{ $employee->l_name }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">ስም</label>
                            <input type="text" name="amharic_f_name" value="{{ $employee->amharic_f_name }}" class="form-control" placeholder="Enter first name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"> የአባት ስም</label>
                            <input type="text" name="amharic_l_name" class="form-control" value="{{ $employee->amharic_l_name }}" placeholder="Enter last name" required>
                        </div>
                        
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="{{ $employee->phone }}" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $employee->email }}" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Birth Date</label>
                            <input type="date" name="birth_date" class="form-control" value="{{ $employee->birth_date }}"
                                required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Years of Experience</label>
                            <input type="number" name="years_of_experience" class="form-control"
                                value="{{ $employee->years_of_experience }}" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Marital Status</label>
                            <select name="martial_status" class="form-control" required>
                                <option value="Single" {{ $employee->martial_status == 'Single' ? 'selected' : '' }}>Single
                                </option>
                                <option value="Married" {{ $employee->martial_status == 'Married' ? 'selected' : '' }}>Married
                                </option>
                                <option value="Divorced" {{ $employee->martial_status == 'Divorced' ? 'selected' : '' }}>
                                    Divorced</option>
                            </select>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-control" required>
                                <option value="Male" {{ $employee->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ $employee->gender == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label class="form-label">Employment Date</label>
                            <input type="date" name="employment_date" class="form-control"
                                value="{{ $employee->employment_date }}" required>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger mt-3">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="float-end my-4">
                        <button type="submit" class="btn btn-warning">Update Employee</button>
                    </div>
                </form>
            @endcan
        </div>
        </div>
@endsection