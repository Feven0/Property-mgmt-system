@extends('layouts.app', ['activePage' => 'unit-of-measure', 'titlePage' => __('Unit Of Measure')])

@section('content')

            <div class="m-3">
                <div class="card">
                    <div class="m-3 pb-0">
                        <div class="d-flex">
                                <h5 class="mb-0">Unit Of Measure</h5>

                                    <a href="{{ route('home') }}" class="ms-5 fs-6 mt-1  ">
                                        <i class="fa fa-arrow-left fa-1x  me-3"></i>
                                    </a>
                                    <a href="{{ route('unitofmeasure.index') }}" class="ms-3 fs-6 mt-1">
                                        <span class="fa fa-redo"></span>
        
                                    </a>
                                    @can('unit-of-measure-create')
                                    <a  href="#" data-bs-toggle="modal"
                                    data-bs-target="#addunitofmeasure" class="ms-4  mt-1 ">
                                        <i class="fa fa-plus fa-1x text-lg"></i>
                                    </a>
                                    @endcan
                                    <form action="{{ route('unitofmeasure.index') }}" method="GET" class="d-flex align-items-center ms-3">
                                        <div class="input-group" style="max-width: 300px;">
                                            <input type="text" name="search" value="{{ old('search', $search ?? '') }}"
                                                placeholder="Search by name" class="form-control">
                                            <button type="submit" class="btn border-0">
                                                <i class="fas fa-search" style="color: black;"></i>
                                            </button>
                                            @if (request()->input('search') != '')
                                                <button type="button" class="btn border-0"
                                                    onclick="window.location='{{ route('unitofmeasure.index') }}'">
                                                    <i class="fas fa-times" style="color: black;"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </form>
                            <div class="modal fade" id="addunitofmeasure" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalSignTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-md" role="document">

                                <div class="modal-content">
                                    <div class="modal-body p-0">
                                        <div class="card card-plain">

                                            <div class="card-body pb-6">

                                                    <h5>Insert Unit Of Measure</h5>
                                                    <form action="{{route('unitofmeasure.store')}}" method="POST">
                                                    @csrf
                                                    <label class="form-label">Code</label>
                                                    <div class="input-group input-group-outline my-3">
                                                        <input type="text" class="form-control" name="code"/>
                                                    </div>
                                                    <label class="form-label">Description</label>
                                                    <div class="input-group input-group-outline my-3">
                                                        <input type="text" class="form-control" name="description"/>
                                                    </div>



                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn bg-primary text-white m-0 me-2">Add </button>
                                                        <button type="button" data-bs-dismiss="modal"class="btn bg-secondary text-white m-0 me-2">Cancel</button>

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
                    <div class="card-body px-0 pb-0">
                        @can('unit-of-measure-list')
                       
                        <div class="table-responsive">

                            <table class="table table-hover  align-items-center mb-0">
                                <thead  class="table-light">
                                    <tr><th></th>
                                        <th  class="text-uppercase text-primery text-xs font-weight-bolder ps-2 my-auto  px-2 ">
                                            code
                                        </th>
                                        <th  class="text-uppercase text-primery text-xs font-weight-bolder ps-2 my-auto  px-2 ">
                                            Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($unitofmeasure as $key => $unitofmeasures)
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2">
                                                    <div class="d-flex px-2">
                                                        <div class="me-3 mt-1">
                                                            <a href="#" role="button" id="dropdownMenuLink"
                                                                data-bs-toggle="dropdown" aria-expanded="false"><i
                                                                    class="fas fa-ellipsis-v"></i>
    
                                                            </a>
                                                            <ul class="dropdown-menu"
                                                                aria-labelledby="dropdownMenuLink zindex-dropdown">
                                                                    @can('unit-of-measure-edit')
                                                                    <li>
                                                                        <a href="#" id="editContact" data-bs-toggle="modal"
                                                                        data-bs-target="#exampleModaledit{{ $unitofmeasures->id }}"  data-id="{{ $unitofmeasures->id }}"
                                                                            class="dropdown-item text-dark">
                                                                            <i class="fas fa-edit"></i> Edit
                                                                        </a>
                                                                    </li>
                                                                   
                                                                    @endcan                                                              
                                                                    @can('unit-of-measure-delete')
                                                                    <li>
                                                                        <a href="#" id="deleteContact" class="dropdown-item text-danger"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#exampleModaledelete{{ $unitofmeasures->id }}"
                                                                            data-id="{{ $unitofmeasures->id }}">
                                                                            <i class="fas fa-trash"></i> Delete
                                                                        </a>
                            
                                                                    </li> 
                                                                    @endcan
                                                            </ul>
                                                        </div>
                                                  
                                                </div>
                                            </td>
                                            <td>
                                                <div class="my-auto">
                                                    <h6 class="mb-0 text-xs">{{ $unitofmeasures->code }}</h6>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-normal mb-0">{{ $unitofmeasures->description }}</p>
                                            </td>
                                        </td>
                                        </tr>
                                        <div class="modal fade" id="exampleModaledelete{{$unitofmeasures->id }}" tabindex="-1" role="dialog"
                                            aria-labelledby="exampleModalSignTitle" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-md" role="document">

                                                <div class="modal-content">
                                                    <div class="modal-body p-0">
                                                        <div class="card card-plain">

                                                            <div class="card-body pb-6">

                                                                    <h5>Are you sure you want to delete {{ $unitofmeasures->code }} ?</h5>

                                                            </div>

                                                        </div>
                                                        <div class="modal-footer">
                                                            <form action="{{route('unitofmeasure.destroy', $unitofmeasures->id)}}" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Yes, Delete</button>

                                                        </form>

                                                            <button type="button" data-bs-dismiss="modal" class="btn btn-secondary">Cancel</button>
                                                                                  </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal fade" id="exampleModaledit{{ $unitofmeasures->id }}" tabindex="-1" role="dialog"
                                            aria-labelledby="exampleModalSignTitle" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-md" role="document">

                                                <div class="modal-content">
                                                    <div class="modal-body p-0">
                                                        <div class="card card-plain">

                                                            <div class="card-body pb-6">

                                                                    <h5> Edit Unit of Measure</h5>

                                                                    <form action="{{route('unitofmeasure.update', $unitofmeasures->id)}}" method="POST">
                                                                        @csrf
                                                                        @method('PUT')

                                                                             <div class="input-group input-group-outline my-3">
                                                                        <label class="form-label"></label>

                                                                        <input type="text" class="form-control" name="code" value={{$unitofmeasures->code}}>
                                                                     </div>
                                                                    <div class="input-group input-group-outline ">
                                                                        <label class="form-label"></label>
                                                                         <textarea  class="form-control" name="description">{{$unitofmeasures->description}}</textarea>
                                                                         </div>


                                                                         <div class="modal-footer">
                                                                            <button type="submit" class="btn bg-primary text-white m-0 me-2">Update </button>
                                                                            <button type="button" data-bs-dismiss="modal"class="btn bg-secondary text-white m-0 me-2">Cancel</button>

                                                                            </div>
                                                                </form>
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
                           

                            {{-- {!! Form::text('description', null, ['class' => 'form-control']) !!} {{ $unitofmeasure->links('layouts.partial.pagination') }} --}}
                        </div>
                    </div>
                </div>
            </div>
    </div>
@endsection
