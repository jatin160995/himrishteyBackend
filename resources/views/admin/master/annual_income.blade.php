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
                                    <h5>Annual Incomes</h5>
                                    <a href="javascript:void(0)" style="float:right" class="btn btn-success waves-effect waves-light" id="add">+ Add Annual Income</a>
                                </div>
                                <div class="card-block">
                                    <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th>Sr. No.</th>
                                                <th>Income</th>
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
                <h4 class="modal-title">Add / Edit Income</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('update-annualincome') }}" method="post">
                <div class="modal-body">
                    @csrf
                    <div class="form-group">
                        <label for="annual_income">Annual Income</label>
                        <input type="text" name="annual_income" id="annual_income" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="display_order">Display order</label>
                        <input type="number" name="display_order" id="display_order" class="form-control" required>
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
        ajax: '{{ route("get-annualincomes") }}',
        columns: [{
                data: 'display_order',
                name: 'display_order'
            },
            {
                data: 'annual_income',
                name: 'annual_income'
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
        var annualincome = $(this).data('name');
        var displayorder = $(this).data('order');
        $('#myModal').modal('show');
        $('#id').val(id);
        $('#display_order').val(displayorder);
        $('#annual_income').val(annualincome);
    });

    $(document).on('click', '#add', function() {
        $('#annual_income').val('');
        $('#id').val('');
        $('#display_order').val('');
        $('#myModal').modal('show');
    }) 
});
</script>
@endsection