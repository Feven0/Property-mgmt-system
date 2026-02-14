@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-0">Create Store Location</h3>
        </strong>

    </div>

    <form action="{{ route('locations.store') }}" method="POST">
        @csrf
        <div class="row mt-3">
            <div class="col-md-6">
                <label class="form-label text-bold">Code</label>
                <input type="text" name="code" class="form-control" placeholder="Enter location code" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" placeholder="Enter description" required>
            </div>
            <div class="col-md-6 mt-3">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-select">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary my-2 float-end">
            <i class="fas fa-save"></i> Save
        </button>
    </form>
</div>
@endsection