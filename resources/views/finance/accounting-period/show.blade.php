@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
           

            <div class="col-lg-6 mb-4">
                <div class="card mb-4">
                <div class="card-header d-flex align-items-center " style="background-color: white;">
                    <h4 class="mb-0">Accounting Period Details</h4>
                    <div>
                        
                        <a href="{{ route('accountingperiod.index') }}" class="btn btn-sm ms-2">
                            <i class="fa fa-arrow-left"></i>
                        </a>
                      

                        <a href="{{ route('accountingperiod.create') }}" class="btn btn-sm ms-2">
                            <i class="fa fa-plus"></i>
                        </a>
                    </div>
                </div>
                    <div class="card-body px-0 pb-0">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <tbody>
                                    <tr>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">Name : </p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-normal m-2">{{ $accountingperiod->name }}</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">Year : </p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-normal m-2">{{ $accountingperiod->year }}</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">Year Start Date : </p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-normal m-2">
                                                {{ date('M-d-Y', strtotime($accountingperiod->year_start_date)) }}

                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p class="text-xl font-weight-bold m-2">Year End Date : </p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-normal m-2">
                                                {{ date('M-d-Y', strtotime($accountingperiod->year_end_date)) }}


                                            </p>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
               
                    <div class="card">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="mb-4">
                                    <div class="col-12">
                                        <div class="">
                                            <div class="card-header pb-0" style="background-color: white;">
                                                <div class="d-lg-flex m-3 ">
                                                    <h5 class="">Non-Working Days</h5>
                                                    <div>
                                                      
                                                        <a href="#" onclick="location.reload();" class="btn btn-sm ms-2">
                                                            <i class="fa fa-arrow-left"></i>
                                                        </a>
                                                        <a href="{{ route('accountingperiod.show', $accountingperiod->id) }}" class="btn btn-sm ms-2">
                                                            <i class="fa fa-redo"></i>
                                                        </a>
                                                        <a href="{{ route('holiday-create', $accountingperiod->id) }}" class="btn btn-sm ms-2">
                                                            <i class="fa fa-plus"></i>
                                                        </a>
                                                    </div>
                                                 
                                                 
                                                    
                                                </div>
                                                <div class="row">
                                                    <div class="table-responsive">
                                                        <table class="table">
                                                            <thead>
                                                                <th>Date</th>
                                                                <th>Cause</th>
                                                                <th>Remark</th>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($holidays as $holiday)
                                                                    <tr class="text-dark">                                                                    
                                                                        <td> <a href="#" role="button"
                                                                            id="dropdownMenuLink" data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i class="fas fa-ellipsis-v me-2"></i>
                
                                                                        </a>
                
                                                                        <ul class="dropdown-menu"
                                                                            aria-labelledby="dropdownMenuLink zindex-dropdown">
                
                
                                                                            @can('accounting-period-month-edit')
                                                                                <li>
                
                                                                                    <a href="{{ route('holiday-edit', $holiday->id) }}"
                                                                                        data-bs-toggle="tooltip"
                                                                                        data-bs-original-title="Preview product">
                                                                                        <i
                                                                                            class="fas fa-pen text-secondary position-relative text-lg pe-2"></i>Edit
                
                                                                                    </a>
                
                                                                                </li>
                                                                            @endcan
                                                                            @can('accounting-period-month-delete')
                                                                                <li>
                
                                                                                    <a href="#" id="deleteContact" data-bs-toggle="modal"
                                                                                        data-bs-target="#holidayModaledelete{{ $holiday->id }}"
                                                                                        data-id="{{ $holiday->id }}">
                                                                                        <i
                                                                                            class="fas fa-trash text-danger position-relative text-lg pe-2"></i>Delete
                
                                                                                    </a>
                
                                                                                </li>
                                                                            @endcan
                
                
                                                                        </ul>
                                                                            {{ $holiday->date }}</td>
                                                                        <td>{{ $holiday->closing_purpose }}</td>
                                                                        <td>{{ $holiday->remark }}</td>
                                                                    </tr>
                                                                    <div class="modal fade"
                                                                    id="holidayModaledelete{{ $holiday->id }}"
                                                                    tabindex="-1" role="dialog" aria-labelledby="exampleModalSignTitle"
                                                                    aria-hidden="true">
                                                                    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                
                                                                        <div class="modal-content">
                                                                            <div class="modal-body p-0">
                                                                                <div class="card card-plain">
                
                                                                                    <div class="card-body pb-6">
                
                                                                                        <h5>Are you sure you want to delete
                                                                                            {{ $holiday->remark }} on  {{ $holiday->date }}
                                                                                            ?</h5>
                
                                                                                    </div>
                
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <form action="{{ route('holiday-delete',$holiday->id) }}" method="POST">
                                                                                        @csrf
                                                                                        @method('delete')
                                                                                    
                                                                                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                                                                    </form>
                                                                                    <button type="button" data-bs-dismiss="modal"
                                                                                        class="btn btn-secondary"
                                                                                        data-dismiss="modal">Cancel</button>
                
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
                                            </div>
                                            <div class="card-body">
    
    
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
               
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card mb-4">
                    <div class="card-header pb-0 p-3" style="background-color: white;">
                        <div class="row">
                            <div class="col-6 d-flex align-items-center">
                                <h6 class="mb-0">Months</h6>
                            </div>
                            <div class="col-6 text-end">
                                @can('accounting-period-month-create')
                                    <form action="{{ route('accountingperiod.createmonth', $accountingperiod->id) }}"
                                        method="POST">
                                        @csrf
                                        <button class="btn bg-gradient-primary btn-sm mb-0" type="submit"> + Add Accounting
                                            Period Month</button>

                                        {{-- <a href="{{ route('accountingperiod.createmonth', $accountingperiod->id) }}"
                                    class="btn bg-gradient-primary btn-sm mb-0" type="button"> + Add Accounting Period
                                    Month
                                </a> --}}
                                    </form>
                                @endcan
                            </div>
                            <div class="table-responsive mb-2">

                                @can('accounting-period-month-list')
                                    <table class="table align-items-center mb-0">
                                        <thead>
                                            <tr>
                                                <th class="p-0"></th>
                                                <th>Name</th>
                                                <th>Workable Days</th>
                                                <th>Month Start</th>
                                                <th>Month End</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($accountingperiodmonth as $key => $accountingperiodmonths)
                                                <tr>
                                                    <td class="ps-5 dropend"> <a href="#" role="button"
                                                            id="dropdownMenuLink" data-bs-toggle="dropdown"
                                                            aria-expanded="false"><i class="fas fa-ellipsis-v"></i>

                                                        </a>

                                                        <ul class="dropdown-menu"
                                                            aria-labelledby="dropdownMenuLink zindex-dropdown">
                                                            
                                                            @can('accounting-period-month-edit')
                                                            <li>

                                                                <a href="{{ route('showmonth', $accountingperiodmonths->id) }}"
                                                                    data-bs-toggle="tooltip"
                                                                    data-bs-original-title="Preview product">
                                                                    <i
                                                                        class="fas fa-eye text-secondary position-relative text-lg pe-2"></i>View

                                                                </a>

                                                            </li>
                                                        @endcan
                                                            @can('accounting-period-month-edit')
                                                                <li>

                                                                    <a href="{{ route('accountingperiod.editmonth', $accountingperiodmonths->id) }}"
                                                                        data-bs-toggle="tooltip"
                                                                        data-bs-original-title="Preview product">
                                                                        <i
                                                                            class="fas fa-pen text-secondary position-relative text-lg pe-2"></i>Edit

                                                                    </a>

                                                                </li>
                                                            @endcan
                                                            @can('accounting-period-month-delete')
                                                                <li>

                                                                    <a href="#" id="deleteContact" data-bs-toggle="modal"
                                                                        data-bs-target="#exampleModaledelete{{ $accountingperiodmonths->id }}"
                                                                        data-id="{{ $accountingperiodmonths->id }}">
                                                                        <i
                                                                            class="fas fa-trash text-secondary position-relative text-lg pe-2"></i>Delete

                                                                    </a>

                                                                </li>
                                                            @endcan


                                                        </ul>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex px-2">

                                                            <div class="my-auto">
                                                                <h6 class="mb-0 text-xs">{{ $accountingperiodmonths->name }}
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <p class="text-xs font-weight-normal mb-0">
                                                            {{ $accountingperiodmonths->workable_days }}
                                                        </p>

                                                    </td>
                                                    <td>
                                                        <p class="text-xs font-weight-normal mb-0">
                                                            {{ date('M-d-Y', strtotime($accountingperiodmonths->month_start_date)) }}
                                                        </p>

                                                    </td>
                                                    <td>
                                                        <p class="text-xs font-weight-normal mb-0">
                                                            {{ date('M-d-Y', strtotime($accountingperiodmonths->month_end_date)) }}
                                                        </p>
                                                    </td>
                                                    <td>

                                                       


                                                    </td>

                                                    </td>


                                                </tr>
                                                <div class="modal fade"
                                                    id="exampleModaledelete{{ $accountingperiodmonths->id }}" tabindex="-1"
                                                    role="dialog" aria-labelledby="exampleModalSignTitle" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered modal-md" role="document">

                                                        <div class="modal-content">
                                                            <div class="modal-body p-0">
                                                                <div class="card card-plain">

                                                                    <div class="card-body pb-6">

                                                                        <h5>Are you sure you want to delete
                                                                            {{ $accountingperiodmonths->name }}
                                                                            Accounting Period?</h5>

                                                                    </div>

                                                                </div>
                                                                <div class="modal-footer">
                                                                    <form
                                                                        action="{{ route('accountingperiod.destroymonth', $accountingperiodmonths->id) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        {{-- {!! Form::open([
                                                            'method' => 'DELETE',
                                                            'id' => 'myform',
                                                            'route' => ['accountingperiod.destroymonth',
                                                            $accountingperiodmonths->id],
                                                            'style' => 'display:inline',
                                                            ]) !!} --}}

                                                                        <button type="submit" class="btn btn-danger">Yes,
                                                                            Delete</button>

                                                                    </form>
                                                                    <button type="button" data-bs-dismiss="modal"
                                                                        class="btn btn-secondary"
                                                                        data-dismiss="modal">Cancel</button>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header pb-0 p-3" style="background-color: white;">
                        <div class="row">
                            <div class="col-6 d-flex align-items-center">
                                <h6 class="mb-0">Quarters</h6>
                            </div>
                            <div class="col-6 text-end">
                                @can('accounting-period-month-create')
                                    <form action="{{ route('accountingperiod.createquarter', $accountingperiod->id) }}"
                                        method="POST">
                                        @csrf
                                        <button class="btn bg-gradient-primary btn-sm mb-0" type="submit"> + Add Accounting
                                            Period Quarter</button>

                                        {{-- <a href="{{ route('accountingperiod.createmonth', $accountingperiod->id) }}"
                                    class="btn bg-gradient-primary btn-sm mb-0" type="button"> + Add Accounting Period
                                    Month
                                </a> --}}
                                    </form>
                                @endcan
                            </div>
                            <div class="table-responsive mb-2">

                                @can('accounting-period-month-list')
                                    <table class="table align-items-center mb-0">
                                        <thead>
                                            <tr>
                                                <th class="p-0"></th>
                                                <th>Name</th>
                                                <th>Workable Days</th>
                                                <th> Quarter Start</th>
                                                <th>Quarter End</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($accountingperiodquarter as $key => $accountingperiodquarters)
                                                <tr>
                                                    <td class="ps-5 dropend"> <a href="#" role="button"
                                                            id="dropdownMenuLink" data-bs-toggle="dropdown"
                                                            aria-expanded="false"><i class="fas fa-ellipsis-v"></i>

                                                        </a>

                                                        <ul class="dropdown-menu"
                                                            aria-labelledby="dropdownMenuLink zindex-dropdown">


                                                            @can('accounting-period-month-edit')
                                                                <li>

                                                                    <a href="{{ route('accountingperiod.editquarter', $accountingperiodquarters->id) }}"
                                                                        data-bs-toggle="tooltip"
                                                                        data-bs-original-title="Preview product">
                                                                        <i
                                                                            class="fas fa-pen text-secondary position-relative text-lg pe-2"></i>Edit

                                                                    </a>

                                                                </li>
                                                            @endcan
                                                            @can('accounting-period-month-delete')
                                                                <li>

                                                                    <a href="#" id="deleteContact" data-bs-toggle="modal"
                                                                        data-bs-target="#exampleModaledelete{{ $accountingperiodquarters->id }}"
                                                                        data-id="{{ $accountingperiodquarters->id }}">
                                                                        <i
                                                                            class="fas fa-trash text-secondary position-relative text-lg pe-2"></i>Delete

                                                                    </a>

                                                                </li>
                                                            @endcan


                                                        </ul>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex px-2">

                                                            <div class="my-auto">
                                                                <h6 class="mb-0 text-xs">{{ $accountingperiodquarters->name }}
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <p class="text-xs font-weight-normal mb-0">
                                                            {{ $accountingperiodquarters->workable_days }}
                                                        </p>

                                                    </td>
                                                    <td>
                                                        <p class="text-xs font-weight-normal mb-0">
                                                            {{ date('M-d-Y', strtotime($accountingperiodquarters->quarter_start_date)) }}
                                                        </p>

                                                    </td>
                                                    <td>
                                                        <p class="text-xs font-weight-normal mb-0">
                                                            {{ date('M-d-Y', strtotime($accountingperiodquarters->quarter_end_date)) }}
                                                        </p>
                                                    </td>
                                                    <td>

                                                      


                                                    </td>

                                                    </td>


                                                </tr>
                                                <div class="modal fade"
                                                    id="exampleModaledelete{{ $accountingperiodquarters->id }}"
                                                    tabindex="-1" role="dialog" aria-labelledby="exampleModalSignTitle"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered modal-md" role="document">

                                                        <div class="modal-content">
                                                            <div class="modal-body p-0">
                                                                <div class="card card-plain">

                                                                    <div class="card-body pb-6">

                                                                        <h5>Are you sure you want to delete
                                                                            {{ $accountingperiodquarters->name }}
                                                                            Accounting Period?</h5>

                                                                    </div>

                                                                </div>
                                                                <div class="modal-footer">
                                                                    <form
                                                                        action="{{ route('accountingperiod.destroyquarter', $accountingperiodquarters->id) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        {{-- {!! Form::open([
                                                            'method' => 'DELETE',
                                                            'id' => 'myform',
                                                            'route' => ['accountingperiod.destroymonth',
                                                            $accountingperiodmonths->id],
                                                            'style' => 'display:inline',
                                                            ]) !!} --}}

                                                                        <button type="submit" class="btn btn-danger">Yes,
                                                                            Delete</button>

                                                                    </form>
                                                                    <button type="button" data-bs-dismiss="modal"
                                                                        class="btn btn-secondary"
                                                                        data-dismiss="modal">Cancel</button>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>


@endsection
@push('scripts')
    <script type="text/javascript">
        $('#yearFilter').select2();
        $('#branchFilter').select2();
        $('#monthFilter').select2();
        $('#monthFilter').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var url = selectedOption.val();
            if (url) {
                window.location.href = url;
            }
        });
        $('#branchFilter').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var url = selectedOption.val();
            if (url) {
                window.location.href = url;
            }
        });
        $('#yearFilter').change(function() {
            var year_id = $(this).val();
            $.ajax({
                url: "{{ route('get-months') }}",
                method: 'GET',
                data: {
                    year_id: year_id
                },
                success: function(response) {
                    var options = '<option value="-1">' + "select month" + '</option>';
                    $.each(response, function(index, value) {
                        var url =
                            "{{ route('accountingperiod.show', $accountingperiod->id) }}?monthFilter=" +
                            value.id + "&yearFilter=" + year_id;
                        options += '<option value="' + url + '">' + value.name + '</option>';
                    });

                    $('#monthFilter').html(options);

                },
                error: function(xhr, status, error) {
                    // Handle error
                }
            });
        });
    </script>
@endpush
