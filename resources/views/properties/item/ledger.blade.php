@extends('layouts.admin', ['activePage' => 'item-ledger', 'titlePage' => __('Item Ledger Report')])

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="d-lg-flex flex-column">
                            <h5 class="mb-5">Item Ledger Report
                                <a href="{{ route('home') }}" class="ms-5 fs-6 mt-1  ">
                                    <i class="fa fa-arrow-left fa-1x  me-3"></i>
                                </a>
                                <a href="{{ route('item.ledger') }}" class="ms-2 fs-6 mt-1">
                                    <span class="fa fa-redo"></span>
                                </a>
                                <a href="{{ route('item.ledger-export') }}"
                                    class="btn btn-outline-primary btn-sm export mb-0 mt-sm-0 ms-3 mt-1" data-type="csv">
                                    <i class="fa fa-download"></i> Export
                                </a>
                            </h5>
                            <div class="d-lg-flex justify-content-start">
                                <form action="{{ route('item.ledger') }}" method="GET" role="search">
                                    <input type="search" name="search" value="{{ request()->input('search') }}"
                                        onchange="this.form.submit()" class="border rounded-pill px-3 py-1"
                                        placeholder="Search...">
                                    <button type='submit' class='border rounded-pill px-2 py-1 mx-n4'>
                                        <i class="fas fa-search"></i>
                                    </button>
                                </form>
                                <div class="ms-5 my-auto mt-lg-0 mt-4 align-self-start">
                                    <form action="{{ route('item.ledger') }}" method="GET" role="search">
                                        @csrf
                                        <div class="ms-auto my-auto">                                       

                                            <input type="date" name="from_date" class="border rounded-pill px-3 py-1">
                                            <input type="date" name="to_date" class="border rounded-pill px-3 py-1">
                                            <button type='submit' class='border rounded-pill px-2 py-1'>
                                                <i class="fas fa-search"></i>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-0 pb-0">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th
                                            class="text-uppercase  text-xxs font-weight-bolder  ps-4">
                                            Item </th>
                                        <th
                                            class="text-uppercase  text-xxs font-weight-bolder  ps-2">
                                            Quantity </th>
                                            @can('purchase-price-show')
                                        <th
                                            class="text-uppercase  text-xxs font-weight-bolder  ps-2">
                                            Amount Inc. VAT </th>
                                            @endcan
                                        <th
                                            class="text-uppercase  text-xxs font-weight-bolder  ps-2">
                                            Document Number </th>
                                        <th
                                            class="text-uppercase  text-xxs font-weight-bolder  ps-2">
                                            Document Type </th>
                                        <th
                                            class="text-uppercase  text-xxs font-weight-bolder  ps-2">
                                            Date </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($item_ledger as $key => $ledger)
                                        <tr>
                                            <td class="ps-4">
                                                <p class="text-xs font-weight-normal mb-0"> {{ $ledger->description }}</p>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-normal mb-0"> {{ $ledger->quantity }}</p>
                                            </td>
                                            @can('purchase-price-show')
                                            <td>
                                                <p class="text-xs font-weight-normal mb-0">
                                                    {{ $ledger->amount_including_vat }} Birr.
                                                </p>
                                            </td>
                                            @endcan
                                            <td>
                                                <p class="text-xs font-weight-normal mb-0">{{ $ledger->document_no }}
                                                </p>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-normal mb-0"> {{ $ledger->document_type }}
                                                </p>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-normal mb-0"> {{ $ledger->posting_date }}</p>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {{ $item_ledger->appends(['search' => request()->get('search')])->links('layouts.partial.pagination') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript"></script>
@endpush
