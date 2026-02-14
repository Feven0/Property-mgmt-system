@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h4 class="me-3 mb-0">Maintenance Requests</h4>
        </strong>
        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('maintenance_requests.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
        @can('maintenance-create')
            <a href="{{ route('maintenance_requests.create') }}" class="btn btn-sm me-5" style="color: black;">
                <i class="fa fa-plus"></i>
            </a>
        @endcan

        <div>
            <form action="{{ route('maintenance_requests.index') }}" method="GET" id="filter-form"
                class="d-flex align-items-center ms-3">
                <div class="input-group" style="max-width: 300px; position: relative;">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search by tenant name"
                    class="form-control" id="tenant-search">
                <button type="submit" class="btn border-0">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                @if (request()->input('search'))
                    <button type="button" class="btn border-0" onclick="window.location='{{ route('maintenance_requests.index') }}'">
                        <i class="fas fa-times" style="color: black;"></i>
                    </button>
                @endif

                <ul id="autocomplete-list" class="list-group position-absolute w-100"
                    style="z-index: 1000; top: 100%; left: 0; max-height: 150px; overflow-y: auto;"></ul>
            </div>



                <!-- Status filter -->
                <div class="ms-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress
                        </option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed
                        </option>
                    </select>
                </div>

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
            <thead class="bg-golden">
                <tr>
                    <th>Tenant</th>
                    <th>Maintenance Type</th>
                    <th>Building</th>
                    <th>Floor Number</th>
                    <th>Block Number</th>
                    <th>Request Date</th>
                    <th>Completion Date</th>
                    <th>Description</th>
                    <th>Maintainer</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($maintenanceRequests as $request)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="dropdown me-2">
                                <button class="btn btn-link p-0 text-secondary" type="button"
                                    id="dropdownMenuButton{{ $request->request_id }}" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu"
                                    aria-labelledby="dropdownMenuButton{{ $request->request_id }}">

                                    @can('maintenance-list')
                                        <li>
                                            <a href="{{ route('maintenance_requests.show', $request->request_id) }}"
                                                class="dropdown-item text-dark">
                                                <i class="fas fa-eye"></i> Show
                                            </a>
                                        </li>
                                    @endcan

                                    @can('maintenance-edit')
                                    @if (auth()->user()->hasRole('admin') || $request->status == 'pending')
                                        <li>
                                            <a href="{{ route('maintenance_requests.edit', $request->request_id) }}"
                                                class="dropdown-item text-dark">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                        </li>
                                        @endcan
                                        @can('maintenance-delete')
                                            @if ($request->status == 'pending')
                                                <li>
                                                    <a href="#" class="dropdown-item text-danger" data-bs-toggle="modal"
                                                        data-bs-target="#deleteModal{{ $request->request_id }}">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </a>
                                                </li>
                                            @endif
                                        @endcan
                                    @endif
                                </ul>
                            </div>
                            {{ $request->tenant_full_name }}
                        </div>
                    </td>
                    <td>@foreach (config('enums.maintenance_request_types') as $key => $value)
                        @if($key == $request->maintenance_request_types)
                            {{ $value }}
                        @endif
                    @endforeach
                    </td>
                    <td>{{ $request->building_name }}</td>
                    <td>{{ $request->floor_number }}</td>
                    <td>{{ $request->block_number }}</td>
                    <td>{{ $request->request_date }}</td>
                    <td>{{ $request->completion_date ?? 'Pending' }}</td>
                    <td>{{ $request->description }}</td>
                    <td>{{ $request->f_name }} {{ $request->l_name }}</td>
                    <td>
                        @if($request->status === 'pending')
                            <span class="badge" style="background-color: #023Eba; color: white;">Pending</span>
                        @elseif($request->status === 'in_progress')
                            <span class="badge" style="background-color: grey; color: white;">In Progress</span>
                        @elseif($request->status === 'completed')
                            <span class="badge" style="background-color: green; color: white;">Completed</span>
                        @elseif($request->status === 'cancelled')
                            <span class="badge" style="background-color: red; color: white;">Cancelled</span>
                        @elseif($request->status === 'on hold')
                            <span class="badge" style="background-color: orange; color: white;">On Hold</span>
                        @else
                            <span class="badge"
                                style="background-color: lightblue; color: black;">{{ $request->status }}</span>
                        @endif
                    </td>
                </tr>

                <div class="modal fade" id="deleteModal{{ $request->request_id }}" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                        <div class="modal-content">
                            <div class="modal-body p-0">
                                <div class="card card-plain">
                                    <div class="card-body pb-6">
                                        <h5>Are you sure you want to delete this maintenance request?</h5>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <form action="{{ route('maintenance_requests.destroy', $request->request_id) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancel</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">
            {{ $maintenanceRequests->links('layouts.partials.pagination') }}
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
        });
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


    </script>
@endpush