@extends('layouts.app')

@section('content')
<div class="row card m-3 me-3">
    <div class="card-header d-flex align-items-center me-3" style="background-color: transparent;">
        <h4 class="mb-0 me-5">Permissions | Roles | Users</h4>
        <div class="d-flex align-items-center">
            <a href="{{ route('roles.create') }}" class="btn btn-sm me-3 text-dark d-flex align-items-center ">
                <i class="fas fa-plus me-2"></i> <span>Create New Role</span>
            </a>
            <a href="{{ route('permissions.create') }}"
                class="btn btn-sm me-3 text-dark d-flex align-items-center ms-2">
                <i class="fas fa-plus me-2"></i> <span>Create New Permission</span>
            </a>
            <a href="{{ route('users.index') }}" class="btn btn-sm text-dark d-flex align-items-center ms-2">
                <i class="fas fa-user-cog me-2"></i> <span>Manage Users</span>
            </a>
        </div>
    </div>

    <div class="card-body">
        <form action="{{ route('permissions.index') }}" method="GET" class="d-flex align-items-center mb-4">
            <div class="input-group" style="max-width: 300px;">
                <input type="text" name="search" value="{{ old('search', $search ?? '') }}" placeholder="Search permissions or roles" class="form-control">
                <button type="submit" class="btn border-0">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                @if (request()->input('search') != '')
                    <button type="button" class="btn border-0" onclick="window.location='{{ route('permissions.index') }}'">
                        <i class="fas fa-times" style="color: black;"></i>
                    </button>
                @endif
            </div>
        </form>

        <h4>Permissions List</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Permission Name</th>
                </tr>
            </thead>
            <tbody>
                @forelse($permissions as $permission)
                    <tr>
                        <td class="d-flex align-items-center">
                            <div class="dropdown me-2">
                                <button class="btn btn-link p-0 text-secondary" type="button"
                                    id="dropdownMenuButton{{ $permission->id }}" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $permission->id }}">
                                    <li>
                                        <a href="{{ route('permissions.edit', $permission->id) }}"
                                            class="dropdown-item text-dark">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </li>
                                    <li>
                                        <form action="{{ route('permissions.destroy', $permission->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                            <span>{{ $permission->name }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="text-center">No permissions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <h4 class="mt-4">Roles and Their Permissions</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Role Name</th>
                    <th>Permissions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $role)
                    <tr>
                        <td class="d-flex align-items-center">
                            <div class="dropdown me-2">
                                <button class="btn btn-link p-0 text-secondary" type="button"
                                    id="dropdownMenuButtonRole{{ $role->id }}" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButtonRole{{ $role->id }}">
                                    <li>
                                        <a href="{{ route('roles.edit', $role->id) }}" class="dropdown-item text-dark">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </li>
                                    <li>
                                        <form action="{{ route('roles.destroy', $role->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                            <span>{{ $role->name }}</span>
                        </td>
                        <td>
                            @forelse($role->permissions as $permission)
                                {{ $permission->name }}@if(!$loop->last), @endif
                            @empty
                                <em>No permissions assigned</em>
                            @endforelse
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center">No roles found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
