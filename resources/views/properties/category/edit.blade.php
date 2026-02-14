@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-0">Edit Category</h3>
        </strong>

        <a href="{{ route('categories.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
    </div>

    <form action="{{ route('categories.update', $categories->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row mt-3">
            <div class="col-md-6">
                <label class="form-label text-bold">Code</label>
                <input type="text" name="code" class="form-control" value="{{ old('code', $categories->code) }}" placeholder="Enter category code" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" value="{{ old('description', $categories->description) }}" placeholder="Enter description" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary my-2 float-end">
            <i class="fas fa-save"></i> Save Changes
        </button>
    </form>
</div>
@endsection