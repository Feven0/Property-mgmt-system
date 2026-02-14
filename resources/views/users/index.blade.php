@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">Users</h3>
        </strong>

        <a href="{{ route('permissions.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('users.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
        <a href="{{ route('users.create') }}" class="btn btn-sm" style="color: black;">
            <i class="fa fa-plus"></i>
        </a>
        <form action="{{ route('users.index') }}" method="GET" class="d-flex align-items-center ms-3">
            <div class="input-group" style="max-width: 300px;">
                <input type="text" name="search" value="{{ old('search', $search ?? '') }}" placeholder="Search by name or email" class="form-control">
                <button type="submit" class="btn border-0">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                @if (request()->input('search') != '')
                    <button type="button" class="btn border-0" onclick="window.location='{{ route('users.index') }}'">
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
                    <th>Name</th>
                    <th>Email</th>
                    <th>Roles</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td class="d-flex">
                            <div class="dropdown">
                                <button class="btn btn-link p-0 text-secondary" type="button" id="dropdownMenuButton{{ $user->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $user->id }}">
                                    <li>
                                        <a href="{{ route('users.edit', $user->id) }}" class="dropdown-item text-dark">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </li>
                                    <li>
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                            <p class="ms-3">{{ $user->name }}</p>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @foreach ($user->getRoleNames() as $role)
                                {{ $role }}@if (!$loop->last), @endif
                            @endforeach
                        </td>
                        <td>
                            <!-- Actions handled in dropdown above -->
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
