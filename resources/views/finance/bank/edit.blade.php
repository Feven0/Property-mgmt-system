@extends('layouts.admin', ['activePage' => 'Bank', 'titlePage' => __('Update Bank Info')])

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class=" mt-4 mb-4">
                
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
                <div class="card" id="customer-info">
                    <div class="card-header d-flex" >
               
                        <h5 style="text-align: left">Update {{$bank->name}}/ {{$bank->account_number}} Bank Info</h5>
                        <a href="{{ route('bank.index') }}" class="ms-5 fs-6 mt-1  ">
                                    <i class="fa fa-arrow-left fa-1x  me-3"></i>
                                </a>
                                <a href="{{ route('bank.edit',$bank->id) }}" class="ms-3 fs-6 mt-1">
                                    <span class="fa fa-redo"></span>

                                </a>
                       
                    </div>
                    <div class="card-body pt-0">
                        <form action="{{ route('bank.update', $bank->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="row">
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Bank Code</label>
                                        <input type="text" name="bank_code" value="{{ $bank->bank_code }}"
                                            class="form-control" onfocus="focused(this)" onfocusout="defocused(this)">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Name</label>
                                        <input type="text" name="name"
                                            value="{{ $bank->name }}" class="form-control"
                                            onfocus="focused(this)" onfocusout="defocused(this)">
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Branch</label>
                                        <input type="text" name="branch" value="{{ $bank->branch }}"
                                            class="form-control" onfocus="focused(this)" onfocusout="defocused(this)">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Account Number</label>
                                        <input type="text" name="account_number" value="{{ $bank->account_number }}"
                                        class="form-control" onfocus="focused(this)" onfocusout="defocused(this)">
                      
                                    </div>
                                </div>

                                <div class="col-6">
                                        <div class="input-group input-group-static">
                                            <label>Status</label>
                                            <select name="is_active" class="form-control" onfocus="focused(this)" onfocusout="defocused(this)" required>
                                                <option value="0" {{ $bank->is_active == 0 ? 'selected' : '' }}>Inactive</option>
                                                <option value="1" {{ $bank->is_active == 1 ? 'selected' : '' }}>Active</option>
                                            </select>
                                        </div>
                                    </div>

                            </div>
                          
                       

                            <div class="button-row d-flex mt-4">
                                <button class="btn bg-gradient-dark ms-auto mb-0 js-btn-next"
                                    type="submit">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
