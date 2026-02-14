@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">Rentals</h3>
        </strong>

        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('rentals.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
        <a href="{{ route('rentals.create') }}" class="btn btn-sm" style="color: black;">
            <i class="fa fa-plus"></i>
        </a>
        <form action="{{ route('rentals.index') }}" method="GET" class="d-flex align-items-center ms-3">
            <div class="input-group" style="max-width: 300px;">
                <input type="text" name="search" value="{{ old('search', $search ?? '') }}" placeholder="Search by name"
                    class="form-control" aria-label="Search by name">
                <button type="submit" class="btn border-0" aria-label="Search">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>

                <button type="button" class="btn border-0" onclick="window.location='{{ route('rentals.index') }}'"
                    aria-label="Clear search">
                    <i class="fas fa-times" style="color: black;"></i>
                </button>
            </div>

            <div class="input-group ms-3" style="max-width: 300px;">
                <select name="building_id" class="form-select" aria-label="Select Building"
                    onchange="this.form.submit()">
                    <option value="">All Buildings</option>
                    @foreach ($buildings as $building)
                        <option value="{{ $building->id }}" {{ (old('building_id', $buildingId) == $building->id) ? 'selected' : '' }}>
                            {{ $building->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    <div class="table-responsive mt-3">
        <table class="table">
            <thead class="bg-golden">
                <tr>
                    <th>Tenant</th>
                    <th>Building</th>
                    <th>Block</th>
                    <th>Floor</th>
                    <th>Monthly Rent</th>
                    <th>Contract Start</th>
                    <th>Contract End</th>
                    <th>Document</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rentals as $rental)
                    <tr>
                        <td class="d-flex">
                            <div class="dropdown">
                                <button class="btn btn-link p-0 text-secondary" type="button"
                                    id="dropdownMenuButton{{ $rental->rental_id }}" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $rental->rental_id }}">
                                    <li>
                                        <a href="{{ route('rentals.edit', $rental->rental_id) }}"
                                            class="dropdown-item text-dark">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" id="deleteRental" class="dropdown-item text-danger"
                                            data-bs-toggle="modal" data-bs-target="#deleteModal{{ $rental->rental_id }}">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <p class="ms-3">{{ $rental->full_name }}</p>
                        </td>
                        <td>{{ $rental->name }}</td>
                        <td>{{ $rental->block_number}}</td>
                        <td>{{ $rental->floor_number}}</td>
                        <td>
                           {{ $rental['monthly_rent'] !=null ?  number_format($rental['monthly_rent'],2) : 'price not set'}}
                      </td>
                        <td>{{ $rental->contract_start_date }}</td>
                        <td>{{ $rental->contract_end_date }}</td>                        
                        <td style="max-width: 10ch; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"
                        class="text-primary file-link" data-file-path="{{ $rental->file }}">
                        <u>{{ $rental->file }}</u>
                    </td>
                    </tr>

                    <div class="modal fade" id="deleteModal{{ $rental->rental_id }}" tabindex="-1" role="dialog"
                        aria-labelledby="deleteModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-body p-0">
                                    <div class="card card-plain">
                                        <div class="card-body pb-6">
                                            <h5>Are you sure you want to delete this rental?</h5>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <form action="{{ route('rentals.destroy', $rental->rental_id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value={{$rental->rental_id}}>
                                            <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="modal fade" id="pdfModal" tabindex="-1" role="dialog" aria-labelledby="pdfModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg col-md-12 offset-md-12" role="document">
        <div class="modal-content" style="background: none;border:none;">            
            <div class="modal-body" > 
                <button type="button" class="btn bg-white text-lg text-bold" data-bs-dismiss="modal" >&times;</button>                                       
                <div  id="pdfViewer"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
        const navLinks = document.querySelectorAll('.nav-link');
        const currentTab = localStorage.getItem('selectedTab') || 'home';
        navLinks.forEach(link => {
            if (link.id === `nav-${currentTab}-tab`) {
                link.classList.add('active');
                link.setAttribute('aria-selected', 'true');
            } else {
                link.classList.remove('active');
                link.setAttribute('aria-selected', 'false');
            }
        });
        const tabPanes = document.querySelectorAll('.tab-pane');
        tabPanes.forEach(pane => {
            if (pane.id === `nav-${currentTab}`) {
                pane.classList.add('show', 'active');
                console.log(pane.id, pane.classList);

            } else {

                pane.classList.remove('show', 'active');
                console.log(pane.classList);

            }
        });
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                const tabId = link.id.slice(4, -4);
                localStorage.setItem('selectedTab', tabId);
            });
        });



            $('.file-link').on('click', function() {
                
                var filePath = $(this).text();
                console.log(filePath);
                filePath = filePath.replace(/\s/g, '');
                var fileExtension = filePath.split('.').pop().toLowerCase();
                $('#pdfModal').modal('show');
                var pdfViewerContent = '<object data="{{ asset('storage') }}/attachment/' + filePath +
                    '#toolbar=0" type="application/pdf" style="height:80vh;width:65vw;">';
                pdfViewerContent += '<embed src="{{ asset('storage') }}/' + filePath +
                    '#toolbar=0" type="application/pdf">';
                pdfViewerContent += '</object>';
                $('#pdfViewer').html(pdfViewerContent);

                currentMediaElement = $('#pdfViewer');
                $('.modal').on('hidden.bs.modal', function() {
                    if (currentMediaElement !== null) {
                        currentMediaElement.html('');
                        currentMediaElement = null;
                    }
                });
            });
    </script>
@endpush