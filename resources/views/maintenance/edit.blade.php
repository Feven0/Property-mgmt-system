@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong><h3 class="me-3 mb-0">Edit Maintenance Request</h3></strong>
        <a href="{{ route('maintenance_requests.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('maintenance_requests.edit', $maintenanceRequest->request_id) }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
    </div>
    
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('maintenance_requests.update', $maintenanceRequest->request_id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="row mt-3">
        <div class="col-md-6 mt-3">
            <label class="form-label">Request Type</label>
            <select name="maintenance_request_types" class="form-control" required>
                <option value="">Select Request Type</option>
                @foreach (config('enums.maintenance_request_types') as $key => $type)
                    <option value="{{ $key }}" {{ $maintenanceRequest->maintenance_request_types == $key ? 'selected' : '' }}>
                        {{ $type }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-12 mt-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="5" required>{{$maintenanceRequest->description}} </textarea>
        </div>
        <div class="col-md-12 mt-3">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </div>
</form>


</div>
@endsection
