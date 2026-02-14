@extends('layouts.app')

@section('content')
<div class="m-3">
    <h1>Maintenance Cost Analysis</h1>
    <div class="row m-3 gap-3">
        <div class="col bg-white">
            <canvas id="tenantChart"></canvas>
        </div>
        <div class="col bg-white">
            <canvas id="blockChart"></canvas>
        </div>
        <div class="col bg-white">
            <canvas id="floorChart"></canvas>
        </div>
    </div>

    <div class="table-responsive">
        <h2 class="mt-4">Chart Data Summary</h2>
      <!-- Table for Tenants -->
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Category</th>
            <th>Name</th>
            <th>Floor</th>
            <th>Block</th>
            <th>Total Maintenance Cost</th>
        </tr>
    </thead>
    <tbody>
        @php
            $totalTenantCost = 0; // Initialize total cost for tenants
        @endphp

        @foreach ($tenantCosts as $tenantId => $data)
            <tr>
                <td>Tenant</td>
                <td>{{ $data['full_name'] }}</td> 
                <td>{{$data['floor_id']}}</td>
                <td>{{$data['block_id']}}</td>
                <td>{{ number_format($data['cost'], 2) }}</td> 
            </tr>
            @php
                $totalTenantCost += $data['cost']; // Accumulate total cost for tenants
            @endphp
        @endforeach

        <tr>
            <td><strong>Total Tenants</strong></td>
            <td></td>
            <td></td>
            <td></td>
            <td><strong>{{ number_format($totalTenantCost, 2) }}</strong></td>
        </tr>
    </tbody>
</table>

<!-- Table for Blocks -->
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Category</th>
            <th>Name</th>
            <th>Total Maintenance Cost</th>
        </tr>
    </thead>
    <tbody>
        @php
            $totalBlockCost = 0; // Initialize total cost for blocks
        @endphp
    
        @foreach ($blockCosts as $blockId => $cost)
            <tr>
                <td>Block</td>
                <td>{{ $cost['block_number'] }}</td> <!-- Display block number -->
                <td>{{ number_format($cost['total_cost'], 2) }}</td> <!-- Display total cost -->
            </tr>
            @php
                $totalBlockCost += $cost['total_cost']; // Accumulate total cost for blocks
            @endphp
        @endforeach
    
        <tr>
            <td><strong>Total Blocks</strong></td>
            <td></td>
            <td><strong>{{ number_format($totalBlockCost, 2) }}</strong></td>
        </tr>
    </tbody>
    
</table>

<!-- Table for Floors -->
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Category</th>
            <th>Name</th>
            <th>Total Maintenance Cost</th>
        </tr>
    </thead>
    <tbody>
        @php
            $totalFloorCost = 0; // Initialize total cost for floors
        @endphp

        @foreach ($floorCosts as $floorId => $cost)
            <tr>
                <td>Floor</td>
                <td>{{ $floorId }}</td>
                <td>{{ number_format($cost, 2) }}</td>
            </tr>
            @php
                $totalFloorCost += $cost; // Accumulate total cost for floors
            @endphp
        @endforeach

        <tr>
            <td><strong>Total Floors</strong></td>
            <td></td>
            <td><strong>{{ number_format($totalFloorCost, 2) }}</strong></td>
        </tr>
    </tbody>
</table>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const tenantCosts = @json($tenantCosts);
    const blockCosts = @json($blockCosts);
    const floorCosts = @json($floorCosts);

    // Tenant Chart
    const tenantCtx = document.getElementById('tenantChart').getContext('2d');
    const tenantChart = new Chart(tenantCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(tenantCosts).map(tenantId => tenantCosts[tenantId].full_name), // Use full_name for labels
            datasets: [{
                label: 'Maintenance Costs by Tenant',
                data: Object.values(tenantCosts).map(data => data.cost), // Use cost for data
                backgroundColor: ['orange', 'silver'],
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Block Chart
    const blockCtx = document.getElementById('blockChart').getContext('2d');
    const blockChart = new Chart(blockCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(blockCosts),
            datasets: [{
                label: 'Maintenance Costs by Block',
                data: Object.values(blockCosts),
                backgroundColor: ['orange', 'silver'],
                borderColor: 'rgba(153, 102, 255, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Floor Chart
    const floorCtx = document.getElementById('floorChart').getContext('2d');
    const floorChart = new Chart(floorCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(floorCosts),
            datasets: [{
                label: 'Maintenance Costs by Floor',
                data: Object.values(floorCosts),
                backgroundColor: ['orange', 'silver'],
                borderColor: 'rgba(255, 159, 64, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endpush
