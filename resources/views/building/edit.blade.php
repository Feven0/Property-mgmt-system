@extends('layouts.app')
@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-0">Edit Building</h3>
        </strong>

        <a href="{{ route('buildings.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
    </div>
    <form action="{{ route('buildings.update', $building->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row mt-3">
            <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="{{$building->name}}" class="form-control" placeholder="name"
                    required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Address</label>
                <input type="text" name="address" value="{{$building->address}}" class="form-control"
                    placeholder="building address">
            </div>
            <div class="col-md-6 mt-3">
                <label class="form-label">Total Floors</label>
                <input type="number" name="total_floors" value="{{$building->total_floors}}" class="form-control"
                    placeholder="total number of of floors" required>
            </div>

        </div>
        <button type="submit" class="btn btn-primary my-2 float-end">
            <i class="fas fa-save"></i> Save
        </button>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    </form>
</div>
@endsection