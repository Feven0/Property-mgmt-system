@extends('layouts.app')

@section('content')
@can('view-employees')

    <div class="card m-2">
        <div class="d-flex justify-content-between align-items-center m-3">
            <div class="d-flex align-items-center">
                <strong>
                    <h3 class="me-3 mb-0">Employees</h3>
                </strong>
                <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
                    <i class="fa fa-arrow-left"></i>
                </a>
                <a href="{{ route('employees.index') }}" class="btn btn-sm me-2" style="color: black;">
                    <i class="fa fa-redo"></i>
                </a>
                <a href="{{ route('employees.create') }}" class="btn btn-sm" style="color: black;">
                    <i class="fa fa-plus"></i>
                </a>
                <form action="{{ route('employees.index') }}" method="GET" class="d-flex align-items-center ms-3">
                    <div class="input-group" style="max-width: 300px;">
                        <input type="text" name="search" value="{{ old('search', $search ?? '') }}"
                            placeholder="Search by name" class="form-control">
                        <button type="submit" class="btn border-0">
                            <i class="fas fa-search" style="color: black;"></i>
                        </button>
                        <button type="button" class="btn border-0"
                            onclick="window.location='{{ route('employees.index') }}'">
                            <i class="fas fa-times" style="color: black;"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-responsive w-100">
            <thead>
                <tr>
                    <th style="background-color: goldenrod; color: white;"></th>
                    <th style="background-color: goldenrod; color: white;">Full Name</th>
                    <th style="background-color: goldenrod; color: white;">Email</th>
                    <th style="background-color: goldenrod; color: white;">Phone Number</th>
                    <th style="background-color: goldenrod; color: white;">Employment Date</th>
                    <th style="background-color: goldenrod; color: white;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $employee)
                    <tr>
                        <td class="actions">
                            <div class="dropdown">
                                <button class="btn btn-link p-0 text-secondary" type="button"
                                    id="dropdownMenuButton{{ $employee->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $employee->id }}">
                                    <li>
                                        <a href="{{ route('employees.show', $employee->id) }}"
                                            class="dropdown-item text-secondary">
                                            <i class="fas fa-eye"></i> Show
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('employees.edit', $employee->id) }}"
                                            class="dropdown-item text-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </li>
                                    <li>
                                        <button type="button" class="dropdown-item text-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteModal{{ $employee->id }}">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </td>
                        <td>{{ $employee->f_name }} {{ $employee->l_name }}</td>
                        <td>{{ $employee->email }}</td>
                        <td>{{ $employee->phone }}</td>
                        <td>{{ $employee->employment_date ?? 'N/A' }}</td>
                        <td>
                            <span class="badge {{ $employee->status == 1 ? 'bg-success' : 'bg-danger' }}">
                                {{ $employee->status == 1 ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>

                    <!-- Delete Confirmation Modal -->
                    <div class="modal fade" id="deleteModal{{ $employee->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $employee->id }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="deleteModalLabel{{ $employee->id }}">Confirm Deletion</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to delete this employee? This action cannot be undone.
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>
@endcan
@endsection
