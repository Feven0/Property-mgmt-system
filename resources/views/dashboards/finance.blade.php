@extends('layouts.app')

@section('content')
<div class="row m-3">
    <div class="row gap-4 mx-3 p-0">
        <!-- Tenants Card -->
        <div class="col-md-2">
            <a href="{{ route('tenants.index') }}" class="text-decoration-none">
                <div class="row d-flex align-items-center bg-white rounded p-2 shadow-md" style="border-left: 8px solid orange;">
                    <div class="col">
                        <h2 style="color: orange;">{{number_format($total_income,2)}}</h2>
                        <span class="m-0 text-no-wrap d-flex fw-bold" style="white-space: nowrap;">Total Income</span>
                    </div>
                    <div class="col">
                        <i class="fas fa-users fa-2x float-end" style="color: rgb(156, 153, 148);"></i>
                    </div>
                </div>
            </a>
        </div>
    
        <!-- Rent Income Card -->
        <div class="col-md-3">
            <a href="{{ route('invoice.index') }}" class="text-decoration-none">
                <div class="row d-flex align-items-center bg-white rounded p-2 shadow-md" style="border-left: 8px solid orange;">
                    <div class="col">
                        <h2 style="color: orange;">{{number_format($total_cost, 2)}}</h2>
                        <span class="m-0 text-no-wrap d-flex fw-bold" style="white-space: nowrap;">Total Cost</span>
                    </div>
                    <div class="col">
                        <i class="fas fa-dollar-sign float-end fa-2x" style="color: rgb(156, 153, 148);"></i>
                    </div>
                </div>
            </a>
        </div>
    
        <!-- Active Tenants Card -->
        <div class="col-md-2">
            <a href="{{ route('tenants.index') }}" class="text-decoration-none">
                <div class="row d-flex align-items-center bg-white rounded p-2 shadow-md" style="border-left: 8px solid orange;">
                    <div class="col">
                        <h2 style="color: orange;">{{$transactions}}</h2>
                        <span class="text-no-wrap fw-bold">Transactions</span>
                    </div>
                    <div class="col">
                        <i class="fas fa-user-check fa-2x float-end" style="color: rgb(156, 153, 148);"></i>
                    </div>
                </div>
            </a>
        </div>
    
        <!-- Purchase Requests Card -->
        <div class="col-md-2">
            <a href="{{ route('purchase_requests.index') }}" class="text-decoration-none">
                <div class="row d-flex align-items-center bg-white rounded p-2 shadow-md" style="border-left: 8px solid orange;">
                    <div class="col">
                        <h2 style="color: orange;">{{$purchase_request}}</h2>
                        <span class="m-0 text-no-wrap d-flex fw-bold" style="white-space: nowrap;">Purchase Request</span>
                    </div>
                    <div class="col">
                        <i class="fas fa-credit-card fa-2x float-end" style="color: rgb(156, 153, 148);" ></i>
                    </div>
                </div>
            </a>
        </div>
    
        <!-- Suppliers Card -->
        <div class="col-md-2">
            <a href="{{ route('suppliers.index') }}" class="text-decoration-none">
                <div class="row d-flex align-items-center bg-white rounded p-2 shadow-md" style="border-left: 8px solid orange;">
                    <div class="col">
                        <h2 style="color: orange;">{{$suppliers}}</h2>
                        <span class="m-0 fw-bold">Suppliers</span>
                    </div>
                    <div class="col">
                        <i class="fas fa-industry fa-2x float-end" style="color: rgb(156, 153, 148);"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<div class="row m-3">
    <h4 class="text-center mb-4 ms-3">Invoice Analytics</h4>
      
    <!-- Monthly Total Invoice Amount -->
    <div class="col-md-3 mb-4">
    <div class="card shadow-sm" style="background-color: #ffffff; border-radius: 8px; padding: 20px;">
        <h5 class="text-center">Monthly Total Invoice Amount</h5>
        <canvas id="monthlyTotalInvoiceChart" style="width: 100%; height: 410px;"></canvas> <!-- Increased height -->
    </div>
</div>
    
    <!-- Invoice Status Distribution -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm" style="background-color: #ffffff; border-radius: 8px; padding: 20px;">
            <h5 class="text-center">Invoice Status Distribution</h5>
            <canvas id="invoiceStatusChart" style="width: 100%; height: 250px;"></canvas> <!-- Adjusted height -->
        </div>
    </div>
    
    <!-- Outstanding Amount by Month -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm" style="background-color: #ffffff; border-radius: 8px; padding: 20px;">
            <h5 class="text-center">Outstanding Amount by Month</h5>
            <canvas id="outstandingAmountChart" style="width: 100%; height: 410px;"></canvas>
        </div>
    </div>

    <!-- Paid vs Unpaid Invoice Amount -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm" style="background-color: #ffffff; border-radius: 8px; padding: 20px;">
            <h5 class="text-center">Paid vs Unpaid Invoice Amount</h5>
            <canvas id="paidUnpaidInvoiceChart" style="width: 100%; height: 410px;"></canvas>
        </div>
    </div>
</div>

<div class="row ms-5">
    <!-- Invoice Type Distribution -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm" style="background-color: #ffffff; border-radius: 8px; padding: 20px;">
            <h5 class="text-center">Invoice Type Distribution</h5>
            <canvas id="invoiceTypeChart" style="width: 100%; height: 250px;"></canvas> <!-- Adjusted height -->
        </div>
    </div>
    
    <!-- Total Invoice Amount by Floor -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm" style="background-color: #ffffff; border-radius: 8px; padding: 20px;">
            <h5 class="text-center">Total Invoice Amount by Floor</h5>
            <canvas id="tenantInvoiceChart" style="width: 100%; height: 400px;"></canvas> <!-- Adjusted height -->
        </div>
    </div>

    <!-- Utility Type Chart -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm" style="background-color: #ffffff; border-radius: 8px; padding: 20px;">
            <h5 class="text-center">Utility Type Chart</h5>
            <canvas id="utilityTypeChart" style="width: 100%; height: 250px;"></canvas> <!-- Adjusted height -->
        </div>
    </div>
</div>

@endsection


@push('scripts')
<script>
    // Monthly Total Invoice Amount Chart
    const monthlyInvoiceLabels = ['MESKEREM', 'TIKIMET', 'HIDAR', 'TAHSAS', 'TIR', 'YEKATIT', 'MEGABIT', 'MIYAZIYA', 'GINBOT', 'SENE', 'HAMLE', 'NEHASE'];
    const monthlyInvoiceData = @json($monthlyInvoiceData);
    const monthlyTotalInvoiceChart = new Chart(document.getElementById('monthlyTotalInvoiceChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: monthlyInvoiceLabels,
            datasets: [{
                label: 'Total Invoice Amount',
                data: monthlyInvoiceData,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                fill: true,
            }]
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
    const outstandingAmountLabels = ['MESKEREM', 'TIKIMET', 'HIDAR', 'TAHSAS', 'TIR', 'YEKATIT', 'MEGABIT', 'MIYAZIYA', 'GINBOT', 'SENE', 'HAMLE', 'NEHASE'];
    const outstandingAmountData = @json($outstandingAmountData);
    const outstandingAmountChart = new Chart(document.getElementById('outstandingAmountChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: outstandingAmountLabels,
            datasets: [{
                label: 'Outstanding Amount',
                data: outstandingAmountData,
                backgroundColor: 'rgba(255, 99, 132, 0.6)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 1,
            }]
        }
    });

    // Invoice Type Distribution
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

    // Paid vs Unpaid Invoice Amount
    const paidUnpaidLabels = @json(array_keys($invoicePaidUnpaidData));
    const paidUnpaidData = @json(array_values($invoicePaidUnpaidData));
    const paidUnpaidInvoiceChart = new Chart(document.getElementById('paidUnpaidInvoiceChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: paidUnpaidLabels,
            datasets: [{
                label: 'Invoice Amount',
                data: paidUnpaidData,
                backgroundColor: ['goldenrod', 'silver']
            }]
        }
    });

    // Total Invoice Amount by Floor
    const tenantInvoiceLabels = @json(array_keys($tenantInvoiceData));
    const tenantInvoiceData = @json(array_values($tenantInvoiceData));
    const tenantInvoiceChart = new Chart(document.getElementById('tenantInvoiceChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: tenantInvoiceLabels,
            datasets: [{
                label: 'Total Invoice Amount',
                data: tenantInvoiceData,
                backgroundColor: ['orange', 'silver'],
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
        type: 'doughnut',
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
                    text: 'Utility Invoice Distribution by Type'
                }
            }
        }
    });
</script>
@endpush