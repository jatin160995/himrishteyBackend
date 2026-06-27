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
<div class="pcoded-content">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    <div class="row mb-3">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Search Member</h5>
                                </div>
                                <div class="card-block">
                                    <form action="{{ url('admin/search-member') }}" method="get">
                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Search Member</label>
                                            <div class="col-sm-6 d-flex">
                                                <input type="text" name="name" id="customSearch" class="form-control"
                                                    placeholder="Name">
                                            </div>
                                            <div class="col-sm-2">
                                                <button type="submit" class="btn btn-info ml-2">Search</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="card d-none" id="searched-table" style="overflow-x:auto">
                                <div class="card-header">
                                    <h5>Searched Member</h5>
                                </div>
                                <div class="card-block">
                                    <div class="table-responsive">
                                        <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                            <thead>
                                                <tr>
                                                    <th class="no-sort">Photo</th>
                                                    <th>ID</th>
                                                    <th>Date</th>
                                                    <th>Name</th>
                                                    <th>Gender</th>
                                                    <th class="no-sort">Completed</th>
                                                    <th>Plan</th>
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
        searchDelay: 500, // Reduce unnecessary requests
        ajax: {
            url: '{{ route("search-members-data") }}', 
            data: function(d) {
                d.search = $('#customSearch').val(); // Custom search
                d.customsearch = $('#lang-dt_filter input').val(); // Default DataTable search
            }
        },
        columns: [
            { data: 'photo', name: 'photo' },
            { data: 'profile_id', name: 'profile_id' },
            { data: 'registration_date', name: 'registration_date' },
            { data: 'full_name', name: 'full_name' },
            { data: 'gender', name: 'gender' },
            { data: 'profile_completed', name: 'profile_completed' },
            { data: 'plan_name', name: 'plan_name' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        initComplete: function() {
            // Enable default search functionality
            $('#lang-dt_filter input').unbind().on('keyup', function(e) {
                if (e.keyCode === 13 || $(this).val().length >= 3) { // Search on Enter or 3+ chars
                    table.ajax.reload();
                }
            });
        }
    });

    // Handle form search
    $('form').on('submit', function(e) {
        e.preventDefault();
        table.ajax.reload();
        $('#searched-table').removeClass('d-none');
        $('#lang-dt').css('width', '100%');
    });

});

</script>
@endsection
