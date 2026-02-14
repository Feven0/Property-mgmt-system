@extends('layouts.app', ['activePage' => 'factory-outstanding-summary', 'titlePage' => __('Factory Outstanding Summary')])
@section('content')
<div class="container-fluid">
    <div class="row m-3 card">
        <h5>GRN List 
            <a href="{{ route('purchase.index') }}" class="ms-5 fs-6 mt-1  ">
                <i class="fa fa-arrow-left fa-1x  me-3"></i>
            </a>
            <a href="#" onclick="history.go(0)" class="ms-3 fs-6 mt-1">
                <span class="fa fa-redo"></span>

            </a>
        </h5>
        <div class="col-xs-12  col-sm-12">
            <table class="table  align-items-center mb-0">
                <tbody >
                    <tr class="row">
                        <td>
                            <p class="text-xl font-weight-bold m-2">Po Number :
                                {{ $purchase_header->po_number }}

                            </p>
                        </td>
                        <td>
                            <p class="text-xl font-weight-bold m-2">
                                Supplier: {{ $purchase_header->supplier_name }}

                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <p class="text-xl font-weight-bold m-2 ms-0"> Order Date:
                                {{ date('M-d-Y', strtotime($purchase_header->order_date)) }}
                            </p>
                        </td>
                        <td>
                        </td>
                      
                    </tr>
                    <tr>
                        <td>
                            <p class="text-xl font-weight-bold m-2 ms-0"> Total Quantity:
                                {{number_format( $purchase_header->total_quantity,2) }}
                            </p>
                        </td>
                    </tr>
                </tbody>
            </table>
            @if ($purchase_receive_count > 0)
            <h6 class="ps-4 text-primary">{{ $purchase_receive_count }}</h6>
            <div class="row mt-4">
                @foreach ($purchase_receive_header as $key => $purchase_receive_headers)
                <div class="col-12">
                    <div class="card mb-4 border-1">
                        <div class=" pb-0">
                           
                            <table class="table  align-items-center mb-0">
                                <tbody>
                                    <tr  class="row">
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">GRN Number :
                                                ={{ $purchase_receive_headers->grn_nunmber }}

                                            </p>
                                        </td>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">
                                                Plate Number: {{ $purchase_receive_headers->plate_no }}

                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2 ms-0"> Receive Date:
                                                {{ date('M-d-Y', strtotime($purchase_receive_headers->received_date)) }}
                                            </p>
                                        </td>
                                        <td>
                                            @can('delete-grn')                                      
                                    
                                        <a href="#" id="deleteContact" data-bs-toggle="modal"
                                            data-bs-target="#exampleModaledelete{{ $purchase_receive_headers->purchase_receive_header_id }}"
                                            data-id="{{  $purchase_receive_headers->purchase_receive_header_id }}">
                                            <i
                                            class="fa fa-trash text-danger"></i>

                                        </a>
                                    @endcan
                                        </td>                                       

                                    </tr>
                                    <div class="modal fade" id="exampleModaledelete{{ $purchase_receive_headers->purchase_receive_header_id }}" tabindex="-1"
                                        role="dialog" aria-labelledby="exampleModalSignTitle" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                                
                                            <div class="modal-content">
                                                <div class="modal-body p-0">
                                                    <div class="card card-plain">
                                
                                                        <div class="card-body pb-6">
                                
                                                            <h5>Are you sure you want to delete {{ $purchase_receive_headers->grn_number }}
                                                                ?</h5>
                                
                                                        </div>
                                
                                                    </div>
                                                    <div class="modal-footer">
                                                        {!! Form::open([
                                                        'method' => 'GET',
                                                        'id' => 'myform',
                                                        'route' => ['delete-grn', $purchase_receive_headers->purchase_receive_header_id],
                                                        'style' => 'display:inline',
                                                        ]) !!}
                                                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                
                                                        {!! Form::close() !!}
                                
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </tbody>
                            </table>
                        
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="text-uppercase text-primery text-xs font-weight-bolder mb-">
                                                Item</th>
                                            <th class="text-uppercase text-primery text-xs font-weight-bolder ps-2 my-auto  px-2">
                                                Quan/Pcs</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($purchase_receive_headers->purchase_receive_line as $purchase_receive_lines)
                                        <tr>
                                            <td>
                                                <div class="d-flex px-3 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-sm">
                                                            {{ $purchase_receive_lines->item_description }}
                                                        </h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-sm font-weight-normal mb-0">
                                                    {{ number_format($purchase_receive_lines->quantity, 0, '.', ',') }}
                                                    Pcs


                                                </p>
                                            </td>
                                        </tr>                                        
                                        @endforeach
                            </tbody>
                            </table>
                        </div>
                    </div>
                
           
        </div>
    </div>    
    @endforeach
    @else
    <div class="row mt-4">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6 class="ps-4 text-primary">GRN not Available</h6>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
{{-- end finance view --}}
@endsection

