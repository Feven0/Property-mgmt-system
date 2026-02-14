@extends('layouts.app', ['activePage' => 'purchase', 'titlePage' => __('Edit Purchase Request')])

@section('content')
    <div class="row m-3">
        <div class="col-md-12">
            <div class="card">
                <div class="d-flex align-items-center p-3">
                    <span class="float-right">
                        <a href="{{ route('purchase_requests.index') }}"><i class="fas fa-arrow-left"></i> </a>
                    </span>
                    <br>
                    <h4><span class="ms-3 mt-4">Edit Purchase Request</span></h4>
                </div>
                <div class="card-body pt-0">

                    {!! Form::model($purchaseRequest, ['route' => ['purchase_requests.update', $purchaseRequest->id], 'method' => 'put', 'files' => true, 'id' => 'purchase-form']) !!}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row mb-4">
                                <div class="col-sm-3">
                                    <label class="mt-4 ms-0">Request Date <span class="text-info">*</span>:</label>
                                    <div class="input-group">
                                        <span class="input-group-addon d-flex align-items-center pe-2"><i
                                                class="far fa-calendar-alt"></i></span>
                                        <input type="date" name="request_date" value="{{ $purchaseRequest->request_date }}"
                                            placeholder="Order Date" class="form-control order_date" required />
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
                                                    @foreach ($purchaseRequestLines as $line)
                                                        <tr>
                                                            <td class="text-start">{{ $line->item_id }}</td>
                                                            <td class="ps-4">
                                                                <select class="form-control name-dropdown" name="product_id[]">
                                                                    @foreach ($items as $item)
                                                                        <option value="{{ $item->id }}" {{ $line->item_id == $item->id ? 'selected' : '' }}>
                                                                            {{ $item->description }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td class="ps-4">
                                                                <input type="number" class="form-control qty" name="qty[]" value="{{ $line->quantity }}" step="any" required />
                                                            </td>
                                                            <td class="ps-4">{{ $line->code }}</td>
                                                            <td>
                                                                <button type="button" class="btn btn-danger remove-item">X</button>
                                                            </td>
                                                        </tr>
                                                    @endforeach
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
                                        <label>Remark</label>
                                        <textarea rows="5" class="form-control" name="remark">{{ $purchaseRequest->remark }}</textarea>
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

        function fetchProductDetails(productName) {
    $.ajax({
        type: 'GET',
        url: 'items',
        data: { data: productName },
        success: function(data) {
            console.log("Backend Response:", data); 
            if (data && data.length) {
                addProductRow(data);
            } else {
                alert("No product details found.");
            }
        },
        error: function(xhr, status, error) {
            console.error("Error fetching product details:", error);
        }
    });
}

function addProductRow(data) {
    console.log("Product Data:", data); 
    var productId = data[1];
    var existingRow = $("table.order-list tbody").find("tr").filter(function() {
        return $(this).find(".product-id").val() === productId;
    });

    if (existingRow.length > 0) {
        var qtyInput = existingRow.find('.qty');
        qtyInput.val(parseInt(qtyInput.val()) + 1);
    } else {
        var newRow = $("<tr>");
        var cols = '';
        cols += '<td class="text-start">' + data[1] + '</td>';
        cols += '<td class="ps-4">' + data[0] + '</td>';
        cols += '<td class="ps-4"><input type="number" class="form-control qty" name="qty[]" value="1" step="any" required /></td>';
        cols += '<td class="ps-4">' + data[3] + '</td>';
        cols += '<input type="hidden" class="product-id" name="product_id[]" value="' + data[1] + '"/>';
        cols += '<td><button type="button" class="btn btn-danger remove-item">X</button></td>';

        newRow.append(cols);
        $("table.order-list tbody").append(newRow);
    }
}

$(document).on('change', '.name-dropdown', function () {
    var $row = $(this).closest('tr');
    var selectedItemId = $(this).val();


    $.ajax({
        type: 'GET',
        url: '/item-details', 
        data: { item_id: selectedItemId },
        success: function (data) {

            $row.find('.qty').val(data.default_quantity || 1); // Example: Set default quantity
            $row.find('.uom-id').text(data.uom); // Update UOM if needed
        },
        error: function (xhr, status, error) {
            console.error("Error fetching item details:", error);
        }
    });
});

        $(document).on('click', '.remove-item', function() {
            $(this).closest('tr').remove();
            calculateTotal();
        });

        $(document).on('input', '.qty', function() {
            var row = $(this).closest('tr');
            calculateRowTotals(row.index());
        });

        function calculateRowTotals(index) {
            var $row = $('table.order-list tbody tr').eq(index);
            var quantity = parseFloat($row.find('.qty').val()) || 0;
            calculateTotal();
        }

        function calculateTotal() {
            var totalQty = 0;

            $(".qty").each(function() {
                totalQty += parseFloat($(this).val()) || 0;
            });

            $("#total-qty").text(totalQty);
        }
    });
</script>
@endpush
