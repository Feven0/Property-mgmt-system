@extends('layouts.app')

@section('content')
<div class="row card m-3">
    <div class="d-flex align-items-center mt-2">
        <strong>
            <h3 class="me-3 mb-0">Blocks</h3>
        </strong>
        <a href="{{ route('home') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-arrow-left"></i>
        </a>
        <a href="{{ route('blocks.index') }}" class="btn btn-sm me-2" style="color: black;">
            <i class="fa fa-redo"></i>
        </a>
        <a href="{{ route('blocks.create') }}" class="btn btn-sm" style="color: black;">
            <i class="fa fa-plus"></i>
        </a>

        <form action="{{ route('blocks.index') }}" method="GET" class="d-flex align-items-center ms-3">
            <div class="input-group" style="max-width: 300px;">
                <input type="text" name="search" value="{{ old('search', $search ?? '') }}" placeholder="Search by Block Number" class="form-control">
                <button type="submit" class="btn border-0">
                    <i class="fas fa-search" style="color: black;"></i>
                </button>
                @if (request()->input('search') != '')
                    <button type="button" class="btn border-0" onclick="window.location='{{ route('blocks.index') }}'">
                        <i class="fas fa-times" style="color: black;"></i>
                    </button>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive mt-3">
        <table class="table">
            <thead class="bg-golden">
                <tr>
                    <th>Building Name</th>
                    <th>Floor Number</th>
                    <th>Block Number</th>
                    <th>Size in Kare</th>
                    {{-- <th>Price per Kare</th> --}}
                    <th>Type</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($blocks as $block)
                    <tr>
                        <td class="d-flex">
                            <div class="dropdown">
                                <button class="btn btn-link p-0 text-secondary" type="button"
                                    id="dropdownMenuButton{{ $block->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $block->id }}">
                                    <li>
                                        <a href="{{ route('blocks.edit', $block->block_id) }}" class="dropdown-item text-dark">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item text-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $block->block_id }}">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <p class="ms-3">{{ $block->building_name ?? 'N/A' }}</p>
                        </td>
                        <td>{{ $block->floor_number ?? 'N/A' }}</td>
                        <td>{{ $block->block_number }}</td>
                        <td>{{ $block->size_in_kare }}</td>
                        {{-- <td>{{ $block->price_per_kare }}</td> --}}
                        <td>{{$block->type}}</td>
                    </tr>

                    <div class="modal fade" id="deleteModal{{ $block->block_id }}" tabindex="-1" role="dialog"
                        aria-labelledby="deleteModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-body p-0">
                                    <div class="card card-plain">
                                        <div class="card-body pb-6">
                                            <h5>Are you sure you want to delete this block?</h5>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <form action="{{ route('blocks.destroy', $block->block_id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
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
        <div class="mt-3">
            {{ $blocks->links('layouts.partials.pagination') }}
        </div>
    </div>
</div>
@endsection
