@extends('layouts.app')

@section('content')
    <div class="row card m-3">
        <div class="d-flex align-items-center mt-3">
            <strong>
                <h3 class="me-3 mb-0">Edit User</h3>
            </strong>

            <a href="{{ route('users.index') }}" class="btn btn-sm me-2" style="color: black;">
                <i class="fa fa-arrow-left"></i>
            </a>
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm me-2" style="color: black;">
                <i class="fa fa-redo"></i>
            </a>
        </div>

        <form action="{{ route('users.update', $user->id) }}" method="POST" class="mt-3">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $user->name }}" placeholder="Enter full name" required>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $user->email }}" placeholder="Enter email address" required>
                </div>

                <div class="col-md-6 mt-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
                </div>

                <div class="col-md-6 mt-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password">
                </div>

                <div class="col-md-6 mt-3">
                    <label for="role" class="form-label">Role</label>
                    <select name="role" class="form-control" required>
                        <option value="" disabled>Select Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" @if($user->hasRole($role->name)) selected @endif>{{ $role->name }}</option>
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
                  <input type="text" name="chat_id" class="form-control" value="{{$user->chat_id}}"  />
                </div>
            </div>

            <button type="submit" class="btn btn-primary my-2 float-end">
                <i class="fas fa-save"></i> Update
            </button>
        </form>
    </div>
@endsection
