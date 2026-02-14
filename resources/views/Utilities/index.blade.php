@extends('layouts.app')
@section('content')
<div class="row card m-3">

    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">Utilities</h3>
        </strong>

        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('utilities.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
        <a href="{{ route('utilities.create') }}" class="btn btn-sm" style="color: black;">
            <i class="fa fa-plus"></i>
        </a>
        <form action="{{ route('utilities.index') }}" method="GET" id="filter-form" class="d-flex align-items-center ms-3">
            <div class="input-group" style="max-width: 300px; position: relative;">
                <input type="text" id="utility-search" name="search" value="{{ old('search', $search ?? '') }}"
                    placeholder="Search by type or building" class="form-control">
                <button type="submit" class="btn border-0">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                @if (request()->input('search'))
                    <button type="button" class="btn border-0" onclick="window.location='{{ route('utilities.index') }}'">
                        <i class="fas fa-times" style="color: black;"></i>
                    </button>
                @endif
                <ul id="autocomplete-list" class="list-group position-absolute w-100"
                    style="z-index: 1000; top: 100%; left: 0; max-height: 150px; overflow-y: auto;"></ul>
            </div>
        </form>
    </div>

    <div class="table-responsive mt-3">
        <table class="table">
            <thead class="bg-golden">
                <tr>
                <th></th>
                    <th>Utility Type</th>
                    <th>Amount</th>
                    <th>Building</th>
                    <th>Month</th>
                    <th>Year</th>
                    <th>Remark</th>
                    
                </tr>
            </thead>
            <tbody>
                @foreach ($utilities as $utility)
                    <tr>
                    <td>
                            <div class="dropdown">
                                <button class="btn btn-link p-0 text-secondary" type="button"
                                    id="dropdownMenuButton{{ $utility->id }}" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $utility->id }}">
                                    <li>
                                        <a href="{{ route('utilities.edit', $utility->id) }}"
                                            class="dropdown-item text-dark">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item text-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $utility->id }}">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                        <td>{{ $utility->utility_type }}</td>
                        <td>{{ $utility->amount }}</td>
                        <td>{{ $utility->building_name ?? 'N/A' }}</td>
                        <td>{{ $utility->month_name ?? 'N/A' }}</td>
                        <td>{{ $utility->year_name ?? 'N/A' }}</td>
                        <td>{{ $utility->remark }}</td>
                        
                    </tr>
                    <div class="modal fade" id="deleteModal{{ $utility->id }}" tabindex="-1" role="dialog"
                        aria-labelledby="deleteModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                            <div class="modal-content">
                                <div class="modal-body p-0">
                                    <div class="card card-plain">
                                        <div class="card-body pb-6">
                                            <h5>Are you sure you want to delete this utility?</h5>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <form action="{{ route('utilities.destroy', $utility->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
        
    </div>
</div>
@endsection
