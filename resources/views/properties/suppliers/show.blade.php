@extends('layouts.app', ['activePage' => 'suppliers', 'titlePage' => __('Supplier')])

@section('content')

<div class="row">
    <div class="m-3">
        <div class="card">
            <h5 class="m-3"> Supplier
                <a href="{{ route('suppliers.index')}}" class="ms-5 fs-6 mt-1  ">
                    <i class="fa fa-arrow-left fa-1x  me-3"></i>
                </a>
                <a href="#" onclick="location.reload(); return false;" class="ms-3 fs-6 mt-1">
                    <span class="fa fa-redo"></span>

                </a>
            </h5>


            <div class="card-body">
                <div class="lead">
                    <strong>Tin No:</strong>

                </div>
                {{ $supplier->tin_number }}
                <hr class="horizontal light mt-0">

                <div class="lead">
                    <strong>Supplier Name:</strong>

                </div>

                {{ $supplier->supplier_name }}
                <hr class="horizontal light mt-0">

                <div class="lead">
                    <strong>Address:</strong>

                </div>
                <div class="lead">

                    {{ $supplier->address }}
                    <hr class="horizontal light mt-0">
                </div>
                <div class="lead">
                    <strong>Supplier Email:</strong>

                </div>
                <div class="lead">

                    {{ $supplier->email }}
                </div>
                <div class="lead">
                    <strong>Balance:</strong>

                </div>
                <div class="lead">
                    {{ number_format($supplier->balance, 2) }}


                </div>
            </div>
        </div>

    </div>


    <div class="col-md-6">

        <!-- Button trigger modal -->




    







    </div>

</div>


</div>
@endsection