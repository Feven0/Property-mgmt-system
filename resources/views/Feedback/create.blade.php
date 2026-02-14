@extends('layouts.app')
@section('content')
@section('content')
        @if (session('feed_success'))
        <div class="alert alert-success">
            <h3 class="text-white"> {{ session('feed_success') }}</h3>
           
        </div>
        @endif
    <div class="container-fluid py-4">
        <div class="row">
            <div class=" mt-4 mb-4">
               
            </div>

            <div class="col-12">
             
               
                <div class="card mt-4" id="customer-info">
                    <div class="card-header">
                        <h5>Feedback Page</h5>
                    </div>
                    <div class="card-body pt-0">
                     
                        <form action="{{ route('feedback.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                
                            </div>
                            <div class="row mt-4">
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Type Of Feedback</label>
                                        <select name="type" class="form-control">
                                            <option value="" disabled selected>Please select Feedback Category</option>
                                            <option value="complaint">Complaint</option>
                                            <option value="suggestion">Suggestion</option>
                                            <option value="service_request">Service Request</option>
                                            <option value="maintenance_issue">Maintenance Issue</option>
                                            <option value="amenity_feedback">Amenity Feedback</option>
                                            <option value="noise_concern">Noise Concern</option>
                                            <option value="security_issue">Security Issue</option>
                                            <option value="business_idea">Business Idea Suggestion</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-static">
                                        <label>Feedback Detail</label>
                                        <textarea name="comment" type="text" class="form-control"
                                            onfocus="focused(this)" onfocusout="defocused(this)" style="height:150px;" required></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="button-row d-flex mt-4">
                                <button class="btn bg-gradient-dark ms-auto mb-0 js-btn-next" type="submit">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
