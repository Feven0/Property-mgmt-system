@extends('layouts.app')

@section('content')
<div class="row card m-3">

<div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-0">Accounting Period Month Info for {{$accountingperiod->name}} / {{$accountingperiod->year}}</h3>
        </strong>
        <a href="{{ route('accountingperiod.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('accountingperiod.createmonth', $accountingperiod->id) }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
    </div>


    @if (count($errors) > 0)
        <div class="alert alert-danger mt-3">
            <strong>Oops!</strong> Something went wrong, please check below errors.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ route('accountingperiod.monthstore', $accountingperiod->id) }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')
        <input type="hidden" name="accounting_period_id" value="{{$accountingperiod->id}}">

        <div class="row">

        <div class="col-md-6 mt-3">
                <label class="form-label text-bold">Month Name</label>
                <input type="text" name="name" class="form-control" placeholder="Month name" required>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Workable Days</label>
                <input type="number" name="workable_days" class="form-control" placeholder="Number of workable days" required>
            </div>
            <div class="col-md-6 mt-3">
                <label class="form-label">Start Month</label>
                <input type="date" name="month_start_date" class="form-control" required>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">End Month</label>
                <input type="date" name="month_end_date" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary my-3 float-end">
            <i class="fas fa-save"></i> Save
        </button>
    </form>
</div>
@endsection
