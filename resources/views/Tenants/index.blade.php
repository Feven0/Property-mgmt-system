@extends('layouts.app')

@section('content')
@can('view-tenants')


    <div class="card m-2">
        <div class="d-flex justify-content-between align-items-center m-3">
            <div class="d-flex align-items-center">
                <strong>
                    <h3 class="me-3 mb-0">Tenants</h3>
                </strong>

                <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
                    <i class="fa fa-arrow-left"></i>
                </a>
                <a href="{{ route('tenants.index') }}" class="btn btn-sm me-2" style="color: black;">
                    <i class="fa fa-redo"></i>
                </a>
                <a href="{{ route('tenants.create') }}" class="btn btn-sm" style="color: black;">
                    <i class="fa fa-plus"></i>
                </a>
                <form action="{{ route('tenants.index') }}" method="GET" class="d-flex align-items-center ms-3">
                    <div class="input-group" style="max-width: 300px;">
                        <input type="text" name="search" value="{{ old('search', $search ?? '') }}"
                            placeholder="Search by name" class="form-control">
                        <button type="submit" class="btn border-0">
                            <i class="fas fa-search" style="color: black;"></i>
                        </button>

                        <button type="button" class="btn border-0" onclick="window.location='{{ route('tenants.index') }}'">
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
                    <th style="background-color: goldenrod; color: white;">Address</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tenants as $tenant)
                    <tr>
                        <td class="actions">
                            <div class="dropdown">
                                <button class="btn btn-link p-0 text-secondary " type="button"
                                    id="dropdownMenuButton{{ $tenant->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>

                          
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $tenant->id }}">
                                    <li>
                                        <a href="{{ route('tenants.show', $tenant->id) }}" class="dropdown-item text-secondary">
                                            <i class="fas fa-eye"></i> Show
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('tenants.edit', $tenant->id) }}" class="dropdown-item text-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </li>
                                    <li>
                                        <form action="{{ route('tenants.destroy', $tenant->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger"
                                                onclick="return confirm('Are you sure you want to delete this tenant?');">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>

                        <td>{{ $tenant->full_name }}</td>
                        <td>{{ $tenant->email }}</td>
                        <td>{{ $tenant->phone_number }}</td>
                        <td>{{ $tenant->address }}</td>

                    </tr>
                @endforeach
            </tbody>
        </table>


    </div>
@endcan
@endsection