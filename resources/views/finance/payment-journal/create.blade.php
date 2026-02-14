@extends('layouts.admin', ['activePage' => 'Payment Journal', 'titlePage' => __('Pay')])

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class=" mt-4 mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-sm-0 mb-4">
                    <div class="w-50 text-start">
                        <a class="btn btn-primary" href="{{ route('paymentjournal.index') }}"> Back </a>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-12">

            @if (count($errors) > 0)
            <div class="alert alert-danger">
                <strong>Opps!</strong> Something went wrong, please check below errors.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            <div class="card mt-4" id="customer-info">
                <div class="card-header">

                </div>
                <div class="card-body pt-0">
                    <form action="{{ route('paymentjournal.store') }}" method="POST">
                        @csrf


                        <div class="row">
                            <div class="col-6">
                                <div class="input-group input-group-static">
                                    <label>Payment Date</label>
                                    <input type="date" name="posting_date" class="form-control" onfocus="focused(this)"
                                        onfocusout="defocused(this)" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="input-group input-group-static">
                                    <select name="bank_id" id="bank_id" class="form-control"  >
                                        <option value=""> Select Bank</option>
                                        @foreach ($bank as $key => $banks)
                                            <option value="{{ $banks->id }}">{{ $banks->code }} {{ $banks->description }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                        </div>
                        <div class="row mt-4">
                            <div class="col-6">
                                <div class="input-group input-group-static">
                                    <label>Invoice No</label>
                                    <input type="text" name="supplier_invoice_no" class="form-control" onfocus="focused(this)"
                                        onfocusout="defocused(this)" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="input-group input-group-static">
                                    <label>Amount</label>
                                    <input type="number" name="amount" value="{{$data->amount}}"
                                        max="{{$supplier_balance}}" class="form-control" onfocus="focused(this)"
                                        onfocusout="defocused(this)" required>

                                </div>
                            </div>
                            <div class="col-6">
                                <div class="input-group input-group-static">
                                    <label>Remark</label>
                                    <input type="text" name="remark" class="form-control" onfocus="focused(this)"
                                        onfocusout="defocused(this)">
                                </div>
                            </div>
                        </div>
                        

                </div>

                <div class="button-row d-flex mt-4">
                    <button class="btn bg-gradient-dark ms-auto mb-0 js-btn-next" type="submit">Pay</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
