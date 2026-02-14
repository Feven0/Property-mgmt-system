@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card bg-grey shadow-sm p-4">

        <div class="row m-3">
            <div class="col-lg-4 col-md-4 p-3">
                <div class="card p-3 d-flex justify-content-center align-items-center text-center h-100">
                    <h3 class="card-title">Maintenance Requests Overview</h3>
                    <div class="chart-container d-flex justify-content-center align-items-center"
                        style="height: 80%; width: 100%;">
                        <canvas id="requestsOverviewChart"></canvas>
                    </div>
                </div>
            </div>


            <div class="col-lg-4 col-md-4 p-3">
                <div class="card p-3 text-center h-100">
                    <h3 class="card-title">All Requests by Building</h3>
                    <div class="chart-container" style="height: 100%; width: 100%;">
                        <canvas id="allRequestsComparisonChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 p-3">
                <div class="card p-3 text-center h-100">
                    <h5 class="card-title">Requests by Maintenance Type</h5>
                    <canvas id="maintenanceTypeChart" width="300" height="300"></canvas>
                </div>
            </div>
        </div>

        <div class="row m-3">
            <div class="col-12 p-3">
                <div class="card p-3 h-100">
                    <h5 class="card-title">Maintenance Requests by Building, Block, and Floor</h5>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Building</th>
                                <th>Block</th>
                                <th>Floor</th>
                                <th>Request Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($buildingBlockSummary as $summary)
                                <tr>
                                    <td>{{ $summary->building_name }}</td>
                                    <td>{{ $summary->block_number}}</td>
                                    <td>{{ $summary->floor_number }}</td>
                                    <td>{{ $summary->request_count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if($buildingBlockSummary->isEmpty())
                        <p class="text-center mt-3">No maintenance requests available.</p>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
    <script>
        const ctxOverview = document.getElementById('requestsOverviewChart').getContext('2d');
        const requestsOverviewChart = new Chart(ctxOverview, {
            type: 'pie',
            data: {
                labels: ['Open', 'In Progress', 'Completed'],
                datasets: [{
                    data: [{{ $data['open_requests'] }}, {{ $data['in_progress_requests'] }}, {{ $data['completed_requests'] }}],
                    backgroundColor: ['orange', '#C0C0C0', 'green'],
                    hoverOffset: 4
                }]
            }
        });

        const ctxComparison = document.getElementById('allRequestsComparisonChart').getContext('2d');
        const labels = @json($buildingBlockSummary->pluck('building_name'));
        const data = @json($buildingBlockSummary->pluck('request_count'));

        const allRequestsComparisonChart = new Chart(ctxComparison, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Requests by Building',
                    data: data,
                    backgroundColor: 'silver',
                    borderColor: 'gray',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        const ctxMaintenanceType = document.getElementById('maintenanceTypeChart').getContext('2d');
        const maintenanceTypeData = @json($data['maintenanceTypeData']);
        const maintenanceTypeChart = new Chart(ctxMaintenanceType, {
            type: 'bar',
            data: {
                labels: Object.keys(maintenanceTypeData),
                datasets: [{
                    label: 'Requests by Maintenance Type',
                    data: Object.values(maintenanceTypeData),
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        const ctxBuilding = document.getElementById('buildingChart').getContext('2d');
        const buildingData = @json($data['buildingData']);
        const buildingChart = new Chart(ctxBuilding, {
            type: 'bar',
            data: {
                labels: Object.keys(buildingData),
                datasets: [{
                    label: 'Requests by Building',
                    data: Object.values(buildingData),
                    backgroundColor: 'rgba(153, 102, 255, 0.2)',
                    borderColor: 'rgba(153, 102, 255, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });


        const ctxStatus = document.getElementById('statusChart').getContext('2d');
        const statusData = @json($data['statusData']);
        const statusChart = new Chart(ctxStatus, {
            type: 'pie',
            data: {
                labels: Object.keys(statusData),
                datasets: [{
                    data: Object.values(statusData),
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56'],
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
            }
        });
    </script>
@endpush