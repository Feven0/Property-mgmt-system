@extends('layouts.admin', ['activePage' => 'bincard_journal', 'titlePage' => __('Bincard Journal')])

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card mt-4">
                <div class="card-header d-flex align-items-center">
                    <span class="float-right">
                        <a href="{{ route('bincardjournal.store') }}"><i class="fas fa-arrow-left"></i> &nbsp Bincard /
                            &nbsp</a>
                    </span>
                    <br>
                    <span> Bincard Journal</span>
                </div>
                <div class="card-body pt-0">

                    <p class="italic">The field labels marked with * are required input fields.</p>
                    {!! Form::open(['route' => 'bincardjournal.store', 'method' => 'post', 'files' => true, 'id' => 'purchase-form']) !!}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row mb-4">




                            </div>


                            <div class="row mt-3">
                                <div class="col-sm-3">
                                    <label class="mt-4 ms-0">Posting Date <span class="text-info">*</span>:
                                        <div class="input-group">
                                            <span class="input-group-addon d-flex align-items-center pe-2"><i
                                                    class="far fa-calendar-alt"></i></span>
                                            <input type="date" name="posting_date" placeholder="Posting Date"
                                                class="form-control order_date" required />
                                        </div>
                                </div>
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
                                <div class="col-sm-3">
                                    <div class="input-group input-group-static mb-4">
                                        <label class="mt-4 ms-0">Entry Type <span class="text-info">*</span>: </label>
                                        <select name="entry_type" class="form-control" required>
                                            @foreach (config('enums.entry_types') as $key => $value)
                                                <option value="{{ $key }}"> {{ $value }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="input-group input-group-static mb-4">
                                        <label class="mt-4 ms-0">Document No. <span class="text-info">*</span>: </label>
                                        <input type="text" name="document_no" class="form-control"  required>
                                    </div>
                                </div>



                            </div>

                            <div class="row mb-4">

                                <div class="col-md-3">
                                    <div class="search-box input-group input-group-static mb-4">
                                        <label class="mt-4 ms-0">Item : </label>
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
                                                    <th scope="col" class="pe-2">Unit Cost</th>
                                                    <th scope="col" class="pe-2">SubTotal</th>
                                                    <th scope="col" class="pe-2">X</i></th>
                                                </tr>
                                            </thead>
                                            <tbody>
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
                                <button type="submit" class="btn bg-gradient-dark ms-auto mb-0 " type="submit"
                                    id="submit-button">Save</button>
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
        $("ul#purchase").siblings('a').attr('aria-expanded', 'true');
        $("ul#purchase").addClass("show");
        $("ul#purchase li").eq(1).addClass("active");

        // array data with selection
        var product_cost = [];
        var product_discount = [];
        var discount = []
        var tax_rate = [];
        var tax_name = [];
        var tax_method = [];
        var unit_name = [];
        var unit_operator = [];
        var unit_operation_value = [];

        // temporary array
        var temp_unit_name = [];
        var temp_unit_operator = [];
        var temp_unit_operation_value = [];

        var rowindex;
        var customer_group_rate;
        var row_product_cost;

        $('.selectpicker').selectpicker({
            style: 'btn-link',
        });

        var yegna_product = [
            @foreach ($items as $product)
                <?php
                $productArray[] = str_replace('"', '\"', $product->description);
                ?>
            @endforeach
            <?php
            echo '"' . implode('","', $productArray) . '"';
            ?>
        ];

        var yegna_productcodeSearch = $('#yegna_productcodeSearch');

        yegna_productcodeSearch.autocomplete({

            source: function(request, response) {
                var matcher = new RegExp(".?" + $.ui.autocomplete.escapeRegex(request.term), "i");
                response($.grep(yegna_product, function(item) {
                    return matcher.test(item);
                }));
            },
            response: function(event, ui) {
                if (ui.content.length == 1) {
                    var data = ui.content[0].value;
                    $(this).autocomplete("close");
                    productSearch(data);
                };
            },
            select: function(event, ui) {
                var data = ui.item.value;
                productSearch(data);
            }
        });

        $('input[name="shipping_cost"]').on("input", function() {
            calculateGrandTotal();
        });

        //Change quantity
        $("#myTable").on('input', '.qty', function() {
            rowindex = $(this).closest('tr').index();
            calculateRowProductData();
        });
        //change product cost
        $("#myTable").on('input', '.product-cost', function() {
            rowindex = $(this).closest('tr').index();
            calculateRowProductData();
        });
        //change product discount
        $("#myTable").on('input', '.discount', function() {
            rowindex = $(this).closest('tr').index();
            calculateRowProductData();
        });


        //Delete product
        $("table.order-list tbody").on("click", ".ibtnDel", function(event) {
            rowindex = $(this).closest('tr').index();
            $(this).closest("tr").remove();
            calculateTotal();
        });

        function productSearch(data) {
            $.ajax({
                type: 'GET',
                url: "{{ route('bincardjournal.items') }}",
                data: {
                    data: data
                },
                success: function(data) {
                    var flag = 1;
                    $(".product-id").each(function(i) {
                        if ($(this).val() == data[1]) {
                            rowindex = i;
                            var qty = parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex +
                                1) + ') .qty').val()) + 1;
                            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val(
                                qty);
                            calculateRowProductData();
                            flag = 0;
                        }
                    });
                    $("input[name='product_name']").val('');
                    if (flag) {
                        var newRow = $("<tr>");
                        var cols = '';
                        cols += '<td class="text-start">' + data[2] + '</td>';
                        cols += '<td class="ps-4">' + data[0] + '</td>';
                        cols +=
                            '<td class="ps-4"><input type="number" class="form-control qty" name="qty[]" value="1" step="any" required /></td>';
                        // cols +=
                        // '<td class="ps-4"><input type="number" class="form-control discount" name="discount[]" value="0" step="any" required /></td>';
                        cols +=
                            '<td class="ps-4"><input type="number" class="form-control product-cost" name="product_cost[]" placeholder="0.00" value="" step="any" required /></td>';
                        cols += '<td class="sub-total ps-4">0.00</td>';
                        cols +=
                            '<td class="ps-4"> <button type="button" class="ibtnDel btn btn-md btn-danger"><i class="fa fa-trash"></button></td>';
                        cols += '<input type="hidden" class="product-id" name="product_id[]" value="' + data[
                            1] + '"/>';
                        cols += '<input type="hidden" class="subtotal-value" name="subtotal[]" />';

                        newRow.append(cols);
                        $("table.order-list tbody").append(newRow);
                        rowindex = $(this).closest('tr').index();
                        calculateRowProductData();
                    }
                }
            });
        }

        function calculateRowProductData() {
            var quantity = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').val();
            var product_cost = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.product-cost').val();
            var discount = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.discount').val();
            var sub_total = (product_cost * quantity);

            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(5)').text(sub_total.toFixed(
                2));
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.subtotal-value').val(sub_total.toFixed(
                2));

            calculateTotal();
        }

        function calculateTotal() {
            //Sum of quantity
            var total_qty = 0;
            $(".qty").each(function() {

                if ($(this).val() == '') {
                    total_qty += 0;
                } else {
                    total_qty += parseFloat($(this).val());
                }
            });

            $("#total-qty").text(total_qty);
            $('input[name="total_qty"]').val(total_qty);

            //Sum of subtotal
            var total = 0;
            $(".sub-total").each(function() {
                total += parseFloat($(this).text());
            });
            $("#total").text(total.toFixed(2));
            $('input[name="total_cost"]').val(total.toFixed(2));

            calculateGrandTotal();
        }

        function calculateGrandTotal() {

            var item = $('table.order-list tbody tr:last').index();

            var total_qty = parseFloat($('#total-qty').text());
            var subtotal = parseFloat($('#total').text());
            var shipping_cost = parseFloat($('input[name="shipping_cost"]').val());

            if (!shipping_cost)
                shipping_cost = 0.00;

            item = ++item + '(' + total_qty + ')';
            var grand_total = (subtotal + shipping_cost);

            $('#item').text(item);
            $('input[name="item"]').val($('table.order-list tbody tr:last').index() + 1);
            $('#subtotal').text(subtotal.toFixed(2));
            $('#shipping_cost').text(shipping_cost.toFixed(2));
            $('#grand_total').text(grand_total.toFixed(2));
            $('input[name="grand_total"]').val(grand_total.toFixed(2));
        }

        $(window).keydown(function(e) {
            if (e.which == 13) {
                var $targ = $(e.target);
                if (!$targ.is("textarea") && !$targ.is(":button,:submit")) {
                    var focusNext = false;
                    $(this).find(":input:visible:not([disabled],[readonly]), a").each(function() {
                        if (this === e.target) {
                            focusNext = true;
                        } else if (focusNext) {
                            $(this).focus();
                            return false;
                        }
                    });
                    return false;
                }
            }
        });

        $('#purchase-form').on('submit', function(e) {
            var rownumber = $('table.order-list tbody tr:last').index();
            if (rownumber < 0) {
                alert("Please insert product to order table!")
                e.preventDefault();
            }
        });
    </script>
@endpush
