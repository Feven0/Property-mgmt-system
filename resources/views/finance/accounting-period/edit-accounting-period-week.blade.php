@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row card m-3">

        <div class="d-flex align-items-center mt-3">
            <strong>
                <h3 class="me-3 mb-0">Update Week Accounting Period</h3>
            </strong>

            <a href="{{ route('accountingperiodmonth.index') }}" class="btn btn-sm me-2" style="color: black;">
                <i class="fa fa-arrow-left"></i>
            </a>
            <a href="{{ route('accountingperiodmonth.create') }}" class="btn btn-sm me-2" style="color: black;">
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

        <form action="{{ route('updateweek', $accountingperiodmonth->id) }}" method="POST" id="weeksform">
            @csrf
            @method('PUT')

            <div class="row mt-3">
                <input type="hidden" name="id" value="{{ $accountingperiodmonth->id }}" class="form-control">

                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <select name="name" class="form-control" required>
                        @foreach (config('enums.week_name') as $key => $value)
                        <option value="{{ $key }}" {{ $key == $accountingperiodmonth->name ? 'selected' : '' }}>
                            {{ $value }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Workable Days</label>
                    <input type="number" name="workable_days" value="{{ $accountingperiodmonth->workable_days }}"
                        class="form-control" required placeholder="Workable days">
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <label class="form-label">Week Start Date</label>
                    <input type="date" name="start_date" id="start_date" value="{{ $accountingperiodmonth->start_date }}"
                        class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Week End Date</label>
                    <input type="date" name="end_date" id="end_date" value="{{ $accountingperiodmonth->end_date }}"
                        class="form-control" required>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <label class="form-label">Remark</label>
                    <input type="text" name="remark" value="{{ $accountingperiodmonth->remark }}" class="form-control">
                </div>
            </div>

            <div class="button-row d-flex mt-4">
                <button class="btn btn-primary ms-auto mb-0" type="submit">
                    <i class="fas fa-save"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
    function calculateWorkableDays() {
        var startDate = document.getElementById('start_date').value;
        var endDate = document.getElementById('end_date').value;
        var diffInMilliseconds = Date.parse(endDate) - Date.parse(startDate);
        var diffInDays = diffInMilliseconds / (1000 * 60 * 60 * 24);
        if (diffInDays > 7 || diffInDays <= 0) {
            alert('Please enter a valid start and end date. The maximum allowed duration is 7 days.');
            return false; 
        }

        return true;
    }

    document.getElementById('weeksform').addEventListener('submit', function(event) {
        var isValid = calculateWorkableDays(); // Call the validation function
        if (!isValid) {
            event.preventDefault(); // Prevent form submission if validation fails
        }
    });
</script>
@endpush
