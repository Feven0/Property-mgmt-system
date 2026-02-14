@extends('layouts.admin', ['activePage' => 'purchase', 'titlePage' => __('Purchase Return')])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card ">
                        <div class="card-header card-header-primary">
                            <h4 class="card-title">Purchase Detail</h4>
                        </div>
                        <div class="card-body ">
                            <div class="row">
                                <label class="col-sm-2 col-form-label">Po Number</label>
                                <div class="col-sm-7">
                                    <p>{{ $purchase->po_number }}</p>
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-sm-2 col-form-label">Total Quantity</label>
                                <div class="col-sm-7">
                                    <p>{{ $purchase->total_quantity }}</p>
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-sm-2 col-form-label">Order Date</label>
                                <div class="col-sm-7">
                                    <p>{{ $purchase->order_date }}</p>
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-sm-2 col-form-label">Total</label>
                                <div class="col-sm-7">
                                    <p>{{ $purchase->grand_total }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-12">
                    <form method="post" action="{{ route('purchases.return') }}" class="form-horizontal">
                        @csrf
                        <div class="card ">
                            <div class="card-header card-header-primary">
                                <h4 class="card-title">Return Purchase</h4>
                            </div>
                            <div class="card-body ">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="input-group input-group-static">
                                            <label>Reason of Return</label>
                                            <input type="hidden" name="purchase_id" value="{{ $purchase->id }}" />
                                            <select name="reason" class="form-control" id="reason_select" required>
                                                <option value="">Please Select sales return Reason
                                                </option>
                                                @foreach (config('enums.sales_return_types') as $key => $value)
                                                    <option value="{{ $key }}"> {{ $value }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>

                                </div>

                            </div>
                            <div class="card-footer ml-auto mr-auto">
                                <button type="submit" class="btn btn-primary float-end">Return</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
