@extends('layouts.app')
@section('content')
    <div class="card p-2">
        <div class="card-header pb-0">
            <div class="d-lg-flex">
                <h5 class="">Feedback </h5>
                <a href="{{ route('home') }}" class="ms-5 fs-6 mt-1  ">
                    <i class="fa fa-arrow-left fa-1x  "></i>
                </a>
                <a href="{{ route('feedback.index') }}" class="ms-5 fs-6 mt-1  ">
                    <i class="fa fa-redo fa-1x"></i>
                </a>               
                    <a class="btn btn-sm btn-outline-info ms-5" href="#">
                        <i class="fas fa-file-export position-relative text-lg"> </i>
                        Export to Excel</a>
               
            </div>
        </div>
      
        <div class="table-responsive">

            <table class="table table-hover align-items-center mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-uppercase text-primery text-xs my-auto">
                            Feedback Category
                        </th>
                        <th class="text-uppercase text-primery text-xs font-weight-bolder ps-2 my-auto  px-2 ">
                            Detail</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($feedback as $key => $feedbacks)
                        <tr>
                            <td class="d-flex">
                                <a href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                    aria-expanded="false"><i class="fas fa-ellipsis-v"></i>

                                </a>

                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink zindex-dropdown ">
                                    @if ($feedbacks->status == 'unread')
                                    <li>
                                        <form action="{{ route('statusUpdate', $feedbacks->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" value="readed" name="status" required />

                                            <button type="submit" id="editContact"
                                                class="btn btn-sm btn-outline-info ">mark as read</button>
                                        </form>    
                                    </li>                             
                                    @endif

                                    <li>
                                        <a href="{{ route('feedback.show', $feedbacks->id) }}"
                                          >
                                            <i class="fa fa-eye"></i>
                                            view 
                                        </a>
                                    </li>
                                <li>
                                    <a href="#">
                                        <i
                                            class="material-icons text-info position-relative text-lg">drive_file_rename_outline</i>
                                            edit
                                    </a>
                                </li>

                                </ul>

                                <p class="text-xs font-weight-normal ms-3">
                                    @if ($feedbacks->status == 'unread')
                                        <h6>{{ $feedbacks->type }}</h6>
                                    @else
                                        <span class="text-secondary">{{ $feedbacks->type }}</span>
                                    @endif

                                </p>

                            </td>
                            <td>
                                <p class="text-xs font-weight-normal mb-0">
                                    {{ Str::of($feedbacks->comment)->limit(35) }}
                                </p>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
          
        </div>
    </div>
@endsection
