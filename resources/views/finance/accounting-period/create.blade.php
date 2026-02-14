@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-0">Create Accounting Period</h3>
        </strong>

        <a href="{{ route('accountingperiod.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('accountingperiod.create') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
    </div>

    <form action="{{ route('accountingperiod.store') }}" method="POST">
        @csrf

        <div class="row mt-3">
            <div class="col-md-6">
                <label class="form-label text-bold">Name</label>
                <input type="text" name="name" class="form-control" placeholder="Accounting period name" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Year</label>
                <input type="number" name="year" min="1900" max="2099" step="1" value="2015" class="form-control" placeholder="Year" required>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <label class="form-label">Year Start Month</label>
                <input type="date" name="year_start_date" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Year End Month</label>
                <input type="date" name="year_end_date" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary my-2 float-end">
            <i class="fas fa-save"></i> Save
        </button>
    </form>
</div>
@endsection
