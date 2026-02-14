@extends('layouts.app', ['activePage' => 'Purchase-order', 'titlePage' => __('Purchase Order Detail')])

@section('content')

    <div class="container-fluid py-4">
        <div class="row">         

            <input type="hidden" name="user_id" value="{{ Auth::id() }}" class="form-control" onfocus="focused(this)"
                onfocusout="defocused(this)">
            <input type="hidden" name="transfer_header_id" value="{{ $purchases->id }}" class="form-control"
                onfocus="focused(this)" onfocusout="defocused(this)">
            <div class="col-lg-12 mb-4">
                <div class="card mb-4">
                    <div class="card-header pb-0">
                        <div class="d-flex align-items-center">
                            <div>
                                <h6 class="mt-1">Purchase Order Detail</h6>
                            </div> 
                                   
                            <a href="{{ route('purchase.index') }}"
                            class="ms-5 mt-1">
                            <i class="fa fa-arrow-left fa-1x"></i>
            
            
                        </a>
                        <a href="{{ route('purchase.show', $purchases->id) }}"
                        class="ms-5  mt-1  ">
                        <i class="fa fa-redo fa-1x"></i>
            
                    </a>
                        </div>

                    </div>

                    <div class="card-body px-0 pb-0">
                        <div class="table-responsive">
                            <table class="table  align-items-center mb-0">
                                <tbody>
                                    <tr>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">Order Date :
                                                {{ date('M-d-Y', strtotime($purchases->order_date)) }}
                                            </p>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">PO Number :{{ $purchases->po_number }}
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">Supplier :
                                                {{ $purchases->supplier_name }} </p>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">Purchaser Name. :
                                                {{ $purchases->user_name }}</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">Payment Type :
                                                {{ $purchases->payment_type }} </p>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">Payment Date :
                                                {{ $purchases->expected_payment_date }} </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">Store :

                                                {{ $location }} </p>
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">Grand Total :
                                                {{ $purchases->grand_total }}</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">Withhold :
                                                @foreach (config('enums.withhold_types') as $key => $status)
                                                    @if ($key == $purchases->is_withhold)
                                                        {{ $status }}
                                                    @endif
                                                @endforeach

                                            </p>
                                        </td>

                                        <td>
                                        </td>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">External Document Number :
                                                {{ $purchases->external_document_no }}</p>
                                        </td>

                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 mb-4">
                <div class="card mb-4">
                    <div class="card-header pb-0 p-3">
                        <div class="row">

                            @can('purchase-order-list')
                            <div class="table-responsive">
                                <table class="table table-hover align-items-center mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-uppercase text-sm font-weight-bolder ps-2">Items</th>
                                            <th class="text-uppercase text-sm font-weight-bolder ps-2">Unit Of Measure</th>
                                            <th class="text-uppercase text-sm font-weight-bolder ps-2">Quantity</th>
                                            <th class="text-uppercase text-sm font-weight-bolder ps-2">Remaining Quantity</th>
                                            <th class="text-uppercase text-sm font-weight-bolder ps-2">Received Quantity</th>
                                            <th class="text-uppercase text-sm font-weight-bolder ps-2">Unit Cost per PCs</th>
                                            <th class="text-uppercase text-sm font-weight-bolder ps-2">Unit Cost per KG</th>
                                            <th class="text-uppercase text-sm font-weight-bolder ps-2">Unit Cost KG With Vat</th>
                                            <th class="text-uppercase text-sm font-weight-bolder ps-2">Amount Including Vat</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($purchase_line as $key => $purchase_lines)
                                        <tr>
                                            <td>
                                                <h6 class="mb-0 text-xl font-weight-bold">{{ $key+1 }}. {{ $purchase_lines->items_description }}</h6>
                                            </td>
                                            <td>
                                                <p class="text-xl font-weight-bold mb-0">{{ $purchase_lines->unit_of_measures_code }}</p>
                                            </td>
                                            <td>
                                                <p class="text-xl font-weight-bold mb-0">{{ $purchase_lines->quantity }}</p>
                                            </td>
                                            <td>
                                                <p class="text-xl font-weight-bold mb-0">{{ $purchase_lines->quantity - $purchase_lines->quantity_received }}</p>
                                            </td>
                                            <td>
                                                <p class="text-xl font-weight-bold mb-0">{{ $purchase_lines->quantity_received }}</p>
                                            </td>
                                            <td>
                                                <p class="text-xl font-weight-bold mb-0">{{ number_format($purchase_lines->unit_cost, 2) }}</p>
                                            </td>
                                            <td>
                                                <p class="text-xl font-weight-bold mb-0">{{ number_format($purchase_lines->unit_cost, 2, '.', ',') }}</p>
                                            </td>
                                            <td>
                                                <p class="text-xl font-weight-bold mb-0">{{ number_format((1.15 * $purchase_lines->unit_cost), 2) }}</p>
                                            </td>
                                            <td>
                                                <p class="text-xl font-weight-bold mb-0">{{ number_format($purchase_lines->amount_including_vat, 2) }}</p>
                                            </td>
                                            
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    @can('purchase-order-list')
                                    <tfoot>
                                        <tr>
                                            <td colspan="7"></td>
                                            <td>
                                                <div class="my-auto">
                                                    <h6 class="mb-0 text-xl font-weight-bold">Before VAT</h6>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xl font-weight-bold mb-0">{{ number_format($total_amount_before_vat, 2) }}</p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="7"></td>
                                            <td>
                                                <div class="my-auto">
                                                    <h6 class="mb-0 text-xl font-weight-bold">VAT</h6>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xl font-weight-bold mb-0">{{ number_format($vat, 2) }}</p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="7"></td>
                                            <td>
                                                <div class="my-auto">
                                                    <h6 class="mb-0 text-xl font-weight-bold">Grand Total</h6>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xl font-weight-bold mb-0">{{ number_format($total_amount_with_vat, 2) }}</p>
                                            </td>
                                        </tr>
                                        @if($purchases->is_withhold)
                                        <tr>
                                            <td colspan="7"></td>
                                            <td>
                                                <div class="my-auto">
                                                    <h6 class="mb-0 text-xl font-weight-bold">Withhold</h6>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xl font-weight-bold mb-0">{{ number_format($total_amount_before_vat * 0.02, 2) }}</p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="7"></td>
                                            <td>
                                                <div class="my-auto">
                                                    <h6 class="mb-0 text-xl font-weight-bold">Payable Amount</h6>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xl font-weight-bold mb-0">{{ number_format(($total_amount_with_vat - $total_amount_before_vat * 0.02), 2) }}</p>
                                            </td>
                                        </tr>
                                        @endif
                                    </tfoot>
                                    @endcan
                                </table>
                            </div>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
@endsection
@push('scripts')
<script>
     function validateForm() {
    const financeReason = document.getElementById("bank_transaction");   
     let isValid = true;
    
      if (!financeReason.value) {
        isValid = false;        
      }
    
    if(!isValid){
        alert("Please fill all Required fields");
    }
    return isValid;
  }
</script>    
@endpush
 