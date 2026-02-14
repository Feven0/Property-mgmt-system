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
                                <h6 class="mt-1">Purchase Request Detail</h6>
                            </div> 
                                   
                            <a href="{{ route('purchase_requests.index') }}"
                            class="ms-5 mt-1">
                            <i class="fa fa-arrow-left fa-1x"></i>
            
            
                        </a>
                        <a href="{{ route('purchase_requests.show', $purchases->id) }}"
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
                                            <p class="text-xl font-weight-bold m-2">Request Date :
                                                {{ date('M-d-Y', strtotime($purchases->request_date)) }}
                                            </p>
                                        </td>
                                        <td>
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
                                        </tr>
                                        @endforeach
                                    </tbody>
                                   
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
 