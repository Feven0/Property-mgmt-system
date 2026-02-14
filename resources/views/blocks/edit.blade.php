@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-3">Edit Block</h3>
        </strong>
        <a href="{{ route('blocks.index') }}" class="btn btn-sm me-1 mb-3" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('blocks.edit', $block->block_id) }}" class="btn btn-sm me-1 mb-3" style="color: black;">
    <i class="fa fa-redo"></i>
</a>
    </div>

    <form action="{{ route('blocks.update', $block->block_id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mt-3">
                <div class="form-group mb-0">
                    <label for="building_name" class="mb-2">Building Name</label>
                    <select id="building_name" name="building_id" class="form-control" style="color: black; background-color: white;" required>
                        <option value="" disabled>Select a Building</option>
                        @foreach ($buildings as $building)
                            <option value="{{ $building->id }}" {{ $block->building_id == $building->id ? 'selected' : '' }}>
                                {{ $building->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Floor</label>
                <select id="floor_id" name="floor_id" class="form-control" required>
                    <option value="" disabled>Select Floor</option>
                    @foreach ($floors as $floor)
                        <option value="{{ $floor->floor_id }}" {{ $floor->floor_id == $block->floor_id ? 'selected' : '' }}>
                            {{ $floor->floor_number }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <label class="form-label">Block Number</label>
                <input type="number" name="block_number" class="form-control" placeholder="Block number" value="{{ old('block_number', $block->block_number) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Size in Kare</label>
                <input type="text" name="size_in_kare" class="form-control" placeholder="Size in Kare" value="{{ old('size_in_kare', $block->size_in_kare) }}" required>
            </div>   
        </div>
        <div class="row mt-3">
        {{-- <div class="col-md-6 mt-3">
            <label class="form-label">Price per Kare</label>
            <input type="number" name="price_per_kare" class="form-control" value="{{$block->price_per_kare}}" step="0.01" placeholder="Price per kare">
        </div> --}}
        <div class="col-md-6 mt-3">
            <label class="form-label">Type</label>
            <select id="block_type" name="type" class="form-control" required>
                <option value="" disabled>Select Type</option>
                @foreach (config('enums.block_type') as $key => $value)
                    <option value="{{ $key }}" {{ $block->type == $key ? 'selected' : '' }}>
                        {{ $value }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
        <button type="submit" class="btn btn-primary my-2 float-end">
            <i class="fas fa-save"></i> Save
        </button>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    </form>
</div>

<script>
    document.getElementById('building_name').addEventListener('change', function () {
        var buildingId = this.value;

        fetch(`/get-floors/${buildingId}`)
            .then(response => response.json())
            .then(data => {
                var floorSelect = document.getElementById('floor_id');
                floorSelect.innerHTML = '<option value="" disabled>Select Floor</option>';

                data.forEach(function (floor) {
                    var option = document.createElement('option');
                    option.value = floor.floor_id;
                    option.textContent = floor.floor_number;
                    floorSelect.appendChild(option);
                });

                var selectedFloorId = '{{ $block->floor_id }}';
                if (selectedFloorId) {
                    floorSelect.value = selectedFloorId;
                }
            })
            .catch(error => console.error('Error fetching floors:', error));
    });

    document.addEventListener('DOMContentLoaded', function () {
        var buildingId = document.getElementById('building_name').value;
        if (buildingId) {
            document.getElementById('building_name').dispatchEvent(new Event('change'));
        }
    });
</script>

@endsection
