@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">Purchase Requests</h3>
        </strong>
        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('purchase_requests.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
        <a href="{{ route('purchase_requests.create') }}" class="btn btn-sm" style="color: black;">
            <i class="fa fa-plus"></i>
        </a>
    </div>

    <div class="table-responsive mt-3">
        <table class="table">
            <thead class="bg-golden">
                <tr>
                    <th></th>
                    <th>Date of request</th>
                    <th>Purchase ID</th>

                    <th>Status</th>
                    <th>Requester</th>
                    <th>Approver</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purchaseRequests as $request)
                    <tr>
                        <td class="d-flex">
                            <div class="dropdown">
                                <button class="btn btn-link p-0 text-secondary" type="button"
                                    id="dropdownMenuButton{{ $request->id }}" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $request->id }}">
                                    @if ($request->status !== 'Converted')
                                    @if ($request->status == 'Pending')
                                        
                                    
                                        <li>
                                            <a href="{{ route('purchase_requests.edit', $request['id']) }}" class="dropdown-item text-dark">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $request->id }}">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </li>
                                        @endif
                                        @if ($request->status == 'Pending')                                            
                                        @can('finance-approve')                                      
                                            <li>
                                                <a href="{{ route('purchase_requests.approve', $request->id) }}" class="dropdown-item text-success">
                                                    <i class="fas fa-check"></i>Finance Approve
                                                </a>
                                            </li>
                                    
                                            <li>
                                                <a href="{{ route('purchase_requests.reject', $request->id) }}" class="dropdown-item text-danger">
                                                    <i class="fas fa-times"></i>Finance Reject
                                                </a>
                                            </li>
                                            @endcan
                                            @endif
                                            @if (auth()->user()->can('owner-approve') || $request->status == 'finance_approved')
                                            <li>
                                                <form action="{{ route('purchase_requests.ownerApprove', $request->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item text-success">
                                                        <i class="fas fa-thumbs-up"></i> Owner Approve
                                                    </button>
                                                </form>
                                            </li>
                                        @endif


                                            @if ($request->status === 'owner_approved')
                                                <li>
                                                    <a href="{{ route('purchase_requests.makeOrder', $request->id) }}" class="dropdown-item text-secondary">
                                                        <i class="fas fa-check"></i> Make Order
                                                    </a>
                                                </li>
                                            @endif
                                    @endif
                                </ul>
                            </div>
                        </td>
                        <td>{{ $request->request_date }} </td>
                        <td>
                        <a href="{{ route('purchase_requests.show', $request->id) }}">
                    P-{{ $request->id }}
                </a>
                        </td>
                        <td>
                            @if ($request->status === 'Pending')
                                <span class="badge bg-primary">{{ $request->status }}</span>
                            @elseif ($request->status === 'Approved')
                                <span class="badge bg-success">{{ $request->status }}</span>
                            @elseif ($request->status === 'Rejected')
                                <span class="badge bg-danger">{{ $request->status }}</span>
                            @else
                                <span class="badge bg-secondary">{{ $request->status }}</span>
                            @endif
                        </td>
                        <td>{{ $request->requester_name }}</td>
                        <td>{{ $request->approver_name ?? 'N/A' }}</td>

                                <!-- Delete Modal -->
                        <div class="modal fade" id="deleteModal{{ $request->id }}" tabindex="-1" aria-labelledby="deleteModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to delete this Purchase Request?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <form action="{{ route('purchase_requests.destroy', $request->id) }}" method="POST">
                                        @csrf
                                            @method('DELETE') 
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>


                                    </div>
                                </div>
                            </div>
                        </div>

                    </tr>
                @endforeach
            </tbody>
        </table>


    </div>
</div>
@endsection