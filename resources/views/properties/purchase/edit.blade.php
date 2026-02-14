@extends('layouts.app', ['activePage' => 'purchase', 'titlePage' => __('Purchase')])

@section('content')
    <div class="row m-3">
        <div class="col-md-12">
            <div class="card mt-4">
                <div class="d-flex align-items-center">
                    <span class="float-right">
                        <a href="{{ route('purchase.index') }}"><i class="fas fa-arrow-left"></i> &nbsp Purchases /
                            &nbsp</a>
                    </span>
                    <br>
                    <span> Edit Purchase</span>
                </div>
                <div class="card-body pt-0">

                    <p class="italic">The field labels marked with * are required input fields.</p>
                    {!! Form::open(['route' => ['purchase.update',$purchaseheader->id], 'method' => 'post', 'files' => true, 'id' => 'purchase-form']) !!}
                   @method('PUT')

                    <div class="row">
                            <div class="row">
                                <div class="col-md-2">
                                    <label class="mt-4 ms-0">Order Date <span class="text-info">*</span>:
                                        <div class="input-group">
                                            <span class="input-group-addon d-flex align-items-center pe-2"><i
                                                    class="far fa-calendar-alt"></i></span>
                                            <input type="date" name="order_date" value="{{$purchaseheader->order_date}}" placeholder="Order Date"
                                                class="form-control order_date" required />
                                        </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="mt-4 ms-0">Supplier <span class="text-info">*</span>: </label>
                                    <div class="input-group">
                                        <select name="supplier_id" class="form-control" id="getSupplier" required>
                                            @foreach ($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}" {{$purchaseheader->supplier_id == $supplier->id ? 'selected':'' }}
                                                    > {{ $supplier->supplier_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="mt-4 ms-0">Purchase Type <span class="text-info">*</span>:
                                    </label>
                                    <div class="input-group">                                       
                                        <select name="purchase_type" class="form-control" required>
                                            @foreach (config('enums.purchase_types') as $key => $value)
                                                <option value="{{ $key }}"> {{ $value }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div> 
                                </div>

                                <div class="col-md-3">
                                    <label class="mt-4 ms-0">VAT <span class="text-info">*</span>: </label>
                                    <div class="input-group">
                                        <select name="vat_percentage" class="form-control" id="vat_select" required>
                                            @foreach (config('enums.vat_percentage') as $key => $value)
                                                <option value="{{ $key }}"> {{ $value }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div> 
                               

                          
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <label class="mt-4 ms-0">Withhold Type <span class="text-info">*</span>: </label>

                                    <div class="input-group input-group-static mb-4">
                                        <select name="is_withhold" class="form-control" id="withhold_select" required>
                                            @foreach (config('enums.withhold_types') as $key => $value)
                                                <option value="{{ $key }}" {{$purchaseheader->is_withhold == $key ? 'selected':'' }}> {{ $value }}

                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="mt-4 ms-0">Location <span class="text-info">*</span>: </label>
                                    <div class="input-group">
                                        <select name="location_id" class="form-control" required>
                                            @foreach ($locations as $location)
                                                <option value="{{ $location->id }}" {{$store_location == $location->description ? 'selected':''}}> {{ $location->description }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                              
                                <div class="col-md-3">
                                    <label class="mt-4 ms-0">Item : </label>
                                    <div class="search-box input-group">
                                        <input type="text" name="product_name" id="yegna_productcodeSearch"
                                            placeholder="Please type product name and select..." class="form-control" />
                                    </div>
                                </div>
                               
                            </div>
                            <div class="row mt-4">
                                <div class="col-12">
                                    <h5>Order Table *</h5>
                                    <div class="table-responsive">
                                        <table id="myTable" class="table text-right order-list">
                                            <thead>
                                                <tr>
                                                    <th scope="col" class="pe-2 text-start ps-2">Item No.</th>
                                                    <th scope="col" class="pe-2">Name</th>
                                                    <th scope="col" class="pe-2">Qty</th>
                                                    <th scope="col" class="pe-2">Unit Of Measure</th>
                                                    <th scope="col" class="pe-2">Unit Cost </th>
                                                    <th scope="col" class="pe-2">Unit Cost Exc. Vat </th>
                                                    <th scope="col" class="pe-2">SubTotal</th>
                                                    <th scope="col" class="pe-2">X</i></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($purchase_lines as $purchase_line)
                                                <tr id="sale-line-{{ $purchase_line->id }}">
                                                    <td class="text-start">{{ $purchase_line->item_no }}</td>
                                                    <td class="ps-4">{{ $purchase_line->description }}</td>
                                                     <td class="ps-4"><input type="number" class="form-control qty" name="qty[]" value="{{ $purchase_line->quantity }}" step="any" required /></td>
                                                     <td class="ps-4">{{ $purchase_line->unit_description }}</td>
                                                    <td class="ps-4"><input type="number" class="form-control product-cost" name="product_cost[]" step="any" required value="{{$purchase_line->unit_cost }}" /></td>
                                                    <td class="kg-price ps-4">
                                                        <input type="number" class="form-control product-cost" name="product_cost[]" step="any" required value="{{number_format($purchase_line->unit_cost/1.15,2) }}" />
                                                    </td>
                                                    <td class="sub-total ps-4">0.00</td>
                                                    <td class="ps-4">
                                                        <button type="button" class="ibtnDel btn btn-md btn-danger"><i class="fa fa-trash"></i></button>
                                                    </td>
                                                    <input type="hidden" class="product-id" name="product_id[]" value="{{ $purchase_line->item_id }}" />
                                                    <td class="ps-4"><input type="hidden" class="form-control product-standard" name="standard[]" step="any" value="{{ $purchase_line->item_standard }}" /></td>
                                                    <input type="hidden" class="subtotal-value" name="subtotal[]" />
                                                    <input type="hidden" name="unit[]" value="{{$purchase_line->unit_id}}"/>

                                                </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th class="h5 ps-4" colspan="2">Total</th>
                                                    <th id="total-qty" class="text-right h5 ps-4">0</th>
                                                    <th></th>
                                                    <th id="total" colspan="1" class="text-right h5 ps-4">0.00
                                                    </th>
                                                    <th></th>
                                                </tr>
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th class="text-right h5 ps-4">Items</th>
                                                    <th><span class="pull-right" id="item">0.00</span></th>
                                                </tr>
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th class="text-right h5 ps-4">Total Before VAT.</th>
                                                    <th><span class="pull-right" id="total_before_vat">0.00</span></th>
                                                </tr>
                                               
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th class="text-right h5 ps-4">VAT</th>
                                                    <th><span class="pull-right" id="vat_txt">0.00</span></th>
                                                </tr>
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th class="text-right h5 ps-4">Grand Total</th>
                                                    <th><span class="pull-right" id="grand_total">0.00</span></th>
                                                </tr>
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th class="text-right h5 ps-4">Withhold</th>
                                                    <th><span class="pull-right" id="withhold_txt">0.00</span></th>
                                                </tr>
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th class="text-right h5 ps-4">Payment Amount</th>
                                                    <th><span class="pull-right" id="payable_total">0.00</span></th>
                                                </tr>

                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="hidden" name="total_qty" />
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="hidden" name="total_cost" />
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="hidden" name="item" />
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="hidden" name="grand_total" />
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="input-group input-group-static mb-4">
                                        <label>Note</label>
                                        <textarea rows="5" class="form-control" name="remark"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="button-row d-flex mt-4">
                                <button type="submit" class="btn bg-primary text-white ms-auto mb-0 " type="submit"
                                    id="submit-button"  onclick="if(!validateForm()) return false; this.disabled=true; this.value='Sending, please wait...'; this.form.submit();">Save</button>
                            </div>

                        </div>
                    </div>
                    {!! Form::close() !!}


                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
@push('scripts')
<script type="text/javascript">
$(document).ready(function() {
    // Initialize product search
    var products = [
        @foreach ($items as $product)
            @php
                $productArray[] = str_replace('"', '\"', $product->description);
            @endphp
        @endforeach
        @php
            echo '"' . implode('","', $productArray) . '"';
        @endphp
    ];

    $('#yegna_productcodeSearch').autocomplete({
        source: function(request, response) {
            var matcher = new RegExp(".?" + $.ui.autocomplete.escapeRegex(request.term), "i");
            response($.grep(products, function(item) {
                return matcher.test(item);
            }));
        },
        select: function(event, ui) {
            var selectedProduct = ui.item.value;
            fetchProductDetails(selectedProduct);
            $(this).val(''); // Clear the input after selection
            return false; // Prevent default behavior
        }
    });

    // Function to fetch product details
    function fetchProductDetails(productName) {
        $.ajax({
            type: 'GET',
            url: 'items',
            data: { data: productName },
            success: function(data) {
                addProductRow(data);
            },
            error: function(xhr, status, error) {
                console.error("Error fetching product details:", error);
            }
        });
    }

    // Function to add a new product row to the table
    function addProductRow(data) {
        var newRow = $("<tr>");
        var cols = '';

        cols += '<td class="text-start">' + data[1] + '</td>'; // Product code
        cols += '<td class="ps-4">' + data[0] + '</td>'; // Product name
        cols += '<td class="ps-4"><input type="number" class="form-control qty" name="qty[]" value="1" step="any" required /></td>'; // Quantity
        cols += '<td class="ps-4">' + data[3] + '</td>'; // Unit of Measure
        cols += '<td class="ps-4"><input type="number" class="form-control product-cost" name="product_cost[]" placeholder="0.00" value="" step="any" required /></td>'; // Product cost
        cols += '<td class="pcs-cost ps-4">0.0</td>'; // Cost per unit
        cols += '<td class="sub-total ps-4">0.00</td>'; // Subtotal
        cols += '<td class="ps-4"><button type="button" class="ibtnDel btn btn-md btn-danger"><i class="fa fa-trash"></i></button></td>'; // Delete button
        cols += '<input type="hidden" class="product-id" name="product_id[]" value="' + data[1] + '"/>'; // Product ID
        cols += '<input type="hidden" class="form-control product-standard" name="standard[]" step="any" value="' + data[5] + '" />'; // Standard
        cols += '<input type="hidden" class="subtotal-value" name="subtotal[]" />'; // Subtotal value
        cols += '<input type="hidden" class="unit" name="unit[]" value="' + data[6] + '"/>'; // Unit

        newRow.append(cols);
        $("table.order-list tbody").append(newRow);
        calculateRowTotals($("table.order-list tbody tr").length - 1); // Calculate for the new row
    }

    // Function to calculate totals for a specific row
    function calculateRowTotals(index) {
        var $row = $('table.order-list tbody tr').eq(index);
        var quantity = parseFloat($row.find('.qty').val()) || 0;
        var productCost = parseFloat($row.find('.product-cost').val()) || 0;
        var standard = parseFloat($row.find('.product-standard').val()) || 1; // Default to 1 if not set

        var subtotal = (productCost * standard * quantity);
        $row.find('.sub-total').text(subtotal.toFixed(2));
        $row.find('.subtotal-value').val(subtotal.toFixed(2));

        calculateTotal(); // Update overall totals
    }

    // Function to calculate overall totals
    function calculateTotal() {
        var totalQty = 0;
        var totalCost = 0;

        $(".qty").each(function() {
            totalQty += parseFloat($(this).val()) || 0;
        });

        $(".sub-total").each(function() {
            totalCost += parseFloat($(this).text()) || 0;
        });

        $("#total-qty").text(totalQty);
        $("#total").text(totalCost.toFixed(2));
        $('input[name="total_qty"]').val(totalQty);
        $('input[name="total_cost"]').val(totalCost.toFixed(2));

        calculateGrandTotal(); // Call to calculate grand total
    }

    // Function to calculate grand total
    function calculateGrandTotal() {
        withhold_option = $("#withhold_select").val();
        var total_qty = parseFloat($('#total-qty').text());
        var subtotal = parseFloat($('#total').text());
        var shipping_cost = parseFloat($('input[name="shipping_cost"]').val()) || 0.00;
       
        var grand_total = (subtotal * 1.15) + shipping_cost; // Assuming VAT is 15%
        var payable = grand_total;
        if (withhold_option.includes(1) && subtotal >= 10000) {
            withhold = "( " + (subtotal * 0.02).toFixed(2) + " )";
            payable = (grand_total - (subtotal * 0.02))
        } else {
            withhold = "No withhold";
        }
        $('#item').text($('table.order-list tbody tr').length + ' (' + total_qty + ')'); // Update item count
        $('#subtotal').text(subtotal.toFixed(2));
        $('#shipping_cost').text(shipping_cost.toFixed(2));
        $('#grand_total').text(grand_total.toFixed(2));
        $('#payable_total').text(payable.toFixed(2));
        $('input[name="grand_total"]').val(grand_total.toFixed(2));
    }

    // Function to calculate totals on page load
    function calculateInitialTotals() {
        $('table.order-list tbody tr').each(function(index) {
            calculateRowTotals(index); // Calculate for each existing row
        });
        calculateTotal(); // Calculate overall totals
    }

    // Call the initial calculation function on page load
    calculateInitialTotals();

    // Event listener for quantity and cost input changes
    $(document).on('input', '.qty, .product-cost', function() {
        var row = $(this).closest('tr');
        calculateRowTotals(row.index());
    });

    // Event listener for delete button
    $(document).on('click', '.ibtnDel', function() {
        $(this).closest('tr').remove();
        calculateTotal(); // Update totals after row removal
    });
});
</script>
@endpush
