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
                                    <h5>Staff Members</h5>
                                    <a href="javascript:void(0)" style="float:right" class="btn btn-success waves-effect waves-light" id="add">+ Add Staff</a>
                                    @if (session('success'))
                                        <div class="alert alert-success" id="message">
                                            {{ session('success') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="card-block" style="overflow-x:auto;">
                                    <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th>Display Name</th>
                                                <th>User Name</th>
                                                <th>Password</th>
                                                <th>Phone</th> 
                                                <th>Email</th>
                                                <th>Type</th>   
                                                <th style="width:88px;">Action</th>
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
<div class="modal" id="myModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Details</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('user-store') }}" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    <input type="hidden" id="id" name="sid">
                    <div class="form-group">
                        <label for="annual_income">Display Name</label>
                        <input type="text" name="display_name" id="display_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">Email</label>
                        <input type="text" class="form-control" name="email" id="email" required>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">User Name</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">Password</label>
                        <input type="text" name="password" id="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">Assigned Phone Number</label>
                        <input type="text" class="form-control" id="phone" name="phone_number">
                    </div>
                    <div class="form-group">
                        <label>User Type</label>
                        <select class="form-control" name="user_type" id="user_type" required="">
                            <option value="1">Super Admin</option>
                            <option value="2">Admin</option>
                            <option value="3"> Relationship Manager</option>
                            <option value="4">Editor</option>
                            <option value="5">Callback handler</option>
                            <option value="11"> Team Leader</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="submit" name="save" id="save" class="btn btn-primary" value="Save">
                </div>
            </form>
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
        scrollX: true,
        scrollCollapse: true,
        responsive: false,
        ajax: '{{ route("users") }}',
        columns: [
            { data: 'display_name', name: 'display_name' },
            { data: 'username', name: 'username' },
            { data: 'password_copy', name: 'password_copy' },
            { data: 'phone', name: 'phone' },
            { data: 'email', name: 'email' },
            { data: 'type', name: 'type' },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ]
    });
});
$(document).on('click', '#add', function() {
    $('#myModal').modal('show');
});
$(document).ready(function(){
    $(document).on('click','#edit',function(){
        var id = $(this).data('id');
        $.ajax({
            url: '{{ route("get-user") }}', 
            type: 'GET', 
            dataType: 'json', 
            data: {
                id: id
            },
            success: function(data) {
                $('#display_name').val(data.display_name);
                $('#username').val(data.username);
                $('#password').val(data.password_copy);
                $('#email').val(data.email);
                $('#phone').val(data.phone);
                $('#user_type').val(data.user_type);
                $('#id').val(data.id);
                $('#myModal').modal('show');
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText); 
            }
        });
    });
})
</script>
<script src="{{ asset('assets/files/assets/js/admin.js') }}"></script>
@endsection