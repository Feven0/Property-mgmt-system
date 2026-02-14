@extends('layouts.app', ['activePage' => 'suppliers', 'titlePage' => __('Supplier')])

@section('content')
      <div class="card m-3">
            <h5 class="m-3"> Supplier
                <a href="{{ route('suppliers.index')}}" class="ms-5 fs-6 mt-1  ">
                    <i class="fa fa-arrow-left fa-1x  me-3"></i>
                </a>
                <a href="#" onclick="location.reload(); return false;" class="ms-3 fs-6 mt-1">
                    <span class="fa fa-redo"></span>

                </a>
            </h5>
            <div class="card-body">
                <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                
                    <div class="form-group">
                        <strong>Tin No:</strong>
                        <input type="text" name="tin_number" placeholder="tin_number" class="form-control" value="{{ old('tin_number', $supplier->tin_number) }}">
                    </div>
                    
                    <div class="form-group">
                        <strong>Supplier Name:</strong>
                        <input type="text" name="supplier_name" placeholder="supplier name" class="form-control" value="{{ old('supplier_name', $supplier->supplier_name) }}">
                    </div>
                    
                    <div class="form-group">
                        <strong>Address:</strong>
                        <input type="text" name="address" placeholder="address" class="form-control" value="{{ old('address', $supplier->address) }}">
                    </div>
                    
                    <div class="form-group">
                        <strong>Email:</strong>
                        <input type="text" name="email" placeholder="email" class="form-control" value="{{ old('email', $supplier->email) }}">
                    </div>
                    
                    <button type="submit" class="btn btn-primary float-end mt-3">save</button>
                </form>
                
            </div>
        </div>
@endsection
