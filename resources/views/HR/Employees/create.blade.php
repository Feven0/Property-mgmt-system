@extends('layouts.app')

@section('content')
    <div class="row m-3" >
        <div class="card h-100 bg-white shadow-sm  ps-3 pt-4">

            @can('create-employee')
                <div>
                    <strong>
                        <h4 class="mb-2 me-3 ps-4">Create New Employee Information
                    </strong>

                    <a href="{{ route('employees.index') }}" class="btn btn-sm mb-2 me-3 ps-4" style="color: black;">
                        <i class="fa fa-arrow-left"></i>
                    </a>
                    <a href="{{ route('employees.create') }}" class="btn btn-sm mb-2 me-3 ps-4" style="color: black;">
                        <i class="fa fa-redo"></i>
                    </a>
                    </h4>





                </div>
                <div class="section-title">Primary Information</div>
                <form action="{{ route('employees.store') }}" method="POST">
                    @csrf
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <input type="text" name="f_name" class="form-control" placeholder="Enter first name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="l_name" class="form-control" placeholder="Enter last name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">ስም</label>
                            <input type="text" name="amharic_f_name" class="form-control" placeholder="Enter first name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"> የአባት ስም</label>
                            <input type="text" name="amharic_l_name" class="form-control" placeholder="Enter last name" required>
                        </div>
                        
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" placeholder="Enter phone number" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="example@example.com"
                                required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Birth Date</label>
                            <input type="date" name="birth_date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Years of Experience</label>
                            <input type="number" name="years_of_experience" class="form-control"
                                placeholder="Enter years of experience" required>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label class="form-label">Marital Status</label>
                            <select name="martial_status" class="form-control" required>
                                <option>Single</option>
                                <option>Married</option>
                                <option>Divorced</option>
                            </select>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-control" required>
                                <option>Male</option>
                                <option>Female</option>
                            </select>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label class="form-label">Employment Date</label>
                            <input type="date" name="employment_date" class="form-control" required>
                        </div>

                        
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>

                    @endif

                    <div class="float-end my-4">
                        <button type="submit" class="btn btn-warning">Create Employee</button>
                    </div>



                </form>
            @endcan
        </div>
    </div>
@endsection