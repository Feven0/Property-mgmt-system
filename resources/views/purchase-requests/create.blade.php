@extends('layouts.app', ['activePage' => 'purchase', 'titlePage' => __('Purchase Request')])

@section('content')
    <div class="row m-3">
        <div class="col-md-12">
            <div class="card">
                <div class="d-flex align-items-center p-3">
                    <span class="float-right">
                        <a href="{{ route('purchase_requests.index') }}"><i class="fas fa-arrow-left"></i> </a>
                    </span>
                    <br>
                    <span class="ms-3"> Request Purchase</span>
                </div>
                <div class="card-body pt-0">

                    {!! Form::open(['route' => 'purchase_requests.store', 'method' => 'post', 'files' => true, 'id' => 'purchase-form']) !!}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row mb-4">
                                <div class="col-sm-3">
                                    <label class="mt-4 ms-0">Request Date <span class="text-info">*</span>:
                                        <div class="input-group">
                                            <span class="input-group-addon d-flex align-items-center pe-2"><i
                                                    class="far fa-calendar-alt"></i></span>
                                            <input type="date" name="request_date" placeholder="Order Date"
                                                class="form-control order_date" required />
                                        </div>
                                </div>

                                <div class="col-md-3">
                                    <label class="mt-4 ms-0">Item : </label>
                                    <div class="search-box input-group input-group-static mb-4">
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
                                                    <th scope="col" class="pe-2">Action</th> <!-- New Action Column -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                            <tfoot>
                                            </tfoot>
                                        </table>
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
                                <button type="submit" class="btn bg-primary text-white ms-auto mb-0" id="submit-button"
                                    onclick="if(!validateForm()) return false; this.disabled=true; this.value='Sending, please wait...'; this.form.submit();">Save</button>
                            </div>

                            @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


                        </div>
                    </div>
                    {!! Form::close() !!}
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
            var productId = data[1]; // Assuming data[1] is the product ID
            var existingRow = $("table.order-list tbody").find("tr").filter(function() {
                return $(this).find(".product-id").val() === productId;
            });

            if (existingRow.length > 0) {
                // If the product already exists, increase the quantity
                var qtyInput = existingRow.find('.qty');
                qtyInput.val(parseInt(qtyInput.val()) + 1);
                calculateRowTotals(existingRow.index()); // Recalculate totals for the existing row
            } else {
                // Create a new row if the product does not exist
                var newRow = $("<tr>");
                var cols = '';

                cols += '<td class="text-start">' + data[1] + '</td>'; // Product code
                cols += '<td class="ps-4">' + data[0] + '</td>'; // Product name
                cols += '<td class="ps-4"><input type="number" class="form-control qty" name="qty[]" value="1" step="any" required /></td>'; // Quantity
                cols += '<td class="ps-4">' + data[3] + '</td>'; // Unit of Measure
                cols += '<input type="hidden" class="product-id" name="product_id[]" value="' + data[1] + '"/>'; // Product ID
                cols += '<td><button type="button" class="btn btn-danger remove-item">X</button></td>'; // Remove button

                newRow.append(cols);
                $("table.order-list tbody").append(newRow);
                calculateRowTotals($("table.order-list tbody tr").length - 1); // Calculate for the new row
            }
        }

        // Event listener for remove button
        $(document).on('click', '.remove-item', function() {
            $(this).closest('tr').remove(); // Remove the row
            calculateTotal(); // Update overall totals
        });

        // Function to calculate totals for a specific row
        function calculateRowTotals(index) {
            var $row = $('table.order-list tbody tr').eq(index);
            var quantity = parseFloat($row.find('.qty').val()) || 0;
            var productCost = parseFloat($row.find('.product-cost').val()) || 0;
            var standard = parseFloat($row.find('.product-standard').val()) || 1; // Default to 1 if not set

            var subtotal = (productCost * standard * quantity);
            $row.find('.pcs-cost').text((productCost/1.15).toFixed(2));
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

            calculateGrandTotal();
        }

        function calculateGrandTotal() {
            var item = $('table.order-list tbody tr:last').index();
            var total_qty = parseFloat($('#total-qty').text());
            var subtotal = parseFloat($('#total').text());
            var shipping_cost = parseFloat($('input[name="shipping_cost"]').val()) || 0.00;
            var grand_total = ((subtotal * 1.15) + shipping_cost);

            item = ++item + '(' + total_qty + ')';
            $('#item').text(item);
            $('input[name="item"]').val($('table.order-list tbody tr:last').index() + 1);
        }

        // Event listener for quantity input changes
        $(document).on('input', '.qty', function() {
            var row = $(this).closest('tr');
            calculateRowTotals(row.index());
        });

        // Other existing functions...
    });
</script>
@endpush
