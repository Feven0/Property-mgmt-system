@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="card-body">
        <div class="d-flex align-items-center mb-4">
            <div class="d-flex align-items-center">

                <h3 class="mb-0">Invoice Details</h3>
            </div>
            <div class="d-flex align-items-center">
                <a href="{{ route('invoice.index') }}" class="btn btn-sm me-2 ms-4" style="color: black;">
                    <i class="fa fa-arrow-left"></i>
                </a>
                <button class="btn p-0 me-2 ms-4" onclick="location.reload();"
                    style="background: none; border: none; color: black;">
                    <i class="fas fa-redo"></i>
                </button>

                @can('create-paid-attachments')
                    <button type="button" class="btn ms-4" style="background-color: goldenrod; color: white;"
                        data-bs-toggle="modal" data-bs-target="#addAttachmentModal">
                        + Add Attachment
                    </button>
                @endcan
                <a href="{{route('invoice.print',$invoice->id)}}" class="btn btn-primary ms-4" onclick="printInvoice()">
                    <i class="fas fa-print"></i> Print Invoice
                </a>
            </div>
        </div>


        <div class="row">

        <div class="col-md-6">
        <div class="mb-3">
            <strong>Document Date:</strong> {{ $invoice->generated_date }}
        </div>
        <div class="mb-3">
            <strong>Tenant:</strong> {{ $invoice->tenant_name }}
        </div>
        <div class="mb-3">
            <strong>Building:</strong> {{ $invoice->building_name }}
        </div>
        <div class="mb-3">
            <strong>Floor:</strong> {{ $invoice->floor_number }}
        </div>
        <div class="mb-3">
            <strong>Block:</strong> {{ $invoice->block_number }}
        </div>
        <div class="mb-3">
            <strong>Invoice Type: </strong>
            @foreach (config('enums.invoice_types') as $key => $type)
                @if ($key == $invoice->type)
                    {{ $type }}
                @endif
            @endforeach
        </div>
        <div class="mb-3">
            <strong>Rent Total Amount:</strong> {{ number_format($invoice->total_amount, 2) }}
        </div>
        <div class="mb-3">
            <strong>Month:</strong> {{ $invoice->month_name }}
        </div>
    </div>


    <div class="col-md-6">
    <h4>Payment Detail</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Type</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($utilityShares as $type => $amount)
            <tr>
                <td>{{ ucfirst($type) }}</td>
                <td>{{ number_format($amount, 2) }} birr</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th>Utility Total payment</th>
                <th>{{ number_format(collect($utilityShares)->sum(), 2) }} birr</th>
            </tr>
            @if($invoice->type !== 1)
            <tr>
                <th>Rent Total</th>
                <th>{{ number_format($invoice->total_amount, 2) }} birr</th>
            </tr>
            <tr>
                <th>Grand Total</th>
                <th>
                {{ number_format(collect($utilityShares)->sum() + $invoice->total_amount, 2) }} birr
                </th>
            </tr>
            @endif
        </tfoot>
    </table>

</div>



</div>




    </div>
</div>

<div class="row card m-3">
    <div class="card-body">
        <h4>Attachments</h4>
        @if($invoice['attachment']->isEmpty())
            <p>No attachments found.</p>
        @else
            <table class="table">
                <thead class="bg-golden">
                    <tr>
                        <th></th>
                        <th>Attachment Type</th>
                        <th>File</th>
                        <th>Download</th>
                        <th>Rent Total Amount</th>
                        <th>Utilities Amount</th>
                        <th>Paid Amount</th>
                        @can('payment-approve')
                            <th>Enter amount</th>
                        @endcan
                        <th>Remark</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice['attachment'] as $attachment)
                        <tr>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-link" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <li>
                                            <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                data-bs-target="#editAttachmentModal"
                                                data-attachment-id="{{ $attachment->id }}">
                                                Edit
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal"
                                                data-bs-target="#deleteAttachmentModal"
                                                data-attachment-id="{{ $attachment->id }}">
                                                Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>

                            <td>{{ $attachment->attachment_type }}</td>
                            <td>
                                <u class="view-pdf"
                                    data-file-path="{{ asset('storage/' . $attachment->file_path) }}">{{ $attachment->file_path }}</u>
                            </td>
                            <td>
                                <a href="{{ asset('storage/' . $attachment->file_path) }}" class="btn btn-link" download>
                                    <i class="fas fa-download"></i>
                                </a>
                            </td>
                            {{-- <td>{{$attachment->total_amount}}</td> --}}
                            <td>{{ number_format($invoice->total_amount, 2) }}</td>
                            <td>{{ number_format(collect($utilityShares)->sum(), 2) }} birr</td>
                        
                            <td class="paid-amount" data-attachment-id="{{ $attachment->id }}">
                                @if($invoice->status == 'complete')
                                {{ $invoice->amount_paid ?? '0.00' }}
                                @else
                                {{'verifying'}}
                                @endif
                            </td>

                            @can('payment-approve')
                        
                            @if ($invoice->aprrover == null)
                                @if(($attachment->attachment_type == "invoice from chapa") && ($invoice->ref !== null))
                                <td>
                                    <form action="{{route('callback',$invoice->ref)}}" method="POST">
                                        @csrf
                                    <input type="hidden" name="invoice_id" value="{{$invoice->id}}">
                                    @if ($invoice->status != "complete")                                  
                                    <button type="submit" class="btn btn-primary btn-sm enter-paid-amount">
                                        Verify Transaction 
                                    </button>
                                    @endif
                                    </form>
                                </td>
                                @elseif($attachment->attachment_type != "invoice from chapa")
                                <td>
                                    @if ($invoice->status != "complete") 
                                    <button type="button" class="btn btn-primary btn-sm enter-paid-amount" data-bs-toggle="modal"
                                        data-bs-target="#paidAmountModal" data-attachment-id="{{ $attachment->id }}">
                                        Cash Receive 
                                    </button>
                                    @endif
                                </td>
                                @else
                                @endif
                            @endif
                            @endcan
                            <td>{{ $attachment->remark }}</td>

                        </tr>
                        <div class="modal fade" id="paidAmountModal" tabindex="-1" role="dialog" aria-labelledby="paidAmountModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="paidAmountModalLabel">Enter Paid Amount</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    
                                    <div class="modal-body">
                                        <form action="{{route('invoices.updatePaidAmount')}}" method="post" id="paidAmountForm">
                                            @csrf
                                            <input type="hidden" name="attachment_id" id="attachment_id">
                                            <input type="hidden" name="invoice_id" id="invoice_id" value="{{ $invoice->id }}"> 
                                            <input type="hidden" name="tenant_id"  value="{{ $invoice->tenant_id }}"> 
                                            <input type="hidden" name="path" value="{{$attachment->file_path}}" />
                                            <div class="mb-3">
                                                 <label for="paid_amount" class="form-label">Paid Amount</label>
                                                <input type="number" name="paid_amount" id="paid_amount" class="form-control" required>
                                            </div>
                        
                                            <div class="mb-3">
                                                 <label for="document_no" class="form-label">Document No.</label>
                                                <input type="number" name="document_no" id="paid_amount" class="form-control" required>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        

                        <div class="modal fade" id="editAttachmentModal" tabindex="-1" role="dialog" aria-labelledby="editAttachmentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editAttachmentModalLabel">Edit Attachment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('rental-attachments.update',$attachment->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="tenant_id" value="{{ $invoice->tenant_id }}">
                    <div class="mb-3">
                        <label for="attachment_type" class="form-label">Attachment Type</label>
                        <select name="attachment_type" class="form-select" required>
                            <option value="">Select attachment type</option>
                            <option value="Invoice">Invoice</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="file" class="form-label">File</label>
                        <input type="file" name="file" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="remark" class="form-label">Remark</label>
                        <input type="text" name="remark" class="form-control" placeholder="Optional remark">
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>


<div class="modal fade" id="addAttachmentModal" tabindex="-1" role="dialog" aria-labelledby="addAttachmentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAttachmentModalLabel">Add Attachment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('rental-attachments.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="tenant_id" value="{{ $invoice->tenant_id }}">
                    <input type="hidden" name="invoice_id" value="{{ $invoice->id}}">
                    <div class="mb-3">
                        <label for="attachment_type" class="form-label">Attachment Type</label>
                        <select name="attachment_type" class="form-select" required>
                            <option value="">Select attachment type</option>
                            <option value="Invoice">Invoice</option>
                            <!-- Add other options as needed -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="file" class="form-label">File</label>
                        <input type="file" name="file" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="remark" class="form-label">Remark</label>
                        <input type="text" name="remark" class="form-control" placeholder="Optional remark">
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>






<div class="modal fade" id="pdfModal" tabindex="-1" role="dialog" aria-labelledby="pdfModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="background: none; border: none;">
            <div class="modal-body">
                <button type="button" class="btn bg-white text-lg text-bold" data-bs-dismiss="modal">&times;</button>
                <iframe id="pdfViewer" style="width: 100%; height: 500px;" frameborder="0"></iframe>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="deleteAttachmentModal" tabindex="-1" role="dialog"
    aria-labelledby="deleteAttachmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteAttachmentModalLabel">Delete Attachment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this attachment?</p>
                <form id="deleteAttachmentForm" action="{{ route('rental-attachments.destroy', 0) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="attachment_id" id="delete_attachment_id">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const pdfLinks = document.querySelectorAll('.view-pdf');
            const pdfViewer = document.getElementById('pdfViewer');

            pdfLinks.forEach(link => {
                link.addEventListener('click', function (event) {
                    event.preventDefault();
                    const filePath = this.getAttribute('data-file-path');
                    pdfViewer.src = filePath;
                    const pdfModal = new bootstrap.Modal(document.getElementById('pdfModal'));
                    pdfModal.show();
                });
            });


           
        });

        const editButtons = document.querySelectorAll('.edit-attachment');
        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                const attachmentId = this.getAttribute('data-attachment-id');
                const attachmentType = this.getAttribute('data-attachment-type');
                const remark = this.getAttribute('data-remark');
                document.getElementById('edit_attachment_id').value = attachmentId;
                document.getElementById('edit_attachment_type').value = attachmentType;
                document.getElementById('edit_remark').value = remark;
                const formAction = `{{ route('rental-attachments.update', '') }}/${attachmentId}`;
                document.getElementById('editAttachmentForm').action = formAction;
            });
        });

        const deleteButtons = document.querySelectorAll('.delete-attachment');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const attachmentId = this.getAttribute('data-attachment-id');
                document.getElementById('delete_attachment_id').value = attachmentId;
                const formAction = `{{ route('rental-attachments.destroy', '') }}/${attachmentId}`;
                document.getElementById('deleteAttachmentForm').action = formAction;
            });
        });

        $('#editAttachmentModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var attachmentId = button.data('attachment-id');
            var attachmentType = button.data('attachment-type');
            var remark = button.data('remark');

            var modal = $(this);
            modal.find('#edit_attachment_id').val(attachmentId);
            modal.find('#edit_attachment_type').val(attachmentType);
            modal.find('#edit_remark').val(remark);
        });

        $('#deleteAttachmentModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var attachmentId = button.data('attachment-id');

            var modal = $(this);
            modal.find('#delete_attachment_id').val(attachmentId);
        });

        $(document).on('click', '.enter-paid-amount', function () {
        var attachmentId = $(this).data('attachment-id');
        $('#attachment_id').val(attachmentId);
    });
    document.addEventListener('DOMContentLoaded', function () {
        const paidAmountForm = document.getElementById('paidAmountForm');
    });
    </script>
@endpush

@endsection