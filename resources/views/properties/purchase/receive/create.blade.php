@extends('layouts.app', ['activePage' => 'purchase', 'titlePage' => __('Purchase')])

@section('content')
    <div class="row m-3">
        <div class="col-md-12">
            <div class="card mt-4">
                <div class="card-header d-flex align-items-center">
                    <span class="float-right">
                        <a href="{{ route('purchase.index') }}"><i class="fas fa-arrow-left"></i> &nbsp Purchases /
                            &nbsp</a>
                    </span>
                    <br>
                    <span> Receive Purchase</span>
                </div>
                <div class="card-body pt-0">
                    {!! Form::open(['route' => 'receive.store', 'method' => 'post', 'files' => true, 'id' => 'receive-form']) !!}
                    <form class="" action="index.html" method="post">
                        <div class="text-center">
                            <div class="row justify-content-between">
                                <div class="col-md-4 text-start">
                                    <h6>
                                        {{ $supplier->supplier_name }}
                                    </h6>
                                    <p class="d-block text-secondary">Email: {{ $supplier->email }}</p>
                                    <h6> Note: </h6>
                                    <p class="d-block text-secondary">{{ $item_purchase_header->remark }}</p>
                                </div>
                                <div class="col-lg-3 col-md-7 text-md-end text-start mt-5">
                                    <h6 class="d-block mt-2 mb-0">Tin: {{ $supplier->tin_number }}</h6>
                                    <p class="text-secondary">Address: {{ $supplier->address }}</p>
                                </div>
                            </div>
                            <br>
                            <div class="row justify-content-md-between">
                                <div class="col-md-4 mt-auto">
                                    <h6 class="mb-0 text-start text-secondary font-weight-normal">
                                        PO Number
                                    </h6>
                                    <h5 class="text-start mb-0">
                                        {{ $item_purchase_header->po_number }}
                                    </h5>
                                </div>
                                <div class="col-lg-5 col-md-7 mt-auto">
                                    <div class="row mt-md-5 mt-4 text-md-end text-start">
                                        <div class="col-md-6">
                                            <h6 class="text-secondary font-weight-normal mb-0">Purchase date:</h6>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-dark mb-0">{{ $item_purchase_header->order_date }}</h6>
                                        </div>
                                    </div>
                                    <div class="row text-md-end text-start">
                                        <div class="col-md-6">
                                            <h6 class="text-secondary font-weight-normal mb-0">Due date:</h6>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-dark mb-0">{{ $item_purchase_header->expected_payment_date }}
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="row mb-4">
                                        <div class="col-sm-3">
                                            <label class="mt-4 ms-0">Received Date <span class="text-info">*</span>:
                                                <div class="input-group">
                                                    <span class="input-group-addon d-flex align-items-center pe-2"><i
                                                            class="far fa-calendar-alt"></i></span>
                                                    <input type="date" name="received_date" placeholder="Received Date"
                                                        class="form-control received_date" required />
                                                </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="input-group input-group-static mb-4">
                                                <label class="mt-4 ms-0">GRN Number: </label>
                                                <input type="number" name="grn_unmber" class="form-control" step="any"
                                                    required />
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="input-group input-group-static mb-4">
                                                <label class="mt-4 ms-0">Shipping Cost: <span class="text-info">*</span>:
                                                </label>
                                                <input type="number" name="shipping_cost" class="form-control"
                                                    value="0.00" step="any" />
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="input-group input-group-static mb-4">
                                                <label class="mt-4 ms-0">Plate Number: </label>
                                                <input type="text" name="plate_no" class="form-control" step="any"
                                                    value="0" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4">

                                        <div class="col-sm-3">
                                            <div class="input-group input-group-static mb-4">
                                                <label class="mt-4 ms-0">Location <span class="text-info">*</span>: </label>
                                                <select name="location_id" class="form-control" required>
                                                    @foreach ($locations as $location)
                                                        <option value="{{ $location->id }}"> {{ $location->description }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="table-responsive">
                                        <table class="table text-right order-list" id="receive_table">
                                            <thead>
                                                <tr>
                                                    <th scope="col" class="pe-2 text-start ps-2">Item</th>
                                                    <th scope="col" class="pe-2">Qty</th>
                                                    <th scope="col" class="pe-2">Qty. To Receive</th>
                                                    <th scope="col" class="pe-2">Received</th>
                                                    <th scope="col" class="pe-2">Remaining</th>
                                                                                                         
                                                    <th scope="col" class="pe-2">Unit Cost</th>
                                                
                                                    <th></th>                                                     
                                                </tr>
                                            </thead>
                                            <tbody>
                                             @foreach ($item_purchase_line as $key => $value)
                                                <tr id="{{ $key }}">
                                                    <td class="ps-4  text-start">{{ $value->description }} -
                                                        {{ $value->item_no }}</td>
                                                    <td class="ps-4 qty">{{ $value->quantity }}</td>
                                                    <td class="ps-4"><input type="number"
                                                            class="form-control quantity_to_receive"
                                                            name="quantity_to_receive[]"
                                                            step="any"  max="{{$value->quantity-$value->quantity_received}}" value="0" min='0' required /></td>
                                                    <td class="ps-4 "><span
                                                            class="received-qty">{{ $value->quantity_received }}</span>
                                                    </td>
                                                    <td class="ps-4 "><span
                                                            class="remaining-qty">{{$value->quantity-$value->quantity_received}}</span>
                                                    </td>
                                                    
                                                    <td class="ps-4 "><span
                                                            class="product-cost">{{ $value->unit_cost }}.00</span>
                                                    </td>
                                                  
                                                    <td class="sub-total ps-4">0.00
                                                    </td>
                                                   
                                                    <td></td>                                                  

                                                </tr>
                                                <input type="hidden" class="item_id" name="item_id[]"
                                                    value="{{ $value->item_id }}" />
                                                <input type="hidden" class="subtotal-value" name="subtotal[]"
                                                    value="{{ $value->amount_including_vat }}" />
                                                <input type="hidden" class="product-cost-data" name="product_cost[]"
                                                    value="{{ $value->unit_cost }}" />
                                                <input type="hidden" class="basic_quantity" name="basic_quantity[]"
                                                    value="{{ $value->quantity }}" />
                                                <input type="hidden" class="quantity_received" name="quantity_received[]"
                                                    value="{{ $value->quantity_received }}" />
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th class="h5 ps-4">Total</th>
                                                    <th colspan="1" class="text-right h5 ps-4">
                                                        {{ $item_purchase_header->total_quantity }}</th>
                                                    <th colspan="1" class="text-right h5 ps-4"> <span
                                                            id="total-qty"> 0
                                                        </span></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                  
                                                    <th colspan="1" class="text-right h5 ps-4"><span
                                                            id="total">0.00</span>
                                                    </th>                                                   
                                                    <th></th>
                                                  
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer mt-md-5 mt-4">
                            <div class="button-row d-flex mt-4">
                                <button type="submit" class="btn bg-primary text-white ms-auto mb-0 " type="submit"
                                    id="submit-button">Save</button>
                            </div>
                        </div>
                        <input type="hidden" class="order_id" name="order_id"
                            value="{{ $item_purchase_header->id }}" />
                        <input type="hidden" class="external_document_no" name="external_document_no" value="0" />
                        <input type="hidden" class="total-qty" name="total_quantity"
                            value="{{ $item_purchase_header->total_quantity }}" />
                        <input type="hidden" class="grand_total" name="grand_total"
                            value="{{ $item_purchase_header->grand_total }}" />
                        <input type="hidden" class="reference_no" name="reference_no"
                            value="{{ $item_purchase_header->reference_no }}" />
                        {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript">
        var rowindex;
 
        //Change quantity
        $("#receive_table").on('input', '.quantity_to_receive', function() {
            rowindex = $(this).closest('tr').index();
            calculateRowProductData();
        });

        function calculateRowProductData() {
            var remaining = parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.remaining-qty')
                .text());
            var quantity = parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find(
                '.quantity_to_receive').val());
            var product_cost = parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find(
                '.product-cost').text());
            var sub_total = (product_cost * quantity);

            if (quantity > remaining) {
                alert("Can't receive greater quantity than remaining! remaining = " + remaining)
            }

            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(7)').text(sub_total.toFixed(
                2));
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.subtotal-value').val(sub_total.toFixed(
                2));
            $('input[name="product_cost"]').val(product_cost);

            calculateTable();
        }

        function calculateTable() {
            //Sum of quantity
            var total_qty = 0;
            $(".quantity_to_receive").each(function() {
                if ($(this).val() == '') {
                    total_qty += 0;
                } else {
                    total_qty += parseFloat($(this).val());
                }
            });
            $("#total-qty").text(total_qty);
            $('input[name="total_quantity"]').val(total_qty);

            //Sum of subtotal
            var total = 0;
            $(".sub-total").each(function() {
                total += parseFloat($(this).text());
            });
            $("#total").text(total.toFixed(2));
            $('input[name="grand_total"]').val(total.toFixed(2));
        }

        $('#receive-form').on('submit', function(e) {
            var rownumber = $('table.order-list tbody tr:last').index();
            var remaining = parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.remaining-qty')
                .text());
            var quantity = parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find(
                '.quantity_to_receive').val());
            if (quantity > remaining) {
                alert("Can't receive greater quantity than remaining! remaining = " + remaining)
                e.preventDefault();
            }

            if (rownumber < 0) {
                alert("Can't receive empity data!")
                e.preventDefault();
            }
        });
    </script>
@endpush
