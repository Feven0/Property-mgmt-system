@extends('layouts.app', ['activePage' => 'edit-holiday', 'titlePage' => __('Edit Holiday')])

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-3">Edit Holiday</h3>
        </strong>
        <a href="{{ url()->previous() }}" class="btn btn-sm me-1 mb-3" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('holiday-edit', $holiday->id) }}" class="btn btn-sm me-1 mb-3" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
      
    </div>

    <form action="{{ route('holiday-update', $holiday->id) }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="monthFilter" class="form-label">Month *</label>
                    <select id="monthFilter" name="month_id" class="form-control" required>
                        @foreach ($All_months as $key => $months)
                            <option value="{{ $key }}" {{ $holiday->month_id == $months->id ? 'selected' : '' }}>
                                {{ $months->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="date_input" class="form-label">Date *</label>
                    <input type="date" name="date" id="date_input" class="form-control"
                           min="" max="" value="{{ $holiday->date }}" required>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="holidays" class="form-label">Holiday *</label>
                    <select name="closing_purpose" id="holidays" class="form-control" required>
                        @foreach ($holidayTypes as $holidayType)
                            <option value="{{ $holidayType }}" {{ $holiday->closing_purpose == $holidayType ? 'selected' : '' }}>
                                {{ $holidayType }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="remark" class="form-label">Remark</label>
                    <input type="text" name="remark" id="remark" class="form-control" 
                           value="{{ $holiday->remark }}" placeholder="Optional remark">
                </div>
            </div>
        </div>

        <input value="{{ $year_id }}" name="accountingperiod_id" type="hidden">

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

@push('scripts')
<script>
    $('#monthFilter').select2();
    $('#holidays').select2();

    $('#monthFilter').change(function () {
        var month_id = $(this).val();
        var selectedMonth = {!! $All_months->toJson() !!}.find(function (month) {
            return month.id == month_id;
        });

        if (selectedMonth) {
            $('#date_input').attr('min', selectedMonth.month_start_date);
            $('#date_input').attr('max', selectedMonth.month_end_date);
        }
    });
</script>
@endpush
