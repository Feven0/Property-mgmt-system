<table>
    <thead style="background-color: goldenrod; color: white;">
        <tr >
            <th>Posting Date</th>
            <th>Document No</th>
            <th>Entry Type</th>
            <th>Document Type</th>
            <th>Quantity</th>
            <th>Unit Cost</th>
            <th>Unit Price</th>
            <th>Amount Including VAT</th>
            <th>Item Description</th>
            <th>Location</th>
        </tr>
    </thead>
    <tbody>
        @foreach($entries as $entry)
        <tr style="background-color: goldenrod; color: white;">
            <td>{{ $entry->posting_date }}</td>
            <td>{{ $entry->document_no }}</td>
            <td>{{ $entry->entry_type }}</td>
            <td>{{ $entry->document_type }}</td>
            <td>{{ $entry->quantity }}</td>
            <td>{{ $entry->unit_cost }}</td>
            <td>{{ $entry->unit_price }}</td>
            <td>{{ $entry->amount_including_vat }}</td>
            <td>{{ $entry->item_description }}</td>
            <td>{{ $entry->location_description }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
