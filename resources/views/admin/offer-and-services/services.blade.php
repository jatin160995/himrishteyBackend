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
                                    <h5>Services</h5>
                                    <a href="javascript:void(0)" style="float:right" class="btn btn-success waves-effect waves-light" id="add">+ Add Service</a>
                                    @if (session('success'))
                                        <div class="alert alert-success" id="message">
                                            {{ session('success') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="card-block">
                                    <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th>Service title</th>
                                                <th>Image</th>
                                                <th style="width:200px">Description</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th class="no-sort">Time(in sec)</th>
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
<div class="modal" id="myModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Service Details</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('service-store') }}" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    <input type="hidden" id="id" name="sid">
                    <div class="form-group">
                        <label for="annual_income">Service Title</label>
                        <input type="text" name="service_title" id="service_title" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">Service Date</label>
                        <input type="text" name="service_date" id="service_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">Service Time (in Sec)</label>
                        <select class="form-control" name="service_time" id="service_time">
                            <option disabled>Select</option>
                            <option value="5">5</option>
							<option value="10">10</option>
							<option value="15">15</option>
							<option value="30">30</option>
							<option value="60">60</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">service Status</label>
                        <select class="form-control" name="service_status" id="service_status" required="">
							<option value="Yes">Active</option>
							<option value="No">Inactive</option>
						</select>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">Service Description</label>
                        <textarea class="form-control" name="service_description" id="service_description"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">Service Image</label>
                        <input type="file" class="form-control" name="service_image">
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="submit" name="save" id="save" class="btn btn-primary" value="Save">
                </div>
            </form>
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
        ajax: '{{ route("services") }}',
        columns: [{
                data: 'title',
                name: 'title'
            },
            {
                data: 'image',
                name: 'image'
            },
            {
                data: 'description',
                name: 'description'
            },
            {
                data: 'service_date',
                name: 'service_date',
            },
            {
                data: 'status',
                name: 'status'
            },
            {
                data: 'service_time',
                name: 'service_time'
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
$(document).on('click', '#add', function() {
    $('#myModal').modal('show');
});
$(document).ready(function(){
    $('#service_date').flatpickr();
    $(document).on('click','#edit',function(){
        var id = $(this).data('id');
        $.ajax({
            url: '{{ route("get-service") }}', 
            type: 'GET', 
            dataType: 'json', 
            data: {
                id: id
            },
            success: function(data) {
                $('#service_title').val(data.title);
                $('#service_date').val(data.service_date);
                $('#service_description').text(data.description);
                $('#service_status').val(data.status);
                $('#service_time').val(data.service_time);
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