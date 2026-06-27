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
                                    <h5>Delete Profile Request</h5>
                                </div>
                                <div class="card-block">
                                    <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th>Sr. No.</th>
                                                <th>Profile Id</th>
                                                <th>Plan</th>
                                                <th>Profile Completed</th>
                                                <th>Reason</th>
                                                <th>Date</th>
                                                <th>Request Count</th>
                                                <th>Reg. Through</th>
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
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('#lang-dt').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: '{{ route("delete-profile-requests") }}',
        columns: [
            {
                data: null,
                render: function(data, type, row, meta) {
                    return meta.settings.fnRecordsDisplay() - meta.row;
                },
                name: 'serial_number'
            },
            {
                data: 'profile_id',
                name: 'profile_id'
            },
            {
                data: 'plan',
                name: 'plan'
            },
            {
                data: 'profile_completed',
                name: 'profile_completed'
            },
            {
                data: 'reason',
                name: 'reason',
            },
            {
                data: 'date',
                name: 'date'
            },
            {
                data: 'request_count',
                name: 'request_count'
            },
            {
              data: 'register_through',
              name: 'register_through'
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
             $('#lang-dt').DataTable().ajax.reload();
        },
        error: function(xhr, status, error) {
            console.log('Error:', error);
        }
    });
});
</script>
@endsection