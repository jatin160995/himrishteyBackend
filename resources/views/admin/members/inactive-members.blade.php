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
                            <div class="card" style="overflow-x:auto">
                                <div class="card-header">
                                    <h5>Inactive Member</h5>
                                </div>
                                <div class="card-block">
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
                                                <th>Relationhip Manager</th>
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
<div data-url="{{ url('/') }}" id="data_url"></div>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('#lang-dt').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: '{{ route("inactive-members") }}',
        columns: [
            {
                data: 'photo',
                name: 'photo'
            },
            {
                data: 'profile_id',
                name: 'profile_id'
            },
            {
                data: 'registration_date',
                name: 'registration_date'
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
                data: 'profile_completed',
                name: 'profile_completed'
            },
            {
                data: 'plan_name',
                name: 'plan_name'
            },
            {
                data: 'relationship_manager',
                name: 'relationship_manager'
            },

            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ]
    });
});
</script>
<script src="{{ asset('assets/files/assets/js/admin.js') }}"></script>
@endsection