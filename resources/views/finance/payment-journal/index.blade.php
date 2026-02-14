@extends('layouts.admin', ['activePage' => 'paymentjournal', 'titlePage' => __('Payment Journal')])

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-lg-flex">
                        <div>
                            <h5 class="mb-0">Payment Journal</h5>
                        </div>
                        <div class="ms-auto my-auto mt-lg-0 mt-4">
                            <div class="ms-auto my-auto">

                            </div>
                        </div>


                    </div>
                </div>
                <div class="card-body px-0 pb-0">
                    <div class="table-responsive">

                        @can('payment-journal-list')
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        @can('payment-journal-list')
                                            <th class="p-0"></th>
                                        @endcan
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            Date</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            Supplier Name
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            PO Number
                                        </th>

                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            Amount
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            Remaining Amount
                                        </th>


                                        @can('payment-journal-pay')
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">

                                            </th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($supplier_ledger_entry as $key => $supplier_ledger_entry)
                                        <tr>
                                            @can('payment-journal-list')
                                                <td class="ps-5 dropend"> <a href="#" role="button" id="dropdownMenuLink"
                                                        data-bs-toggle="dropdown" aria-expanded="false"><i
                                                            class="fas fa-ellipsis-v"></i>

                                                    </a>

                                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink zindex-dropdown">

                                                        <li><a href="{{ route('paymentjournal.show', $supplier_ledger_entry->id) }}"
                                                                data-bs-toggle="tooltip" data-bs-original-title="Preview product">
                                                                <i
                                                                    class="material-icons text-secondary position-relative text-lg">visibility</i>
                                                                View
                                                            </a>
                                                        </li>
                                                       




                                                    </ul>
                                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink zindex-dropdown">

                                                        <a href="{{ route('paymentjournal.show', $supplier_ledger_entry->id) }}"
                                                            data-bs-toggle="tooltip" data-bs-original-title="Preview product">
                                                            <i
                                                                class="material-icons text-secondary position-relative text-lg">visibility</i>
                                                            pay
                                                        </a>




                                                    </ul>
                                                </td>
                                            @endcan
                                            <td>


                                                <p class="text-xs font-weight-normal mb-0">
                                                <h6 class="mb-0 text-xs">{{ $supplier_ledger_entry->posting_date }}</h6>
                                                </p>

                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-normal mb-0">
                                                <h6 class="mb-0 text-xs"> {{ $supplier_ledger_entry->supplier_name }} </h6>
                                                </p>

                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-normal mb-0">
                                                    {{ $supplier_ledger_entry->po_number }}
                                                </p>

                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-normal mb-0">
                                                    {{ $supplier_ledger_entry->amount }}
                                                </p>

                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-normal mb-0">
                                                    {{ $supplier_ledger_entry->remaining_amount }}
                                                </p>

                                            </td>


                                            <td>


                                            </td>


                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endcan
                        {{-- {{ $branch->links('layouts.partial.pagination') }} --}}
                    </div>
                </div>
            </div>
        </div>
    </div>




    </div>
@endsection
