@extends('layouts.app')
@section('content')
<div class="row m-3">
    <div class="card">
        <div class="d-lg-flex">
            <div>
                <h5 class="mb-0">Create Store Issue 
                    <a href="{{ route('store-issue.index') }}" class="ms-5 fs-6 mt-1" style="color: black;">
                        <i class="fa fa-arrow-left fa-1x me-3"></i>
                    </a>
                    <a href="{{ route('store-issue.create') }}" class="ms-3 fs-6 mt-1" style="color: black;">
                        <span class="fa fa-redo"></span>
                    </a>                  
                </h5>
            </div>          
        </div>

        <div class="card-body">
            <form action="{{ route('store-issue.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col">
                        <label for="">Date</label>
                        <div class="input-group">
                            <input type="date" name="issue_date" class="form-control" required>
                        </div>
                    </div>
                    {{-- <div class="col">
                        <label for="">Employee / Maintainer</label>
                        <div class="input-group">
                            <select name="requester_id" class="form-select">
                              @foreach ($employees as $em)
                                  <option value={{$em->id}}>{{$em->f_name}}</option>
                              @endforeach
                            </select>
                        </div>
                    </div> --}}
                    <div class="col">
                        <label for="">SIV NO.</label>
                        <div class="input-group">
                            <input type="text" name="siv_number" class="form-control" placeholder="siv-number" required>
                        </div>
                    </div>
                    <div class="col">
                        <label>Location <span class="text-info">*</span>: </label>
                        <div class="input-group ">
                            <select name="location" class="form-control" required>
                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}"> {{ $location->description }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col mt-3">
                        <label for="">Search Item</label>
                        <input type="text" id="itemSearch" class="form-control" placeholder="Search for items..." autocomplete="off">
                        <ul id="itemList" class="list-group mt-2" style="display: none;"></ul>
                    </div>
                </div>

                <table class="table table-responsive mt-3">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Available Quantity</th>
                            <th>Requested Quantity</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="selectedItems">
                    </tbody>
                </table>
                @if (isset($id) && $id != null)
                <input type="hidden" name="maintainance_id" value="{{$id}}">
                @endif
                <input type="submit" value="Submit" class="btn btn-primary float-end mt-3" id="submitButton" style="display: none;">
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('#itemSearch').on('input', function() {
            let query = this.value;
            if (query.length > 1) {
                $.ajax({
                    type: 'GET',
                    url: 'items',
                    data: { data: query },
                    success: function(data) {
                        const itemList = document.getElementById('itemList');
                        itemList.innerHTML = '';
                        if (Array.isArray(data) && data.length) {
                            itemList.style.display = 'block';
                            const item = {
                                description: data[1],
                                id: data[0],
                                total_quantity_received: data[2] 
                            };
                            const li = document.createElement('li');
                            li.className = 'list-group-item';
                            li.textContent = item.description;
                            li.dataset.id = item.id;
                            li.dataset.available = item.total_quantity_received;
                            li.onclick = function() {
                                addItemToTable(item);
                                itemList.style.display = 'none';
                            };
                            itemList.appendChild(li);
                        } else {
                            itemList.style.display = 'none';
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching item details:", error);
                        document.getElementById('itemList').style.display = 'none';
                    }
                });
            } else {
                document.getElementById('itemList').style.display = 'none';
            }
        });

        window.addItemToTable = function(item) {
            const tableBody = document.getElementById('selectedItems');
            const row = document.createElement('tr');
            
            row.innerHTML = `
                <td>${item.description}</td>
                <td>${item.total_quantity_received}</td>
                <td>
                    <input type="number" name="requested_quantity[]" max="${item.total_quantity_received}" class="form-control" required>
                    <input type="hidden" name="item_id[]" value="${item.id}">
                </td>
                <td><button type="button" class="btn btn-danger" onclick="removeItem(this)">x</button></td>
            `;
            
            tableBody.appendChild(row);
            toggleSubmitButton(); // Check if the submit button should be shown
        };

        window.removeItem = function(button) {
            const row = button.closest('tr');
            row.remove();
            toggleSubmitButton(); // Check if the submit button should be shown
        };

        function toggleSubmitButton() {
            const tableBody = document.getElementById('selectedItems');
            const submitButton = document.getElementById('submitButton');
            // Show the submit button if there are any selected items
            if (tableBody.children.length > 0) {
                submitButton.style.display = 'block';
            } else {
                submitButton.style.display = 'none';
            }
        }
    });
</script>
@endpush
