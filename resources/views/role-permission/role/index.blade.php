@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="mb-0 me-3">Roles</h3>
        </strong>
        <a href="{{ route('permissions.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>

        <a href="{{ route('roles.create') }}" class="btn ms-2 p-0 me-3">
            <i class="fas fa-plus"></i>
        </a>
        <a href="{{ route('roles.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>

        <!-- Add Search Form -->
        <form action="{{ route('roles.index') }}" method="GET" class="d-flex align-items-center ms-3">
            <div class="input-group" style="max-width: 300px;">
                <input type="text" name="search" value="{{ old('search', $search ?? '') }}" placeholder="Search roles" class="form-control">
                <button type="submit" class="btn border-0">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                @if (request()->input('search') != '')
                    <button type="button" class="btn border-0" onclick="window.location='{{ route('roles.index') }}'">
                        <i class="fas fa-times" style="color: black;"></i>
                    </button>
                @endif
            </div>
        </form>
    </div>

    <div class="mt-4">
        @if($roles->isEmpty())
            <p>No roles available.</p>
        @else
            <ul class="list-group">
                @foreach ($roles as $role)
                    <li class="list-group-item d-flex align-items-center">
                        <div class="dropdown me-0">
                            <button class="btn btn-sm" type="button" id="dropdownMenuButton{{ $role->id }}"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $role->id }}">
                                <li>
                                    <a href="{{ route('roles.edit', $role->id) }}" class="dropdown-item">
                                        <i class="fas fa-pen"></i> Edit
                                    </a>
                                </li>
                                <li>
                                    <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                        {{ $role->name }}
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection
