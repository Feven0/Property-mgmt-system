@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-0">Edit Rental</h3>
        </strong>

        <a href="{{ route('rentals.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        
    </div>

    <form action="{{ route('rentals.update', $rental->rental_id) }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <label for="tenant_id" class="form-label">Tenant</label>
                <select name="tenant_id" class="form-control bg-white text-dark" required>
                    <option value="" disabled>Select Tenant</option>
                    @foreach($tenants as $tenant)
                        <option value="{{ $tenant->id }}" {{ $tenant->id == $rental->tenant_id ? 'selected' : '' }}>
                            {{ $tenant->full_name }}
                        </option>
                    @endforeach
                </select>
                @error('tenant_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="building_id" class="form-label">Building</label>
                <select id="building_id" name="building_id" class="form-control bg-white text-dark" required>
                    <option value="" disabled>Select Building</option>
                    @foreach($buildings as $building)
                        <option value="{{ $building->id }}" {{ $building->id == $rental->building_id ? 'selected' : '' }}>
                            {{ $building->name }}
                        </option>
                    @endforeach
                </select>
                @error('building_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mt-3">
                <label for="floor_id" class="form-label">Floor</label>
                <select id="floor_id" name="floor_id" class="form-control bg-white text-dark" required>
                    <option value="" disabled>Select Floor</option>
                    @foreach($floors as $floor)
                        <option value="{{ $floor->floor_id }}" {{ $floor->floor_id == $rental->floor_id ? 'selected' : '' }}>
                            {{ $floor->floor_number }}
                        </option>
                    @endforeach
                </select>
                @error('floor_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mt-3">
                <label for="block_id" class="form-label">Block</label>
                <select id="block_id" name="block_id" class="form-control bg-white text-dark" required>
                    <option value="" disabled>Select Block</option>
                    @foreach($blocks as $block)
                        <option value="{{ $block->block_id }}" {{ $block->block_id == $rental->block_id ? 'selected' : '' }}>
                            {{ $block->block_number }}
                        </option>
                    @endforeach
                </select>
                @error('block_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mt-3">
                <label for="contract_start_date" class="form-label">Contract Start Date</label>
                <input type="date" name="contract_start_date" class="form-control" value="{{ $rental->contract_start_date }}" required>
                @error('contract_start_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mt-3">
                <label for="contract_end_date" class="form-label">Contract End Date</label>
                <input type="date" name="contract_end_date" class="form-control" value="{{ $rental->contract_end_date }}" required>
                @error('contract_end_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
    @if ($rental->first_payment)
            <div class="col-md-6 mt-3">
                <label for="contract_end_date" class="form-label">First Payment</label>
                <select name="first_payment" id="" class="form-select">
                    @foreach(config('enums.first_payment') as $key=>$value)
                    <option value="{{$key}}" {{$key == $rental->first_payment  ? 'selected' : ''}}>{{$value}}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-6 mt-3">
                @if($rental->file)
            <div class="mb-2">
                <strong>Current File:</strong> 
                <a href="{{ asset($rental->file) }}" target="_blank">{{ basename($rental->file) }}</a>
            </div>
        @endif
                <input type="file" name="file" class="form-select" />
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
    document.addEventListener('DOMContentLoaded', function() {
    const selectedBuildingId = {{ $rental->building_id }};
    const selectedFloorId = {{ $rental->floor_id }};
    
    if (selectedBuildingId && selectedFloorId) {
        fetch(`/get-floors/${selectedBuildingId}`)
            .then(response => response.json())
            .then(data => {
                let floorSelect = document.getElementById('floor_id');
                floorSelect.innerHTML = '<option value="" disabled>Select Floor</option>';
                
                data.forEach(floor => {
                    let option = document.createElement('option');
                    option.value = floor.floor_id;
                    option.textContent = floor.floor_number;
                    if (floor.floor_id == selectedFloorId) {
                        option.selected = true;
                    }
                    floorSelect.appendChild(option);
                });

                fetch(`/get-blocks/${selectedFloorId}`)
                    .then(response => response.json())
                    .then(blocks => {
                        let blockSelect = document.getElementById('block_id');
                        blockSelect.innerHTML = '<option value="" disabled>Select Block</option>';

                        blocks.forEach(block => {
                            let option = document.createElement('option');
                            option.value = block.block_id;
                            option.textContent = block.block_number;
                            if (block.block_id == '{{ $rental->block_id }}') {
                                option.selected = true;
                            }
                            blockSelect.appendChild(option);
                        });
                    });
            });
    }

        document.getElementById('building_id').addEventListener('change', function () {
            let buildingId = this.value;

            fetch(`/get-floors/${buildingId}`)
                .then(response => response.json())
                .then(data => {
                    let floorSelect = document.getElementById('floor_id');
                    floorSelect.innerHTML = '<option value="" disabled>Select Floor</option>'; 

                    data.forEach(floor => {
                        let option = document.createElement('option');
                        option.value = floor.floor_id;
                        option.textContent = floor.floor_number;
                        floorSelect.appendChild(option);
                    });

                    document.getElementById('block_id').innerHTML = '<option value="" disabled>Select Block</option>';
                });
        });

        document.getElementById('floor_id').addEventListener('change', function () {
            let floorId = this.value;

            fetch(`/get-blocks/${floorId}`)
                .then(response => response.json())
                .then(data => {
                    let blockSelect = document.getElementById('block_id');
                    blockSelect.innerHTML = '<option value="" disabled>Select Block</option>'; // Reset options

                    data.forEach(block => {
                        let option = document.createElement('option');
                        option.value = block.block_id;
                        option.textContent = block.block_number;
                        blockSelect.appendChild(option);
                    });
                });
        });
    });
</script>

@endsection


