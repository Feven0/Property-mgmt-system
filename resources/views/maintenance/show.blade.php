@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="col">
        <div class="d-flex align-items-center mb-4">
            <h4 class="me-3 mt-4">Maintenance Request Details</h4>
            <a href="{{ route('maintenance_requests.index') }}" class="btn btn-sm me-2 mt-4" style="color: black;">
                <i class="fa fa-arrow-left"></i>
            </a>
            <a href="{{ route('maintenance_requests.show', $maintenanceRequest->request_id) }}" class="btn btn-sm mt-4"
                style="color: black;">
                <i class="fa fa-redo"></i>
            </a>
        </div>

        <div class="mb-3">
            <strong>Tenant Name:</strong> {{ $maintenanceRequest->tenant_full_name }}
        </div>
        <div class="mb-3">
            <strong>Description:</strong> {{ $maintenanceRequest->description }}
        </div>
        <div class="mb-3">
            <strong>Status:</strong>
            @if($maintenanceRequest->status === 'pending')
                <span class="badge bg-primary">Pending</span>
                @can('maintenance-approve')
                <a href="#"  data-bs-toggle="modal"
                data-bs-target="#approveModal{{ $maintenanceRequest->request_id }}" class="btn btn-sm btn-success ">
                Approve
             </a>
             @endcan
            
                <div class="modal fade" id="approveModal{{ $maintenanceRequest->request_id }}" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                   <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                       <div class="modal-content d-flex p-3">
                           <div class="modal-body p-0">
                <form action="{{ route('maintenance_requests.approve', $maintenanceRequest->request_id) }}" method="POST"
                    class="mt-2">
                    @csrf
                    <label for="">Maintainer</label>
                    <select name="maintainer_id" class="form-control form-select" id="maintainers" required>
                        @foreach ($employees as $t)
                            <option value={{$t->id}}>{{$t->name}}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary mt-3  ">
                        Assign & Approve
                    </button>
                </form>
                           </div>
                       </div>
                   </div>
                </div>
            @elseif($maintenanceRequest->status === 'in_progress')
                <span class="badge bg-warning">In Progress</span>
                <form action="{{ route('maintenance_requests.complete', $maintenanceRequest->request_id) }}" method="POST"
                    class="mt-2">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        Mark as Completed
                    </button>
                </form>
            @else
                <span class="badge bg-success">{{ $maintenanceRequest->status }}</span>
            @endif
        </div>
        <div class="mb-3">
            <strong>Maintenance Type:</strong> 
            @foreach (config('enums.maintenance_request_types') as  $key=> $value)
                            @if($key ==  $maintenanceRequest->maintenance_request_types)
                            {{ $value }}
                            @endif
                        @endforeach
        </div>
        <div class="mb-3">
            <strong>Request Date:</strong> {{ $maintenanceRequest->request_date }}
        </div>
        <div class="mb-3">
            <strong>Completion Date:</strong> {{ $maintenanceRequest->completion_date ?? 'Pending' }}
        </div>
        <div class="mb-3">
            <strong>Building:</strong> {{ $maintenanceRequest->building_name }}
        </div>
        <div class="mb-3">
            <strong>Floor Number:</strong> {{ $maintenanceRequest->floor_number }}
        </div>
        <div class="mb-3">
            <strong>Block Number:</strong> {{ $maintenanceRequest->block_number }}
        </div>
        <div class="mb-3">
            <strong>Maintainer:</strong> {{ $maintainer->f_name }}{{ $maintainer->l_name }}
            @if (auth()->user()->hasRole('maintainer') && $maintenanceRequest->status != 'completed')
            @can('siv-create')
            <a href="{{route('siv-create', $maintenanceRequest->request_id)}}" class="btn btn-sm btn-primary float-end">
                Request A Store Issue 
           </a>
            @endcan
        @endif
        </div>
    </div>
</div>
@endsection
