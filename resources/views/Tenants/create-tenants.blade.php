@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Tenant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f4f4;
            color: #000;
        }

        .container {
            margin-top: 50px;
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .section-title {
            background-color: #f0a500;
            padding: 10px;
            color: #fff;
            font-weight: bold;
            border-radius: 5px;
        }

        .form-label {
            font-weight: bold;
            color: #000;
        }

        .btn-upload,
        .btn-save {
            display: inline-flex;
            align-items: center;
            background-color: #f0a500;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            margin-top: 20px;
        }

        .btn-upload i,
        .btn-save i {
            margin-right: 8px;
        }

        .form-control,
        .form-select {
            border: 1px solid #f4f4f4;
        }
    </style>
</head>

<body>
    <div class="container-fluid"
        style="height: 150vh; padding: 10px; margin-left: 10px; margin-right: 10px; width: 1600px;">
        <div class="card h-100 bg-white shadow-sm  ps-3 pt-4">

            @can('create-tenants')
                <div>
                    <strong><h4 class="mb-2 me-3 ps-4">Create New Tenant Information</strong>

                        <a href="{{ route('tenants.index') }}" class="btn btn-sm mb-2 me-3 ps-4" style="color: black;">
                            <i class="fa fa-arrow-left"></i>
                        </a>
                        <a href="{{ route('tenants.create') }}" class="btn btn-sm mb-2 me-3 ps-4" style="color: black;">
                            <i class="fa fa-redo"></i>
                        </a>
                    </h4>





                </div>
                <div class="section-title">Primary Information</div>
                <form action="{{route('tenants.store')}}" method="POST">
                    @csrf
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" placeholder="Enter full name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Full Name in Amharic (optional)</label>
                            <input type="text" name="full_name_amharic" class="form-control" placeholder="የአማርኛ ሙሉ ስም">
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="example@example.com" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Phone Number 1</label>
                            <input type="text" name="phone_number" class="form-control" placeholder="Enter phone number" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Phone Number 2</label>
                            <input type="text" name="phone_number_2" class="form-control" placeholder="Enter secondary phone number">
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" placeholder="Enter address" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">ID/Passport No.</label>
                            <input type="text" name="id_passport_no" class="form-control" placeholder="Enter ID or passport number" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select" required>
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Tin Number</label>
                            <input type="text" name="tin_number" class="form-control" placeholder="Enter tin number" required>
                        </div>
                      
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Primary Account Number</label>
                            <input type="text" name="primary_account_number" class="form-control" placeholder="Enter account number" required>
                        </div>
                      
                    </div>

                    <div class="col-md-12 text-center mt-4">
                            
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="fas fa-save"></i> Save
                            </button>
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

                </form>
            @endcan
        </div>
    </div>
</body>

</html>
@endsection