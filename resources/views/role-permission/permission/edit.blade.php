@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-0">Edit Permission</h3>
        </strong>

        <a href="{{ route('permissions.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <button class="btn btn-sm me-2" style="color: black;" onclick="location.reload();">
            <i class="fa fa-redo"></i>
        </button>
    </div>

    <form action="{{ route('permissions.update', $permission->id) }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <label for="name" class="form-label">Permission Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $permission->name }}" placeholder="Enter permission name" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary my-2 float-end">
            <i class="fas fa-save"></i> Update
        </button>
    </form>
</div>
@endsection
