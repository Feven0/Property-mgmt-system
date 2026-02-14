@extends('layouts.app')
@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">Floors</h3>
        </strong>

        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('floor.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
        <a href="{{ route('floor.create') }}" class="btn btn-sm" style="color: black;">
            <i class="fa fa-plus"></i>
        </a>
        <form action="{{ route('floor.index') }}" method="GET" class="d-flex align-items-center ms-3">
            <div class="input-group" style="max-width: 300px;">
                <input type="text" name="search" value="{{ old('search', $search ?? '') }}"
                    placeholder="Search by floor number" class="form-control">
                <button type="submit" class="btn border-0">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                @if (request()->input('search') != '')
                    <button type="button" class="btn border-0" onclick="window.location='{{ route('floor.index') }}'">
                        <i class="fas fa-times" style="color: black;"></i>
                    </button>
                @endif
            </div>
        </form>
    </div>
    <div class="table-responsive mt-3">
    <table class="table">
        <thead class="bg-golden">
            <th>Building Name</th>
            <th>Floor Number</th>
            <th>Total Blocks</th>
            <th>Size in Kare</th>
        </thead>
        <tbody>
            @foreach ($data as $floor)
                <tr>
                    <td class="d-flex">
                        <div class="dropdown">
                            <button class="btn btn-link p-0 text-secondary" type="button"
                                id="dropdownMenuButton{{ $floor->floor_id }}" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $floor->floor_id }}">
                                <li>
                                    <a href="{{ route('floor.edit', $floor->floor_id) }}"
                                        class="dropdown-item text-dark">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="dropdown-item text-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal{{ $floor->floor_id }}">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <p class="ms-3">{{ $floor->building_name ?? 'N/A' }}</p>
                    </td>
                    <td>{{ $floor->floor_number }}</td>
                    <td>{{ $floor->total_blocks }}</td>
                    <td>{{ $floor->size_in_kare }}</td>
                </tr>

                <div class="modal fade" id="deleteModal{{ $floor->floor_id }}" tabindex="-1" role="dialog"
                    aria-labelledby="deleteModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-body p-0">
                                <div class="card card-plain">
                                    <div class="card-body pb-6">
                                        <h5>Are you sure you want to delete this floor?</h5>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <form action="{{ route('floor.destroy', $floor->floor_id) }}" method="POST">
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
            {{ $data->links('layouts.partials.pagination') }} 
        </div>
</div>


</div>
@endsection