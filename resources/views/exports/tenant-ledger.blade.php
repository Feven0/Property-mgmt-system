<table>
    <thead>
        <tr style="background-color: goldenrod; color: white;">
            <th>Invoice ID</th>
            <th>Tenant Name</th>
            <th>Amount</th>
            <th>Document Type</th>
            <th>Document No</th>
            <th>Payment Date</th>
            <th>Approver</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($entries as $entry)
            <tr>
                <td>{{ $entry->invoice_id }}</td>
                <td>{{ $entry->tenant_name }}</td>
                <td>{{ $entry->amount }}</td>
                <td>{{ $entry->document_type }}</td>
                <td>{{ $entry->document_no }}</td>
                <td>{{ $entry->payment_date }}</td>
                <td>{{ $entry->f_name }} {{ $entry->l_name }}</td>
            </tr>
        @endforeach
    </tbody>
</table>