@extends('layouts.app', ['activePage' => 'purchase', 'titlePage' => __('Purchase')])

@section('content')
    <div class="row m-3">
        <div class="col-md-12">
            <div class="card">
                <h4>
                <div class="d-flex align-items-center ms-3 pt-3 mb-1">
                    <span class="float-right">
                        <a href="{{ route('purchase_requests.index') }}"><i class="fas fa-arrow-left"></i> &nbsp Purchases / &nbsp</a>
                    </span>
                    <br>
                    <span> Make Order</span>
                </div>
                </h4>
                <div class="card-body pt-0">
                    <p class="italic">The field labels marked with * are required input fields.</p>
                    {!! Form::open(['route' => 'purchase.store', 'method' => 'post', 'files' => true, 'id' => 'purchase-form']) !!}
                    

                    <input type="hidden" name="id" value="{{ $purchaseRequest->id }}">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="row mb-4">
                                <div class="col-sm-3">
                                    <label class="mt-4 ms-0">Order Date <span class="text-info">*</span>:</label>
                                    <div class="input-group">
                                        <input type="date" name="order_date" placeholder="Order Date" class="form-control order_date" required />
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <label class="mt-4 ms-0">Supplier <span class="text-info">*</span>:</label>
                                    <div class="input-group input-group-static mb-4">
                                        <select name="supplier_id" class="form-control" required>
                                            @foreach ($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}">{{ $supplier->supplier_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <label class="mt-4 ms-0">Location <span class="text-info">*</span>:</label>
                                    <div class="input-group input-group-static mb-4">
                                        <select name="location_id" class="form-control" required>
                                            @foreach ($locations as $location)
                                                <option value="{{ $location->id }}">{{ $location->description }}</option>
                                            @endforeach
                                        </select>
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
                                                    <th scope="col" class="pe-2">Unit Cost</th>
                                                    <th scope="col" class="pe-2">SubTotal</th>
                                                    <th scope="col" class="pe-2">X</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($purchaseRequestLines as $line)
                                                    <tr>
                                                        <td class="text-start">{{ $line->item_id }}</td>
                                                        <td class="ps-4">{{ $line->item_description }}</td> 
                                                        <td class="ps-4">
                                                            <input type="number" class="form-control qty" name="qty[]" value="{{ $line->quantity }}" step="any" required />
                                                        </td> 
                                                        <td class="ps-4">{{ $line->uom_description }}</td> 
                                                        <input type="hidden" class="unit" name="unit[]" value="{{ $line->uom_description }}"/>
                                                        <td class="ps-4">
                                                            <input type="number" class="form-control product-cost" name="product_cost[]" placeholder="0.00" value="" step="any" required />
                                                        </td>
                                                        <td class="sub-total ps-4">0.00</td>
                                                        <td class="ps-4">
                                                            <button type="button" class="ibtnDel btn btn-md btn-danger"><i class="fa fa-trash"></i></button>
                                                        </td>
                                                        <input type="hidden" class="product-id" name="product_id[]" value="{{ $line->item_id }}"/>
                                                    </tr>
                                                @endforeach
                                            </tbody>


                                            <tfoot>
                                                <tr>
                                                    <th class="h5 ps-4" colspan="2">Total</th>
                                                    <th id="total-qty" class="text-right h5 ps-4">0</th>
                                                    <th></th>
                                                    <th id="total" colspan="1" class="text-right h5 ps-4">0.00</th>
                                                </tr>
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
            var newRow = $("<tr>");
            var cols = '';

            cols += '<td class="text-start">' + data[1] + '</td>'; // Product code
            cols += '<td class="ps-4">' + data[0] + '</td>'; // Product name
            cols += '<td class="ps-4"><input type="number" class="form-control qty" name="qty[]" value="1" step="any" required /></td>'; // Quantity
            cols += '<td class="ps-4">' + data[3] + '</td>'; // Unit of Measure
            cols += '<td class="ps-4"><input type="number" class="form-control product-cost" name="product_cost[]" placeholder="0.00" value="" step="any" required /></td>'; // Product cost
            cols += '<td class="sub-total ps-4">0.00</td>'; // Subtotal
            cols += '<td class="ps-4"><button type="button" class="ibtnDel btn btn-md btn-danger"><i class="fa fa-trash"></i></button></td>'; // Delete button
            cols += '<input type="hidden" class="product-id" name="product_id[]" value="' + data[1] + '"/>'; // Product ID

            newRow.append(cols);
            $("#myTable tbody").append(newRow);
            updateTotals();
        }

        // Update totals function
        function updateTotals() {
            var totalQty = 0;
            var total = 0;

            $('#myTable tbody tr').each(function() {
                var qty = $(this).find('.qty').val();
                var cost = $(this).find('.product-cost').val();
                var subtotal = qty * cost;
                $(this).find('.sub-total').text(subtotal.toFixed(2));

                totalQty += parseFloat(qty);
                total += subtotal;
            });

            $('#total-qty').text(totalQty);
            $('#total').text(total.toFixed(2));
        }

        // Event delegation for delete button
        $('#myTable tbody').on('click', '.ibtnDel', function() {
            $(this).closest('tr').remove();
            updateTotals();
        });

        // Event listeners for quantity and cost changes
        $('#myTable tbody').on('input', '.qty, .product-cost', function() {
            updateTotals();
        });
    });
</script>
@endpush
