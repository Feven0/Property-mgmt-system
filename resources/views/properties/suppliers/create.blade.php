@extends('layouts.app', ['activePage' => 'suppliers', 'titlePage' => __('Supplier')])

@section('content')

                <div class="card m-3">
                    <div>
                        <div class="p-3">
                            <h5> New Supplier
                                <a href="{{ route('suppliers.index') }}" class="ms-5 fs-6 mt-1  ">
                                    <i class="fa fa-arrow-left fa-1x  me-3"></i>
                                </a>
                                <a href="#" onclick="history.go(0)" class="ms-3 fs-6 mt-1">
                                    <span class="fa fa-redo"></span>
    
                                </a>
                            </h5>
                        </div>
                        <div class="card-body pt-0">
                            <form action="{{route('suppliers.store')}}" method="POST">
                                @csrf
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <label class="mt-4 ms-0">Name: </label>
                                        <input type="text" class="form-control" name="supplier_name">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="mt-4 ms-0">Tin No.: </label>
                                        <input type="number" class="form-control" name="tin_number">
                                      </div>
                                    <div class="col-md-6 mt-3">
                                        <label>Address: </label>
                                        <input type="text" class="form-control" name="address">
                                    </div>
                                    <div class="col-md-6 mt-3">
                                        <label>Email:</label>
                                        <input type="email" class="form-control" name="email">
                                    </div>
                                   
                                </div>
                         

                          


                            <button type="submit"
                                class="btn bg-primary text-white float-end m-3">Save</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
