@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">

        @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Oops!</strong> Something went wrong. Please check below errors.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <div class="card mt-4">
                <div class="card-header">
                    <h5>Add Week for {{ $accountingperiod->name }}</h5>
                </div>
                <div class="card-body pt-0">

                <form action="{{ route('accountingperiod.weekstore', $accountingperiod->id) }}" method="POST" id="weeksform">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="accounting_period_id" value="{{ $accountingperiod->id }}">


                        <div class="row">

                        <div class="col-md-6">
                                <div class="input-group input-group-static mb-4">
                                    <label for="name" class="form-label">Name</label>
                                    <select name="name" id="name" class="form-control" required>
                                        <option value="">Select Week</option>
                                        @foreach (config('enums.week_name') as $key => $value)
                                            <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="input-group input-group-static mb-4">
                                    <label for="workable_days" class="form-label">Workable Days</label>
                                    <input type="number" name="workable_days" id="workable_days" max="7" class="form-control" required>
                                </div>
                            </div>
                        </div>


                        <div class="row">

                        <div class="col-md-6">
                                <div class="input-group input-group-static mb-4">
                                    <label for="start_date" class="form-label">Start Date</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="input-group input-group-static mb-4">
                                    <label for="end_date" class="form-label">End Date</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control" required>
                                </div>
                            </div>
                        </div>


                        <div class="row">

                        <div class="col-md-6">
                                <div class="input-group input-group-static mb-4">
                                    <label for="remark" class="form-label">Remark</label>
                                    <input type="text" name="remark" id="remark" class="form-control">
                                </div>
                            </div>
                        </div>


                        <div class="button-row d-flex mt-4">
                            <button class="btn bg-gradient-dark ms-auto" type="submit">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
    function calculateWorkableDays() {
        var startDate = document.getElementById('start_date').value;
        var endDate = document.getElementById('end_date').value;

\        var diffInMilliseconds = Date.parse(endDate) - Date.parse(startDate);
        var diffInDays = diffInMilliseconds / (1000 * 60 * 60 * 24);


        if (diffInDays > 7 || diffInDays <= 0) {
            alert('Invalid date range! Start date and end date should span a maximum of 7 days.');
            return false;
        }


        document.getElementById('workable_days').value = diffInDays;
        return true;
    }


    document.getElementById('weeksform').addEventListener('submit', function(event) {
        if (!calculateWorkableDays()) {
            event.preventDefault();
        }
    });
</script>
@endpush
