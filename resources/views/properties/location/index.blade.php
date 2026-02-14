@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">Store Locations</h3>
        </strong>

        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
       
        <a href="{{ route('locations.create') }}" class="btn btn-sm" style="color: black;">
            <i class="fa fa-plus"></i>
        </a>
        <form action="{{ route('locations.index') }}" method="GET" class="d-flex align-items-center ms-3">
            <div class="input-group" style="max-width: 300px;">
                <input type="text" name="search" value="{{ old('search', request()->input('search')) }}"
                       placeholder="Search by code or description" class="form-control">
                <button type="submit" class="btn border-0">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                @if (request()->input('search'))
                    <button type="button" class="btn border-0"
                            onclick="window.location='{{ route('locations.index') }}'">
                        <i class="fas fa-times" style="color: black;"></i>
                    </button>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive mt-3">
        <table class="table">
            <thead class="bg-golden">
                <tr>
                    <th>Actions</th>
                    <th>Code</th>
                    <th>Description</th>
                    <th>Status</th>
                   
                </tr>
            </thead>
            <tbody>
                @foreach ($storelocation as $location)
                    <tr>
                        <td class="d-flex">
                            <div class="dropdown">
                                <button class="btn btn-link p-0 text-secondary" type="button"
                                        id="dropdownMenuButton{{ $location->id }}" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $location->id }}">
                                    <li>
                                        <a href="{{ route('locations.edit', $location->id) }}"
                                           class="dropdown-item text-dark">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item text-danger"
                                           data-bs-toggle="modal"
                                           data-bs-target="#deleteModal{{ $location->id }}">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                        <td>{{ $location->code }}</td>
                        <td>{{ $location->description }}</td>
                        <td>{{ $location->is_active ? 'Active' : 'Inactive' }}</td>
                        
                    </tr>

                    <!-- Delete Modal -->
                    <div class="modal fade" id="deleteModal{{ $location->id }}" tabindex="-1" role="dialog"
                         aria-labelledby="deleteModalLabel{{ $location->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                            <div class="modal-content">
                                <div class="modal-body p-0">
                                    <div class="card card-plain">
                                        <div class="card-body pb-6">
                                            <h5>Are you sure you want to delete this store location?</h5>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <form action="{{ route('locations.destroy', $location->id) }}" method="POST">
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
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $storelocation->links() }}
    </div>
</div>
@endsection