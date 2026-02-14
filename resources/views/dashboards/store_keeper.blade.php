@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center p-4">
    <div class="p-5 w-100 mx-auto">
        <!-- Single Card for All Stats -->
        <div class="card shadow-lg border-0 mb-5" style="background-color:rgb(255, 255, 255);">
            <div class="card-body">
                <h2 class="text-center fw-bold mb-5">Store Statistics Overview</h2>
                <div class="row row-cols-1 row-cols-sm-3 row-cols-md-5 row-cols-lg-5 g-4">
                    @foreach ([['icon' => 'fas fa-box', 'title' => 'Total Items', 'value' => $totalItems], ['icon' => 'fas fa-users', 'title' => 'Total Suppliers', 'value' => $totalSuppliers], ['icon' => 'fas fa-tags', 'title' => 'Total Categories', 'value' => $totalCategories], ['icon' => 'fas fa-cogs', 'title' => 'Total Product Groups', 'value' => $totalProductGroups], ['icon' => 'fas fa-cube', 'title' => 'Total Units', 'value' => $totalUnits], ['icon' => 'fas fa-dollar-sign', 'title' => 'Total Purchase', 'value' => number_format($totalPurchase, 2)], ['icon' => 'fas fa-chart-line', 'title' => 'Avg Order Value', 'value' => number_format($averageOrderValue, 2)], ['icon' => 'fas fa-receipt', 'title' => 'Total Recent Purchases', 'value' => $recentPurchases->count()], ['icon' => 'fas fa-exclamation-circle', 'title' => 'Total Outstanding Orders', 'value' => $suppliers->sum('outstanding_orders')]] as $index => $stat)
                        <div class="col d-flex justify-content-center" style="
                                    @if($index == 5) order: 6; @elseif($index == 6) order: 5; @endif
                                    @if($index >= 5) padding-left: 15px; @endif
                                    @if($index >= 5) margin-left: 90px; margin-top:50px; margin-bottom:30px;@endif">
                            <div class="text-center" style="position: relative; padding-right: 15px;">
                                <div class="d-flex align-items-center justify-content-center"
                                    style="flex-direction: row; gap: 15px;">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 75px; height: 75px; background-color: goldenrod; color: white;">
                                        <i class="{{ $stat['icon'] }} fa-2x"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold">{{ $stat['title'] }}</h5>
                                        <p class="h2 fw-bold" style="color: goldenrod;">{{ $stat['value'] }}</p>
                                    </div>
                                </div>
                                <div class="vertical-line"
                                    style="position: absolute; right: 0; top: 0; height: 50%; width: 1px; background-color: black;">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

       <!-- Dashboard Charts -->
<h3 class="text-center">Store Data Overview</h3>

<div class="row mt-5 g-4 mx-2">
    <div class="col-3">
        <div class="card shadow-lg border-0 p-4">
            <canvas id="pieChart" width="100" height="150" style="max-width: 96%; max-height: 450px; padding-left: 40px;"></canvas>
        </div>
    </div>
    <div class="col-3">
        <div class="card shadow-lg border-0 p-4">
            <canvas id="barGraph" width="150" height="150" style="max-width: 70%; max-height: 450px; padding-left: 70px;"></canvas>
        </div>
    </div>
    <div class="col-3">
        <div class="card shadow-lg border-0 p-4">
            <canvas id="purchaseRequestChart" width="150" height="150" style="max-width: 70%; max-height: 450px; padding-left: 70px;"></canvas>
        </div>
    </div>
    <div class="col-3">
        <div class="card shadow-lg border-0 p-4">
            <canvas id="productGroupChart" width="150" height="150" style="max-width: 70%; max-height: 450px; padding-left: 70px;"></canvas>
        </div>
    </div>
</div>


        <div class="row mt-5 ms-3">
            <!-- Outstanding Orders by Supplier -->
            <div class="col-md-6 card shadow-lg border-0 mb-4" style="padding-left: 0; padding-right: 0;">
                <h3 class="text-center">Outstanding Orders by Supplier</h3>
                <div class="table-responsive">
                    <table class="table align-middle" style="table-layout: fixed;">
                        <thead>
                            <tr>
                                <th style="width: 40%;">Supplier</th>
                                <th style="width: 40%;">Outstanding Orders</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($suppliers as $supplier)
                                <tr>
                                    <td>{{ $supplier->supplier_name }}</td>
                                    <td>{{ $supplier->outstanding_orders }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Purchases -->
            <div class="col-md-6 card shadow-lg border-0 mb-4">
                <h3 class="text-center">Recent Purchases</h3>
                <div class="table-responsive">
                    <table class="table align-middle" style="table-layout: fixed;">
                        <thead>
                            <tr>
                                <th style="width: 30%;">PO Number</th>
                                <th style="width: 40%;">Order Date</th>
                                <th style="width: 30%;">Supplier</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentPurchases as $purchase)
                                <tr>
                                    <td>{{ $purchase->po_number }}</td>
                                    <td>{{ \Carbon\Carbon::parse($purchase->order_date)->format('Y-m-d') }}</td>
                                    <td>{{ $purchase->supplier_name }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @endsection

        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

            <script>
                const totalCategories = {{ $totalCategories }};
                const totalSuppliers = {{ $totalSuppliers }};
                const totalProductGroups = {{ $totalProductGroups }};
                const totalUnits = {{ $totalUnits }};
                const totalPurchase = {{ $totalPurchase }};
                const averageOrderValue = {{ $averageOrderValue }};
                const statusLabels = {!! json_encode($statusLabels) !!};
                const statusTotals = {!! json_encode($statusTotals) !!};

                const ctxPie = document.getElementById('pieChart').getContext('2d');
                new Chart(ctxPie, {
                    type: 'pie',
                    data: {
                        labels: ['Total Purchase', 'Average Order Value'],
                        datasets: [{
                            data: [totalPurchase, averageOrderValue],
                            backgroundColor: ['goldenrod', 'lightblue'],
                        }]
                    }
                });

                const ctxBar = document.getElementById('barGraph').getContext('2d');
                new Chart(ctxBar, {
                    type: 'bar',
                    data: {
                        labels: ['Total Categories', 'Total Suppliers', 'Total Product Groups', 'Total Units'],
                        datasets: [{
                            data: [totalCategories, totalSuppliers, totalProductGroups, totalUnits],
                            backgroundColor: ['goldenrod', 'lightblue', 'lightgreen', 'salmon'],
                        }]
                    }
                });

          
                

                // Data for the Category Chart
                const itemsByCategory = {!! json_encode($itemsByCategory) !!};
                const itemsByProductGroup = {!! json_encode($itemsByProductGroup) !!};

                // Data for the Category Chart
                const categoryLabels = itemsByCategory.map(item => item.category_code);
                const categoryCounts = itemsByCategory.map(item => item.item_count);

                const ctxCategory = document.getElementById('purchaseRequestChart').getContext('2d');
                new Chart(ctxCategory, {
                    type: 'bar',
                    data: {
                        labels: categoryLabels,
                        datasets: [{
                            label: 'Items by Category',
                            data: categoryCounts,
                            backgroundColor: ['goldenrod', 'lightblue']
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
                                    text: 'Categories'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            title: {
                                display: true,
                                text: 'Items by Category'
                            }
                        }
                    }
                });

                // Data for the Product Group Chart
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
                            backgroundColor: ['goldenrod', 'lightblue']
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
                                text: 'Items by Product Group'
                            }
                        }
                    }
                });


            </script>
        @endpush