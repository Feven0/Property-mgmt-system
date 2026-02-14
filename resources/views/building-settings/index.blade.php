@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">Building Price Settings</h3>
        </strong>

        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('building-settings.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
        <a href="{{ route('building-settings.create') }}" class="btn btn-sm" style="color: black;">
            <i class="fa fa-plus"></i>
        </a>
        <form action="{{ route('building-settings.index') }}" method="GET" class="d-flex align-items-center ms-3">
            <div class="input-group" style="max-width: 300px;">
                <input type="text" name="search" value="{{ old('search', $search ?? '') }}"
                    placeholder="Search by building name" class="form-control">
                <button type="submit" class="btn border-0">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                @if (request()->input('search') != '')
                    <button type="button" class="btn border-0"
                        onclick="window.location='{{ route('building-settings.index') }}'">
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
                    <th>Building Name</th>
                    <th>Floor</th>
                    <th>Block</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Price per Square Kare</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($buildingSettings as $setting)
                    <tr>
                        <td class="d-flex align-items-center">
                            <div class="dropdown me-2">
                                <button class="btn btn-link p-0 text-secondary" type="button"
                                    id="dropdownMenuButton{{ $setting->id }}" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $setting->id }}">
                                    <li>
                                        <a href="{{ route('building-settings.edit', $setting->id) }}"
                                            class="dropdown-item text-dark">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item text-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $setting->id }}">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            {{ $setting->building_name }}
                        </td>
                        <td>{{ $setting->floor_number }}</td>
                        <td>{{ $setting->block_number }}</td>
                        <td>{{ $setting->start_date }}</td>
                        <td>{{ $setting->end_date }}</td>
                        <td>{{ $setting->price_per_square_kare }}</td>
                    </tr>

                    <!-- Delete Confirmation Modal -->
                    <div class="modal fade" id="deleteModal{{ $setting->id }}" tabindex="-1" role="dialog"
                        aria-labelledby="deleteModalLabel{{ $setting->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <h5>Are you sure you want to delete this setting?</h5>
                                </div>
                                <div class="modal-footer">
                                    <form action="{{ route('building-settings.destroy', $setting->id) }}" method="POST">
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
        <div class="mt-3">
            {{ $buildingSettings->links('layouts.partials.pagination') }} 
        </div>
    </div>
</div>
@endsection
