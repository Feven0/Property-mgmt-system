@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-0">Create Building Price Setting</h3>
        </strong>
        <a href="{{ route('building-settings.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
    </div>
    <form action="{{ route('building-settings.store') }}" method="POST">
        @csrf
        <div class="row mt-3">
            <div class="col-md-6">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" required>
            </div>
            <div class="col-md-6 mt-3">
                <label class="form-label">Building</label>
                <select name="building_id" id="building_id" class="form-select" required>
                    <option value="">Select Building</option>
                    @foreach ($buildings as $building)
                        <option value="{{ $building->id }}">{{ $building->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mt-3">
                <label class="form-label">Floor</label>
                <select name="floor_id" id="floor_id" class="form-select" required>
                    <option value="">Select Floor</option>
                </select>
            </div>
            <div class="col-md-6 mt-3">
                <label class="form-label">Block</label>
                <select name="block_id" id="block_id" class="form-select" required>
                    <option value="">Select Block</option>
                </select>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Price per Square Kare</label>
                <input type="number" name="price_per_square_kare" class="form-control" required>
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
    document.getElementById('building_id').addEventListener('change', function () {
        var buildingId = this.value;

        if (buildingId) {
            fetch(`/building-settings/floors/${buildingId}`)
                .then(response => response.json())
                .then(data => {
                    var floorSelect = document.getElementById('floor_id');
                    floorSelect.innerHTML = '<option value="">Select Floor</option>'; // Reset options

                    data.forEach(function (floor) {
                        var option = document.createElement('option');
                        option.value = floor.floor_id;
                        option.textContent = floor.floor_number;
                        floorSelect.appendChild(option);
                    });
                });
        } else {
            document.getElementById('floor_id').innerHTML = '<option value="">Select Floor</option>';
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
