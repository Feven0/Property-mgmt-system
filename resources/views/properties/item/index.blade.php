@extends('layouts.app', ['activePage' => 'item', 'titlePage' => __('Item')])

@section('content')

    <div class="row">
        <div class="m-3">
            <div class="">
                <div class="">
                    <div class="d-flex align-items-center mb-sm-0 mb-3">
                        <div class="modal fade" id="import" tabindex="-1" aria-hidden="true" style="display: none;">
                            <div class="modal-dialog mt-lg-10">
                                <div class="modal-content">
                                    <form action="{{ route('item.import') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="ModalLabel">Import</h5>
                                            <i class="material-icons ms-3">file_upload</i>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="input-group input-group-dynamic mb-3">
                                                <input type="file" name="file" class="form-control"
                                                    onfocus="focused(this)" onfocusout="defocused(this)">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn bg-gradient-secondary btn-sm"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn bg-gradient-primary btn-sm">Upload</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="m-3 pb-0">
                    <div class="d-lg-flex">
                        <div>
                            <h5 class="mb-0">Item
                                <a href="{{ route('home') }}" class="ms-5 fs-6 mt-1  ">
                                    <i class="fa fa-arrow-left fa-1x  me-3"></i>
                                </a>
                                <a href="{{ route('item.index') }}" class="ms-3 fs-6 mt-1">
                                    <span class="fa fa-redo"></span>

                                </a>
                                @can('item-create')
                                    <a href="{{ route('item.create') }}" class="ms-4  mt-1 ">
                                        <i class="fa fa-plus fa-1x text-lg"></i>
                                    </a>
                                @endcan
                                {{-- @can('item-create')
                            <a data-bs-toggle="modal" data-bs-target="#import"
                                class="btn btn-outline-info btn-sm  ms-5" aria-expanded="false">
                                <i class="fa fa-download fa-1x text-lg"></i>
                                import</a>
                            @endcan --}}
                            </h5>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pb-0">
                    <div class="px-2 mb-3">
                        <form action="{{ route('item.index') }}" method="GET" role="search">
                            <div class="input-group">
                                <input type="search" id="search" name="search" value="{{ request()->input('search') }}"
                                    class="border rounded-pill px-3 py-1" placeholder="Search" autocomplete="off">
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

                        @can('item-list')
                            <table class="table table-hover align-items-center mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th></th>

                                        <th class="text-uppercase text-primery  font-weight-bolder ps-2 my-auto  px-2 ">
                                            Description</th>
                                        <th class="text-uppercase text-primery  font-weight-bolder ps-2 my-auto  px-2 ">
                                            Unit of measure</th>

                                        <th class="text-uppercase text-primery  font-weight-bolder ps-2 my-auto  px-2 ">
                                            Item catagory</th>
                                        <th class="text-uppercase text-primery  font-weight-bolder ps-2 my-auto  px-2 ">
                                            Product Group</th>

                                        <th class="text-uppercase text-primery  font-weight-bolder ps-2 my-auto  px-2 ">
                                            Model</th>
                                        <th class="text-uppercase text-primery  font-weight-bolder ps-2 my-auto  px-2 ">
                                            Part No.</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $key => $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2">
                                                    <div class="me-3 mt-1">
                                                        <a href="#" role="button" id="dropdownMenuLink"
                                                            data-bs-toggle="dropdown" aria-expanded="false"><i
                                                                class="fas fa-ellipsis-v"></i>

                                                        </a>
                                                        <ul class="dropdown-menu"
                                                            aria-labelledby="dropdownMenuLink zindex-dropdown">
                                                            <li>
                                                                @can('item-edit')
                                                                    <a href="{{ route('item.edit', $item->id) }}">
                                                                        <i class="fas fa-edit"></i> Edit
                                                                    </a>
                                                                @endcan


                                                            </li>
                                                            <li>
                                                                @can('item-delete')
                                                                    <a href="#" id="deleteContact" data-bs-toggle="modal"
                                                                        data-bs-target="#exampleModaledelete{{ $item->id }}"
                                                                        data-id="{{ $item->id }}">
                                                                        <i class="fas fa-trash text-danger"></i> Delete
                                                                       </a>
                                                                @endcan
                                                            </li>
                                                        </ul>
                                                    </div>

                                                </div>
                                            </td>
                                           
                                            <td>
                                                <p class=" text-wrap font-weight-normal mb-0">{{ $item->description }}</p>
                                            </td>
                                            <td>
                                                <p class=" font-weight-normal mb-0">{{ $item->unit_of_measures_code }}
                                                </p>
                                            </td>
                                           
                                            <td>
                                                <p class=" font-weight-normal mb-0">{{ $item->item_categories_code }}</p>
                                            </td>
                                            <td>
                                                <p class=" font-weight-normal mb-0">{{ $item->product_groups_code }}</p>
                                            </td>
                                          
                                          
                                            <td>
                                                <p class=" font-weight-normal mb-0 ms-2">
                                                    {{ $item->model ? $item->model : ' -' }}</p>
                                            </td>
                                            <td>
                                                <p class=" font-weight-normal mb-0 ms-2 ">
                                                    {{ $item->part_no ? $item->part_no : ' -' }}</p>
                                            </td>
                                           



                                        </tr>
                                        <div class="modal fade" id="exampleModaledelete{{ $item->id }}" tabindex="-1"
                                            role="dialog" aria-labelledby="exampleModalSignTitle" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-md" role="document">

                                                <div class="modal-content">
                                                    <div class="modal-body p-0">
                                                        <div class="card card-plain">

                                                            <div class="card-body pb-6">

                                                                <h5>Are you sure you want to delete {{ $item->description }} ?</h5>

                                                            </div>

                                                        </div>
                                                        <div class="modal-footer">
                                                            {!! Form::open([
                                                                'method' => 'DELETE',
                                                                'id' => 'myform',
                                                                'route' => ['item.destroy', $item->id],
                                                                'style' => 'display:inline',
                                                            ]) !!}
                                                            <button type="submit" class="btn btn-danger">Yes, Delete</button>

                                                            {!! Form::close() !!}

                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                        </div>
                        @endforeach
                        </tbody>
                        </table>
                    @endcan
                    {{ $items->appends(['search' => request()->get('search')])->links('layouts.partials.pagination') }}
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
            $("#search").autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: "{{ route('item-auto-complete') }}",
                        method: 'GET',
                        data: {
                            search_value: request.term
                        },
                        success: function(responseData) {
                            response(responseData);
                        },
                        error: function() {
                            response([]);
                        }
                    });
                },
                minLength: 2,
                select: function(event, ui) {
                    event.preventDefault();
                    $("#search").val(ui.item.value.split(',')[0]);
                    performSearch();
                }
            });

            $('#filter-form').on('submit', function(event) {
                event.preventDefault();
                performSearch();
            });

            function performSearch() {
                var search = $('#search').val();
                var baseURL = window.location.protocol + '//' + window.location.host;
                var url = baseURL + '/item?search=' + encodeURIComponent(search);
                window.location.href = url;
            }
        });

        document.addEventListener("DOMContentLoaded", function() {
            var searchInput = document.getElementById('search');
            var clearButton = document.getElementById('clear-search');
            clearButton.addEventListener('click', function() {
                window.location.href = "{{ route('item.index') }}";
            });
        });
    </script>
@endpush
