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
    margin: -21px 0 14px;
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
                                    <h5>Active Member</h5>
                                </div>
                                <div class="card-block">
                                    <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th>Profile Id</th>
                                                <th>Date</th>
                                                <th>User Name</th>
                                                <th>Email</th>
                                                <th class="no-sort">Rating</th>
                                                <th>Description</th>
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
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('#lang-dt').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: '{{ route("user-ratings") }}',
        columns: [{
                data: 'profile_id',
                name: 'profile_id'
            },
            {
                data: 'submitted_on',
                name: 'submitted_on'
            },
            {
                data: 'name',
                name: 'name'
            },
            {
                data: 'email',
                name: 'email',
            },
            {
                data: 'rating',
                name: 'rating'
            },
            {
                data: 'description',
                name: 'description'
            }
        ]
    });
});
</script>
<script src="{{ asset('assets/files/assets/js/admin.js') }}"></script>
@endsection