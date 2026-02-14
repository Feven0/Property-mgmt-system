@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-0">Accounting Period Quarter Info for {{ $accountingperiod->name }} / {{ $accountingperiod->year }}</h3>
        </strong>
        <a href="{{ route('accountingperiod.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('accountingperiod.createquarter', $accountingperiod->id) }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
    </div>

    @if (count($errors) > 0)
        <div class="alert alert-danger mt-3">
            <strong>Oops!</strong> Something went wrong. Please check the errors below.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('accountingperiod.quarterstore', $accountingperiod->id) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="accounting_period_id" value="{{ $accountingperiod->id }}" required>

        <div class="row mt-3">
            <div class="col-md-6">
                <label class="form-label">Quarter</label>
                <select name="name" id="name" class="form-control" required>
                    <option value="1">Quarter 1</option>
                    <option value="2">Quarter 2</option>
                    <option value="3">Quarter 3</option>
                    <option value="4">Quarter 4</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Workable Days</label>
                <input type="number" name="workable_days" class="form-control" placeholder="Number of workable days" required>
            </div>
            <div class="col-md-6 mt-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="quarter_start_date" class="form-control" required>
            </div>
            <div class="col-md-6 mt-3">
                <label class="form-label">End Date</label>
                <input type="date" name="quarter_end_date" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary my-2 float-end">
            <i class="fas fa-save"></i> Save
        </button>
    </form>
</div>
@endsection
