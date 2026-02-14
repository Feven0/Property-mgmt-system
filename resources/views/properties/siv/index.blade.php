@extends('layouts.app')
@section('content')
<div class="row m-3">
    <div class="card py-3">
        <div class="d-lg-flex">
            <div>
                <h5 class="mb-0">Store Issue Vouchers
                    <a href="{{ route('home') }}" class="ms-5 fs-6 mt-1" style="color: black;">
                        <i class="fa fa-arrow-left fa-1x me-3"></i>
                    </a>
                    <a href="{{ route('store-issue.index') }}" class="ms-3 fs-6 mt-1" style="color: black;">
                        <span class="fa fa-redo"></span>

                    </a>
                    @can('siv-create')
                    <a  href="{{ route('store-issue.create') }}" class="ms-4  mt-1 " style="color: black;">
                        <i class="fa fa-plus fa-1x text-lg"></i>
                    </a>
                    @endcan
                  
                </h5>
            </div>          
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <th></th>
                        <th>Requester</th>
                        <th>Request Date</th>
                        <th>SIV</th>
                        <th>Status</th>
                        <th>Approver</th>
                    </thead>
                    <tbody>
                        @foreach ($data as $d)
                            <tr>
                                <td><div class="dropdown">
                                    <button class="btn btn-link p-0 text-secondary " type="button"
                                        id="dropdownMenuButton{{ $d->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
    
                              
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $d->id }}">
                                        <li>
                                            <a href="{{ route('store-issue.show', $d->id) }}" class="dropdown-item text-secondary">
                                                <i class="fas fa-eye"></i> Show
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('store-issue.edit', $d->id) }}" class="dropdown-item text-warning">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" id="deleteContact" class="dropdown-item text-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#exampleModaledelete{{ $d->id }}"
                                            data-id="{{ $d->id }}">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>                    
                                        </li>
                                    </ul>
                                </div>
                            </td>
                                <td>{{$d->name}}</td>
                                <td>{{$d->issue_date}}</td>
                                <td>{{$d->siv_number}}</td>
                                <td>{{$d->approver_id == null ? 'pending' : 'approved'}}</td>
                                <td>{{$d->approver_id == null ? '-' : 'approved'}}</td>
                            </tr>
                            <div class="modal fade" id="exampleModaledelete{{$d->id }}" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalSignTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                                   
                                    <div class="modal-content">
                                        <div class="modal-body p-0">
                                            <div class="card card-plain">
                                                
                                                <div class="card-body pb-6">
                                                   
                                                        <h5>Are you sure you want to delete this siv ?</h5>
                                      
                                                </div>
                                             
                                            </div>
                                            <div class="modal-footer">
                                                <form action="{{route('store-issue.destroy',$d->id)}}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                     
                                                <button type="submit" class="btn btn-danger">Yes, Delete</button>

                                                </form>
                     
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                      </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</div>
@endsection