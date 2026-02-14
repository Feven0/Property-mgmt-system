@extends('layouts.app')

@section('content')
<nav>
    <div class="nav nav-tabs" id="nav-tab" role="tablist">
        <button class="nav-link ms-3 active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home"
            type="button" role="tab" aria-controls="nav-home" aria-selected="true">General</button>
        <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button"
            role="tab" aria-controls="nav-profile" aria-selected="false">Attachments</button>
    </div>
</nav>
<div class="tab-content" id="nav-tabContent">
    <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
        <div class="container-fluid"
            style="height: 100vh; padding: 10px; margin-left: 10px; margin-right: 10px; width: 1600px;">
            <div class="card h-100 bg-white shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center bg-white p-3 rounded">
                    <div class="d-flex align-items-center">
                        <h4 class="mb-0 me-3">Employee Information</h4>
                        <a href="{{ route('employees.index') }}" class="btn btn-sm" title="Go Back">
                            <i class="fa fa-arrow-left"></i>
                        </a>
                        <a href="{{ route('employees.index') }}" class="btn btn-sm ms-2" title="Reload Page">
                            <i class="fa fa-redo"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="p-2 rounded mb-3" style="background-color: goldenrod; color: white;">
                        <h5 class="mb-0">Primary Information</h5>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong>Full Name:</strong> {{ $employee->f_name }} {{ $employee->l_name }}</p>
                            <p><strong>Full Name in Amharic:</strong>
                                {{ $employee->amharic_f_name }}{{$employee->amharic_l_name}}</p>
                            <p><strong>Email:</strong> {{ $employee->email }}</p>
                            <p><strong>Phone Number:</strong> {{ $employee->phone }}</p>
                            <p><strong>Years of Experience:</strong> {{ $employee->years_of_experience }}</p>
                            <p><strong>Employment date</strong> {{ $employee->employment_date }}</p>
                            <p><strong>Marital status</strong> {{ $employee->martial_status }}</p>
                            <p><strong>Birth Date:</strong> {{ $employee->birth_date }}</p>
                            <p>
                                <strong>Status:</strong>
                                <span class="badge {{ $employee->status == 1 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $employee->status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
        <div class="card bg-white m-3">
            <div class="card-header">
                <div class="row">
                    <div class="col-6 d-flex align-items-center">
                        <h6 class="mb-0">Attachments</h6>
                    </div>
                    <div class="col-6 text-end">
                        @can('create-employees')
                            <button type="button" class="btn bg-gradient-info btn-block" data-bs-toggle="modal"
                                data-bs-target="#attachments">
                                + Add
                            </button>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="table-responsive mb-2">
                @can('view-employees')
                    <table class="table align-items-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-uppercase text-xxs font-weight-bolder">Type</th>
                                <th class="text-uppercase text-xxs font-weight-bolder">File</th>
                                <th class="text-uppercase text-xxs font-weight-bolder">Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($attachements as $attachment)
                                <tr>
                                    <td class="pe-3 dropend">
                                        <a href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink zindex-dropdown">
                                            @can('create-employees')
                                                <li>
                                                    <a href="#" data-bs-toggle="modal"
                                                        data-bs-target="#exampleModalEdit{{ $attachment->id }}"
                                                        data-id="{{ $attachment->id }}">
                                                        <i class="fa fa-edit text-secondary text-lg"></i>Edit
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('delete-employees')
                                                <li>
                                                    <a href="#" data-bs-toggle="modal"
                                                        data-bs-target="#exampleModaledelete{{ $attachment->id }}"
                                                        data-id="{{ $attachment->id }}">
                                                        <i class="fa fa-trash text-danger text-lg"></i>Delete
                                                    </a>
                                                </li>
                                            @endcan
                                        </ul>
                                        {{ $attachment->attachement_type }}
                                    </td>
                                    <td style="max-width: 10ch; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"
                                        class="text-info file-link" data-file-path="{{ $attachment->file_path }}">
                                        <u>{{ basename($attachment->file_path) }}</u>
                                    </td>
                                    <td class="ps-4">{{ $attachment->remark }}</td>
                                </tr>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="exampleModalEdit{{ $attachment->id }}" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalSignTitle" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                                        <div class="modal-content">
                                            <div class="modal-body p-0">
                                                <h5 class="p-3">Edit {{ $attachment->attachment_type }}</h5>
                                                @if ($attachment->file_path)
                                                    <a href="#" class="file-link">{{ basename($attachment->file_path) }}</a>
                                                @endif
                                                <div class="modal-body p-2">
                                                    <form action="{{ route('attachments.update', $attachment->id) }}"
                                                        method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                                                        <div class="input-group input-group-outline my-3">
                                                            <select name="attachement_type" class="form-control" required>
                                                                <option value="">Select attachment type</option>
                                                                @foreach (config('enums.attachement_types') as $type)
                                                                    <option value="{{ $type }}" {{ $type == $attachment->attachment_type ? 'selected' : '' }}>
                                                                        {{ $type }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="input-group input-group-outline my-3">
                                                            <input type="file" name="file">
                                                        </div>
                                                        <label for="">Remark</label>
                                                        <div class="input-group input-group-outline my-3">
                                                            <input type="text" class="form-control"
                                                                value="{{ $attachment->remark }}" name="remark">
                                                        </div>
                                                        <div class="float-end">
                                                            <button type="submit" class="btn btn-primary m-3">Save</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Delete Modal -->
                                <div class="modal fade" id="exampleModaledelete{{ $attachment->id }}" tabindex="-1"
                                    role="dialog" aria-labelledby="exampleModalSignTitle" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                                        <div class="modal-content">
                                            <div class="modal-body p-0">
                                                <h5>Are you sure you want to delete this {{ $attachment->attachment_type }}?
                                                </h5>
                                                <div class="modal-footer">
                                                    <form action="{{ route('attachments.destroy', $attachment->id) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">Yes, Delete</button>
                                                    </form>
                                                    <button type="button" data-bs-dismiss="modal"
                                                        class="btn btn-sm btn-secondary">Cancel</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                @endcan
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="attachments" tabindex="-1" role="dialog" aria-labelledby="attachments" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Attachment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('attachments.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                    <div class="mb-3">
                        <select name="attachement_type" class="form-control" required>
                            <option value="">Select attachment type</option>
                            @foreach (config('enums.attachement_types') as $types)
                                <option value="{{ $types }}">{{ $types }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <input type="file" name="file" class="form-control" required />
                    </div>
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Remark..." name="remark" />
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="pdfModal" tabindex="-1" role="dialog" aria-labelledby="pdfModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg col-md-12 offset-md-12" role="document">
            <div class="modal-content" style="background: none;border:none;">            
                <div class="modal-body" > 
                    <button type="button" class="btn bg-white text-lg text-bold" data-bs-dismiss="modal" >&times;</button>                                       
                    <div  id="pdfViewer"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')

    <script>
        const navLinks = document.querySelectorAll('.nav-link');
        const currentTab = localStorage.getItem('selectedTab') || 'home';
        navLinks.forEach(link => {
            if (link.id === `nav-${currentTab}-tab`) {
                link.classList.add('active');
                link.setAttribute('aria-selected', 'true');
            } else {
                link.classList.remove('active');
                link.setAttribute('aria-selected', 'false');
            }
        });
        const tabPanes = document.querySelectorAll('.tab-pane');
        tabPanes.forEach(pane => {
            if (pane.id === `nav-${currentTab}`) {
                pane.classList.add('show', 'active');
                console.log(pane.id, pane.classList);

            } else {

                pane.classList.remove('show', 'active');
                console.log(pane.classList);

            }
        });
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                const tabId = link.id.slice(4, -4);
                localStorage.setItem('selectedTab', tabId);
            });
        });



        $('.file-link').on('click', function () {
            var filePath = $(this).data('file-path');
            console.log(filePath);

            var fullPath = '{{ asset('storage') }}/' + filePath;

            $('#pdfModal').modal('show');

            var pdfViewerContent = '<object data="' + fullPath + '#toolbar=0" type="application/pdf" style="height:80vh;width:100%;">';
            pdfViewerContent += '<embed src="' + fullPath + '#toolbar=0" type="application/pdf">';
            pdfViewerContent += '</object>';
            $('#pdfViewer').html(pdfViewerContent);

            $('#pdfModal').on('hidden.bs.modal', function () {
                $('#pdfViewer').html('');
            });
        });

    </script>
@endpush