<!-- resources/views/invoice-pdf.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $invoice->document_no }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <style>
        body {
            margin: 0;
            background-color: #e0e0e0; /* Silver */
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 100%;
            padding: 20px; /* Optional: Add some padding inside the container */
        }
        .invoice-header {
            text-align: center;
            border-bottom: 3px solid #ffa500; /* Orange */
            margin-bottom: 20px;
            padding-bottom: 20px;
            background-color: white; /* White background for header */
        }
        .invoice-header h1 {
            margin: 0;
            color: #ffa500; /* Orange */
        }
        .invoice-header h3 {
            color: #555;
        }
        .invoice-details {
            margin-bottom: 20px;
            background-color: white; /* White background for details */
            padding: 15px;
            border-radius: 5px;
        }
        .invoice-details strong {
            width: 150px;
            display: inline-block;
        }
        .table th {
            background-color: #ffa500; /* Orange */
            color: white;
        }
        .table th, .table td {
            border: 1px solid #ccc;
        }
        .table tfoot tr th {
            background-color: #e0e0e0; /* Silver */
            color: rgb(14, 14, 16)
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="invoice-header">
            <h1>Invoice</h1>
            <h3>{{ $invoice->document_no }}</h3>
            <p>Generated on: {{ \Carbon\Carbon::parse($invoice->generated_date)->format('d M Y') }}</p>
        </div>

        <div class="invoice-details">
            <div>
                <strong>Tenant:</strong> {{ $invoice->tenant_name }}<br>
                <strong>Building:</strong> {{ $invoice->building_name }}<br>
                <strong>Floor:</strong> {{ $invoice->floor_number }}<br>
                <strong>Block:</strong> {{ $invoice->block_number }}<br>
                <strong>Invoice Month:</strong> {{ $invoice->month_name }}<br>
            </div>
        </div>

        <h4>Payment Details</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Amount (Birr)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($utilityShares as $type => $amount)
                <tr>
                    <td>{{ ucfirst($type) }}</td>
                    <td>{{ number_format($amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th>Total Utility Payment</th>
                    <th>{{ number_format($total_utility_payment, 2) }}</th>
                </tr>
                @if ($invoice->type !== 1)
                    
               
                <tr>
                    <th>Rent Total</th>
                    <th>{{ number_format($invoice->total_amount, 2) }}</th>
                </tr>

                <tr>
                    <th>Grand Total</th>
                    <th>{{ number_format(collect($utilityShares)->sum() + $invoice->total_amount, 2) }} birr
                    </th>
                </tr>
                @else
                <tr>
                    <th>Grand Total</th>
                    <th>{{ number_format(collect($utilityShares)->sum() , 2) }} birr
                    </th>
                </tr>
                @endif
            </tfoot>
        </table>

        <div class="footer">
            <p>Thank you for your business!</p>
            <p>For any inquiries, please contact us.</p>
        </div>
    </div>
</body>
</html>