@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-0">Update Month Accounting Period</h3>
        </strong>

         <a href="./" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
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

    <form action="{{ route('updatemonth', $accountingperiodmonth->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row mt-3">
            <input type="hidden" name="id" value="{{ $accountingperiodmonth->id }}" class="form-control">

            <div class="col-md-6">
                <label class="form-label text-bold">Name</label>
                <input type="text" name="name" value="{{ $accountingperiodmonth->name }}" class="form-control" placeholder="Accounting period month name" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Workable Days</label>
                <input type="number" name="workable_days" value="{{ $accountingperiodmonth->workable_days }}" class="form-control" placeholder="Workable days" required>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <label class="form-label">Month Start Date</label>
                <input type="date" name="month_start_date" value="{{ $accountingperiodmonth->month_start_date }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Month End Date</label>
                <input type="date" name="month_end_date" value="{{ $accountingperiodmonth->month_end_date }}" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary my-2 float-end">
            <i class="fas fa-save"></i> Update
        </button>
    </form>
</div>
@endsection
