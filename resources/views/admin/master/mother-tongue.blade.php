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
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Mother Tongues</h5>
                                    <a href="javascript:void(0)" style="float:right" class="btn btn-success waves-effect waves-light" id="add">+ Add Mother Tongue</a>
                                </div>
                                <div class="card-block">
                                    <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Mother Tongue</th>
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
<div class="modal" id="myModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add / Edit Mother Tongue</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('update-mother-tongue') }}" method="post">
                <div class="modal-body">
                    @csrf
                    <div class="form-group">
                        <label for="mother_tongue">Mother Tongue</label>
                        <input type="text" name="mother_tongue" id="mother_tongue" class="form-control" required>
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
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('#lang-dt').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("mother-tongues") }}',
        columns: [{
                data: 'id',
                name: 'id'
            },
            {
                data: 'mother_tongue',
                name: 'mother_tongue'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ]
    });

    $(document).on('click', '.edit', function() {
        var id = $(this).data('id');
        var mother_tongue = $(this).data('name');
        $('#myModal').modal('show');
        $('#id').val(id);
        $('#mother_tongue').val(mother_tongue);
    });

    $(document).on('click', '#add', function() {
        $('#mother_tongue').val('');
        $('#id').val('');
        $('#myModal').modal('show');
    })
});
</script>
@endsection