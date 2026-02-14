
@extends('layouts.app')

@section('content')
<div class="">
    <div class="card text-start">
      
      <div class="card-body">
        <h4 class="card-title">log details    <a href="{{ route('activitylog.index') }}" class="ms-3 mt-1  ">
            <i class="fa fa-arrow-left fa-1x  "></i>
        </a></h4>
       
        <table class="table">
          <thead class="table-light">
            <th>causer</th>
            <th>action</th>
            <th>modefied</th>
            <th>details</th>
            <th>time stamp</th>
          </thead>
           <tbody class="container">
            @foreach ($details as $detail)
            <tr>
                <td><p>{{$detail->name}}</p> </td>
                <td><p>{{$detail->description}}</p></td>
                <td><p>{{$detail->subject_type}}</p></td>
                <td><p class="text-break text-bold text-wrap ">{{$detail->properties}} </p> </td>
                <td><p>{{$detail->created_at}}</p></td>
            </tr>
            
             @endforeach
           </tbody>
        </table>
      </div>
    </div>
</div>





@endsection