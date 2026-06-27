@extends('layouts.app')

@section('content')
<style>
    div#lang-dt_paginate a {
        padding: 0 10px;
        cursor: pointer;
    }

    div#lang-dt_paginate {
        float: right;
    }

    div#lang-dt_filter {
        float: right;
        margin: 0;
    }

    .custom-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .dataTables_filter {
        margin: 0;
    }

    .dataTables_length {
        margin-right: 15px;
    }

    .dt-buttons {
        margin-right: 15px;
    }
</style>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/files/bower_components/bootstrap-multiselect/css/bootstrap-multiselect.css')}}" />
 <link rel="stylesheet" type="text/css" href="{{ asset('assets/files/bower_components/multiselect/css/multi-select.css')}}" />
<div class="pcoded-content">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <!-- Search Filters -->
                            <div class="card">
                                <div class="card-header">
                                    <h5>Advanced Search Filters</h5>
                                </div>
                                <div class="card-body">
                                    <form method="get" action="{{ url('admin/search-advance') }}">
                                        <!-- Add your search filters here -->
                                        <div class="form-group">
                                            <label for="profile_id">Profile ID</label>
                                            <input type="text" class="form-control" id="profile_id" name="profile_id">
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="age_from">Age From</label>
                                                    <input type="number" class="form-control" id="age_from" name="age_from">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="age_to">Age To</label>
                                                    <input type="number" class="form-control" id="age_to" name="age_to">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="gender">Gender</label>
                                            <select class="form-control" id="gender" name="gender">
                                                <option value="">Select Gender</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="gender">Height From</label>
                                            <select class="form-select" id="height_from" name="height_from">
                                                <option value="">Choose an height</option>
                                                @foreach($data['height'] as $height)
                                                <option value="{{$height->height}}">{{ $height->height}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="gender">Height To:</label>
                                            <select class="form-select" id="height_to" name="height_to">
                                                <option value="">Choose an height</option>
                                                @foreach($data['height'] as $height)
                                                <option value="{{$height->height}}">{{ $height->height}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="gender">Religion</label>
                                            <select class="form-select js-example-basic-multiple" name="religion" id="religions" multiple="multiple">
                                                @foreach($data['religions'] as $religion)
                                                <option value="{{$religion->religion}}">{{ $religion->religion}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="gender">Mother Tongues</label>
                                            <select class="form-select js-example-basic-multiple" id="mother_tongue" name="mother_tongues" multiple="multiple">
                                                @foreach($data['mothertongues'] as $mt)
                                                <option value="{{$mt->mother_tongue}}">{{ $mt->mother_tongue}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="gender">Cast</label>
                                            <select class="form-select js-example-basic-multiple" id="casts" name="cast" multiple="multiple">
                                                @foreach($data['casts'] as $cast)
                                                <option value="{{$cast->cast}}">{{ $cast->cast}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="manglik">Manglik</label>
                                            <select class="form-control" id="manglik" name="manglik">
                                                <option value="">Select Manglik</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="marital_status">Marital Status</label>
                                            <select class="form-select js-example-basic-multiple" id="marital_status" name="marital_status" multiple="multiple">
                                                <option value="">Select Marital Status</option>
                                                @foreach($data['maritalstatus'] as $ms)
                                                <option value="{{$ms->marital_status}}">{{ $ms->marital_status}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="gender">Education</label>
                                            <select class="form-select js-example-basic-multiple" name="education" id="education" multiple="multiple">
                                                @foreach($data['educations'] as $education)
                                                <option value="{{$education->education}}">{{ $education->education}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="gender">City</label>
                                            <select class="form-select js-example-basic-multiple" name="city" id="city" multiple="multiple">
                                                @foreach($data['cities'] as $city)
                                                <option value="{{$city->name}}">{{ $city->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="gender">Employed In</label>
                                            <select class="form-select js-example-basic-multiple" name="employed" id="employed" multiple="multiple">
                                                @foreach($data['employers'] as $employer)
                                                <option value="{{$employer->employer}}">{{ $employer->employer}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="annual_income">Annual Income From</label>
                                            <select class="form-control" id="annual_income_from" name="family_status">
                                                <option value="">Select an option</option>
                                                @foreach($data['incomes'] as $income)
                                                <option value="{{$income->annual_income}}">{{ $income->annual_income}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="annual_income">Annual Income To</label>
                                            <select class="form-control" id="annual_income_to" name="family_status">
                                                <option value="">Select an option</option>
                                                @foreach($data['incomes'] as $income)
                                                <option value="{{$income->annual_income}}">{{ $income->annual_income}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="family_status">Family Status</label>
                                            <select class="form-control" id="family_status" name="family_status">
                                                <option value="">Select Family Status</option>
                                                @foreach($data['status'] as $status)
                                                <option value="{{ $status->value }}">{{ $status->value  }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="family_type">Family Type</label>
                                            <select class="form-control" id="family_type" name="family_type">
                                                <option value="">Select Family Type</option>
                                                <option value="Joint">Joint</option>
                                                <option value="Nuclear">Nuclear</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Search</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-9">
                            <!-- Data Table -->
                            <div class="card d-none" id="searched-table" style="overflow-x:auto">
                                <div class="card-header">
                                    <h5>Searched Member</h5>
                                </div>
                                <div class="card-block">
                                    <div class="table-responsive">
                                        <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                            <thead>
                                                <tr></tr>
                                                    <th>ID</th>
                                                    <th>Photo</th>
                                                    <th>Name</th>
                                                    <th>Gender</th>
                                                    <th class="no-sort">Age</th>
                                                    <th>Plan</th>
                                                    <th>Profile Completed</th>
                                                    <th class="no-sort" style="width:230px;">Action</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div data-url="{{ url('/') }}" id="data_url"></div>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
$(function() {
    var table = $('#lang-dt').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("search-result-data") }}', // Your route here
            data: function(d) {
                d.profile_id = $('#profile_id').val(); // Add search value to request
                d.age_from = $('#age_from').val();
                d.age_to = $('#age_to').val();
                d.gender = $('#gender').val();
                d.height_from = $('#height_from').val();
                d.height_to = $('#height_to').val();
                d.religions = $('#religions').val();
                d.mother_tongue = $('#mother_tongue').val();
                d.casts = $('#casts').val();
                d.manglik = $('#manglik').val();
                d.marital_status = $('#marital_status').val();
                d.employed = $('#employed').val();
                d.education = $('#education').val();
                d.annual_income =$('#annual_income_from').val();
                d.annual_income_to = $('#annual_income_to').val();
                d.family_status = $('#family_status').val();
                d.family_type = $('#family_type').val();
                d.city = $('#city').val();
            }
        },
        columns: [
            {
                data: 'profile_id',
                name: 'profile_id'
            },
            {
                data : 'photo',
                name: 'photo'
            },
            {
                data: 'full_name',
                name: 'full_name',
            },
            {
                data: 'gender',
                name: 'gender'
            },
            {
                data: 'age',
                name: 'age'
            },
            {
                data: 'plan_name',
                name: 'plan_name'
            },
            {
                data: 'profile_completed',
                name: 'profile_completed'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ],
    });

    // Handle form submission
    $('form').on('submit', function(e) {
        e.preventDefault(); // Prevent default form submission
        table.draw(); // Redraw DataTable
        $('#searched-table').removeClass('d-none'); // Show the table
        $('#lang-dt').css('width', '100%'); // Fix DataTable width
    });
});

$(document).ready(function(){
    setTimeout(function() {
        $('.select2-container--default').css('width','100%');
    }, 2000);
    
})
</script>


@endsection
