@extends('layouts.app')

@section('content')
    <div class="container-fluid ">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-0">Bin Card Balance
                                    <a href="{{ route('home') }}" class="ms-5 fs-6 mt-1  ">
                                        <i class="fa fa-arrow-left fa-1x  me-3"></i>
                                    </a>
                                    <a href="{{ route('bincard') }}" class="ms-2 fs-6 mt-1">
                                        <span class="fa fa-redo"></span>
            
                                    </a>
                                    
                                </h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-0 pb-0">

                        <div class="table-responsive">
                            <table class="table">
                                <thead class="table-dark">
                                    <tr>
                                        <th
                                            class="text-uppercase text-primery text-xs font-weight-bolder ps-2 my-auto  px-2 ">
                                            Item Description
                                        </th>
                                        <th
                                            class="text-uppercase text-primery text-xs font-weight-bolder ps-2 my-auto  px-2 ">
                                            Location </th>
                                        <th
                                            class="text-uppercase text-primery text-xs font-weight-bolder ps-2 my-auto  px-2 ">
                                            Quantity</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($products as $key => $product)
                                        <tr>
                                            <td>
                                                <p class="text-xs font-weight-normal mb-1">{{ $product->description }}</p>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-normal mb-1">{{ $product->code }}</p>
                                            </td>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-normal mb-1">
                                                    {{ $product->total_quantity }} Pcs
                                                    {{-- ({{ changeKgToPc($product->id, $product->total_quantity) }} Kg) --}}
                                                </p>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {{ $products->appends(['location' =>request()->get('location')])->links('layouts.partials.pagination') }}

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
