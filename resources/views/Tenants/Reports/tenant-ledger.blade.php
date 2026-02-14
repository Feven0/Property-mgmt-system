@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">Tenant Ledger Report</h3>
        </strong>

        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('tenant.ledger.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
  


        <form action="{{ route('tenant.ledger.index') }}" method="GET" id="filter-form" class="d-flex align-items-center ms-3">
            <div class="input-group" style="max-width: 300px;">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search by tenant name" class="form-control" id="tenant-search">
                <button type="submit" class="btn border-0">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                @if (request()->input('search'))
                    <button type="button" class="btn border-0" onclick="window.location='{{ route('tenant.ledger.index') }}'">
                        <i class="fas fa-times" style="color: black;"></i>
                    </button>
                @endif
                <ul id="autocomplete-list" class="list-group position-absolute w-100" style="z-index: 1000; top: 100%; left: 0; max-height: 150px; overflow-y: auto; display: none;"></ul>
            </div>

            <div class="ms-5 fs-6 mt-1">
                <div id="reportrange" style="background: #fff; color: grey; cursor: pointer; padding: 2px; border: 1px solid grey; border-radius: 5px; width: 100%">
                    <i class="fa fa-calendar"></i>&nbsp;
                    <span></span> <i class="fa fa-caret-down"></i>
                </div>
            </div>
        </form>

        <a href="{{ route('tenant-ledger.export', request()->all()) }}" class="btn btn-primary"
            style="margin-left: 80px;">
            Export to Excel
        </a>
    </div>

    <div class="table-responsive mt-3">
        <table class="table">
            <thead class="bg-golden">
                <tr>
                    <th>Invoice ID</th>
                    <th>Tenant Name</th>
                    <th>Amount</th>
                    <th>Document Type</th>
                    <th>Document No</th>
                    <th>Payment Date</th>
                    <th>Approver</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($entries as $entry)
                    <tr>
                        <td>{{ $entry->invoice_id }}</td>
                        <td>{{ $entry->tenant_name }}</td>
                        <td>{{ number_format($entry->amount, 2) }}</td>
                        <td>{{ $entry->document_type }}</td>
                        <td>{{ $entry->document_no }}</td>
                        <td>{{ $entry->payment_date }}</td>
                        <td>{{ $entry->f_name . ' ' . $entry->l_name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">
            {{ $entries->links('layouts.partials.pagination') }}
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

        $('#tenant-search').on('input', function () {
            const query = $(this).val().trim();
            if (query.length < 2) {
                $('#autocomplete-list').hide();
                return;
            }

            $.ajax({
                url: '{{ route("tenant.ledger.autocomplete") }}',
                method: 'GET',
                data: { query: query },
                success: function (data) {
                    $('#autocomplete-list').empty();
                    if (data.length === 0) {
                        $('#autocomplete-list').hide();
                        return;
                    }

                    data.forEach(function (tenant) {
                        const listItem = $('<li>')
                            .addClass('list-group-item list-group-item-action')
                            .text(tenant.full_name)
                            .on('click', function () {
                                $('#tenant-search').val(tenant.full_name);
                                $('#autocomplete-list').hide();
                                $('#filter-form').submit();
                            });
                        $('#autocomplete-list').append(listItem);
                    });

                    $('#autocomplete-list').show();
                }
            });
        });

        $(document).on('click', function (e) {
            if (!$(e.target).closest('#tenant-search').length) {
                $('#autocomplete-list').hide();
            }
        });
    });
</script>
@endpush
