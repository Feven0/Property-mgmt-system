@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">GRN Report</h3>
        </strong>

        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>

        <a href="{{ route('grn-report.index') }}" class="btn justify-between btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>

        <form action="{{ route('grn-report.index') }}" method="GET" id="filter-form"
            class="d-flex align-items-center ms-3">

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
                    <th>GRN Number</th>
                    <th>Supplier</th>
                    <th>Total Grand Amount</th>
                    <th>Date</th>
                    <th>Print GRN</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grns as $grn)
                    <tr>
                        <td>
                            <a href="{{ route('grn.show', $grn->grn_unmber) }}">
                                {{ $grn->grn_unmber }}
                            </a>
                        </td>
                        <td>{{ $grn->supplier_name }}</td>
                        <td>{{ number_format($grn->grand_total, 2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($grn->received_date)->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('grn.print', $grn->grn_unmber) }}" class="btn btn-primary btn-sm"
                                target="_blank">
                                <i class="fas fa-print"></i> <!-- Print icon from FontAwesome -->
                                Print
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">
            {{ $grns->links('layouts.partials.pagination') }}
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="grnModal" tabindex="-1" aria-labelledby="grnModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="grnModalLabel">GRN Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Quantity</th>
                            <th>Unit Cost</th>
                            <th>Grand Total</th>
                            <th>Supplier</th>
                        </tr>
                    </thead>
                    <tbody id="grnItems"></tbody>
                </table>
            </div>
        </div>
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

    const urlParams = new URLSearchParams(window.location.search);
    const from_date_param = urlParams.get('from_date') || '{{ $from_date ?? now()->startOfMonth()->format('Y-m-d') }}';
    const to_date_param = urlParams.get('to_date') || '{{ $to_date ?? now()->endOfMonth()->format('Y-m-d') }}';

    const start = moment(from_date_param);
    const end = moment(to_date_param);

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

    </script>
@endpush