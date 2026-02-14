@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">Income Statement</h3>
        </strong>

        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('income.statement') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>

        <form action="{{ route('income.statement') }}" method="GET" id="filter-form"
            class="d-flex align-items-center ms-3">
            <div class="input-group ms-3" style="max-width: 300px;">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search by tenant name"
                    class="form-control" id="tenant-search">
                <button type="submit" class="btn border-0">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                @if (request()->input('search'))
                    <button type="button" class="btn border-0" onclick="window.location='{{ route('income.statement') }}'">
                        <i class="fas fa-times" style="color: black;"></i>
                    </button>
                @endif
                <ul id="autocomplete-list" class="list-group position-absolute w-100"
                    style="z-index: 1000; top: 100%; left: 0; max-height: 150px; overflow-y: auto; display: none;"></ul>
            </div>

            <div class="ms-5 fs-6 mt-1">
                <div id="reportrange"
                    style="background: #fff; color: grey; cursor: pointer; padding: 2px; border: 1px solid grey; border-radius: 5px; width: 200px;">
                    <i class="fa fa-calendar"></i>&nbsp;
                    <span></span> <i class="fa fa-caret-down"></i>
                </div>
            </div>
        </form>
    </div>

    <h4 class="mt-4">Income Report</h4>
    <div class="table-responsive mt-2">
        <table class="table">
            <thead class="bg-golden">
                <tr>
                    <th>Tenant Name</th>
                    <th>Paid Amount</th>
                    <th>Building Name</th>
                    <th>Block Name</th>
                    <th>Floor Name</th>
                    <th>Payment Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reports as $report)
                    <tr>
                        <td>{{ $report->tenant_name }}</td>
                        <td>{{ number_format($report->paid_amount, 2) }}</td>
                        <td>{{ $report->building_name }}</td>
                        <td>{{ $report->block_name }}</td>
                        <td>{{ $report->floor_name }}</td>
                        <td>{{ \Carbon\Carbon::parse($report->payment_date)->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="1" class="text-end"><strong>Total:</strong></td>
                    <td><strong>{{ number_format($reports->sum('paid_amount'), 2) }}</strong></td>
                    <td colspan="4"></td>
                </tr>
            </tfoot>
        </table>
        <div class="mt-3">
            {{ $reports->links('layouts.partials.pagination') }}
        </div>
    </div>

    <!-- Expenses Table -->
    <h4 class="mt-4">Expenses</h4>
    <div class="table-responsive mt-2">
        <table class="table">
            <thead class="bg-golden">
                <tr>
                    <th>PO Number</th>
                    <th>Grand Total</th>
                    <th>Order Date</th>
                    <th>Remark</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($expenses as $expense)
                    <tr>
                        <td>{{ $expense->po_number }}</td>
                        <td>{{ number_format($expense->grand_total, 2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($expense->order_date)->format('Y-m-d') }}</td>
                        <td>{{ $expense->remark }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No expenses found</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="1" class="text-end"><strong>Total:</strong></td>
                    <td><strong>{{ number_format($expenses->sum('grand_total'), 2) }}</strong></td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Net Income Table -->
    <h4 class="mt-4">Net Income</h4>
    <div class="table-responsive mt-2">
        <table class="table">
            <thead class="bg-golden">
                <tr>
                    <th>Total Income</th>
                    <th>Total Expenses</th>
                    <th>Net Income</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ number_format($reports->sum('paid_amount'), 2) }}</td>
                    <td>{{ number_format($expenses->sum('grand_total'), 2) }}</td>
                    <td>{{ number_format($reports->sum('paid_amount') - $expenses->sum('grand_total'), 2) }}</td>
                </tr>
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
            const start = moment('{{ $startDate ?? now()->startOfMonth()->format('Y-m-d') }}');
            const end = moment('{{ $endDate ?? now()->endOfMonth()->format('Y-m-d') }}');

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

            $(document).on('click', function (e) {
                if (!$(e.target).closest('#tenant-search').length) {
                    $('#autocomplete-list').hide();
                }
            });
        });
    </script>
@endpush