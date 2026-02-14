@extends('layouts.app')

@section('content')
<div class="container-fluid" style="padding: 0; margin-left: 20px; margin-right: 20px; width: 1600px;">
    <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <h1 class="card-title mb-0" style="font-size: 1.5rem; margin-right: 15px;">Edit Utility</h1>
                <a href="{{ route('utilities.index') }}" class="btn btn-sm ms-2">
                    <i class="fa fa-arrow-left"></i>
                </a>
                <a href="{{ route('utilities.edit', $utility->id) }}" class="btn btn-sm ms-2">
                    <i class="fa fa-redo"></i>
                </a>
            </div>

            <!-- Display validation errors -->
            @if ($errors->any())
                <div class="alert alert-danger mt-3">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('utilities.update', $utility->id) }}" style="margin-top: 20px;">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $utility->name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="std" class="form-label">STD</label>
                    <input type="number" step="0.01" class="form-control" id="std" name="std" value="{{ old('std', $utility->std) }}" required>
                </div>

                <button type="submit" class="btn" style="background-color: goldenrod; color: white;">Update</button>
                <a href="{{ route('utilities.index') }}" class="btn" style="background-color: goldenrod; color: white;">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
