@extends('layouts.app')

@section('content')
    <div class="row card m-3">
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="d-flex align-items-center">
                <strong>
                    <h3 class="me-3 mb-0">Edit Role: {{ $role->name }}</h3>
                </strong>
                <a href="{{ route('roles.index') }}" class="btn btn-sm me-2" style="color: black;">
                    <i class="fa fa-arrow-left"></i>
                </a>
            </div>
            
        </div>

        <form action="{{ route('roles.update', $role->id) }}" method="POST" class="mt-3">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <label for="name" class="form-label">Role Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $role->name }}" placeholder="Enter role name" required>
                </div>

                <div class="col-12 mt-3">
                    <h5>Permissions</h5>
                    <div class="row">
                        @foreach($permissions as $permission)
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->id }}" id="permission{{ $permission->id }}" 
                                        @if(in_array($permission->id, $rolePermissions)) checked @endif>
                                    <label class="form-check-label" for="permission{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary my-2 float-end">
                <i class="fas fa-save"></i> Save
            </button>
        </form>
    </div>
@endsection
