@extends('layouts.app', ['activePage' => 'suppliers', 'titlePage' => __('Suppliers')])

@section('content')
    <div class="container-fluid ">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="m-3 pb-0">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-0">Suppliers
                                    <a href="{{ route('home') }}" class="ms-5 fs-6 mt-1" style="color: black;">
                                        <i class="fa fa-arrow-left fa-1x me-3"></i>
                                    </a>
                                    <a href="{{ route('suppliers.index') }}" class="ms-3 fs-6 mt-1" style="color: black;">
                                        <span class="fa fa-redo"></span>
        
                                    </a>
                                    @can('supplier-create')
                                    <a  href="{{ route('suppliers.create') }}" class="ms-4  mt-1 " style="color: black;">
                                        <i class="fa fa-plus fa-1x text-lg"></i>
                                    </a>
                                    @endcan
                                    {{-- <a href="#" class="btn btn-outline-info btn-sm  ms-5 mt-2"
                                    data-bs-toggle="modal" data-bs-target="#import">
                                    <i class="fa fa-download text-lg" aria-hidden="true"></i>
                                    import
                                    </a>
                                    <a href="#" class="btn btn-outline-success btn-sm  ms-1 mt-2"
                                                    aria-expanded="false">
                                                    <i class="fa fa-file-excel text-lg" aria-hidden="true"></i>
                                                    Export
                                    </a> --}}
                                </h5>
                            </div>
                            <div class="ms-auto my-auto mt-lg-0 mt-4">
                                <div class="ms-auto my-auto">                                    
                                    <div class="modal fade" id="import" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog mt-lg-10">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="ModalLabel">Import CSV</h5>
                                                    <i class="material-icons ms-3">file_upload</i>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>You can browse your computer for a file.</p>
                                                    <div class="input-group input-group-dynamic mb-3">
                                                        <label class="form-label">Browse file...</label>
                                                        <input type="email" class="form-control" onfocus="focused(this)"
                                                            onfocusout="defocused(this)">
                                                    </div>
                                                    <div class="form-check is-filled">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="importCheck" checked="">
                                                        <label class="custom-control-label" for="importCheck">I accept the
                                                            terms and conditions</label>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn bg-gradient-secondary btn-sm"
                                                        data-bs-dismiss="modal">Close</button>
                                                    <button type="button"
                                                        class="btn bg-gradient-primary btn-sm">Upload</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-0 pb-0">
                        <div class="px-2">
                            <form action="{{ route('suppliers.index') }}" method="GET" role="search">
                                <div class="input-group mb-3">
                                    <input type="search" id="search" name="search" value="{{ request()->input('search') }}" class="border rounded-pill px-3 py-1" placeholder="Search" autocomplete="off">
                                    <div class="input-group-append">
                                        <button type="submit" class="border rounded-pill px-2 py-1">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        <button type="button" id="clear-search" class="border rounded-pill px-2 py-1">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table  table-hover  align-items-center mb-0">
                                <thead  class="table-light">
                                    <tr>
                                        <th></th>
                                        <th   class="text-uppercase text-primery text-xs font-weight-bolder ps-2 my-auto  px-2 ">
                                            Name
                                        </th>
                                        <th
                                        class="text-uppercase text-primery text-xs font-weight-bolder ps-2 my-auto  px-2 ">
                                            Tin No.</th>
                                       
                                            <th
                                            class="text-uppercase text-primery text-xs font-weight-bolder ps-2 my-auto  px-2 ">
                                            Address</th>

                                            <th 
                                            class="text-uppercase text-primery text-xs font-weight-bolder ps-2 my-auto  px-2 ">
                                            Email</th>
                                            

                                     
                                            
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $key => $supplier)
                                        <tr>
                                            <td>
                                                
                                                <div class="d-flex px-2">
                                                    <div class="m-3 mt-1">
                                                        <a href="#" role="button" id="dropdownMenuLink"
                                                            data-bs-toggle="dropdown" aria-expanded="false"><i
                                                                class="fas fa-ellipsis-v"></i>

                                                        </a>

                                                        <ul class="dropdown-menu"
                                                            aria-labelledby="dropdownMenuLink zindex-dropdown">                                                          
                                                       
                                                            @can('supplier-edit')
                                                            <li>
                                                                <a href="{{ route('suppliers.edit', $supplier->id) }}" class="dropdown-item text-warning">
                                                                    <i class="fas fa-edit"></i> Edit
                                                                </a>
                                                            </li>                                                           
                                                            @endcan
                                                      
                                                            @can('supplier-delete')                                                          
                                                            <li>
                                                                <a href="#" id="deleteContact" class="dropdown-item text-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#exampleModaledelete{{ $supplier->id }}"
                                                                data-id="{{ $supplier->id }}">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </a>                                                            
                                                            </li>
                                                             @endcan
                                                        </ul>
                                                    </div>
                                                   
                                                </div>
                                            </td>
                                          
                                          <td>
                                            <div class="d-flex">
                                            <div>
                                                <img src="{{ asset('assets/person.png') }}"
                                                    class="avatar avatar-sm rounded-circle me-2">
                                            </div>
                                            <div class="my-auto">
                                                <h6 class="mb-0 text-bold">
                                                    <a href="{{route('suppliers.show',$supplier->id)}}" class="text-primary font-weight-bold text-decoration-underline">
                                                    {{ $supplier->supplier_name }}
                                                    </a>
                                                </h6>
                                            </div>
                                        </div>
                                          </td>
                                            <td>
                                                <p class="">{{ $supplier->tin_number }}</p>
                                            </td>
                                        </td>
                                        <td>
                                            <p class="">{{ $supplier->address }}</p>
                                        </td>
                                        <td>
                                            <p class="text-bold">{{ $supplier->email }}</p>
                                        </td>
                                        
                                          

                                       
                                        </tr>
                                        <div class="modal fade" id="exampleModaledelete{{$supplier->id }}" tabindex="-1" role="dialog"
                                            aria-labelledby="exampleModalSignTitle" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                                               
                                                <div class="modal-content">
                                                    <div class="modal-body p-0">
                                                        <div class="card card-plain">
                                                            
                                                            <div class="card-body pb-6">
                                                               
                                                                    <h5>Are you sure you want to delete {{ $supplier->supplier_name }} ?</h5>
                                                  
                                                            </div>
                                                         
                                                        </div>
                                                        <div class="modal-footer">
                                                            <form action="{{route('suppliers.destroy',$supplier->id)}}" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                 
                                                            <button type="submit" class="btn btn-danger">Yes, Delete</button>

                                                            </form>
                                 
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                                  </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                            {{ $data->links('layouts.partials.pagination') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
           

            $('#filter-form').on('submit', function(event) {
                event.preventDefault();
                performSearch();
            });

            function performSearch() {
                var search = $('#search').val();
                var baseURL = window.location.protocol + '//' + window.location.host;
                var url = baseURL + '/suppliers?search=' + encodeURIComponent(search);
                window.location.href = url;
            }
        });

        document.addEventListener("DOMContentLoaded", function() {
            var searchInput = document.getElementById('search');
            var clearButton = document.getElementById('clear-search');
            clearButton.addEventListener('click', function() {
                window.location.href = "{{ route('suppliers.index') }}";
            });
        });
    </script>
@endpush

