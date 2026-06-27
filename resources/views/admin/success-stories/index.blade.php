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
                                    <h5>Success Stories</h5>
                                    <a href="javascript:void(0)" style="float:right" class="btn btn-success waves-effect waves-light" id="add">+ Add Story</a>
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
                                                <th>Photo</th>
                                                <th>Groom</th>
                                                <th>Bride</th>
                                                <th>Details</th>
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
                <h4 class="modal-title">Details</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('success-story-store') }}" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    <input type="hidden" id="id" name="sid">
                    <div class="form-group">
                        <label for="annual_income">Offer Title</label>
                        <input type="text" name="groom_name" id="groom_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">Offer Date</label>
                        <input type="text" name="bride_name" id="bride_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">Details</label>
                        <textarea class="form-control" name="detail" id="detail"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="annual_income">Image</label>
                        <input type="file" class="form-control" name="image">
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
        ajax: '{{ route("success-stories") }}',
        columns: [
            {
                data: 'image',
                name: 'image'
            },
            {
                data: 'groom_name',
                name: 'groom_name'
            },
            {
                data: 'bride_name',
                name: 'bride_name',
            },
            {
                data: 'description',
                name: 'description'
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
    $('#offer_date').flatpickr();
    $(document).on('click','#edit',function(){
        var id = $(this).data('id');
        $.ajax({
            url: '{{ route("get-story") }}', 
            type: 'GET', 
            dataType: 'json', 
            data: {
                id: id
            },
            success: function(data) {
                $('#groom_name').val(data.groom_name);
                $('#bride_name').val(data.bride_name);
                $('#offer_description').text(data.description);
                $('#detail').val(data.detail);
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