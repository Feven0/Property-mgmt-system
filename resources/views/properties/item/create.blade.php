@extends('layouts.app', ['activePage' => 'item', 'titlePage' => __('Item')])

@section('content')

<div class="row m-3">
    <div class="col-12">
        <div class="card">
            <div class="m-3 pb-0">
                <div class="d-lg-flex">
                    <div>
                        <h5 class="mb-0">Create Item
                            <a href="{{ route('item.index') }}" class="ms-5 fs-6 mt-1  ">
                                <i class="fa fa-arrow-left fa-1x  me-3"></i>
                            </a>
                            <a href="{{ route('item.create') }}" class="ms-3 fs-6 mt-1">
                                <span class="fa fa-redo"></span>

                            </a>
                        </h5>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <form action="{{ route('item.store') }}" method="POST">
                    @method('POST')
                    @csrf
                    <div class="row">
                        <div class="col">
                            <label class="form-label">Description</label>
                            <div class="input-group input-group-outline">
                                {!! Form::text('description', null, ['class' => 'form-control']) !!}
                            </div>
                
                            <div class="input-group input-group-outline my-3">
                                <select name="uom_id" id="unit_of_measure" class="form-control" style="width:350px;">
                                    <option value="">Select Unit of Measure</option>
                                    @foreach ($unitofmeasure as $unit)
                                        <option value="{{ $unit->id }}">{{ $unit->code }}</option>
                                    @endforeach
                                </select>
                            </div>
                
                            <div class="input-group input-group-outline my-3">
                                <select name="item_category_code" id="item_category_code" class="form-control" style="width:350px;">
                                    <option value="">Select Category</option>
                                    @foreach ($item_category as $category)
                                        <option value="{{ $category->id }}">{{ $category->code }}</option>
                                    @endforeach
                                </select>
                            </div>
                
                            <div class="input-group input-group-outline my-3">
                                <select name="product_group_code" id="product_group_code" class="form-control" style="width:350px;">
                                    <option value="">Select Product Group</option>
                                    @foreach ($product_groups as $group)
                                        <option value="{{ $group->id }}">{{ $group->code }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                
                        <div class="col">
                            <label class="form-label">Model</label>
                            <div class="input-group input-group-outline">
                                {!! Form::text('model', null, ['class' => 'form-control']) !!}
                            </div>
                
                            <label class="form-label">Part No.</label>
                            <div class="input-group input-group-outline">
                                {!! Form::number('part_no', null, ['class' => 'form-control']) !!}
                            </div>
                
                            <div class="modal-footer">
                                <input type="submit" class="btn bg-primary text-white mt-3 me-2" value="Submit" />
                            </div>
                        </div>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
</div>
@endsection