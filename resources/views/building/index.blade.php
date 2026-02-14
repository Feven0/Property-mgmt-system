@extends('layouts.app')
@section('content')
<div class="row card m-3">

    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">Buildings</h3>
        </strong>

        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('buildings.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
        <a href="{{ route('buildings.create') }}" class="btn btn-sm" style="color: black;">
            <i class="fa fa-plus"></i>
        </a>
        <form action="{{ route('buildings.index') }}" method="GET" id="filter-form" class="d-flex align-items-center ms-3">
            <div class="input-group" style="max-width: 300px; position: relative;">
                <input type="text" id="building-search" name="search" value="{{ old('search', $search ?? '') }}"
                    placeholder="Search by name" class="form-control">
                <button type="submit" class="btn border-0">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                @if (request()->input('search'))
                    <button type="button" class="btn border-0" onclick="window.location='{{ route('buildings.index') }}'">
                        <i class="fas fa-times" style="color: black;"></i>
                    </button>
                @endif
                <ul id="autocomplete-list" class="list-group position-absolute w-100"
                    style="z-index: 1000; top: 100%; left: 0; max-height: 150px; overflow-y: auto;"></ul>
            </div>
        </form>
    </div>
    <div class="table-responsive mt-3">
        <table class="table">
            <thead class="bg-golden">
                <tr>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Total Floors</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $d)
                    <tr>
                        <td class="d-flex">
                            <div class="dropdown">
                                <button class="btn btn-link p-0 text-secondary" type="button"
                                    id="dropdownMenuButton{{ $d->id }}" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $d->id }}">
                                    <li>
                                        <a href="{{ route('buildings.edit', $d->id) }}"
                                            class="dropdown-item text-dark">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" id="deleteContact" class="dropdown-item text-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#exampleModaledelete2{{ $d->id }}"
                                            data-id="{{ $d->id }}">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <p class="ms-3">{{ $d->name }}</p>
                        </td>
                        <td>{{ $d->address }}</td>
                        <td>{{ $d->total_floors }}</td>
                    </tr>
                    <div class="modal fade" id="exampleModaledelete2{{ $d->id }}" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalSignTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                            <div class="modal-content">
                                <div class="modal-body p-0">
                                    <div class="card card-plain">
                                        <div class="card-body pb-6">
                                            <h5>Are you sure you want to delete this building?</h5>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <form action="{{ route('buildings.destroy', $d->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">
            {{ $data->links('layouts.partials.pagination') }} 
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buildingInput = document.getElementById('building-search');
    const autocompleteList = document.getElementById('autocomplete-list');
    const filterForm = document.getElementById('filter-form');

    buildingInput.addEventListener('input', function () {
        const query = this.value.trim();
        if (query.length < 2) {
            autocompleteList.innerHTML = '';
            autocompleteList.style.display = 'none';
            return;
        }

        fetch(`/api/buildings?query=${query}`)
            .then(response => response.json())
            .then(data => {
                autocompleteList.innerHTML = '';
                if (data.length === 0) {
                    autocompleteList.style.display = 'none';
                    return;
                }
                data.forEach(building => {
                    let listItem = document.createElement('li');
                    listItem.textContent = building.name;
                    listItem.className = 'list-group-item list-group-item-action';
                    listItem.style.cursor = 'pointer';
                    listItem.addEventListener('click', function () {
                        buildingInput.value = building.name;
                        autocompleteList.innerHTML = '';
                        autocompleteList.style.display = 'none';
                        filterForm.submit();
                    });
                    autocompleteList.appendChild(listItem);
                });
                autocompleteList.style.display = 'block';
            })
            .catch(error => console.error('Error fetching data:', error));
    });

    document.addEventListener('click', function (e) {
        if (!buildingInput.contains(e.target) && !autocompleteList.contains(e.target)) {
            autocompleteList.style.display = 'none';
        }
    });
});

</script>
@endpush
