@extends('layouts.app')

@section('content')
<div class="row card m-3">

<div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">GRN Details - {{ $grnNumber }}</h3>
        </strong>

        <a href="{{ route('grn-report.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>

        <a href="{{ route('grn.show', ['grnNumber' => $grnNumber]) }}" class="btn justify-between btn-sm me-2" style="color: black;">
    <i class="fa fa-redo"></i>
</a>

    </div>


    <div class="table-responsive mt-3">
        <table class="table">
            <thead class="bg-golden">
                <tr>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Unit Cost</th>
                    <th>Grand Total</th>
                    <th>Supplier</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grnDetails as $detail)
                    <tr>
                        <td>{{ $detail->item_description }}</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>${{ number_format($detail->unit_cost, 2) }}</td>
                        <td>${{ number_format($detail->grand_total, 2) }}</td>
                        <td>{{ $detail->supplier_name }}</td>
                    </tr>
                @endforeach
            </tbody>
            <!-- Grand Total Footer -->
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end"><strong>Total Grand Amount:</strong></td>
                    <td><strong>${{ number_format($grandTotal, 2) }}</strong></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Modal for Viewing GRN Details -->
<div class="modal fade" id="grnModal" tabindex="-1" aria-labelledby="grnModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="grnModalLabel">GRN Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Quantity</th>
                            <th>Unit Cost</th>
                            <th>Grand Total</th>
                            <th>Supplier</th>
                        </tr>
                    </thead>
                    <tbody id="grnItems"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
