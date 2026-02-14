<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GRN Report</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; padding: 20px; }
        .container { width: 100%; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { color: #007bff; font-size: 24px; font-weight: bold; }
        .header p { font-size: 14px; color: #333; margin: 5px 0; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { text-align: left; padding: 10px 15px; border: 1px solid #ddd; }
        .table th { background-color: #f2f2f2; font-weight: bold; }
        .table td { font-size: 14px; }
        .table tfoot td { font-weight: bold; background-color: #f2f2f2; }
        .footer { margin-top: 40px; text-align: center; font-size: 12px; color: #888; }
        .footer p { margin: 5px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Goods Receipt Note (GRN) - {{ $grnData[0]->grn_unmber }}</h1>
            <p><strong>Received on:</strong> {{ \Carbon\Carbon::parse($grnData[0]->received_date)->format('d M Y') }}</p>
            <p><strong>Supplier:</strong> {{ $grnData[0]->supplier_name }}</p>
            <p><strong>Plate No:</strong> {{ $grnData[0]->plate_no }}</p>
            <p><strong>Reference No:</strong> {{ $grnData[0]->reference_no }}</p>
        </div>

        <h4>Items Received</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Item Description</th>
                    <th>Quantity</th>
                    <th>Unit Cost</th>
                    <th>Total Cost</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grnData as $data)
                    <tr>
                        <td>{{ $data->item_description }}</td>
                        <td>{{ $data->quantity }}</td>
                        <td>${{ number_format($data->unit_cost, 2) }}</td>
                        <td>${{ number_format($data->quantity * $data->unit_cost, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: right; padding-right: 15px;">Grand Total:</td>
                    <td>${{ number_format($grnData->sum(function($data) { return $data->quantity * $data->unit_cost; }), 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="footer">
            <p>Thank you for your business!</p>
            <p>For any inquiries, please contact us.</p>
        </div>
    </div>
</body>
</html>
