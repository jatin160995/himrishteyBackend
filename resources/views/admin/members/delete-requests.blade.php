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
                                <div class="card-header d-flex justify-content-between">
                                    <h4>Profile Delete Request</h4>
                                    <button class="btn btn-danger staff_member_delete">Delete</button>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover" id="lang-dt" style="width:100%;">
                                            <thead>
                                                <tr>
                                                    <th><input type="checkbox"
                                                            onchange="checkAll(this)" name="chk[]" /></th>
                                                    <th>Photo</th>
                                                    <th>Name</th>
                                                    <th>Gender</th>
                                                    <th>Profile ID</th>
                                                    <th>Requested By</th>
                                                    <th>Request Date</th>
                                                    <th>Plan</th>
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
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    $(document).prop('title', 'User Profile Delete Request');

    // Initialize DataTable
    $('#lang-dt').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('getDeleteRequests') }}",
        columns: [{
                data: 'id',
                name: 'id',
                orderable: false,
                searchable: false,
                render: function(data, type, row, meta) {
                    return '<input type="checkbox"  value="' +
                        row.member_id + '">';
                }
            },
            {
                data: 'photo',
                name: 'photo',
                orderable: false,
                searchable: false
            },
            {
                data: 'full_name',
                name: 'full_name'
            },
            {
                data: 'gender',
                name: 'gender'
            },
            {
                data: 'profile_id',
                name: 'profile_id'
            },
            {
                data: 'requested_by',
                name: 'requested_by'
            },
            {
                data: 'request_date',
                name: 'request_date'
            },
            {
                data: 'plan',
                name: 'plan'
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

function checkAll(ele) {
    $('.data-table input[type="checkbox"]').prop('checked', ele.checked);
}

$(document).on('click','.action',function(){
    var id = $(this).data('id');
    var status = $(this).data('status');
    $.ajax({
        url: '{{ route("delete-request-action") }}', 
        type: 'GET',           
        dataType: 'json', 
        data: {
            id: id,
            status: status
        },     
        success: function(response) {
            Swal.fire({
                title: 'Success!',
                text:  JSON.stringify(response),
                icon: 'success',
                confirmButtonText: 'OK'
            });
        },
        error: function(xhr, status, error) {
            console.log('Error:', error);
        }
    });
});
</script>
@endsection