@extends('layouts.app')
@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-0">Create Floor</h3>
        </strong>

        <a href="{{ route('floor.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('floor.create') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
    </div>

    <form action="{{ route('floor.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row mt-3">

            <div class="col-md-6">
                <label class="form-label text-bold">Building</label>
                <select name="building_id" class="form-control" required>
                    <option value="" disabled selected>Select Building</option>
                    @foreach ($buildings as $building)
                        <option value="{{ $building->id }}">{{ $building->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Floor Number</label>
                <input type="number" name="floor_number" class="form-control" placeholder="Floor number" required>
            </div>
            <div class="col-md-6 mt-3">
                <label class="form-label">Total Blocks</label>
                <input type="number" name="total_blocks" class="form-control" placeholder="Total blocks" required>
            </div>
            <div class="col-md-6 mt-3">
                <label class="form-label">Size in Kare</label>
                <input type="text" name="size_in_kare" class="form-control" placeholder="Size in Kare" required>
            </div>
            <!-- <div class="col-md-6 mt-3">
                    <label class="form-label">Image</label>

                    <input type="file" name="image_path" class="form-control" accept="image/*">
                </div> -->
        </div>
        <button type="submit" class="btn btn-primary my-2 float-end">
            <i class="fas fa-save"></i> Save
        </button>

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
</div>
@endsection