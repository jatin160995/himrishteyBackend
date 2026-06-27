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
    margin: 10px 0 14px;
}
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<div class="pcoded-content">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    <div class="row mb-3">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Search Employee Activities</h5>
                                </div>
                                <div class="card-block">
                                    <form action="{{ url('admin/employee-member-activities') }}" method="get">
                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Employee Activity</label>
                                            <div class="col-sm-2 d-flex">
                                                <select id="member" class="form-select" required>
                                                    <option value="">Choose and option</option>
                                                    @foreach($users as $user)
                                                    <option value="{{ $user->display_name }}">{{ $user->display_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-sm-2 d-flex">
                                                <select id="search_string" class="form-select">
                                                    <option value="">Choose and option</option>
                                                    <option value="<?= date("Y-m-d"); ?>">Today</option>
    												<option value="<?= date('Y-m-d',strtotime("-1 days")); ?>">Yesterday</option>
    												<option value="<?= date('Y-m-d',strtotime("-7 days")); ?>">Last 7 Days</option>
    												<option value="<?= date('Y-m-d',strtotime("-30 days")); ?>">One Month</option>
    												<option value="<?= date('Y-m-d',strtotime("-175 days")); ?>">Six Month</option>
                                                </select>
                                            </div>
                                            <div class="col-sm-2 d-flex">
                                                <input type="text" name="name" id="start_date" class="form-control"
                                                    placeholder="Enter Start Date">
                                            </div>
                                            <div class="col-sm-2 d-flex">
                                                <input type="text" name="name" id="end_date" class="form-control"
                                                    placeholder="Eneter End Date">
                                            </div>
                                            <div class="col-sm-1">
                                                <button type="submit" class="btn btn-info ml-2">Search</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="card d-none" id="searched-table" style="overflow-x:auto">
                                <div class="card-header">
                                    <h5>Member Activities</h5>
                                </div>
                                <div class="card-block">
                                    <div class="table-responsive">
                                        <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Staff Member</th>
                                                    <th>Profile ID</th>
                                                    <th>Action performed</th>
                                                    <th>Date</th>
                                                    <th>Action</th>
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
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script>
    $("#end_date").flatpickr();
    $("#start_date").flatpickr();

        $(function() {
            var table = $('#lang-dt').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('search-employee-member-activity') }}",
                    data: function (d) {
                        d.search_string = $('#search_string').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.member = $('#member').val();
                    }
                },
                columns: [
                    { data: 'user', name: 'user' },
                    { data: 'profile_id', name: 'profile_id'},
                    { data: 'action', name: 'action' },
                    { data: 'date_time', name: 'date_time' },
                    { data: 'actions', name: 'actions' },
                    
                ],
            });

             $('form').on('submit', function(e) {
                e.preventDefault(); 
                table.draw();
                $('#searched-table').removeClass('d-none');
                $('#lang-dt').css('width', '100%'); 
            });
        });
    </script>
@endsection