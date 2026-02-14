<!DOCTYPE html>
<html>

    <head>
        <title> purchase  order</title>
        <style type="text/css">

    table.greyGridTable {
        font-family: Arial, Helvetica, sans-serif;
        border: 0px solid #FFFFFF;
        width: 100%;
        text-align: center;
        border-collapse: collapse;
    }

    table.greyGridTable td,
    table.greyGridTable th {
        border: 1px solid #FFFFFF;
        padding: 3px 4px;
    }

    table.greyGridTable tbody td {
        font-size: 13px;
    }

    table.greyGridTable thead {
        background: #FFFFFF;
        border-bottom: 4px solid #333333;
    }

    table.greyGridTable thead th {
        font-size: 14px;
        font-weight: bold;
        color: #333333;
        text-align: center;
        border-left: 1px solid #333333;
    }

    table.greyGridTable thead th:first-child {
        border-left: none;
    }

    table.greyGridTable tfoot td {
        font-size: 14px;
    }

    @page {
        margin: 0px;
    }

    body {
        margin: 0px;
    }

    * {
        font-family: Verdana, Arial, sans-serif;
    }

    a {
        color: #fff;
        text-decoration: none;
    }

    table {
        font-size: x-small;
    }

    tfoot tr td {
        font-weight: bold;
        font-size: x-small;
    }

    .invoice table {
        margin: 15px;
    }

    .invoice h3 {
        margin-left: 15px;
    }

    .information {
        background-color: #60A7A6;
        color: #FFF;
    }

    .information table {
        padding: 10px;
    }

    .invoicedata table {
        padding: 10px;
    }
    .footer{
position:fixed;
left:10px;
bottom:5px;
right:10px;
width:100%;
height: 100px;
text-align: center;
background-color: #60A7A6;
        color: #FFF;
}
</style>

</head>

<body>

    <div class="information">
        <table >
            <tr>
                <td>
                    <img src="../public/assets/yegna.png" alt="Logo" width="100"
                        class="logo" />
                </td>
                <td>
             <pre>
            yegna Trading
            yegnatradinget.com
            Addis Abeba City
            Ethiopia
            </pre>
                </td>
            </tr>

        </table>
    </div>

    <div class="invoicedata">
       <h1 class="text-center">Purchase Order </h1>
        <table style="width: 100%;">
            <tr>
                <td class="firsttd">
                    <strong>Order Date:</strong>{{ $purchases->order_date }}<br>
                    <strong>Purchaser Name:</strong>{{ $purchases->name }}<br>
                    <strong>Supplier Name:</strong>{{ $purchases->supplier_name }}<br>   
                </td>
                <td style="margin-right: 0%">         
                    <strong>Tin Number:</strong>{{ $purchases->tin_number }}<br> 
                    <strong>PO Number:</strong>{{ $purchases->po_number }}<br>  
                    <strong>LP Number:</strong>{{ $purchases->external_document_no }}<br>                
                </td>
            
            </tr>

        </table>
        <table class="greyGridTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Item Description </th>
                    <th>Order Quantity</th>
                    <th>Unit price </th>
                    <th>Unit price with Vat </th>
                    <th>Amount</th>
                    <th>Amount with Vat</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($purchaseline as $key => $purchaselines)
                    <tr>
                        <td>{{ ++$key }}</td>
                        <td>{{ $purchaselines->items_description }}</td>
                        <td>{{ $purchaselines->quantity }}</td>
                        <td>{{ number_format(($purchaselines->unit_cost), 2, '.', '') }}</td>
                        <td>{{ number_format($purchaselines->unit_cost + $purchaselines->unit_cost * 0.15, 2) }}</td>
                        <td>{{ number_format(($purchaselines->amount_including_vat / 1.15), 2)}}</td>
                        <td>{{ number_format($purchaselines->amount_including_vat, 2) }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td style="text-align:left"><strong>Total Before Vat:</strong></td>
                    <td>{{ number_format($total_amount_before_vat, 2) }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td style="text-align:left"><strong>Vat:</strong></td>
                    <td>{{ number_format($vat, 2) }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td style="text-align:left"> <strong>Grand Total:</strong></td>
                    <td>{{ number_format($total_amount_with_vat, 2) }}</td>
                </tr>
                @if($purchases->is_withhold)
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td style="text-align:left"> <strong>Withold:</strong></td>
                    <td>{{ number_format(($total_amount_before_vat*0.02 ),2)}}</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td style="text-align:left"> <strong>Payable Amount:</strong></td>
                    <td>{{ number_format($total_amount_with_vat - ($total_amount_before_vat*0.02 ),2) }}</td>
                </tr>
                @endif
            </tbody>
        </table>
        <br><br><br><br>
        <table class="greyGridTable">
                <thead>
                    <tr>
                        <th>Prepared By</th>
                        <th>Checked By </th>
                        <th>Approved By</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{$purchases->name}}</td>                                              
                        <td>{{$approval_finance}}</td>  
                        <td>{{$approval_tbum}}</td>                            
                    </tr>
                </tbody>

            </thead>

        </table>



    </div>
    <div class="footer">
        <table >
            <tr>
                <td>
                    <img src="../public/assets/yegna.png" alt="Logo" width="50"
                        class="logo" />
                </td>
                <td>
             <pre>
            Yegna Trading
            yegnatradinget.com
            Addis Abeba City
            Ethiopia
            </pre>
                </td>
            </tr>

        </table>
        </div>
</body>



</html>
