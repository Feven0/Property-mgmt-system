@extends('layouts.app')

@section('content')
    <nav>
        <div class="nav nav-tabs" id="nav-tab" role="tablist">
            <button class="nav-link ms-3 active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button"
                role="tab" aria-controls="nav-home" aria-selected="true">General</button>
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
                            <h4 class="mb-0 me-3">Tenant Information</h4>
                            <a href="{{ route('tenants.index') }}" class="btn btn-sm" title="Go Back">
                                <i class="fa fa-arrow-left"></i>
                            </a>
                            <a href="{{ route('tenants.index') }}" class="btn btn-sm ms-2" title="Reload Page">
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
                                <p><strong>Full Name:</strong> {{ $tenant->full_name }}</p>
                                <p><strong>Full Name in Amharic:</strong> {{ $tenant->full_name_amharic ?? 'N/A' }}</p>
                                <p><strong>Email:</strong> {{ $tenant->email }}</p>
                                <p><strong>Phone Number:</strong> {{ $tenant->phone_number }}</p>
                                <p><strong>Phone Number 2:</strong> {{ $tenant->phone_number_2 ?? 'N/A' }}</p>
                                <p><strong>Address:</strong> {{ $tenant->address }}</p>
                                <p><strong>ID/Passport Number:</strong> {{ $tenant->id_passport_no }}</p>
                                <p><strong>Gender:</strong> {{ ucfirst($tenant->gender) }}</p>
                                <p><strong>Tin Number:</strong> {{ $tenant->tin_number }}</p>

                                <p><strong>Primary Account Number:</strong> {{ $tenant->primary_account_number }}</p>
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
                            @can('create-tenants')
                                <button type="button" class="btn bg-gradient-info btn-block" data-bs-toggle="modal"
                                    data-bs-target="#attachements">
                                    + Add
                                </button>
                            @endcan
                        </div>
                        <div class="table-responsive mb-2">

                            @can('view-tenants')
                                <table class="table align-items-center mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-uppercase text-xxs font-weight-bolder">
                                                Type</th>
                                            <th class="text-uppercase text-xxs font-weight-bolder">
                                                File</th>
                                            <th class="text-uppercase text-xxs font-weight-bolder">
                                                Remark</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($attachements as $attachement)
                                            <tr>
                                                <td class="pe-3 dropend"> <a href="#" role="button" id="dropdownMenuLink"
                                                        data-bs-toggle="dropdown" aria-expanded="false"><i
                                                            class="fas fa-ellipsis-v"></i>

                                                    </a>
                                                    <ul class="dropdown-menu"
                                                        aria-labelledby="dropdownMenuLink zindex-dropdown">
                                                        @can('create-tenants')
                                                            <li>
                                                                <a href="#" data-bs-toggle="modal"
                                                                    data-bs-target="#exampleModalEdit{{ $attachement->id }}"
                                                                    data-id="{{ $attachement->id }}">
                                                                    <i
                                                                        class="fa fa-edit text-secondary text-lg position-relative text-lg ps-3"></i>Edit
                                                                </a>
                                                            </li>
                                                        @endcan
                                                        @can('delete-tenants')
                                                            <li>
                                                                <a href="#" id="deleteContact" data-bs-toggle="modal"
                                                                    data-bs-target="#exampleModaledelete{{ $attachement->id }}"
                                                                    data-id="{{ $attachement->id }}">
                                                                    <i
                                                                        class="fa fa-trash text-danger text-lg position-relative text-lg ps-3"></i>Delete
                                                                </a>
                                                            </li>
                                                        @endcan
                                                    </ul>{{ $attachement->attachement_type }}
                                                </td>


                                                <td style="max-width: 10ch; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"
                                                    class="text-info file-link" data-file-path="{{ $attachement->file_path }}">
                                                    <u>{{ $attachement->file_path }}</u>
                                                </td>
                                                <td class="ps-4">{{ $attachement->remark }}</td>
                                            </tr>
                                            <div class="modal fade" id="exampleModalEdit{{ $attachement->id }}" tabindex="-1"
                                                role="dialog" aria-labelledby="exampleModalSignTitle" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-body p-0">
                                                            <div class="">
                                                                <h5 class="p-3">Edit
                                                                    {{ $attachement->attachement_type }}
                                                                    @if ($attachement->file_path)
                                                                        <a href="#"
                                                                            class="file-link">{{ basename($attachement->file_path) }}</a>
                                                                    @endif ?
                                                                </h5>

                                                            </div>
                                                            <div class="modal-body p-2">
                                                                <form action="{{route('tenant-attachements.update',$attachement->id)}}" method="POST" enctype="multipart/form-data">
                                                                    @csrf
                                                                    @method('PUT')
                                                                <div class="input-group input-group-outline my-3">
                                                                    <input type="hidden" name="tenant_id"
                                                                        value="{{ $tenant->id }}">
                                                                    <select name="attachement_type" id="attachement_type"
                                                                        class="form-control" required>
                                                                        <option value="">Select attachement type
                                                                        </option>
                                                                        @foreach (config('enums.attachement_types') as $type)
                                                                            <option value="{{ $type }}"
                                                                                {{ $type == $attachement->attachement_type ? 'selected' : '' }}>
                                                                                {{ $type }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div class="input-group input-group-outline my-3">
                                                                   <input type="file" name="file">
                                                                </div>
                                                                <label class="m" for="">remark</label>
                                                                <div class="input-group input-group-outline my-3">
                                                                  <input type="text" class="form-control" value="{{$attachement->remark}}" name="remark">
                                                                </div>
                                                                <div class="float-end">
                                                                    <button type="submit"
                                                                     class="btn btn-primary m-3">save</button>
                                                                </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="modal fade" id="exampleModaledelete{{ $attachement->id }}"
                                                tabindex="-1" role="dialog" aria-labelledby="exampleModalSignTitle"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-md" role="document">

                                                    <div class="modal-content">
                                                        <div class="modal-body p-0">
                                                            <div class="card card-plain">

                                                                <div class="card-body pb-6">
                                                                    <h5>Are you sure you want to delete this
                                                                        {{ $attachement->attachement_type }} ?</h5>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <form action="{{route('tenant-attachements.destroy',$attachement->id)}}" method="post">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                
                                                                <button type="submit" class="btn btn-sm btn-danger">Yes,
                                                                    Delete</button>

                                                                </form>
                                                                <button type="button" data-bs-dismiss="modal"
                                                                    class="btn btn-sm btn-secondary"
                                                                    data-dismiss="modal">Cancel</button>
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

            <div class="modal fade" id="attachements" tabindex="-1" role="dialog" aria-labelledby="attachements"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-md" role="document">

                    <div class="modal-content">
                        <div class="modal-body p-0">
                            <div class="card card-plain">

                                <div class="card-body pb-6">

                                    <h5>Add Attachment</h5>
                                    <form action="{{ route('tenant-attachements.store') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="input-group input-group-outline my-3">
                                            <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">
                                            <select name="attachement_type" id="" class="form-control" required>
                                                <option value="">select attachement type</option>
                                                @foreach (config('enums.attachement_types') as $types)
                                                    <option value="{{ $types }}">{{ $types }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="input-group input-group-outline my-3">
                                           <input type="file" name="file"/>
                                        </div>
                                        <div class="input-group input-group-outline my-3">
                                            <input type="text" class="form-control" placeholder="remark..." name="remark"/>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="submit" class="btn bg-primary btn-sm m-0 me-2 text-white">Save
                                            </button>
                                            <button type="button"
                                                data-bs-dismiss="modal"class="btn bg-secondary btn-sm m-0 me-2 text-white">Cancel</button>

                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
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



            $('.file-link').on('click', function() {
                
                var filePath = $(this).text();
                console.log(filePath);
                filePath = filePath.replace(/\s/g, '');
                var fileExtension = filePath.split('.').pop().toLowerCase();
                $('#pdfModal').modal('show');
                var pdfViewerContent = '<object data="{{ asset('storage') }}/' + filePath +
                    '#toolbar=0" type="application/pdf" style="height:80vh;width:65vw;">';
                pdfViewerContent += '<embed src="{{ asset('storage') }}/' + filePath +
                    '#toolbar=0" type="application/pdf">';
                pdfViewerContent += '</object>';
                $('#pdfViewer').html(pdfViewerContent);

                currentMediaElement = $('#pdfViewer');
                $('.modal').on('hidden.bs.modal', function() {
                    if (currentMediaElement !== null) {
                        currentMediaElement.html('');
                        currentMediaElement = null;
                    }
                });
            });
    </script>
@endpush