@extends('layouts.app')

@section('content')
`<div class="container-fluid">
    <div class="row gx-4 gy-4 ms-3">

        <div class="col-lg-4 col-md-12">
            <div class="card h-100 shadow-lg" style="background-color: #f9f9f9;">
                <div class="card-header text-center" style="background-color: #ffffff; font-size: 2rem; font-weight: bold;">
                    <i class="fas fa-money-bill-wave" style="color: goldenrod;"></i> Rent Analysis
                </div>
                <div class="card-body">
                    <canvas id="rentChart" width="300" height="150" style="max-height: 150px;"></canvas>
                </div>
                <div class="card-footer text-center text-muted" style="font-size: 0.9rem;">
                    Overview of monthly rent amounts.
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-lg" style="background-color: #f9f9f9;">
                <div class="card-header text-center" style="background-color: #ffffff; font-size: 2rem; font-weight: bold;">
                    <i class="fas fa-water" style="color: goldenrod;"></i> Utility Usage
                </div>
                <div class="card-body">
                    <canvas id="utilityChart" width="300" height="150" style="max-height: 150px;"></canvas>
                </div>
                <div class="card-footer text-center text-muted" style="font-size: 0.9rem;">
                    Summary of utility consumption over the months.
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-lg" style="background-color: #f9f9f9;">
                <div class="card-header text-center" style="background-color: #ffffff; font-size: 2rem; font-weight: bold;">
                    <i class="fas fa-tools" style="color: goldenrod;"></i> Maintenance Requests Status
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <canvas id="maintenanceStatusChart" width="300" height="150" style="max-height: 150px;"></canvas>
                </div>
                <div class="card-footer text-center text-muted" style="font-size: 0.9rem;">
                    Status of maintenance requests submitted.
                </div>
            </div>
        </div>

        <!-- Combined Rent and Utility -->
        <div class="col-lg-6 col-md-6">
            <div class="card h-100 shadow-lg" style="background-color: #f9f9f9;">
                <div class="card-header text-center" style="background-color: #ffffff; font-size: 2rem; font-weight: bold;">
                    <i class="fas fa-chart-bar" style="color: goldenrod;"></i> Combined Rent and Utility
                </div>
                <div class="card-body">
                    <canvas id="combinedChart" width="300" height="150" style="max-height: 150px;"></canvas>
                </div>
                <div class="card-footer text-center text-muted" style="font-size: 0.9rem;">
                    Visual representation of the total rent and utility amounts over the selected period.
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 col-md-6">
            <div class="card h-100 shadow-lg" style="background-color: #f9f9f9;">
                <div class="card-header text-center" style="background-color: #ffffff; font-size: 2rem; font-weight: bold;">
                    <i class="fas fa-file-invoice-dollar" style="color: goldenrod;"></i> Paid vs Unpaid Invoices
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <canvas id="invoiceStatusChart" width="300" height="150" style="max-height: 150px;"></canvas>
                </div>
                <div class="card-footer text-center text-muted" style="font-size: 0.9rem;">
                    Breakdown of invoices showing paid and unpaid statuses.
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/Chart.min.js') }}"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var months = ["MESKEREM", "TIKIMT", "HIDAR", "TAHSAS", "YEKATIT", "MEGABIT", "MIYAZYA", "GINBOT", "SENE", "HAMLE", "NEHASE"];
        var rentAmounts = {!! json_encode($rentChart['amounts']) !!};
        var utilityAmounts = {!! json_encode($utilityChart['amounts']) !!};

        // Rent Chart
        var rentCtx = document.getElementById('rentChart').getContext('2d');
        new Chart(rentCtx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Total Rent Amount',
                    data: rentAmounts,
                    backgroundColor: 'goldenrod',
                    borderColor: 'goldenrod',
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

        // Utility Chart
        var utilityCtx = document.getElementById('utilityChart').getContext('2d');
        new Chart(utilityCtx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Total Utility Amount',
                    data: utilityAmounts,
                    fill: false,
                    borderColor: 'silver',
                    tension: 0.1
                }]
            }
        });

        // Maintenance Status Chart
        var maintenanceStatusCtx = document.getElementById('maintenanceStatusChart').getContext('2d');
        new Chart(maintenanceStatusCtx, {
            type: 'pie',
            data: {
                labels: {!! json_encode($maintenanceStatusLabels) !!},
                datasets: [{
                    label: 'Maintenance Request Status',
                    data: {!! json_encode(array_values($maintenanceStatusCounts)) !!},
                    backgroundColor: ['goldenrod', '#323232', 'silver'],
                    borderColor: ['goldenrod', 'rgb(255, 255, 255)', 'silver'],
                    borderWidth: 1
                }]
            }
        });

        // Combined Chart
        var combinedCtx = document.getElementById('combinedChart').getContext('2d');
        new Chart(combinedCtx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Total Rent Amount',
                        data: rentAmounts,
                        backgroundColor: 'goldenrod',
                        borderColor: 'goldenrod',
                        borderWidth: 1
                    },
                    {
                        label: 'Total Utility Amount',
                        data: utilityAmounts,
                        backgroundColor: 'silver',
                        borderColor: 'silver',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Paid vs Unpaid Invoices Chart (Doughnut)
        var invoiceStatusCtx = document.getElementById('invoiceStatusChart').getContext('2d');
        new Chart(invoiceStatusCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($invoiceStatusLabels) !!},
                datasets: [{
                    label: 'Invoice Status',
                    data: {!! json_encode(array_values($invoiceStatusCounts)) !!},
                    backgroundColor: ['goldenrod', 'silver'],
                    borderColor: ['white', 'white'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function (tooltipItem) {
                                return tooltipItem.label + ': ' + tooltipItem.raw;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection