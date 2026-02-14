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
                        <div class="w-10 text-start">
                            <a class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#exampleModalSignUp" href="{{ route('paymentjournal.index') }}"> Add Payment </a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-lg-12 mb-4">
                <div class="card mb-4">
                    <div class="card-header pb-0">
                            <h5>Payment Journal</h5>
                      </div>
                    <div class="card-body px-0 pb-0">
                        <div class="table-responsive">

                            <table class="table  align-items-center mb-0">
                                <tbody>
                                    <tr>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">Supplier : </p>
                                        </td>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">{{$supplier_ledger_entry->supplier_name}}</p>
                                        </td>
                                    </tr>



                                    <tr>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">PO Number : </p>
                                        </td>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">{{$supplier_ledger_entry->po_number}}</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">Amount : </p>
                                        </td>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">{{$supplier_ledger_entry->amount}}</p>
                                        </td>
                                    </td>

                                    </tr>

                                    <tr>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">Remaining Amount : </p>
                                        </td>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">{{$supplier_ledger_entry->remaining_amount}}</p>
                                        </td>
                                    </td>

                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>


        <div class="modal fade" id="exampleModalSignUp" tabindex="-1" role="dialog" aria-labelledby="exampleModalSignTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">

            <div class="modal-content">
                <div class="modal-body p-0">
                    <div class="card card-plain">

                        <div class="card-body pb-6">

                            <h5> New Payment </h5>

                            {!! Form::open(['route' => 'paymentjournal.store', 'method' => 'POST']) !!}




                            {!! Form::hidden('supplier_id', $supplier_ledger_entry->supplier_id, ['class' => 'form-control']) !!}
                            {!! Form::hidden('document_no', $supplier_ledger_entry->document_no, ['class' => 'form-control']) !!}
                            {!! Form::hidden('user_id', $user->id, ['class' => 'form-control']) !!}
                            {!! Form::hidden('document_type', 'payment', ['class' => 'form-control']) !!}
                           <div class="input-group input-group-static">
                                        <label>Payment Date</label>
                                        <input type="date" name="posting_date" class="form-control" onfocus="focused(this)"
                                            onfocusout="defocused(this)" required>
                            </div>

                            <div class="input-group input-group-outline my-3">
                                <label class="form-label">Invoice Number</label>
                                {!! Form::text('supplier_invoice_no', null, ['class' => 'form-control']) !!}
                            </div>

                             <div class="input-group input-group-outline my-3">

                                    <select name="bank_id" class="form-control" required>
                                        <option value=""> Select Bank</option>
                                        @foreach ($bank as $key => $banks)
                                        <option value="{{ $banks->id }}">{{ $banks->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label">Amount</label>
                                {!! Form::text('amount', null, ['class' => 'form-control']) !!}
                            </div>
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label">Remark</label>
                                {!! Form::text('remark', null, ['class' => 'form-control']) !!}
                            </div>



                            <div class="text-center">
                                <button type="submit"
                                    class="btn bg-gradient-primary btn-lg btn-rounded w-100 mt-4 mb-0">save</button>
                            </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
