@extends('layouts.app')

@section('content')
<div class="row m-3">

    <div class="row gap-4 mx-3 p-0">
        <!-- Tenants Card -->
        <div class="col-md-2">
            <a href="{{ route('tenants.index') }}" class="text-decoration-none">
                <div class="row d-flex align-items-center bg-white rounded p-2 shadow-md" style="border-left: 8px solid #007bff;">
                    <div class="col">
                        <h2 style="color: #007bff;">{{$data['tenants']}}</h2>
                        <span class="m-0 text-no-wrap d-flex fw-bold" style="white-space: nowrap;">Total Tenants</span>
                    </div>
                    <div class="col">
                        <i class="fas fa-users fa-2x float-end" style="color: #007bff;"></i>
                    </div>
                </div>
            </a>
        </div>
    
        <!-- Rent Income Card -->
        <div class="col-md-3">
            <a href="{{ route('invoice.index') }}" class="text-decoration-none">
                <div class="row d-flex align-items-center bg-white rounded p-2 shadow-md" style="border-left: 8px solid green;">
                    <div class="col">
                        <h2 style="color: green;">{{number_format($data['income'], 2)}}</h2>
                        <span class="m-0 text-no-wrap d-flex fw-bold" style="white-space: nowrap;">Rent Income this month</span>
                    </div>
                    <div class="col">
                        <i class="fas fa-dollar-sign float-end fa-2x" style="color: green;"></i>
                    </div>
                </div>
            </a>
        </div>
    
        <!-- Active Tenants Card -->
        <div class="col-md-2">
            <a href="{{ route('tenants.index') }}" class="text-decoration-none">
                <div class="row d-flex align-items-center bg-white rounded p-2 shadow-md" style="border-left: 8px solid rgb(85, 57, 15);">
                    <div class="col">
                        <h2 style="color: rgb(85, 57, 15);">{{$data['active_tenants']}}</h2>
                        <span class="text-no-wrap fw-bold">Active Now</span>
                    </div>
                    <div class="col">
                        <i class="fas fa-user-check fa-2x float-end" style="color: rgb(85, 57, 15);"></i>
                    </div>
                </div>
            </a>
        </div>
    
        <!-- Purchase Requests Card -->
        <div class="col-md-2">
            <a href="{{ route('purchase_requests.index') }}" class="text-decoration-none">
                <div class="row d-flex align-items-center bg-white rounded p-2 shadow-md" style="border-left: 8px solid rgb(44, 30, 93);">
                    <div class="col">
                        <h2 style="color: rgb(44, 30, 93);">{{count($newPurchaseRequests)}}</h2>
                        <span class="m-0 text-no-wrap d-flex fw-bold" style="white-space: nowrap;">Purchase Request</span>
                    </div>
                    <div class="col">
                        <i class="fas fa-credit-card fa-2x float-end" style="color: rgb(44, 30, 93);" ></i>
                    </div>
                </div>
            </a>
        </div>
    
        <!-- Suppliers Card -->
        <div class="col-md-2">
            <a href="{{ route('suppliers.index') }}" class="text-decoration-none">
                <div class="row d-flex align-items-center bg-white rounded p-2 shadow-md" style="border-left: 8px solid orange;">
                    <div class="col">
                        <h2 style="color: orange;">{{$totalSuppliers}}</h2>
                        <span class="m-0 fw-bold">Suppliers</span>
                    </div>
                    <div class="col">
                        <i class="fas fa-industry fa-2x float-end" style="color: orange;"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>
    
    <div class="row mt-lg-5  mx-0 p-0">

        <div class="col-md-3">
            <a href="{{route("floor.index")}}" class="card shadow-lg rounded p-3 text-decoration-none mt-2" style="border-left: 8px solid #007bff;">
                <div class="card-header text-center bg-white text-primary d-flex justify-content-between align-items-center">
                    <h5 class="m-0 text-no-wrap d-flex" style="white-space: nowrap; color: #007bff;">Floors Total - {{$data['floors']}}</h5>
                    <i class="fas fa-building float-end" style="color: #007bff;"></i>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column align-items-center text-center">
                        <h3 class="text-dark fw-bold">{{$data['blocks']}}</h3>
                        <span class="text-muted">Total Blocks</span>
                    </div>
                </div>
            </a>
        </div>
    
        <div class="col-md-3 mt-2">
            <a href="{{ route('blocks.index', ['type' => 'Shop']) }}"   class="card shadow-lg rounded p-3 text-decoration-none" style="border-left: 8px solid #28a745;">
                <div class="card-header text-center bg-white text-primary d-flex justify-content-between align-items-center">
                    <h5 class="m-0 text-no-wrap d-flex" style="white-space: nowrap; color: #28a745;">Shops Total - {{$rented_shops}}</h5>
                    <i class="fas fa-shopping-cart float-end" style="color: #28a745;"></i>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column align-items-center text-center">
                        <h3 class="text-dark fw-bold">{{$shops}}</h3>
                        <span class="text-muted">Available Shops</span>
                    </div>
                </div>
            </a>
        </div>
    
        <div class="col-md-3">
            <a href="{{ route('blocks.index', ['type' => 'Office']) }}" class="card shadow-lg rounded p-3 text-decoration-none mt-2" style="border-left: 8px solid #dc3545;">
                <div class="card-header text-center bg-white text-primary d-flex justify-content-between align-items-center">
                    <h5 class="m-0 text-no-wrap d-flex" style="white-space: nowrap; color: #dc3545;">Offices Total - {{$rented_offices}}</h5>
                    <i class="fas fa-briefcase float-end" style="color: #dc3545;"></i>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column align-items-center text-center">
                        <h3 class="text-dark fw-bold">{{$offices}}</h3>
                        <span class="text-muted">Available Offices</span>
                    </div>
                </div>
            </a>
        </div>
    
        <div class="col-md-3">
            <a href="{{ route('blocks.index', ['type' => 'Apartment']) }}" class="card shadow-lg rounded p-3 text-decoration-none mt-2" style="border-left: 8px solid #ffc107;">
                <div class="card-header text-center bg-white text-primary d-flex justify-content-between align-items-center">
                    <h5 class="m-0 text-no-wrap d-flex" style="white-space: nowrap; color: #ffc107;">Apartments Total - {{$rented_apartments}}</h5>
                    <i class="fas fa-home float-end" style="color: #ffc107;"></i>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column align-items-center text-center">
                        <h3 class="text-dark fw-bold">{{$apartments}}</h3>
                        <span class="text-muted">Available Apartments</span>
                    </div>
                </div>
            </a>
        </div>
    
    </div>
    
    
    
    
    
    
    <!-- Charts Section -->
    <div class="row mt-5">
    <h4 class="text-center mb-4 ">Rental Total</h4>

    <div class="col-md-4 chart-container shadow-md">
        
            <div class="bg-white rounded">
                <canvas id="donutChart" style="max-height:350px; height: 350px; max-width:100%;"></canvas>
            </div>
        </div>
        <div class="col-md-4 chart-container shadow-md">
            <div class="bg-white rounded">
                <canvas id="pieChart" style="max-height:350px; height: 350px; max-width:100%;"></canvas>
            </div>
        </div>
        <div class="col-md-4 chart-container shadow-md">
            <div class="bg-white rounded">
                <canvas id="barChart" style="max-height:350px; height: 350px; max-width:100%;"></canvas>
            </div>
        </div>
    </div>

    <div class="row gap-3 mt-4">
        <h4 class="text-center mb-4 ">Maintenance Total</h4>
            <!-- First Chart -->
            <div class="col mb-4 bg-white shadow lg rounded">
                <div class="chart-container h-100" style="width: 100%; margin: 0 auto;">
                    <h5 class="text-center">Maintenance Requests by Type</h5>
                    <canvas id="maintenanceRequestChart"></canvas>
                </div>
            </div>
            <!-- Second Chart -->
            <div class="col bg-white mb-4 shadow lg">
                <div class="chart-container h-100" style="width: 50%; margin: 0 auto;">
                    <h3 class="text-center">Status</h3>
                    <canvas id="maintenanceRequestStatusChart"></canvas>
                </div>
            </div>
            <!-- Third Chart -->
            <div class="col bg-white mb-4 shadow lg">
                <div class="chart-container h-100">
                    <h5 class="text-center">Maintenance Requests by Floor</h5>
                    <canvas id="maintenanceRequestsByFloorChart"></canvas>
                </div>
            </div>

    </div>
    <div class="row charts-container gap-3 mt-4">
    <h4 class="text-center mb-4">Invoice Analytics</h4>
      
        <div class="col mb-4">
            <div class="card shadow-sm" style="background-color: #ffffff; border-radius: 8px; padding: 20px;">
                <h5 class="text-center">Monthly Total Invoice Amount</h5>
                <canvas id="monthlyTotalInvoiceChart" style="width: 100%;"></canvas>
            </div>
        </div>
    
        <!-- Invoice Status Distribution -->
        <div class="col mb-4">
            <div class="card shadow-sm" style="background-color: #ffffff; border-radius: 8px; padding: 20px;">
                <h5 class="text-center">Invoice Status Distribution</h5>
                <canvas id="invoiceStatusChart" style="width: 100%;"></canvas>
            </div>
        </div>
    
        <!-- Outstanding Amount by Month -->
        <div class="col mb-4">
            <div class="card shadow-sm" style="background-color: #ffffff; border-radius: 8px; padding: 20px;">
                <h5 class="text-center">Outstanding Amount by Month</h5>
                <canvas id="outstandingAmountChart" style="width: 100%;"></canvas>
            </div>
        </div>
    </div>
    <!-- Second Row of Charts -->

    <div class="row charts-container">
        <!-- Invoice Type Distribution -->
        <div class="col mb-4">
            <div class="card shadow-sm" style="background-color: #ffffff; border-radius: 8px; padding: 20px;">
                <h5 class="text-center">Invoice Type Distribution</h5>
                <canvas id="invoiceTypeChart" style="width: 100%; height: 100%; margin: 0 auto;"></canvas>
            </div>
        </div>
        <!-- Paid vs Unpaid Invoice Amount -->
        <div class="col mb-4">
            <div class="card shadow-sm" style="background-color: #ffffff; border-radius: 8px; padding: 20px;">
                <h5 class="text-center">Paid vs Unpaid Invoice Amount</h5>
                <canvas id="paidUnpaidInvoiceChart" style="width: 100%; height: 100%; margin: 0 auto;"></canvas>
            </div>
        </div>
        <!-- Total Invoice Amount by Floor -->
        <div class="col mb-4">
            <div class="card shadow-sm" style="background-color: #ffffff; border-radius: 8px; padding: 20px;">
                <h5 class="text-center">Total Invoice Amount by Floor</h5>
                <canvas id="tenantInvoiceChart" style="width: 50%; height: 100%; margin: 0 auto;"></canvas>
            </div>
        </div>
        <!-- Utility Type Chart -->
        <div class="col mb-4">
            <div class="card shadow-sm" style="background-color: #ffffff; border-radius: 8px; padding: 20px;">
                <h5 class="text-center">Utility Type Chart</h5>
                <canvas id="utilityTypeChart" style="width: 100%; height: 100%; margin: 0 auto;"></canvas>
            </div>
        </div>
    </div>

<div class="col mb-4">
    <div class="card d-flex flex-column align-items-center justify-content-center text-center p-4" style="height: 400px;">
        <h5 class="d-flex align-items-center mt-3" style="gap: 10px;">

        Items by Category
        </h5>
        <canvas id="purchaseRequestChart" width="200" height="200"></canvas>
    </div>
</div>


<div class="col">
    <div class="card d-flex flex-column align-items-center justify-content-center text-center p-4" style="height: 400px;">
        <h5 class="d-flex align-items-center mt-3" style="gap: 10px;">
           
        
            Items by Product Group
        </h5>
        <canvas id="productGroupChart" width="200" height="200"></canvas>
    </div>
</div>
</div>




<div class="row m-3">
    <div class="col mt-5">
        <div class="card" style="background-color: white; border: 1px solid #ddd; border-radius: 0.5rem;">
            <div class="card-body">
                <h5 class="card-title">Building Total</h5>
                <p class="card-text">Hover over blocks to see their floor and status.</p>
                <div class="building-surrounding">
                    <!-- Replace trees with images -->
                    
                    <img src="/images/tree.png" alt="Tree" class="tree left-tree">
                    <img src="/images/tree.png" alt="Tree" class="tree left-tree">
                    <img src="/images/tree.png" alt="Tree" class="tree left-tree">

                    <!-- Green element -->
                    <div class="green-area"></div>

                    <div class="building-chart">
                        @foreach ($floors as $floor)
                            <div class="floor">
                                <div class="corridor"></div>
                                <div class="blocks">
                                    @foreach ($blocks->where('floor_id', $floor->floor_id) as $block)
                                        @php
                                            $isRented = $rentedBlocks->contains('block_id', $block->block_id);
                                        @endphp
                                        <div class="block {{ $isRented ? 'rented' : 'available' }}"
                                             title="Block {{ $block->block_number }} ({{ $isRented ? 'Rented' : 'Available' }})">
                                             <span class="block-number">{{ $block->block_number }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <img src="/images/tree.png" alt="Tree" class="tree right-tree">
                    <img src="/images/tree.png" alt="Tree" class="tree right-tree">
                    <img src="/images/tree.png" alt="Tree" class="tree right-tree">
                    
                    
                    
                </div>

                <style>
                    .charts-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

.charts-container .card {
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.charts-container canvas {
    max-height: 300px;
}
                    .building-surrounding {
                        display: flex;
                        justify-content: center;
                        align-items: flex-end;
                        margin-top: 50px;
                        position: relative;
                    }

                    .tree {
                        width: 135px; /* Adjust the width as needed */
                        height: 500px; /* Maintain aspect ratio */
                        margin: 0 20px;
                    }

                    .green-area {
                        width: 100%;
                        height: 50px; /* Adjust the height as needed */
                        background-color: #228B22; /* Green color */
                        position: absolute;
                        bottom: 0; /* Align to the bottom of the building chart */
                        left: 0;
                        z-index: -1; /* Behind the building chart */
                    }

                    .building-chart {
                        display: flex;
                        flex-direction: column-reverse;
                        margin: 0 auto;
                        width: fit-content;
                        background: linear-gradient(to bottom, #e0e0e0, #ffffff);
                        border: 2px solid #aaa;
                        padding: 10px;
                        border-radius: 10px;
                        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
                        position: relative;
                        margin-bottom: 50px; /* Space for the green area */
                    }

                    .building-chart:before {
                        content: '';
                        display: block;
                        width: 100%;
                        height: 30px;
                        background: repeating-linear-gradient(90deg,
                                #555,
                                #555 20px,
                                transparent 20px,
                                transparent 30px);
                        position: absolute;
                        top: -30px;
                        left: 0;
                        z-index: 10;
                    }

                    .building-chart {
                        margin-top: 20px;
                    }

                    .building-chart:after {
                        content: '';
                        display: block;
                        height: 40px;
                        width: 120%;
                        background-color: goldenrod; /* Brown foundation color */
                        margin: 0 auto;
                        position: relative;
                        bottom: -10px;
                        left: -10%;
                        border-radius: 0 0 15px 15px;
                        box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.2);
                    }

                    .floor {
                        display: flex;
                        flex-direction: column;
                        justify-content: center;
                        padding: 10px 0;
                        position: relative;
                    }

                    .corridor {
                        width: 100%;
                        height: 10px;
                        background-color: #333;
                        margin-bottom: 7px;
                        border-radius: 2px;
                        box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.3);
                    }

                    .blocks {
                        display: flex;
                        flex-wrap: wrap;
                        gap: 15px;
                    }

                    .block {
                        width: 40px;
                        height: 40px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        border: 2px solid #888;
                        font-size: 12px;
                        font-weight: bold;
                        color: white;
                        position: relative;
                        cursor: pointer;
                        background-color: #f4f4f4;
                        transition: transform 0.2s, box-shadow 0.2s;
                        border-radius: 5px;
                        box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.3);
                    }

                    .block.rented {
                        background-color: red;
                        color: #ccc;
                    }

                    .block.available {
                        background-color: #228B22;
                        color: #333;
                    }

                    .block:hover {
                        transform: scale(1.1);
                        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.4);
                        z-index: 10;
                    }

                    .block-number {
                        font-size: 14px;
                        font-weight: bold;
                        z-index: 1;
                    }
                </style>
            </div>
        </div>
    </div>
</div>


</div>

<div class="row mt-5 ">
    {{-- <div class="col-md-6 chart-container">
        <div class="bg-light  rounded p-5">
            <canvas id="donutChart" style="max-height:400px"></canvas>
        </div>
    </div>
    <div class="col-md-6 chart-container">
        <div class="bg-light h-100 rounded p-5">
            <canvas id="lineChart" style="width: 100%; height: 100%;"></canvas>
        </div>
    </div> --}}




    {{-- <div class="container-fluid p-0 mt-5">
        <div class="card" style="background-color: white; border: 1px solid #ddd; border-radius: 8px;">
            <div class="card-body">
                <h3 class="text-center">Quarterly Total</h3>
                <div class="row justify-content-center">
                    <div class="col-md-5">
                        <h5 class="card-title text-center">Income Total</h5>
                        <canvas id="incomeLineChart" style="width: 100%; height: 400px;"></canvas>
                    </div>
                    <div class="col-md-5">
                        <h5 class="card-title text-center">Expenditure Total</h5>
                        <canvas id="expenditureLineChart" style="width: 100%; height: 400px;"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}




</div>



@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>

        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('donutChart').getContext('2d');

            // Get rental data from PHP
            const rentalData = @json($rentalTypes); // Ensure you have this line

            const labels = Object.keys(rentalData);
            const data = Object.values(rentalData);

            const donutChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Rental Types',
                        data: data,
                        backgroundColor: [
                            'goldenrod',
                            'silver',
                            'green',
                            'brown',

                        ]
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        title: {
                            display: true,
                            text: 'Types of Rentals'
                        }
                    }
                }
            });
        });

        // Pie Chart
        const ctxPie = document.getElementById('pieChart');
        new Chart(ctxPie, {
            type: 'pie',
            data: {
                labels: ['Rented', 'Free'],
                datasets: [{
                    label: 'Distribution',
                    data: [70, 30],
                    backgroundColor: ['orange', 'silver'],
                    borderWidth: 1
                }]
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Rented vs Free Blocks Distribution'
                    }
                }
            }
        });

        const ctxBar = document.getElementById('barChart');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: ['Income Till Date', 'Cost Till Date'],
                datasets: [{
                    label: 'Earnings',
                    data: [{{ $chartData['income_till_date'] }}, {{ $chartData['cost_till_date'] }}],
                    backgroundColor: 'orange',
                    borderWidth: 1
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Amount'
                        }
                    }
                }
            }
        });
      
        
     
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>

var ctxStatus = document.getElementById('maintenanceRequestStatusChart').getContext('2d');
        var maintenanceRequestStatusChart = new Chart(ctxStatus, {
            type: 'pie',
            data: {
                labels: @json($maintenanceRequestStatusLabels),
                datasets: [{
                    label: 'Maintenance Request Statuses',
                    data: @json($maintenanceRequestStatusCounts), 
                    backgroundColor: [
                        '#FF5733', '#33FF57', '#3357FF', '#F1C40F', '#8E44AD', '#3498DB', '#E74C3C'
                    ], 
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
                                return tooltipItem.label + ': ' + tooltipItem.raw + ' requests';
                            }
                        }
                    }
                }
            }
        });


        const maintenanceRequestLabels = @json($maintenanceRequestLabels);
        const maintenanceRequestCounts = @json($maintenanceRequestCounts);

        const ctxType = document.getElementById('maintenanceRequestChart').getContext('2d');
        new Chart(ctxType, {
            type: 'bar',
            data: {
                labels: maintenanceRequestLabels,
                datasets: [{
                    label: 'Maintenance Requests',
                    data: maintenanceRequestCounts,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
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
        //

        const requestsByFloor = @json($requestsByFloor);

const floorNumbers = requestsByFloor.map(request => request.floor_number);
const requestCounts = requestsByFloor.map(request => request.request_count);

const ctx = document.getElementById('maintenanceRequestsByFloorChart').getContext('2d');
const maintenanceRequestsByFloorChart = new Chart(ctx, {
    type: 'bar', 
    data: {
        labels: floorNumbers,
        datasets: [{
            label: 'Number of Requests',
            data: requestCounts,
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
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

        // Monthly Total Invoice Amount Chart
        const monthlyInvoiceData = @json($monthlyInvoiceData);

        // Extract labels and data from the associative array
        const monthlyInvoiceLabels = Object.keys(monthlyInvoiceData);
        const monthlyInvoiceValues = Object.values(monthlyInvoiceData);

        const monthlyTotalInvoiceChart = new Chart(document.getElementById('monthlyTotalInvoiceChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: monthlyInvoiceLabels,
                datasets: [{
                    label: 'Total Invoice Amount',
                    data: monthlyInvoiceValues,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    fill: true,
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


        // Invoice Status Distribution (Pie Chart)
        const invoiceStatusLabels = @json(array_keys($invoiceStatusData));
        const invoiceStatusCounts = @json(array_values($invoiceStatusData));
        const invoiceStatusChart = new Chart(document.getElementById('invoiceStatusChart').getContext('2d'), {
            type: 'pie',
            data: {
                labels: invoiceStatusLabels,
                datasets: [{
                    label: 'Invoice Status',
                    data: invoiceStatusCounts,
                    backgroundColor: ['orange', 'silver']
                }]
            }
        });

        // Outstanding Amount by Month (Bar Chart)
        const outstandingAmountData = @json($outstandingAmountData);
        const outstandingAmountLabels = Object.keys(outstandingAmountData);
        const outstandingAmountValues = Object.values(outstandingAmountData);
        const outstandingAmountChart = new Chart(document.getElementById('outstandingAmountChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: outstandingAmountLabels,
                datasets: [{
                    label: 'Outstanding Amount',
                    data: outstandingAmountValues,
                    backgroundColor: 'rgba(255, 99, 132, 0.6)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1,
                }]
            }
        });



        const invoiceTypeLabels = @json(array_keys($invoiceTypeData)); 
        const invoiceTypeAmounts = @json(array_values($invoiceTypeData)); 

        const invoiceTypeChart = new Chart(document.getElementById('invoiceTypeChart').getContext('2d'), {
            type: 'pie',
            data: {
                labels: invoiceTypeLabels, 
                datasets: [{
                    label: 'Invoice Types',
                    data: invoiceTypeAmounts, 
                    backgroundColor: [
                      'goldenrod',
                            'silver',
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top', 
                    },
                    title: {
                        display: true,
                        text: 'Invoice Distribution by Type'
                    }
                }
            }
        });


        // Paid vs Unpaid Invoice Amount (Bar Chart)
        const paidUnpaidLabels = @json(array_keys($invoicePaidUnpaidData));
        const paidUnpaidData = @json(array_values($invoicePaidUnpaidData));
        const paidUnpaidInvoiceChart = new Chart(document.getElementById('paidUnpaidInvoiceChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: paidUnpaidLabels,
                datasets: [{
                    label: 'Invoice Amount',
                    data: paidUnpaidData,
                    backgroundColor: ['goldenrod',
                            'silver']
                }]
            }
        });

        const tenantInvoiceLabels = @json(array_keys($tenantInvoiceData));
        const tenantInvoiceData = @json(array_values($tenantInvoiceData));
        const tenantInvoiceChart = new Chart(document.getElementById('tenantInvoiceChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: tenantInvoiceLabels,
                datasets: [{
                    label: 'Total Invoice Amount',
                    data: tenantInvoiceData,
                    backgroundColor: ['orange','silver'],
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                    }
                }
            }
        });

        // Utility Usage by Type (Doughnut Chart)
        const utilityTypeLabels = @json(array_keys($utilityTypeData));
        const utilityTypeAmounts = @json(array_values($utilityTypeData));
        const utilityTypeChart = new Chart(document.getElementById('utilityTypeChart').getContext('2d'), {
            type: 'doughnut', // Changed from 'pie' to 'doughnut'
            data: {
                labels: utilityTypeLabels,
                datasets: [{
                    label: 'Utility Costs',
                    data: utilityTypeAmounts,
                    backgroundColor: [
                        'orange',
                        'silver',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(75, 192, 192, 0.6)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)'
                    ],
                    borderWidth: 1,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Utility invoice Distribution by Type'
                    }
                }
            }
        });

       
   
        
//items by category
        const itemsByCategory = @json($itemsByCategory);
        const itemsByProductGroup = @json($itemsByProductGroup);


        const categoryLabels = itemsByCategory.map(item => item.category_code);
        const categoryCounts = itemsByCategory.map(item => item.item_count);


        const ctxPurchaseRequest = document.getElementById('purchaseRequestChart').getContext('2d');
        new Chart(ctxPurchaseRequest, {
            type: 'pie', 
            data: {
                labels: categoryLabels,
                datasets: [{
                    label: 'Items by Category',
                    data: categoryCounts,
                    backgroundColor: [
                        'orange',
                        'silver',
                        'black',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,

                    }
                }
            }
        });

//  data for the Product Group Chart
        const productGroupLabels = itemsByProductGroup.map(item => item.product_group_code);
        const productGroupCounts = itemsByProductGroup.map(item => item.item_count);


        const ctxProductGroup = document.getElementById('productGroupChart').getContext('2d');
        new Chart(ctxProductGroup, {
            type: 'bar', 
            
            data: {
                labels: productGroupLabels,
                datasets: [{
                    label: 'Items by Product Group',
                    data: productGroupCounts,
                    backgroundColor: ['orange','silver']
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Item Count'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Product Groups'
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,

                    }
                }
            }
        });
    

    
        
//




    </script>


@endpush