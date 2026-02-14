@extends('layouts.app', ['activePage' => 'item', 'titlePage' => __('Item')])

@section('content')
    <div class="row m-3">
        <div class="col-12">
            <div class="card">
                <div class="m-3 pb-0">
                    <div class="d-lg-flex">
                        <div>
                            <h5 class="mb-0">Edit Item
                                <a href="{{ route('item.index') }}" class="ms-5 fs-6 mt-1  ">
                                    <i class="fa fa-arrow-left fa-1x  me-3"></i>
                                </a>

                            </h5>
                        </div>
                    </div>
                </div>
                <div class="">

                    <div class="card-body">

                        <form action="{{ route('item.update', $item->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col">
                                    <input type="hidden" class="form-control" name="standard_amount"
                                        value={{ $item->standard_amount }}>
                                    <input type="hidden" class="form-control" name="inventory"
                                        value={{ $item->inventory }}>
                                    <input type="hidden" class="form-control" name="item_no" value={{ $item->item_no }}>
                                    <div class="input-group input-group-outline my-3">
                                        <label class="form-label"></label>
                                        <textarea class="form-control start" name="description" rows="4" cols="50">{{ $item->description }}</textarea>
                                    </div>
                                    <label class="form-label">Unit of measure</label>

                                    <div class="input-group input-group-outline">
                                        <select name="uom_id" id="unit_of_measure" class="form-control"
                                            style="width:350px;margin-left:0px;">
                                            @foreach ($unitofmeasure as $key => $unitofmeasures)
                                                <option value="{{ $unitofmeasures->id }}"
                                                    {{ $item->unit_of_measure == $unitofmeasures->id ? 'selected' : '' }}>
                                                    {{ $unitofmeasures->code }}</option>
                                            @endforeach
                                        </select>
                                    </div>


                                    <label class="form-label">Item catagory</label>

                                    <div class="input-group input-group-outline">
                                        <select name="item_category_code" id="item_category_code" class="form-control"
                                            style="width:350px;margin-left:0px;">
                                            <option value="{{ $item->item_category_id }}">
                                                {{ $item->item_categories_code }}</option>
                                            @foreach ($item_category as $key => $item_categorys)
                                                <option value="{{ $item_categorys->id }}">
                                                    {{ $item_categorys->code }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <label class="form-label">Product Group</label>

                                    <div class="input-group input-group-outline ">

                                        <select name="product_group_code" id="product_group_code" class="form-control"
                                            style="width:350px;margin-left:0px;">
                                            <option value="{{ $item->product_groups_id }}">
                                                {{ $item->product_groups_code }}</option>
                                            @foreach ($product_groups as $key => $product_group)
                                                <option value="{{ $product_group->id }}">
                                                    {{ $product_group->code }}</option>
                                            @endforeach
                                        </select>
                                    </div>


                                </div>
                                <div class="col">
                                    <label class="form-label mt-3">Model</label>
                                    <div class="input-group input-group-outline">

                                        <textarea class="form-control start" name="model" rows="4" cols="50">{{ $item->model }}</textarea>
                                    </div>
                                    <label class="form-label">Part No.</label>
                                    <div class="input-group input-group-outline my">

                                        <input type="text" name="part_no" value="{{ $item->part_no }}"
                                            class="form-control">
                                    </div>

                                </div>
                            </div>



                            <div class="modal-footer">
                                <button type="submit" class="btn bg-primary m-0 text-white me-2 mt-3">Update
                                </button>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endsection
