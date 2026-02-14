@extends('layouts.app')

@section('content')
    <div class="row card m-3">
        <div class="d-flex align-items-center mt-3">
            <strong>
                <h3 class="me-3 mb-0">Edit Building Setting</h3>
            </strong>
            <a href="{{ route('building-settings.index') }}" class="btn btn-sm me-2" style="color: black;">
                <i class="fa fa-arrow-left"></i>
            </a>
        </div>
        <form action="{{ route('building-settings.update', $buildingSetting->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row mt-3">
                <div class="col-md-6">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" value="{{ $buildingSetting->start_date }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" value="{{ $buildingSetting->end_date }}" class="form-control" required>
                </div>
                <div class="col-md-6 mt-3">
                    <label class="form-label">Building</label>
                    <select name="building_id" id="building_id" class="form-select" required>
                        <option value="">Select Building</option>
                        @foreach ($buildings as $building)
                            <option value="{{ $building->id }}" {{ $building->id == $buildingSetting->building_id ? 'selected' : '' }}>
                                {{ $building->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mt-3">
                    <label class="form-label">Floor</label>
                    <select name="floor_id" id="floor_id" class="form-select" required>
                        <option value="">Select Floor</option>
                        @foreach ($floors as $floor)
                            <option value="{{ $floor->floor_id }}" {{ $floor->floor_id == $buildingSetting->floor_id ? 'selected' : '' }}>
                                {{ $floor->floor_number }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mt-3">
                    <label class="form-label">Block</label>
                    <select name="block_id" id="block_id" class="form-select" required>
                        <option value="">Select Block</option>
                        @foreach ($blocks as $block)
                            <option value="{{ $block->block_id }}" {{ $block->block_id == $buildingSetting->block_id ? 'selected' : '' }}>
                                {{ $block->block_number }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mt-3">
                    <label class="form-label">Price per Square Kare</label>
                    <input type="number" name="price_per_square_kare" value="{{ $buildingSetting->price_per_square_kare }}" class="form-control" required>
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
        // Event listener for changing the building
        document.getElementById('building_id').addEventListener('change', function() {
            let buildingId = this.value;
            if (buildingId) {
                // Make AJAX request to fetch floors based on the selected building
                fetch(`/get-floors/${buildingId}`)
                    .then(response => response.json())
                    .then(data => {
                        // Clear previous floor options
                        let floorSelect = document.getElementById('floor_id');
                        floorSelect.innerHTML = '<option value="">Select Floor</option>';

                        // Populate new floors
                        data.forEach(floor => {
                            let option = document.createElement('option');
                            option.value = floor.floor_id;
                            option.textContent = floor.floor_number;
                            floorSelect.appendChild(option);
                        });
                    });
            }
        });
        document.getElementById('floor_id').addEventListener('change', function () {
        var floorId = this.value;

        if (floorId) {
            fetch(`/get-blocks/${floorId}`)
                .then(response => response.json())
                .then(data => {
                    var blockSelect = document.getElementById('block_id');
                    blockSelect.innerHTML = '<option value="">Select Block</option>'; // Reset options

                    data.forEach(function (block) {
                        var option = document.createElement('option');
                        option.value = block.block_id;
                        option.textContent = block.block_number;
                        blockSelect.appendChild(option);
                    });
                });
        } else {
            document.getElementById('block_id').innerHTML = '<option value="">Select Block</option>';
        }
    });
    </script>
@endsection
