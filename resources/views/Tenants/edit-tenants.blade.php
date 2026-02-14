@extends('layouts.app')

@section('content')
@can('edit-tenants')
<div class="container-fluid"
        style="height: 150vh; padding: 10px; margin-left: 10px; margin-right: 10px; width: 1600px;">
        <div class="card h-100 bg-white shadow-sm  ps-4 pt-4">

            <div class="d-flex align-items-center ">
                <h5 class="mb-3 me-3">Edit Tenant Information</h5>

                <div>
                    <a href="{{ route('tenants.index') }}" class="btn btn-sm me-2 mb-3" style="color: black;">
                        <i class="fa fa-arrow-left"></i>
                    </a>
                    <a href="{{ route('tenants.edit', $tenant->id) }}" class="btn btn-sm me-2 mb-3" style="color: black;">
                        <i class="fa fa-redo"></i>
                    </a>

                    <a href="{{ route('tenants.create') }}" class="btn btn-sm mb-3" style="color: black;">
                        <i class="fa fa-plus"></i>
                    </a>
                </div>
            </div>

            <div class="card-header bg-warning text-white rounded">
                <h5 class="mb-0">Primary Information</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('tenants.update', $tenant->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="full_name" value="{{ $tenant->full_name }}"
                                placeholder="Enter full name" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name in Amharic (optional)</label>
                            <input type="text" class="form-control" name="full_name_amharic"
                                value="{{ $tenant->full_name_amharic }}" placeholder="የአማርኛ ሙሉ ስም">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="{{ $tenant->email }}"
                                placeholder="example@example.com" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ethiopian Phone Number</label>
                            <input type="text" class="form-control" name="phone_number" value="{{ $tenant->phone_number }}"
                                placeholder="Enter phone number" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number 2</label>
                            <input type="text" class="form-control" name="phone_number_2"
                                value="{{ $tenant->phone_number_2 }}" placeholder="Enter secondary phone number">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" value="{{ $tenant->address }}"
                                placeholder="Enter address" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">ID/Passport No.</label>
                            <input type="text" class="form-control" name="id_passport_no"
                                value="{{ $tenant->id_passport_no }}" placeholder="Enter ID or passport number" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select class="form-select" name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="male" {{ $tenant->gender == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ $tenant->gender == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ $tenant->gender == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>


                    </div>

                   
                    <div class="row mt-3">
                        

                    <div class="col-md-6 mb-3">
                            <label class="form-label">Tin Number</label>
                            <input type="text" class="form-control" name="tin_number"
                                value="{{ $tenant->tin_number }}" placeholder="Enter Tin number" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Primary Account Number</label>
                            <input type="text" class="form-control" name="primary_account_number"
                                value="{{ $tenant->primary_account_number }}" placeholder="Enter account number" required>
                        </div>

                        <div class="col-md-12 text-center mt-4">
                            
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
    </div>
@endcan
@endsection