

@extends('layouts.app')

@section('content')

<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">Activity Log</h3>
        </strong>

        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('activitylog.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>

        <form action="{{ route('activitylog.index') }}" method="GET" class="d-flex align-items-center ms-3">
            <div class="input-group" style="max-width: 300px;">
                <input type="search" name="search" value="{{ request()->input('search') }}" placeholder="Search by name"
                    class="form-control" aria-label="Search by name" onchange="this.form.submit()">
                <button type="submit" class="btn border-0" aria-label="Search">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                <button type="button" class="btn border-0" onclick="window.location='{{ route('activitylog.index') }}'"
                    aria-label="Clear search">
                    <i class="fas fa-times" style="color: black;"></i>
                </button>
            </div>

            <div class="input-group ms-3" style="max-width: 300px;">
                <select name="users" class="form-select" aria-label="Select User" onchange="this.form.submit()">
                    <optgroup label="Users">
                        <option value="">Select User</option>
                        <option value="{{ route('activitylog.index') }}?users=all" {{ request('users') == 'all' ? 'selected' : '' }}>All Users</option>
                        @foreach ($users as $value)
                            <option value="{{ route('activitylog.index') }}?users={{ $value->id }}">{{ $value->name }}</option>
                        @endforeach
                    </optgroup>
                </select>
            </div>
        </form>
    </div>

    <div class="table-responsive mt-3">
        <table class="table">
            <thead class="bg-golden">
                <tr>
                  
                    <th>Date</th>
                    <th>Log Name</th>
                    <th>Action Type</th>
                    <th>Subject</th>
                    <th>User Id</th>
                    <th>Log Detail</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $activitylog)
                    <tr>
                        <td class="d-flex">
                            <div class="dropdown">
                                <button class="btn btn-link p-0 text-secondary" type="button"
                                    id="dropdownMenuButton{{ $activitylog->id }}" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $activitylog->id }}">
                                    <li>
                                        <a href="{{ route('activitylog.show', $activitylog->id) }}"
                                            class="dropdown-item text-dark">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </li>
                                    <!-- Additional actions can be added here -->
                                </ul>
                            </div>
                            <p class="ms-3">{{ $activitylog->created_at }}</p>
                        </td>
                        <td>{{ $activitylog->log_name }}</td>
                        <td>{{ $activitylog->description }}</td>
                        <td>{{ $activitylog->subject_type }}</td>
                        <td>{{ $activitylog->name }}</td>
                        <td>{{ Str::limit($activitylog->properties, 20) }}</td>
                        <td class="text-end">
                            <a href="{{ route('activitylog.show', $activitylog->id) }}">
                                <i class="fas fa-eye text-info"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
  