@extends('layouts.app')

@section('content')

<div class="row m-3">
    <div class="card">
        <div class="d-flex align-items-center mt-2">
            <strong>
                <h3 class="me-3 mb-0">Invoices</h3>
            </strong>

            <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
                <i class="fa fa-arrow-left"></i>
            </a>
            <a href="{{ route('invoice.index') }}" class="btn btn-sm me-2" style="color: black;">
                <i class="fa fa-redo"></i>
            </a>
            @can('invoice-generate')
            <form action="{{route('generate-invoice')}}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-primary ms-3">Generate</button>
            </form>
            @endcan
            <form action="{{ route('invoice.index') }}" method="GET" class="d-flex align-items-center ms-3">
                <div class="input-group" style="max-width: 300px;">
                    <input type="text" name="search" value="{{ old('search', $search ?? '') }}"
                        placeholder="Search by name" class="form-control" aria-label="Search by name">
                    <button type="submit" class="btn border-0" aria-label="Search">
                        <i class="fas fa-search" style="color: black;"></i>
                    </button>
                    <button type="button" class="btn border-0" onclick="window.location='{{ route('invoice.index') }}'"
                        aria-label="Clear search">
                        <i class="fas fa-times" style="color: black;"></i>
                    </button>
                </div>
            </form>
        </div>
        <div class="table-responsive mt-3">
            <table class="table">
                <thead>
                    <tr>
                        <th>Document Date</th>
                        <th>Tenant</th>
                        <th>Building</th>
                        <th>Floor</th>
                        <th>Invoice Type</th>
                        <th>Total Amount</th>
                        <th>Paid amount</th>
                        <th>Remaining amount</th>
                        <th>Status</th>
                        <th>Document number</th>
                        <th>Month</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoices as $invoice)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @can('payment-approve')
                                        <div class="dropdown me-2">
                                            <button class="btn btn-link p-0 text-secondary" type="button"
                                                id="dropdownMenuButton{{ $invoice->id }}" data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $invoice->id }}">
                                                <li>
                                                    <a href="{{ route('invoice.show', $invoice->invoice_id) }}" class="dropdown-item">
                                                        <i class="fas fa-eye"></i> Show
                                                    </a>
                                                </li>


                                            </ul>
                                        </div>
                                    @endcan
                                    <span>{{ $invoice->generated_date }}</span>
                                </div>
                            </td>
                            <td>{{$invoice->full_name}}</td>
                            <td>{{$invoice->building}}</td>
                            <td>{{$invoice->floor_number}}</td>
                            <td>
                                @foreach (config('enums.invoice_types') as $key => $type)
                                    @if ($key == $invoice->type)
                                        {{$type}}
                                    @endif
                                @endforeach
                            </td>
                        

                            <td>{{number_format($invoice->total_amount,2)}}
                                <form method="POST" action="{{ route('pay') }}" id="paymentForm">
                                    @csrf 
                                    <input type="hidden" name="invoice_id" value="{{$invoice->id}}">
                                    <input type="hidden" name="return_url" value="https://google.com/returnurl" />
                                    <input type="hidden" name="amount" value="{{$invoice->total_amount}}">
                                    @if ($invoice->document_no == null)
                                        <input type="submit" class="btn btn-sm btn-primary" value="Pay" />
                                        @endif
                                    </form>
                            </td>
                            <td>{{$invoice->paid_amount}}</td>
                            <td>{{ number_format($invoice->total_amount - $invoice->paid_amount, 2) }}</td>
                            <td>{{$invoice->status}}</td>
                            <td>{{$invoice->document_no}}</td>
                            <td>{{$invoice->name}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


@endsection