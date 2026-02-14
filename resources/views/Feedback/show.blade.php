@extends('layouts.app')
@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center align-items-center">
        <div class=" mt-4 mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-sm-0 mb-4">
                    <div class="w-50 text-start">
                        <a class="btn btn-primary" href="{{ route('feedback.index') }}"> Back </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card justify-content-center align-items-center">
            <table class="table table-sm">
                <th>Feedback Type</th><th>Detail</th>
                <tr>
                    <td>
                        <h6 class="p-3">{{$feedback_detail->type}}</h6>
                    </td>
                    <td>
                        <h6 class="text-break text-wrap text-primary p-3">
                        
                           {{$feedback_detail->comment}}
                        
                        </h6>
                        
                    </td>
                </tr>
            </table>
           
        </div>
    </div>
</div>

@endsection