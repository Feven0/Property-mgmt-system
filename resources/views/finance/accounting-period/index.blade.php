@extends('layouts.app')

@section('content')

@can('accounting-period-create')

    <div class="row m-3">
        <div class="col-12">
            <div class="card bg-white shadow-sm p-4">

                <div class="d-flex align-items-center mb-3">
                    <h4>Accounting Period List</h4>
                    <div>
                      
                        <a href="{{ route('home') }}" class="btn btn-sm ms-2">
                            <i class="fa fa-arrow-left"></i>
                        </a>
                        <a href="{{ route('accountingperiod.index') }}" class="btn btn-sm ms-2">
                            <i class="fa fa-redo"></i>
                        </a>
                        <a href="{{ route('accountingperiod.create') }}" class="btn btn-sm ">
                            <i class="fa fa-plus"></i>
                        </a>
                    </div>
                    <form action="{{ route('accountingperiod.index') }}" method="GET"
                        class="d-flex align-items-center ms-3">
                        <div class="input-group" style="max-width: 300px;">
                            <input type="text" name="search" value="{{ old('search', request()->input('search')) }}"
                                placeholder="Search by Name or Year" class="form-control">
                            <button type="submit" class="btn border-0">
                                <i class="fas fa-search" style="color: black;"></i>
                            </button>
                            @if (request()->input('search'))
                                <button type="button" class="btn border-0"
                                    onclick="window.location='{{ route('accountingperiod.index') }}'">
                                    <i class="fas fa-times" style="color: black;"></i>
                                </button>
                            @endif
                        </div>
                    </form>

                </div>

                <div class="table-responsive">
                    @can('accounting-period-list')
                    <table class="table table-hover align-items-center mb-0">
    <thead class="bg-dark text-white">
        <tr>
            <th class="p-0"></th>
            <th class="text-uppercase text-xs font-weight-bold px-2">Name</th>
            <th class="text-uppercase text-xs font-weight-bold px-2">Year</th>
            <th class="text-uppercase text-xs font-weight-bold px-2">Year Start Date</th>
            <th class="text-uppercase text-xs font-weight-bold px-2">Year End Date</th>
            <th class="text-uppercase text-xs font-weight-bold px-2">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($accountingperiod as $key => $accountingperiods)
            <tr>
                <td class="ps-0 pe-0">
                    <div class="dropdown">
                                <button class="btn btn-link p-0 text-secondary " type="button"
                                    id="dropdownMenuButton{{ $accountingperiods->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>

                          
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $accountingperiods->id }}">
                                @can('accounting-period-list')    
                                <li>
                                        <a href="{{ route('accountingperiod.show', $accountingperiods->id) }}" class="dropdown-item text-secondary">
                                            <i class="fas fa-eye"></i> Show
                                        </a>
                                    </li>
                                    @endcan
                                    @can('accounting-period-edit')

                                    <li>
                                        <a href="{{ route('accountingperiod.edit', $accountingperiods->id) }}" class="dropdown-item text-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </li>
                                    @endcan
                                    @can('accounting-period-delete')
                                    <li>
                                    <a href="#" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal{{ $accountingperiods->id }}"
                                    class="dropdown-item">
                                    <i class="fas fa-trash text-danger pe-2"></i> Delete
                                </a>
                                    </li>
                                    @endcan
                                </ul>
                            </div>
                </td>

                <td>{{ $accountingperiods->name }}</td>
                <td>{{ $accountingperiods->year }}</td>
                <td>{{ date('M-d-Y', strtotime($accountingperiods->year_start_date)) }}</td>
                <td>{{ date('M-d-Y', strtotime($accountingperiods->year_end_date)) }}</td>
                <td>{{ $accountingperiods->is_current_year ? 'Current Year' : 'Closed' }}</td>
            </tr>

            <div class="modal fade" id="deleteModal{{ $accountingperiods->id }}" tabindex="-1"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-md">
                    <div class="modal-content">
                        <div class="modal-body">
                            <h5>Are you sure you want to delete
                                <strong>{{ $accountingperiods->name }}</strong> Accounting Period?</h5>
                        </div>
                        <div class="modal-footer">
                            <form action="{{ route('accountingperiod.destroy', $accountingperiods->id) }}"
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
        @endforeach
    </tbody>
</table>

                    @endcan
                </div>

            </div>
        </div>
    </div>
@endcan

@endsection