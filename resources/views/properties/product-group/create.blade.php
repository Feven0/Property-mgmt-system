@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-0">Create Product Group</h3>
        </strong>

        <a href="{{ route('product-groups.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
    </div>

    <form action="{{ route('product-groups.store') }}" method="POST">
        @csrf
        <div class="row mt-3">
            <div class="col-md-6">
                <label class="form-label text-bold">Code</label>
                <input type="text" name="code" class="form-control" placeholder="Enter product group code" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" placeholder="Enter description" required>
            </div>
            <div class="col-md-6 mt-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->description }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary my-2 float-end">
            <i class="fas fa-save"></i> Save
        </button>
    </form>
</div>
@endsection