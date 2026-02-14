@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">Item Ledger Entry Report</h3>
        </strong>

        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>

        <a href="{{ route('item-ledger.index') }}" class="btn justify-between btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>


        <form action="{{ route('item-ledger.index') }}" method="GET" id="filter-form"
            class="d-flex align-items-center ms-3">
            <div class="input-group me-3 position-relative" style="max-width: 300px;">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search by item description"
                    class="form-control" id="item-search">
                <button type="submit" class="btn border-0">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                @if (request()->input('search'))
                    <button type="button" class="btn border-0" onclick="window.location='{{ route('item-ledger.index') }}'">
                        <i class="fas fa-times" style="color: black;"></i>
                    </button>
                @endif
                <ul id="autocomplete-list" class="list-group position-absolute"
                    style="display: none; z-index: 1000; width: 100%; top: 100%; left: 0; ms-5;"></ul>

            </div>

            <div class="ms-5 fs-6 mt-1">
                <div id="reportrange"
                    style="background: #fff; color: grey; cursor: pointer; height: 3vh; padding: 2px; border: 1px solid grey; border-radius: 5px; width: 100%">
                    <i class="fa fa-calendar"></i>&nbsp;
                    <span class="text-" style="color: grey; padding: 2px -2px 2px 2px"></span>
                    <i class="fa fa-caret-down"></i>
                </div>
            </div>
        </form>

        <a href="{{ route('item-ledger.export', request()->all()) }}" class="btn btn-primary"
            style="margin-left: 80px;">
            Export to Excel
        </a>

    </div>

    <div class="table-responsive mt-3">
        <table class="table">
            <thead class="bg-golden">
                <tr>
                    <th>Item Description</th>
                    <th>Posting Date</th>
                    <th>Document No</th>
                    <th>Entry Type</th>
                    <th>Document Type</th>
                    <th>Quantity</th>
                    <th>Unit Cost</th>
                    <th>Unit Price</th>
                    <th>Amount Including VAT</th>
                    <th>Location</th>
                    <th>External Document No</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($entries as $entry)
                    <tr>
                        <td>{{ $entry->item_description }}</td>
                        <td>{{ $entry->posting_date }}</td>
                        <td>{{ $entry->document_no }}</td>
                        <td>{{ $entry->entry_type }}</td>
                        <td>{{ $entry->document_type }}</td>
                        <td>{{ $entry->quantity }}</td>
                        <td>{{ $entry->unit_cost }}</td>
                        <td>{{ $entry->unit_price }}</td>
                        <td>{{ $entry->amount_including_vat }}</td>
                        <td>{{ $entry->location_description }}</td>
                        <td>{{ $entry->external_document_number }}</td>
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


            $('#item-search').on('input', function () {
                const query = $(this).val().trim();

                if (query.length < 2) {
                    $('#autocomplete-list').hide();
                    return;
                }

                $.ajax({
                    url: '{{ route("item-ledger.autocomplete") }}',
                    method: 'GET',
                    data: { query: query },
                    success: function (data) {
                        $('#autocomplete-list').empty();
                        if (data.length === 0) {
                            $('#autocomplete-list').hide();
                            return;
                        }

                        data.forEach(function (item) {
                            const listItem = $('<li>')
                                .addClass('list-group-item list-group-item-action')
                                .text(item.description)
                                .data('id', item.id)
                                .on('click', function () {
                                    $('#item-search').val($(this).text());
                                    $('#autocomplete-list').hide();
                                });

                            $('#autocomplete-list').append(listItem);
                        });

                        $('#autocomplete-list').show();
                    },
                    error: function () {
                        $('#autocomplete-list').hide();
                    }
                });
            });

            $(document).on('click', function () {
                $('#autocomplete-list').hide();
            });
        });
    </script>
@endpush