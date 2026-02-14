@extends('layouts.admin', ['activePage' => 'purchase-receive', 'titlePage' => __('Received Purchased')])

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="d-lg-flex">
                            <div>
                                <h6 class="mt-1">Detail Do Report</h6>
                            </div> 
                                   
                            <a href="{{ route('home') }}"
                            class="ms-5 mt-1">
                            <i class="fa fa-arrow-left fa-1x"></i>
            
            
                        </a>
                         
                   
                        <a href="{{ route('receive.index') }}"
                        class="ms-5  mt-1  ">
                        <i class="fa fa-redo fa-1x"></i>
                        <a href="{{ route('receive.export') }}?from_date={{ request()->get('from_date') }}&to_date={{ request()->get('to_date')  }}"
                            class="btn btn-outline-primary btn-sm export mb-0 ms-5 mt-1"
                            data-type="csv">
                            <i class="fa fa-download"></i> Export</a>
            
                    </a>
                </div> 
                        
                            
                            <div class="d-lg-flex mt-3">
                                <form action="{{ route('receive.index')}}" method="GET" role="search">
                                    <input type="search" name="search" value="{{ request()->input('search') }}"
                                        onchange="this.form.submit()" class="border rounded-pill px-3 py-1"
                                        placeholder="Search...">

                                    <button type='submit' class='border rounded-pill px-2 py-1 mx-n4'>
                                        <i class="fas fa-search"></i>
                                    </button>

                                </form>
                                <div class="ms-5">
                         
                                    <form action="{{ route('receive.index') }}" method="GET" role="search">
                                        @csrf
                                      
                                          

                                            <input type="date" name="from_date" class="border rounded-pill px-3 py-1">
                                            <input type="date" name="to_date" class="border rounded-pill px-3 py-1">
                                            <button type='submit' class='border rounded-pill px-2 py-1'>
                                                <i class="fas fa-search"></i>
                                        
                                    </form>
                                </div>

                                </div>
                            </div>
                    
                    <div class="card-body px-0 pb-0">
                        <div class="table-responsive">
                           
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>

                                        <th class="p-0"></th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            GRN Number </th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            Plate Number </th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            Received Date </th>
                                            <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            Lp Number>    
                                           
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($purchase_receive as $key => $receive)
                                        <tr>
                                            <td class="ps-5 dropend"> <a href="#" role="button" id="dropdownMenuLink"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class="fas fa-ellipsis-v"></i>

                                                </a>

                                                <ul class="dropdown-menu"
                                                    aria-labelledby="dropdownMenuLink zindex-dropdown">
                                                    @can('purchase-order-list')
                                                        <li>
                                                            <a href="#"
                                                                id="viewPurchase"
                                                                data-purchase='["{{ $receive->received_date }}", "{{ $receive->grn_unmber }}", "{{ $receive->id }}","{{ $receive->order_id }}", "{{ $receive->shipping_cost }}","{{ $receive->plate_no }}", "{{ $receive->total_quantity }}"]'
                                                                class="dropdown-item  d-flex align-items-center p-2">
                                                                <i class="fas fa-eye text-secondary position-relative text-lg pe-2"></i>View
                                                            </a>
                                                        </li>
                                                        <li>
                                                            
                                                                <a href="{{ route('delete-grn', $receive->id) }}" data-bs-toggle="tooltip" class="p-2"
                                                                    data-bs-original-title="Preview product"  data-toggle="tooltip" data-placement="top" title="tap to delete this GRN">
                                                                    <i
                                                                        class="material-icons text-danger position-relative text-lg">delete</i>Delete
                                                                </a>
                                                            
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('print-grn', $receive->id) }}" class="p-2">
                                                                <i
                                                                    class="material-icons text-info position-relative text-lg">print</i>Print
                                                            </a>

                                                        </li>
                                                        <li>
                                                            <a href="{{ route('edit-grn', $receive->id) }}" class="p-2">
                                                                <i
                                                                    class="material-icons text-info position-relative text-lg">edit</i>Edit
                                                            </a>

                                                        </li>
                                                    @endcan
                                                </ul>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-normal mb-0"> {{ $receive->grn_unmber }}</p>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-normal mb-0"> {{ $receive->plate_no }}</p>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-normal mb-0">{{ $receive->received_date }}
                                                </p>
                                            </td>
                                           
                                            <td>
                                                <p class="text-xs font-weight-normal mb-0">{{ $receive->external_document_no }}
                                                </p>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {{ $purchase_receive->links('layouts.partial.pagination') }}
                        </div>
                        {{-- @include('pages.procurement.purchase.receive') --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="receive-details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true"
        class="modal fade text-left">
        <div role="document" class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title">Receive Details &nbsp;&nbsp;</h5>
                </div>
                <div id="purchase-content" class="modal-body"></div>
                <br>
                <table class="table table-striped table-bordered product-purchase-list">
                    <thead>
                        <th>#</th>
                        <th>Item No.</th>
                        <th>Name</th>
                        <th>Quantity</th>
                        <th>Unit</th>
                        <th>Location</th>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <div class="modal-footer">
                    <button type="button" id="close-btn" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                   
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).on('click', '#viewPurchase', function() {
            var purchase = $(this).data('purchase');
            receiveDetails(purchase);
        });

        function receiveDetails(purchase) {
            var htmltext = '<strong>Date: </strong>' + purchase[0]
            + '<br><strong>GRN Number: </strong>' + purchase[1]
            + '<br><span id="po_num"></span>'
            + '<br><span id="supplier_name"></span>'
            + '<br><strong>Shipping Cost: </strong>' + purchase[5]
            + '<br><strong>Plate Number: </strong>' + purchase[3];

            $.get('receive/item_receive/' + purchase[2], function(data) {
                $(".product-purchase-list tbody").remove();
                var code = data[0];
                var qty = data[1];
                var location = data[3];
                var unit = data[4];
                var name = data[5];
                var po_number = data[6];
                var supplier_name = data[7];

                var newBody = $("<tbody>");
                $.each(code, function(index) {
                    var newRow = $("<tr>");
                    var cols = '';
                    cols += '<td class="ps-4"><strong>' + (index + 1) + '</strong></td>';
                    cols += '<td class="ps-4">' + code[index] + '</td>';
                    cols += '<td class="ps-4">' + name[index] + '</td>';
                    cols += '<td class="ps-4">' + qty[index] + '</td>';
                    cols += '<td class="ps-4">' + unit[index] + '</td>';
                    cols += '<td class="ps-4">' + location[index] + '</td>';
                    newRow.append(cols);
                    newBody.append(newRow);
                });

                $("table.product-purchase-list").append(newBody);

                $('#purchase-content').html(htmltext);
                $('#po_num').append('<strong >PO Number: '+ po_number['po_number'] + ' </strong>');
                $('#supplier_name').append('<strong >Supplier: '+ supplier_name['supplier_name'] + '</strong>');
                $('#receive-details').modal('show');
            });
        }

        $("#print-btn").on("click", function() {
            var divToPrint = document.getElementById('receive-details');
            var newWin = window.open('', 'Print-Window');
            newWin.document.open();
            newWin.document.write(
                '<style type="text/css">@media print { #print-btn { display: none } #close-btn { display: none } }</style><body onload="window.print()">' +
                divToPrint.innerHTML + '</body>');
            newWin.document.close();
            setTimeout(function() {
                newWin.close();
            }, 10);
        });
    </script>
@endpush
