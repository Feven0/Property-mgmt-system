{{-- resources/views/properties/reports/purchase-print.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>Purchase Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Purchase Report</h1>
    <p>From: {{ $startDate }} To: {{ $endDate }}</p>
    <p>Search: {{ $search }}</p>

    <table>
        <thead>
            <tr>
                <th>Order Date</th>
                <th>Reference No</th>
                <th>Supplier Name</th>
                <th>Remark</th>
                <th>Status</th>
              
                
            </tr>
        </thead>
        <tbody>
            @foreach ($purchaseData as $purchase)
                <tr>
                    <td>{{ $purchase->order_date }}</td>
                    <td>{{ $purchase->reference_no }}</td>
                    <td>{{ $purchase->supplier_name }}</td>
                    <td>{{ $purchase->remark }}</td>
                    <td>{{ $purchase->status }}</td>
                 
                    
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
