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
                                    <h5>Offers</h5>
                                    <a href="javascript:void(0)" style="float:right" class="btn btn-success waves-effect waves-light" id="add">+ Add Offer</a>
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
                                                <th>Offer title</th>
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
                <h4 class="modal-title">Offer Details</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('offer-store') }}" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    <input type="hidden" id="id" name="sid">
                    <div class="form-group">
                        <label for="annual_income">Offer Title</label>
                        <input type="text" name="offer_title" id="offer_title" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">Offer Date</label>
                        <input type="text" name="offer_date" id="offer_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">Offer Time (in Sec)</label>
                        <select class="form-control" name="offer_time" id="offer_time">
                            <option disabled>Select</option>
                            <option value="5">5</option>
							<option value="10">10</option>
							<option value="15">15</option>
							<option value="30">30</option>
							<option value="60">60</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">Offer Status</label>
                        <select class="form-control" name="offer_status" id="offer_status" required="">
							<option value="Yes">Active</option>
							<option value="No">Inactive</option>
						</select>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">Offer Description</label>
                        <textarea class="form-control" name="offer_description" id="offer_description"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">Offer Image</label>
                        <input type="file" class="form-control" name="offer_image">
                    </div>
                    <input type="hidden" name="id" id="id">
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
        ajax: '{{ route("offers") }}',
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
                data: 'offer_date',
                name: 'offer_date',
            },
            {
                data: 'status',
                name: 'status'
            },
            {
                data: 'offer_time',
                name: 'offer_time'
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
    $('#annual_income').val('');
    $('#id').val('');
    $('#display_order').val('');
    $('#myModal').modal('show');
});
$(document).ready(function(){
    $('#offer_date').flatpickr();
    $(document).on('click','#edit',function(){
        var id = $(this).data('id');
        $.ajax({
            url: '{{ route("get-data") }}', 
            type: 'GET', 
            dataType: 'json', 
            data: {
                id: id
            },
            success: function(data) {
                $('#offer_title').val(data.title);
                $('#offer_date').val(data.offer_date);
                $('#offer_description').text(data.description);
                $('#offer_status').val(data.status);
                $('#offer_time').val(data.offer_time);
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