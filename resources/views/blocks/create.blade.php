@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-3">Create Block</h3>
        </strong>
        <a href="{{ route('blocks.index') }}" class="btn btn-sm me-1 mb-3" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('blocks.create') }}" class="btn btn-sm me-1 mb-3" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
    </div>
    <form action="{{ route('blocks.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-0">
                    <label for="building_name" class="mb-2">Building Name</label>
                    <select id="building_name" name="building_id" class="form-control" required>
                        <option value="" disabled selected>Select a Building</option>
                        @foreach ($buildings as $building)
                            <option value="{{ $building->id }}">{{ $building->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Floor</label>
                <select id="floor_id" name="floor_id" class="form-control" required>
                    <option value="" disabled selected>Select Floor</option>
                </select>
            </div>


            <div class="col-md-6 mt-3">
                <label class="form-label">Block Number</label>
                <input type="number" name="block_number" class="form-control" placeholder="Block number" required>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Type</label>
                <select id="block_type" name="type" class="form-control" required>
                    <option value="" disabled selected>Select Type</option>
                    @foreach (config('enums.block_type') as $key => $value)
                        <option value="{{ $key }}">{{ $value }}</option>
                    @endforeach
                </select>

            </div>


            <div class="col-md-6 mt-3">
                <label class="form-label">Size in Kare</label>
                <input type="text" name="size_in_kare" class="form-control" placeholder="Size in Kare" required>
            </div>
            

            {{-- <div class="col-md-6 mt-3">
                <label class="form-label">Price per Kare</label>
                <input type="number" name="price_per_kare" class="form-control" step="0.01" placeholder="Price per Kare">
            </div> --}}
            <!-- @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                
            @endif -->
        </div>
        <button type="submit" class="btn btn-sm btn-primary my-2 float-end"
            style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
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
                floorSelect.innerHTML = '<option value="" disabled selected>Select Floor</option>'; // Reset options

                data.forEach(function (floor) {
                    var option = document.createElement('option');
                    option.value = floor.floor_id;
                    option.textContent = floor.floor_number;
                    floorSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error fetching floors:', error));
    });

    document.getElementById('floor_id').addEventListener('change', function () {
        var floorId = this.value;

        if (floorId) {
            fetch(`/get-blocks/${floorId}`)
                .then(response => response.json())
                .then(data => {
                    var blockSelect = document.getElementById('block_id');
                    blockSelect.innerHTML = '<option value="" disabled selected>Select Block</option>'; // Reset options

                    data.forEach(function (block) {
                        var option = document.createElement('option');
                        option.value = block.block_id;
                        option.textContent = block.block_number;
                        blockSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error fetching blocks:', error));
        } else {
            document.getElementById('block_id').innerHTML = '<option value="" disabled selected>Select Block</option>';
        }
    });
</script>
@endsection


