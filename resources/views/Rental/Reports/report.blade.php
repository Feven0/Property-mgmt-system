@extends('layouts.app')
@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">Rental Income Report</h3>
        </strong>

        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('rental.reports') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>

        

        <form action="{{ route('rental.reports') }}" method="GET" id="filter-form"
            class="d-flex align-items-center ms-3">
            <select name="building_id" id="building-filter" class="form-select me-2" style="width: 200px;">
                <option value="">All Buildings</option>
                @foreach($buildings as $building)
                    <option value="{{ $building->id }}" {{ $building->id == $buildingId ? 'selected' : '' }}>
                        {{ $building->name }}
                    </option>
                @endforeach
            </select>

            <div class="input-group" style="max-width: 300px; position: relative;">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search by tenant name"
                    class="form-control" id="tenant-search">
                <button type="submit" class="btn border-0">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                @if (request()->input('search'))
                    <button type="button" class="btn border-0" onclick="window.location='{{ route('rental.reports') }}'">
                        <i class="fas fa-times" style="color: black;"></i>
                    </button>
                @endif

                <ul id="autocomplete-list" class="list-group position-absolute w-100"
                    style="z-index: 1000; top: 100%; left: 0; max-height: 150px; overflow-y: auto;"></ul>
            </div>


        </form>
        <div class="ms-5 fs-6 mt-1">
                    <div id="reportrange"
                        style="background: #fff;color:grey; cursor: pointer; hieght:3vh; padding:2px; border:1px solid  grey;border-radius: 5px;  width: 100%">
                        <i class="fa fa-calendar "></i>&nbsp;
                        <span class="text-" style="color: :grey ; padding:2px -2px 2px 2px "></span> <i class="fa fa-caret-down"></i>
                    </div>
                </div>
    </div>

    <div class="table-responsive mt-3">
        <table class="table">
            <thead class="bg-golden">
                <tr>
                    <th>Tenant Name</th>
                    <th>Building</th>
                    <th>Floor</th>
                    <th>Block</th>
                    <th>Total Amount</th>
                    <th>Paid Amount</th>
                    <th>Invoice Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reports as $rental)
                    <tr>
                        <td>{{ $rental->tenant_name }}</td>
                        <td>{{ $rental->building_name }}</td>
                        <td>{{ $rental->floor_name }}</td>
                        <td>{{ $rental->block_name }}</td>
                        <td>{{ number_format($rental->total_amount, 2) }}</td>
                        <td>{{ number_format($rental->paid_amount, 2) }}</td>
                        <td>{{ $rental->payment_date }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">
    {{ $reports->links('layouts.partials.pagination') }}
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
        });

        $(document).on('click', function (e) {
            if (!$(e.target).closest('#tenant-search').length) {
                $('#autocomplete-list').hide();
            }
        });
    });
</script>

<script>
 document.addEventListener('DOMContentLoaded', function () {
    const tenantInput = document.getElementById('tenant-search');
    const autocompleteList = document.getElementById('autocomplete-list');
    const filterForm = document.getElementById('filter-form');

    tenantInput.addEventListener('input', function () {
        const query = this.value.trim();
        if (query.length < 2) {
            autocompleteList.style.display = 'none';
            return;
        }

        fetch(`/api/tenants?query=${query}`)
            .then(response => response.json())
            .then(data => {
                autocompleteList.innerHTML = '';
                if (data.length === 0) {
                    autocompleteList.style.display = 'none';
                    return;
                }
                data.forEach(tenant => {
                    let listItem = document.createElement('li');
                    listItem.textContent = tenant.full_name;
                    listItem.className = 'list-group-item list-group-item-action';
                    listItem.style.cursor = 'pointer';
                    listItem.addEventListener('click', function () {
                        tenantInput.value = tenant.full_name;  
                        autocompleteList.innerHTML = '';  
                        autocompleteList.style.display = 'none';  
                        filterForm.submit();  
                    });
                    autocompleteList.appendChild(listItem);
                });
                autocompleteList.style.display = 'block';
            });
    });

    document.addEventListener('click', function (e) {
        if (!tenantInput.contains(e.target) && !autocompleteList.contains(e.target)) {
            autocompleteList.style.display = 'none';
        }
    });
});


        const buildingFilter = document.getElementById('building-filter');
        const filterForm = document.getElementById('filter-form');

        buildingFilter.addEventListener('change', function () {
            filterForm.submit();
        });
</script>
@endpush