@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-0">Update Accounting Period</h3>
        </strong>

        <a href="{{ route('accountingperiod.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('accountingperiod.create') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
    </div>

    @if (count($errors) > 0)
    <div class="alert alert-danger mt-3">
        <strong>Oops!</strong> Something went wrong, please check the errors below.<br><br>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('accountingperiod.update', $accountingperiod->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row mt-3">
            <input type="hidden" name="id" value="{{ $accountingperiod->id }}" class="form-control">

            <div class="col-md-6">
                <label class="form-label text-bold">Name</label>
                <input type="text" name="name" value="{{ $accountingperiod->name }}" class="form-control" placeholder="Accounting period name" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Year</label>
                <input type="number" name="year" min="1900" max="2099" step="1" value="{{ $accountingperiod->year }}" class="form-control" placeholder="Year" required>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <label class="form-label">Year Start Date</label>
                <input type="date" name="year_start_date" value="{{ $accountingperiod->year_start_date }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Year End Date</label>
                <input type="date" name="year_end_date" value="{{ $accountingperiod->year_end_date }}" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary my-2 float-end">
            <i class="fas fa-save"></i> Update
        </button>
    </form>
</div>
@endsection
