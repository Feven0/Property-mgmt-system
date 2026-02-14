@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-3">Add Holiday</h3>
        </strong>
        <a href="{{ url()->previous() }}" class="btn btn-sm me-1 mb-3" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('holiday-create', $id) }}" class="btn btn-sm me-1 mb-3" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
    </div>

    <form action="{{ route('holiday-store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="monthFilter" class="form-label">Month *</label>
                    <select id="monthFilter" name="month_id" class="form-control" required>
                        <option value="" disabled selected>Select Month</option>
                        @foreach ($months as $month)
                            <option value="{{ $month->id }}" style="color: black;">
                                {{ $month->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="date_input" class="form-label">Date *</label>
                    <input type="date" name="date" id="date_input" class="form-control" 
                           min="{{ $month->month_start_date }}" max="{{ $month->month_end_date }}" required>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="holidays" class="form-label">Holiday *</label>
                    <select name="closing_purpose" id="holidays" class="form-control" required>
                        @foreach ($holidayTypes as $holidayType)
                            <option value="{{ $holidayType }}">{{ $holidayType }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="remark" class="form-label">Remark</label>
                    <input type="text" name="remark" id="remark" class="form-control" placeholder="Optional remark">
                </div>
            </div>
        </div>

        <input value="{{ $id }}" name="accountingperiod_id" type="hidden">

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
        var selectedMonthId = $(this).val();
        var selectedMonth = @json($months).find(m => m.id == selectedMonthId);

        if (selectedMonth) {
            $('#date_input').attr('min', selectedMonth.month_start_date);
            $('#date_input').attr('max', selectedMonth.month_end_date);
        }
    });
</script>
@endpush
