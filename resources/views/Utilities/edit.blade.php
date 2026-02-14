@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-3">
        <strong>
            <h3 class="me-3 mb-0">Edit Utility</h3>
        </strong>

        <a href="{{ route('utilities.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('utilities.create') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
    </div>
    <form action="{{ route('utilities.update', $utility->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row mt-3">
            <div class="col-md-6">
                <label for="utility_type" class="form-label">Utility Type</label>
                <select name="utility_type" id="utility_type" class="form-select @error('utility_type') is-invalid @enderror" required>
                    <option value="">Select Utility Type</option>
                    @foreach(['electricity' => 'Electricity', 'water' => 'Water', 'gas' => 'Gas', 'internet' => 'Internet'] as $key => $value)
                        <option value="{{ $key }}" {{ old('utility_type', $utility->utility_type) == $key ? 'selected' : '' }}>
                            {{ $value }}
                        </option>
                    @endforeach
                </select>
                @error('utility_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6">
                <label for="amount" class="form-label">Amount</label>
                <input type="number" step="0.01" name="amount" id="amount" 
                       class="form-control @error('amount') is-invalid @enderror" 
                       value="{{ old('amount', $utility->amount) }}" required>
                @error('amount')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mt-3">
                <label for="building_id" class="form-label">Building</label>
                <select name="building_id" id="building_id" class="form-select @error('building_id') is-invalid @enderror" required>
                    <option value="">Select Building</option>
                    @foreach($buildings as $building)
                        <option value="{{ $building->id }}" {{ old('building_id', $utility->building_id) == $building->id ? 'selected' : '' }}>
                            {{ $building->name }}
                        </option>
                    @endforeach
                </select>
                @error('building_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mt-3">
                <label for="month_id" class="form-label">Month</label>
                <select name="month_id" id="month_id" class="form-select @error('month_id') is-invalid @enderror" required>
                    <option value="">Select Month</option>
                    @foreach($months as $month)
                        <option value="{{ $month->id }}" {{ old('month_id', $utility->month_id) == $month->id ? 'selected' : '' }}>
                            {{ $month->name }}
                        </option>
                    @endforeach
                </select>
                @error('month_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12 mt-3">
                <label for="remark" class="form-label">Remark</label>
                <textarea name="remark" id="remark" 
                          class="form-control @error('remark') is-invalid @enderror"
                          rows="3">{{ old('remark', $utility->remark) }}</textarea>
                @error('remark')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-primary my-2 float-end">
            <i class="fas fa-save"></i> Save Changes
        </button>
    </form>
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
@endsection
