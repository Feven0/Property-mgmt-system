@extends('layouts.app')

@section('content')
    <div class="row card m-3">
        <div class="d-flex align-items-center mt-3">
            <strong>
                <h3 class="me-3 mb-0">Create User</h3>
            </strong>

            <a href="{{ route('users.index') }}" class="btn btn-sm me-2" style="color: black;">
                <i class="fa fa-arrow-left"></i>
            </a>
            <a href="{{ route('users.create') }}" class="btn btn-sm me-2" style="color: black;">
                <i class="fa fa-redo"></i>
            </a>
        </div>

        <!-- Display Errors -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('store-users') }}" method="POST" class="mt-3">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter full name" value="{{ old('name') }}" required>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter email address" value="{{ old('email') }}" required>
                </div>

                <div class="col-md-6 mt-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>

                <div class="col-md-6 mt-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password" required>
                </div>

                <div class="col-md-6 mt-3">
                    <label for="role" class="form-label">Role</label>
                    <select name="role" class="form-control" required>
                        <option value="" disabled selected>Select Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mt-3">
                    <label for="role" class="form-label">Tenant</label>
                    <select name="tenant_id" class="form-control" >
                        <option value="" disabled selected>Select Tenant</option>
                        @foreach($tenants as $tenant)
                            <option value={{ $tenant->id }}>{{ $tenant['full_name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mt-3">
                    <label for="role" class="form-label">Chat ID (optional)</label>
                  <input type="text" name="chat_id" class="form-control" placeholder="Enter chat ID" />
                </div>
            </div>

            <button type="submit" class="btn btn-primary my-2 float-end">
                <i class="fas fa-save"></i> Save
            </button>
        </form>
    </div>
@endsection
