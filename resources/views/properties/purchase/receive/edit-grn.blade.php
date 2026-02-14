@extends('layouts.admin', ['activePage' => 'purchase-receive', 'titlePage' => __('Received Purchased')])
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col">
                <div class="card mb-5">
                    <div class="card-header">
                        <div class="col-lg-12 mb-4">
                            <div class="card-body px-0 pb-0">
                                <form action="{{ route('update-grn') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="purchase_receive_id" value="{{ $purcahseheader->id }}">
                                    <div class="table-responsive">
                                        <table class="table  align-items-center mb-0">
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <p class="text-xl font-weight-bold m-2">Order Date :
                                                            {{ date('M-d-Y', strtotime($purcahseheader->order_date)) }}
                                                        </p>
                                                    </td>
                                                    <td>
                                                    </td>
                                                    <td>
                                                        <p class="text-xl font-weight-bold m-2">Po Number
                                                            :{{ $purcahseheader->po_number }}
                                                        </p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <p class="text-xl font-weight-bold m-2">Supplier :
                                                            {{ $purcahseheader->supplier_name }} </p>
                                                    </td>
                                                    <td>
                                                    </td>
                                                    <td>
                                                        <p class="text-xl font-weight-bold m-2">GRN Number:
                                                            {{ $purcahseheader->grn_unmber }}</p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form class="form">
                            <div class="table-responsive">
                                <table class="table align-items-center">
                                    <thead>
                                        <tr class="bg-dark">
                                            <th class="text-white font-weight-bolder mb-0 text-uppercase ">
                                                Item Description
                                            </th>
                                            <th class="text-white font-weight-bolder mb-0 text-uppercase ">
                                                unit of measure
                                            </th>
                                            <th class="text-white font-weight-bolder mb-0 text-uppercase ">
                                                quantity
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($purchase_grn as $purchase_grn)
                                            <tr>
                                                @php
                                                    $purchase_grn_location = $purchase_grn->descriptions;
                                                    $purchase_location_id = $purchase_grn->location_id;
                                                @endphp
                                                <td>{{ $purchase_grn->description }}</td>
                                                <td>{{ $purchase_grn->code }}</td>
                                                <td>{{ $purchase_grn->quantity }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                    </div>
                </div>

                <div class="col-lg-12 mb-4">
                    <div class="card mb-4">
                        <div class="card-header pb-0 p-3">

                            <div class="row">
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Grn number</label>
                                        <input type="grn_unmber" name="grn_unmber" value="{{ $purcahseheader->grn_unmber }}"
                                            class="form-control" onfocus="focused(this)" onfocusout="defocused(this)"
                                            placeholder="please insert Grn number" required>

                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Received Date</label>
                                        <input type="date" name="received_date"
                                            value="{{ $purcahseheader->received_date }}" class="form-control"
                                            onfocus="focused(this)" onfocusout="defocused(this)" required>

                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Location</label>
                                        <select name="location_id" id="" class="form-control" required>
                                            <option
                                                value="{{ $purchase_location_id }}
                                           ">
                                                {{ $purchase_grn_location }}</option>
                                            @foreach ($location as $location)
                                                @if ($location->id != $purchase_location_id)
                                                    <option value="{{ $location->id }}"> {{ $location->description }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>plate number</label>
                                        <input type="text" name="plate_no" value="{{ $purcahseheader->plate_no }}"
                                            class="form-control" onfocus="focused(this)" onfocusout="defocused(this)"
                                            required>

                                    </div>
                                </div>
                            </div>
                            <br>
                            <button class="btn bg-gradient-dark ms-auto mb-0 js-btn-next mb-2"
                                type="submit">Update</button>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    @endsection
