@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-0">Create Rental</h3>
        </strong>

        <a href="{{ route('rentals.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('rentals.create') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
    </div>

    <form action="{{ route('rentals.store') }}" method="POST" class="mt-3">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <label for="tenant_id" class="form-label">Tenant</label>
                <select name="tenant_id" class="form-control bg-white text-dark" required>
                    <option value="" disabled selected>Select Tenant</option>
                    @foreach($tenants as $tenant)
                        <option value="{{ $tenant->id }}">{{ $tenant->full_name }}</option>
                    @endforeach
                </select>
                @error('tenant_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="building_id" class="form-label">Building</label>
                <select id="building_id" name="building_id" class="form-control bg-white text-dark" required>
                    <option value="" disabled selected>Select Building</option>
                    @foreach($buildings as $building)
                        <option value="{{ $building->id }}">{{ $building->name }}</option>
                    @endforeach
                </select>
                @error('building_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mt-3">
                <label for="floor_id" class="form-label">Floor</label>
                <select id="floor_id" name="floor_id" class="form-control bg-white text-dark" required>
                    <option value="">Select Floor</option>
                </select>
                @error('floor_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>


            <div class="col-md-6 mt-3">
                <label for="block_id" class="form-label">Block</label>
                <select id="block_id" name="block_id" class="form-control bg-white text-dark" required>
                    <option value="">Select Block</option>
                </select>
                @error('block_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mt-3">
                <label for="contract_start_date" class="form-label">Contract Start Date</label>
                <input type="date" name="contract_start_date" class="form-control" required>
                @error('contract_start_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mt-3">
                <label for="contract_end_date" class="form-label">Contract End Date</label>
                <input type="date" name="contract_end_date" class="form-control" required>
                @error('contract_end_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mt-3">
                <label for="contract_end_date" class="form-label">First Payment</label>
                <select name="first_payment" id="" class="form-select">
                    @foreach(config('enums.first_payment') as $key=>$value)
                    <option value="{{$key}}">{{$value}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mt-3">
                <label for="contract_end_date" class="form-label">Aggrement Document</label>
                <input type="file" name="file" class="form-select" />
            </div>
        </div>

        <button type="submit" class="btn btn-primary my-2 float-end">
            <i class="fas fa-save"></i> Save
        </button>
    </form>

    <div class="mt-3">
        @if($tenants->isEmpty())
            <div class="alert alert-warning">No tenants available.</div>
        @endif
        @if($buildings->isEmpty())
            <div class="alert alert-warning">No buildings available.</div>
        @endif
        @if($blocks->isEmpty())
            <div class="alert alert-warning">No blocks available.</div>
        @endif
        @if($floors->isEmpty())
            <div class="alert alert-warning">No floors available.</div>
        @endif
    </div>
</div>

<script>
    document.getElementById('building_id').addEventListener('change', function () {
        let buildingId = this.value;

        fetch(`/get-floors/${buildingId}`)
            .then(response => response.json())
            .then(data => {
                let floorSelect = document.getElementById('floor_id');
                floorSelect.innerHTML = '<option value="">Select Floor</option>'; // Reset options

                data.forEach(floor => {
                    let option = document.createElement('option');
                    option.value = floor.floor_id;
                    option.textContent = floor.floor_number;
                    floorSelect.appendChild(option);
                });

                // Reset block dropdown when building changes
                document.getElementById('block_id').innerHTML = '<option value="">Select Block</option>';
            });
    });

    document.getElementById('floor_id').addEventListener('change', function () {
        let floorId = this.value;

        fetch(`/get-blocks/${floorId}`)
            .then(response => response.json())
            .then(data => {
                let blockSelect = document.getElementById('block_id');
                blockSelect.innerHTML = '<option value="">Select Block</option>'; // Reset options

                data.forEach(block => {
                    let option = document.createElement('option');
                    option.value = block.block_id;
                    option.textContent = block.block_number;
                    blockSelect.appendChild(option);
                });
            });
    });
</script>

@endsection






