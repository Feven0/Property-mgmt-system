@extends('layouts.admin', ['activePage' => 'banks', 'titlePage' => __('banks')])

@section('content')
<div class="container-fluid p-0">
    <div class="row">
 

        <div class="col-12">


            <div class="card">
              
                <div class="card-header pb-0">
                    <div class="d-lg-flex">
                        <div class="d-flex">
                            <h5 class="mb-0">Bank list</h5>
                            <a href="{{ route('home') }}" class="ms-5 fs-6 mt-1  ">
                                    <i class="fa fa-arrow-left fa-1x  me-3"></i>
                                </a>
                                <a href="{{ route('bank.index') }}" class="ms-3 fs-6 mt-1">
                                    <span class="fa fa-redo"></span>

                                </a>
                        </div>
                       
                        <div class="ms-auto my-auto mt-lg-0 mt-4">
                           
                            @can('bank-create')
                            <div class="ms-auto my-auto">
                                <a href="{{ route('bank.create') }}" class="btn bg-gradient-primary btn-sm mb-0"
                                    type="button"> + Add Bank
                                </a>
                            </div>
                            @endcan

                           
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pb-0">
                    <div class="px-2">
                        <form action="{{ route('bank.index') }}" method="GET" role="search">
                            <input type="search" name="search" value="{{ request()->input('search') }}"
                                onchange="this.form.submit()" class="border rounded-pill px-3 py-1"
                                placeholder="search...">
                            <button type='submit' class=' btn btn-primary border rounded-pill px-2 py-1 mx-n4'>
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    <div class="card">
                        <div class="table-responsive">

                            <table class="table table-hover align-items-center mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-uppercase text-primery text-xs my-auto">
                                            Bank Code
                                        </th>
                                        <th
                                            class="text-uppercase text-primery text-xs font-weight-bolder ps-2 my-auto  px-2 ">
                                            Name</th>
                                        <th
                                            class="text-uppercase text-primery text-xs font-weight-bolder  ps-2 my-auto px-2 ">
                                            Branch</th>
                                        <th
                                            class="text-uppercase text-primery text-xs font-weight-bolder  ps-2 my-auto px-2 ">
                                            Account Number</th>
                                        <th
                                            class="text-uppercase text-primery text-xs font-weight-bolder  ps-2 my-auto px-2 ">
                                            Balance</th>
                                        <th width="280px"
                                            class="text-uppercase text-primery text-xs font-weight-bolder  ps-2 my-auto px-2 ">
                                            Action</th>
                                        <th width="280px"
                                            class="text-uppercase text-primery text-xs font-weight-bolder  ps-2 my-auto px-2 ">
                                            Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bank as $key => $banks)
                                    <tr>
                                        <td>
                                            <div class="d-flex px-2">
                                                <div class="my-auto">

                                                    <h6 class="mb-0 text-xs">{{ $banks->bank_code }}</h6>
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-normal mb-0">
                                                {{ $banks->name }}
                                            </p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-normal mb-0">
                                                {{ $banks->branch }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-normal mb-0">
                                                {{ $banks->account_number }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-normal mb-0">
                                                {{ number_format($banks->balance, 2, '.', '') }}

                                            <p>
                                        </td>

                                        <td class="text-sm">
                                            @can('bank-list')
                                            <a href="{{ route('bank.show', $banks->id) }}" data-bs-toggle="tooltip"
                                                data-bs-original-title="Preview product">
                                                <i
                                                    class="material-icons text-secondary position-relative text-lg">visibility</i>
                                            </a>
                                            @endcan
                                            @can('bank-edit')
                                            <a href="{{ route('bank.edit', $banks->id) }}" class="mx-3"
                                                data-bs-toggle="tooltip" data-bs-original-title="Edit product">
                                                <i
                                                    class="material-icons text-secondary position-relative text-lg">drive_file_rename_outline</i>
                                            </a>
                                            @endcan

                                            @can('bank-delete')
                                            <a href="#" id="deleteContact" data-bs-toggle="modal"
                                                data-bs-target="#exampleModaledelete{{ $banks->id }}"
                                                data-id="{{ $banks->id }}"
                                                class="material-icons text-secondary position-relative text-lg">delete</i></a>

                                            @endcan
                                        </td>

                                        <td>
                                            <p class="text-white badge font-weight-normal mb-0 {{ $banks->is_active == 0 ? 'bg-danger' : 'bg-success' }}">
                                                {{ $banks->is_active == 0 ? 'Inactive' : 'Active' }}
                                            </p>
                                        </td>

                                    </tr>
                                    <div class="modal fade" id="exampleModaledelete{{$banks->id }}" tabindex="-1"
                                        role="dialog" aria-labelledby="exampleModalSignTitle" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-md" role="document">

                                            <div class="modal-content">
                                                <div class="modal-body p-0">
                                                    <div class="card card-plain">

                                                        <div class="card-body pb-6">

                                                            <h5>Are you sure you want to delete <br>{{ $banks->name }}/
                                                                {{ $banks->account_number }} ?</h5>

                                                        </div>

                                                    </div>
                                                    <div class="modal-footer">
                                                        {!! Form::open(['method' => 'DELETE', 'id'=>'myform', 'route' =>
                                                        ['bank.destroy', $banks->id], 'style' => 'display:inline']) !!}

                                                        <button type="submit" class="btn btn-danger">Yes,
                                                            Delete</button>

                                                        {!! Form::close() !!}

                                                        <button type="button" class="btn btn-secondary"
                                                            data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </tbody>
                            </table>
                            {{ $bank->links('layouts.partial.pagination') }} 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection