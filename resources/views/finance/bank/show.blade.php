@extends('layouts.admin', ['activePage' => 'Bank', 'titlePage' => __('Bank Detail Info')])

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class=" mt-4 mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-sm-0 mb-4">
                        <div class="w-50 text-start">
                            <a class="btn btn-primary" href="{{ route('bank.index') }}"> Back </a>
                        </div>
                        <div class="w-50 text-end">
                            <a class="btn btn-primary" href="{{ route('bank.show', $bank->id) }}"> Reload </a>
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
                        <h5 style="text-align: center">Detail Bank Info</h5>
                    </div>
                    <div class="card-body pt-0">
               
                        <table class="table align-items-center mb-0">
                            <tbody>
                                <tr>
                                    <td>
                                        <p class="text-xl font-weight-bold m-2">Bank Code= {{ $bank->bank_code }} </p>
                                    </td>
                                    <td>
                                        <p class="text-xl font-weight-bold m-2">Name= {{ $bank->name }} </p>
                                    </td>
                                  
                                </tr>
                                <tr>
                                    <td>
                                        <p class="text-xl font-weight-bold m-2">Branch= {{ $bank->branch }} </p>
                                    </td>
                                    <td>
                                        <p class="text-xl font-weight-bold m-2">Account Number= {{ $bank->account_number }} </p>
                                    </td>
                                  
                                </tr>
                            </tbody>
                        </table>

                           
                           

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
