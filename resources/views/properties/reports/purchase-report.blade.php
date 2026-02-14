@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">Purchase Report</h3>
        </strong>

        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>

        <a href="{{ route('purchase-report.index') }}" class="btn justify-between btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
        <form action="{{ route('purchase-report.index') }}" method="GET" id="filter-form" class="d-flex align-items-center ms-3">
            <div class="input-group me-3 position-relative" style="max-width: 300px;">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search by supplier name" class="form-control" id="supplier-search">
                <button type="submit" class="btn border-0">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                @if (request()->input('search'))
                    <button type="button" class="btn border-0" onclick="window.location='{{ route('purchase-report.index') }}'">
                        <i class="fas fa-times" style="color: black;"></i>
                    </button>
                @endif
            </div>

            <div class="ms-5 fs-6 mt-1">
                <div id="reportrange" style="background: #fff; color: grey; cursor: pointer; height: 3vh; padding: 2px; border: 1px solid grey; border-radius: 5px; width: 100%">
                    <i class="fa fa-calendar"></i>&nbsp;
                    <span class="text-" style="color: grey; padding: 2px -2px 2px 2px">
                        {{ $from_date ?? now()->startOfMonth()->format('F j, Y') }} - {{ $to_date ?? now()->endOfMonth()->format('F j, Y') }}
                    </span>
                    <i class="fa fa-caret-down"></i>
                </div>
            </div>
        </form>
    </div>

    <div class="table-responsive mt-3">
        <table class="table">
            <thead class="bg-golden">
                <tr>
                    <th>Date</th>
                    <th>Reference No</th>
                    <th>Supplier Name</th>
                    <th>Remark</th>
                    <th>Status</th>
                    
                </tr>
            </thead>
            <tbody>
                @foreach ($purchaseData as $entry)
                    <tr>
                        <td>{{ $entry->order_date }}</td>
                        <td>{{ $entry->reference_no }}</td>
                        <td>{{ $entry->supplier_name }}</td>
                        <td>{{ $entry->remark }}</td>
                        <td>{{ $entry->status }}</td>


                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment/min/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<script>
    $(function () {
        const start = moment('{{ $from_date ?? now()->startOfMonth()->format('Y-m-d') }}');
        const end = moment('{{ $to_date ?? now()->endOfMonth()->format('Y-m-d') }}');

        function cb(start, end) {
            $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        }

        $('#reportrange').daterangepicker({
            startDate: start,
            endDate: end,
            ranges: {
                'Today': [moment(), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            }
        }, cb);

        $('#reportrange').on('apply.daterangepicker', function (ev, picker) {
            const queryString = new URLSearchParams(window.location.search);
            queryString.set('from_date', picker.startDate.format('YYYY-MM-DD'));
            queryString.set('to_date', picker.endDate.format('YYYY-MM-DD'));
            window.location.search = queryString.toString();
        });

        cb(start, end);
    });

    $(function () {
        $("#supplier-search").autocomplete({
            source: function (request, response) {
                $.ajax({
                    url: "{{ route('suppliers.autocomplete') }}",
                    dataType: "json",
                    data: {
                        term: request.term
                    },
                    success: function (data) {
                        response(data);
                    }
                });
            },
            minLength: 2,
            select: function (event, ui) {
                $("#supplier-search").val(ui.item.value);
                $("#filter-form").submit();
            }
        });
    });
</script>
@endpush
