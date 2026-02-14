@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
            <div class="card mb-5">
                <div class="card-header pb-0">

                    <div class="d-lg-flex">
                        <h5 class="">Login Activity </h5>
                
                            
                              
                                
                                        <a href="{{ route('home') }}"
                                class="ps-5 fs-6 mt-1  ">
                                <i class="fa fa-arrow-left fa-1x  "></i>


                            </a>
                            <a href="{{ route('login-activity') }}"
                            class="ps-5 fs-6 mt-1  ">
                            <i class="fa fa-redo fa-1x"></i>

                        </a>
                      
                        <div class="ms-5 fs-6 mt-1">

                        <select name="users" id="users">
                            <optgroup style="background: #fff;color:grey; cursor: pointer; hieght:3vh; padding:2px; border:1px solid  grey;border-radius: 5px;  width: 100%">
        
                            <option value="">Select User</option>
                            <option value="{{route('login-activity')}}?users=all&from_date={{request('from_date')}}&to_date={{request('to_date')}}&platformFilter={{request('platformFilter')}}" {{ request('users')== 'all' ? 'selected' : '' }}>All Users</option>
                            @foreach ($users as  $value)
                                <option value="{{route('login-activity')}}?users={{$value->id}}&from_date={{request('from_date')}}&to_date={{request('to_date')}}&platformFilter={{request('platformFilter')}}" {{ request('users')== $value->id ? 'selected' : '' }}>{{ $value->name }}</option>
                            @endforeach
                            </optgroup>
                        </select>
                        </div>
                        <div class="ms-5 fs-6 mt-1">
                            <select id="platformFilter" name="platformFilter">
                                <optgroup style="background: #fff;color:grey; cursor: pointer; hieght:3vh; padding:2px; border:1px solid  grey;border-radius: 5px;font-size: 100px;">
                                <option value="-1"> Select Platform Type</option>
                                <option value="{{route('login-activity')}}?platformFilter=&from_date={{request('from_date')}}&to_date={{request('to_date')}}&users={{request('users')}}" {{ request('platformFilter')== '' ? 'selected' : '' }}>All Platform Type</option>
                                @foreach ($allPlatforms as $key => $value)
                                <option value="{{route('login-activity')}}?platformFilter={{$value}}&from_date={{request('from_date')}}&to_date={{request('to_date')}}&users={{request('users')}}" {{ request('platformFilter')== $value? 'selected' : '' }}>{{ $value }}</option>
                                @endforeach
                            </optgroup>
                            </select>
                        </div>
                        <div class="ms-5 fs-6 mt-1">
                            <div id="reportrange"
                                style="background: #fff;color:grey; cursor: pointer; hieght:3vh; padding:2px; border:1px solid  grey;border-radius: 5px;  width: 100%">
                                <i class="fa fa-calendar "></i>&nbsp;
                                <span class="text-" style="color: :grey ; padding:2px -2px 2px 2px "></span> <i
                                    class="fa fa-caret-down"></i>
                            </div>
                        </div>
                    </div>
                </div>
              

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-light">
                            <th>User Name</th>
                            <th>Ip</th>
                            <th>Device</th>
                            <th>Platform</th>
                            <th>Is Mobile</th>
                            <th>Browser</th>
                            <th>Browser Version</th>
                            <th>Is Desktop</th>
                            <th>Language</th>
                            <th>Is Robot</th>
                            <th>Last Login Time</th>
                        </thead>
                        <tbody class="container">
                            @foreach ($details as $detail)
                                <tr>
                                    <td class="ps-3">{{ $detail->name }}</td>
                                    <td class="ps-3">{{ $detail->ip }}</td>
                                    <td class="ps-3">{{ $detail->device }}</td>
                                    <td class="ps-3">{{ $detail->platform }}</td>
                                    <td class="ps-3">{{$detail->is_mobile ? 'true':'false' }}</td>
                                    <td class="ps-3">{{ $detail->browser }}</td>
                                    <td class="ps-3">{{ $detail->browser_version }}</td>
                                    <td class="ps-3">{{ $detail->is_desktop ? 'true':'false' }}</td>
                                    <td class="ps-3">{{ $detail->language }}</td>
                                    <td class="ps-3">{{ $detail->is_robot ? 'true':'false' }}</td>
                                    <td class="ps-3">{{ $detail->last_login_at }}</td>
                                </tr>
                            @endforeach


                        </tbody>
                    </table>
                    {{ $details->appends(['users'=>request('users'),'from_date'=>request('from_date'),'to_date'=>request('to_date'),'platformFilter'=>request('platformFilter')])->links('layouts.partial.pagination') }}
                </div>
            </div>
        </div>
        </div>
    @endsection

@push('scripts')
<script type="text/javascript">
    $('#users').select2();
    $('#users').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var url = selectedOption.val();
            if (url) {
                window.location.href = url;
            }
        });
    $('#platformFilter').select2();
    $('#platformFilter').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var url = selectedOption.val();
            if (url) {
                window.location.href = url;
            }
        });
    $(function() {
        var start = moment('<?php echo $current_month_start; ?>');
        var end = moment('<?php echo $current_month_end; ?>');
        var toDate = '<?php echo request()->has('to_date') ? request()->input('to_date') : null; ?>';
        if (toDate) {
            end = moment(toDate);
        }
        var fromDate = '<?php echo request()->has('from_date') ? request()->input('from_date') : null; ?>';
        if (fromDate) {
            start = moment(fromDate);
        }

        var initialLoad = true; // Flag to track initial page load

        function cb(start, end) {
            $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));

            if (!initialLoad) {
                updateURL(start, end);
                location.reload(); // Reload the page
            }

            initialLoad = false;
        }

        function updateURL(start, end) {
            var url = new URL(window.location.href);
            url.searchParams.set('from_date', start.format('YYYY-MM-DD'));
            url.searchParams.set('to_date', end.format('YYYY-MM-DD'));
            window.history.replaceState(null, null, url.toString());
            console.log(end);
        }

        $('#reportrange').daterangepicker({
             linkedCalendars: false,
            autoUpdateInput: false,

        }, cb);

        cb(start, end);

        // Event listener for date range change
        $('#reportrange').on('apply.daterangepicker', function(ev, picker) {
            var start = picker.startDate;
            var end = picker.endDate;
            cb(start, end);
        });
    });
</script>
@endpush

