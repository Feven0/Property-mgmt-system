@extends('layouts.app', ['activePage' => 'purchase', 'titlePage' => __('Purchase')])

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="m-3 pb-0">
                        <div class="d-lg-flex flex-column">
                            <h5 class="mb-5">Purchases
                                <a href="{{ route('home') }}" class="ms-5 fs-6 mt-1  ">
                                    <i class="fa fa-arrow-left fa-1x  me-3"></i>
                                </a>
                                <a href="{{ route('purchase.index') }}" class="ms-3 fs-6 mt-1">
                                    <span class="fa fa-redo"></span>

                                </a>
                                @can('purchase-order-create')
                                    <a href="{{ route('purchase.create') }}" class="ms-4  mt-1 ">
                                        <i class="fa fa-plus fa-1x text-lg"></i>
                                    </a>
                                @endcan

                            </h5>
                            <div class="d-lg-flex justify-content-start">
                                <form action="{{ route('purchase.index') }}" method="GET" role="search">
                                    <div class="input-group">
                                        <input type="search" id="search" name="search" value="{{ request()->input('search') }}" class="border rounded-pill px-3 py-1" placeholder="Search" autocomplete="off">
                                        <div class="input-group-append">
                                            <button type="submit" class="border rounded-pill px-2 py-1">
                                                <i class="fas fa-search"></i>
                                            </button>
                                            <button type="button" id="clear-search" class="border rounded-pill px-2 py-1">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                    <div class="card-body px-0 pb-0">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead class="table-light">
                                    <tr>

                                        <th class="p-0"></th>
                                        <th
                                            class="  ">
                                            PO Number </th>
                                        <th
                                            class="  ">
                                            Supplier </th>
                                        <th
                                            class="  ">
                                            Order Date </th>
                                      
                                            @can('purchase-price-show')
                                        <th
                                            class="  ">
                                            Sub Total </th>
                                            @endcan
                                        <th
                                            class="">
                                            Status </th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($purchases as $key => $purchase)
                                        <tr class="purchase-link">
                                            <td class="ps-5 dropend"> <a href="#" role="button" id="dropdownMenuLink"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class="fas fa-ellipsis-v"></i>

                                                </a>

                                                <ul class="dropdown-menu"
                                                    aria-labelledby="dropdownMenuLink zindex-dropdown">
                                                    @can('purchase-order-list')
                                                        <li>
                                                            <a href="{{ route('purchase.show', $purchase->id) }}"
                                                                class="dropdown-item  d-flex align-items-center p-2">
                                                                <i
                                                                    class="fas fa-eye text-secondary position-relative text-lg pe-2"></i>Show
                                                            </a>
                                                        </li>
                                                        @can('finance-approve')      
                                                        @if ($purchase->status == 'submitted')                          
                                                        <li>
                                                            <a href="{{ route('purchase.approve', $purchase->id) }}" class="dropdown-item text-success">
                                                                <i class="fas fa-check"></i>Finance Approve
                                                            </a>
                                                        </li>
                                                
                                                        <li>
                                                            <a href="{{ route('purchase_requests.reject', $purchase->id) }}" class="dropdown-item text-danger">
                                                                <i class="fas fa-times"></i>Finance Reject
                                                            </a>
                                                        </li>
                                                        @endif
                                                        @endcan
                                                        @if ($purchase->status != 'finace_rejected' && $purchase->status != 'scm_rejected' && $purchase->status != 'tbum_rejected')
                                                        
                                                        
                                                        @can( 'insert-lp')
                                                        <li>

                                                            <a class="dropdown-item  d-flex align-items-center p-2"
                                                                href="#" id="editContact" data-bs-toggle="modal"
                                                                data-bs-target="#exampleModaledit{{ $purchase->id }}"
                                                                data-id="{{ $purchase->id }}">
                                                                <i
                                                                    class="fas fa-edit text-secondary position-relative text-lg pe-2"></i>insert LP</a>


                                                        </li>
                                                        @endcan
                                                        @endif
                                                        @if ($purchase->status == 'finace_approved' || $purchase->status == 'data_encoder')
                                                            <li>
                                                                <a href="{{ route('generatePurchase-PDF', $purchase->id) }}"
                                                                    class="dropdown-item  d-flex align-items-center p-2">
                                                                    <i
                                                                        class="fas fa-print text-secondary position-relative text-lg pe-2"></i>print
                                                                </a>

                                                            </li>
                                                        @endif
                                                    @endcan
                                                    @can('grn-list')
                                                            <li>

                                                                <a href="{{ route('grn-list', $purchase->id) }}"
                                                                    class="dropdown-item  d-flex align-items-center p-2">
                                                                    <i
                                                                        class="fas fa-eye text-secondary position-relative text-lg pe-2"></i>GRN
                                                                    List

                                                                </a>

                                                            </li>
                                                    @endcan
                                                    @can('purchase-order-receive')
                                                     @if ($purchase->status == 'finance_approved')
                                                          <li>
                                                                <a href="{{ route('receive.edit', $purchase->id) }}"
                                                                    class="dropdown-item  d-flex align-items-center p-2">
                                                                    <i
                                                                        class="fas fa-edit text-secondary position-relative text-lg pe-2"></i>Receive
                                                                </a>
                                                            </li>
                                                        @endif
                                                    @endcan

                                                  

                                                        
                                                  

                                                  
                                                    
                                                       {{-- @if($purchase->status == 'finace_approved')
                                                        <li class="ps-2"> <a href="{{ route('purchase.returnview', $purchase->id) }}"
                                                        type="button"
                                                        class="btn btn-sm btn-outline-danger">Return</a></li>
                                                       @endif --}}
                                                 

                                                        @can('purchase-order-delete')
                                                          <li class="ps-2">  <a type="button" 
                                                                href="#" id="deleteContact"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#exampleModaledelete{{ $purchase->id }}"
                                                                data-id="{{ $purchase->id }}">
                                                                <i class="fas fa-trash text-danger"></i>
                                                                Delete</a></li>
                                                        @endcan
                                                
                                                </ul>
                                            </td>
                                            <td>
                                                <p class="">
                                                    <a href="{{route('purchase.show',$purchase->id)}}" class="text-primary font-weight-bold text-decoration-underline" >
                                                     {{ $purchase->po_number }}
                                                    </a>
                                                </p>
                                            </td>
                                            <td>
                                                <p class="text-dark"> {{ $purchase->supplier_name }}
                                                </p>
                                            </td>
                                            <td>
                                                <p class="text-dark">{{ $purchase->order_date }}
                                                </p>
                                            </td>
                                         


                                            @can('purchase-price-show')
                                            <td>
                                                <p class="text-dark">
                                                    {{ number_format($purchase->grand_total, 2) }}
                                                </p>
                                            </td>
                                            @endcan
                                            <td>
                                                <p class="text-dark"><span
                                                        class="badge {{ $purchase->status == 'scm_rejected' || $purchase->status == 'tbum_rejected' || $purchase->status == 'scd_rejected' || $purchase->status == 'finace_rejected' ? 'bg-danger' : 'bg-primary' }}">{{ $purchase->status }}</span>
                                                </p>
                                            </td>


                                        </tr>
                                        <div class="modal fade" id="exampleModaledelete{{ $purchase->id }}"
                                            tabindex="-1" role="dialog" aria-labelledby="exampleModalSignTitle"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-md" role="document">

                                                <div class="modal-content">
                                                    <div class="modal-body p-0">
                                                        <div class="card card-plain">

                                                            <div class="card-body pb-6">

                                                                <h5>Are you sure you want to delete? </h5>

                                                            </div>

                                                        </div>
                                                        <div class="modal-footer">
                                                            {!! Form::open([
                                                                'method' => 'DELETE',
                                                                'id' => 'myform',
                                                                'route' => ['purchase.destroy', $purchase->id],
                                                                'style' => 'display:inline',
                                                            ]) !!}

                                                            <button type="submit" class="btn btn-danger">Yes,
                                                                Delete</button>

                                                            {!! Form::close() !!}

                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                       
                                    @endforeach
                                </tbody>
                            </table>
                            {{ $purchases->appends(['from_date' => request()->get('from_date'), 'to_date' => request()->get('to_date')])->links('layouts.partials.pagination') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="purchase-details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true"
        class="modal fade text-left">
        <div role="document" class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title">Purchase Details &nbsp;&nbsp;</h5>
                </div>
                <div id="purchase-content" class="modal-body"></div>
                <br>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered product-purchase-list">
                        <thead>
                            <th>#</th>
                            <th>Item No.</th>
                            <th>Name</th>
                            <th>Quantity</th>
                            <th>Received</th>
                            <th>Remaining</th>
                            <th>Unit Cost</th>
                            <th>SubTotal</th>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" id="close-btn" class="btn btn-secondary"
                        data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).on('click', '#viewPurchase', function() {
            var purchase = $(this).data('purchase');
            purchaseDetails(purchase);
        });

        function purchaseDetails(purchase) {
            var htmltext = '<strong>Date: </strong>' + purchase[0] +
                '<br><strong>Reference: </strong>' + purchase[1] +
                '<br><strong>Shipping Cost: </strong>' + purchase[5] +
                '<br><strong>Supplier: </strong>' + purchase[3];

            $.get('purchases/item_purchase/' + purchase[2], function(data) {
                $(".product-purchase-list tbody").remove();
                var name = data[0];
                var qty = data[1];
                var cost = data[2];
                var subtotal = data[3];
                var unit = data[4];
                var qty_received = data[6];
                var qty_remaining = data[5];
                var code = data[7];

                var newBody = $("<tbody>");
                $.each(name, function(index) {
                    var newRow = $("<tr>");
                    var cols = '';
                    cols += '<td class="ps-4"><strong>' + (index + 1) + '</strong></td>';
                    cols += '<td class="ps-4">' + code[index] + '</td>';
                    cols += '<td class="ps-4">' + name[index] + '</td>';
                    if (unit[index])
                        cols += '<td class="ps-4">' + qty[index] + ' ' + unit[index] + '</td>';
                    else
                        cols += '<td class="ps-4">' + qty[index] + '</td>';
                    cols += '<td class="ps-4">' + qty_received[index] + '</td>';
                    cols += '<td class="ps-4">' + qty_remaining[index] + '</td>';
                    cols += '<td class="ps-4">' + cost[index] + '</td>';
                    cols += '<td class="ps-4">' + subtotal[index] + '</td>';
                    newRow.append(cols);
                    newBody.append(newRow);
                });

                var newRow = $("<tr>");
                cols = '';
                cols += '<td colspan=2 class="ps-4"><strong>Total:</strong></td>';
                cols += '<td class="ps-4"></td>';
                cols += '<td class="ps-4"></td>';
                cols += '<td class="ps-4"></td>';
                cols += '<td class="ps-4"></td>';
                cols += '<td class="ps-4"></td>';
                cols += '<td class="ps-4">' + purchase[4] + '</td>';
                newRow.append(cols);
                newBody.append(newRow);

                var newRow = $("<tr>");
                cols = '';
                cols += '<td colspan=4 class="ps-4"><strong>Grand Total:</strong></td>';
                cols += '<td class="ps-4"></td>';
                cols += '<td class="ps-4"></td>';
                cols += '<td class="ps-4"></td>';
                cols += '<td class="ps-4 "><strong>' + purchase[6] + '</strong></td>';
                newRow.append(cols);
                newBody.append(newRow);

                $("table.product-purchase-list").append(newBody);

                $('#purchase-content').html(htmltext);
                $('#purchase-details').modal('show');
            });
        }
        $(function() {
            var start = moment('<?php echo $current_month_start; ?>');
            var end = moment('<?php echo $current_month_end; ?>');
            var toDate = '<?php echo request()->has('to_date') ? request()->input('to_date') : null; ?>';
            if (toDate) {
                end = moment(toDate);
            }
            var fromDate = '<?php echo request()->has('from_date') ? request()->input('from_date') : null; ?>';
            if (fromDate) {
                start = moment(fromDate);
            }

            var initialLoad = true; // Flag to track initial page load

            function cb(start, end) {
                $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));

                if (!initialLoad) {
                    updateURL(start, end);
                    location.reload(); // Reload the page
                }

                initialLoad = false;
            }

            function updateURL(start, end) {
                var url = new URL(window.location.href);
                url.searchParams.set('from_date', start.format('YYYY-MM-DD'));
                url.searchParams.set('to_date', end.format('YYYY-MM-DD'));
                window.history.replaceState(null, null, url.toString());
                console.log(end);
            }
            var customStart = moment('<?php echo $current_month_start; ?>'); // Use the custom start date from PHP
            var customEnd = moment('<?php echo $current_month_end; ?>'); // Use the custom end date from PHP

            $('#reportrange').daterangepicker({
                startDate: start,
                endDate: end,
                linkedCalendars: false,
                autoUpdateInput: false,
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [customStart, customEnd],
                    'Last Month': [moment(customStart).subtract(1, 'month'), moment(customStart).subtract(1,
                        'days')]
                }
            }, cb);

            cb(start, end);

            // Event listener for date range change
            $('#reportrange').on('apply.daterangepicker', function(ev, picker) {
                var start = picker.startDate;
                var end = picker.endDate;
                cb(start, end);
            });
        });
    </script>

<script>
    $(document).ready(function() {
        $("#search").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "{{ route('purchase-auto-complete') }}",
                    method: 'GET',
                    data: {
                        search_value: request.term
                    },
                    success: function(responseData) {
                        response(responseData);
                    },
                    error: function() {
                        response([]);
                    }
                });
            },
            minLength: 2,
            select: function(event, ui) {
                event.preventDefault();
                $("#search").val(ui.item.value.split(',')[0]);
                performSearch();
            }
        });

        $('#filter-form').on('submit', function(event) {
            event.preventDefault();
            performSearch();
        });

        function performSearch() {
            var search = $('#search').val();
            var baseURL = window.location.protocol + '//' + window.location.host;
            var url = baseURL + '/purchases?search=' + encodeURIComponent(search);
            window.location.href = url;
        }
    });

    document.addEventListener("DOMContentLoaded", function() {
        var searchInput = document.getElementById('search');
        var clearButton = document.getElementById('clear-search');
        clearButton.addEventListener('click', function() {
            window.location.href = "{{ route('purchase.index') }}";
        });
    });
</script>


@endpush
