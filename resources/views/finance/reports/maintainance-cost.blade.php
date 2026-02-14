@extends('layouts.app')
@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h4 class="me-3 mb-0">Maintenance Cost Report</h4>
        </strong>
        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('maintainance-cost') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
       
        <div>
            <form action="{{ route('maintenance_requests.index') }}" method="GET" id="filter-form"
                class="d-flex align-items-center ms-3">
                
                <!-- Date range filter -->
                <div class="ms-5 fs-6 mt-1">
                    <div id="reportrange"
                        style="background: #fff; color: grey; cursor: pointer; padding: 2px; border: 1px solid grey; border-radius: 5px; width: 100%">
                        <i class="fa fa-calendar"></i>&nbsp;
                        <span></span> <i class="fa fa-caret-down"></i>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive mt-3">
        <table class="table">
            <thead class="thead">
                <th>SIV No.</th>
                <th>Item</th>
                <th>Quantity</th>
                <th>Avg. Cost</th>
                <th>Total Cost</th>
                <th>Date</th>
            </thead>
            <tbody>
                @foreach ($data as $d)
                    <tr>
                        <td>{{$d->siv_number}}</td>
                        <td>{{$d->description}}</td>
                        <td>{{$d->quantity}}</td>
                        <td>{{$d->average_cost}}</td>
                        <td>{{number_format($d->average_cost*$d->quantity,2)}}</td>
                        <td>{{$d->issue_date}}</td>
                    </tr>
                @endforeach
            </tbody>
            {{ $data->links('layouts.partials.pagination') }} 
        </table>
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
    </script>
@endpush