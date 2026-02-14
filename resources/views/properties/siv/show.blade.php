@extends('layouts.app')
@section('content')
<div class="row m-3">
    <div class="card py-3">
        <div class="d-lg-flex">
            <div>
                <h5 class="mb-0">Store Issue Voucher Detail
                    <a href="{{ route('store-issue.index') }}" class="ms-5 fs-6 mt-1" style="color: black;">
                        <i class="fa fa-arrow-left fa-1x me-3"></i>
                    </a>
                
                    <button class="btn p-0 me-2 ms-4" onclick="location.reload();"
                    style="background: none; border: none; color: black;">
                    <i class="fas fa-redo"></i>
                </button>
                </h5>
            </div>          
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col">{{$storeIssueHeader->issue_date}}</div>
                <div class="col">{{$storeIssueHeader->siv_number}}</div>
                <div class="col">{{$storeIssueHeader->f_name}}{{$storeIssueHeader->l_name}}</div>
                <div class="col">
                    @if ( $approver->id == null)
                    @can('siv-approve')
                    <form action="{{route('siv-approve',$storeIssueHeader->id)}}" method="POST">
                        @csrf
                      <button type="submit" class="btn btn-primary">Approve
                      </button>
                    </form>
                    @endcan
                    @else
               
                    approved by {{$approver->name}}
                    @endif
                </div>
            </div>
            <div class="table-responsive">
                Requested Items
                <table class="table">
                    <thead>
                    <th>Items</th>
                    <th>Requested Quantity</th>
                  
                </thead>
                <tbody>
                    @foreach ($storeIssueLine as $sil)
                        <tr>
                            <td>{{$sil->description}}</td>
                            <td>{{$sil->quantity}}</td>
                           
                        </tr>
                    @endforeach
                </tbody>
                </table>
            </div>
        </div>
        
    </div>
</div>
@endsection