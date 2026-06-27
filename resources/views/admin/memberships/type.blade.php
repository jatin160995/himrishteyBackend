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

table {
    table-layout: fixed;
}

td {
    overflow: hidden;
    text-overflow: ellipsis;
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
                                    <h5>Membership Types</h5>
                                    <a href="javascript:void(0)" style="float:right"
                                        class="btn btn-success waves-effect waves-light" id="add">+ Add Membership
                                        Type</a>
                                </div>
                                <div class="card-block">
                                    <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Plan Name</th>
                                                <th width="20%">Plan Guide</th>
                                                <th style="width: 20%">Plan Description</th>
                                                <th style="width: 20%">Terms & Conditions</th>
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
<div class="modal" id="addModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Membership Type</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('store-membership-type') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Name <span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" class="form-control" name="plan_name" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Guide Line 1 <span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" class="form-control" name="plan_guide_1" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Guide Line 2<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" class="form-control" name="plan_guide_2" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Guide Line 3<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" class="form-control" name="plan_guide_3" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Guide Line 4<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" class="form-control" name="plan_guide_4" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Guide Line 5<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" class="form-control" name="plan_guide_5" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Guide Line 6<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" class="form-control" name="plan_guide_6" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Description<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <textarea class="form-control" name="description"></textarea>
                        </div>
                    </div>
                    <div class="row mb-3 mt-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Terms & Conditions<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <textarea class="form-control" name="terms_and_conditions"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="submit" name="save" id="save" class="btn btn-primary" value="Save">
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal" id="editModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Membership Type</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('update-membership-type') }}" method="post">
                @csrf
                <input type="hidden" id="id" name="id">
                <div class="modal-body">
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Name <span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" class="form-control" id="pname" name="plan_name" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Guide Line 1 <span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" id="guide_1" class="form-control" name="plan_guide_1" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Guide Line 2<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" id="guide_2" class="form-control" name="plan_guide_2" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Guide Line 3<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" id="guide_3" class="form-control" name="plan_guide_3" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Guide Line 4<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" id="guide_4" class="form-control" name="plan_guide_4" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Guide Line 5<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" id="guide_5" class="form-control" name="plan_guide_5" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Guide Line 6<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" id="guide_6" class="form-control" name="plan_guide_6" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Description<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <textarea class="form-control" id="description" name="description"></textarea>
                        </div>
                    </div>
                    <div class="row mb-3 mt-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Terms & Conditions<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <textarea class="form-control" id="tnc" name="terms_and_conditions"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="submit" name="save" id="save" class="btn btn-primary" value="Save">
                </div>
            </form>
        </div>
    </div>
</div>
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('#lang-dt').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: '{{ route("membership-types") }}',
        columns: [{
                data: 'id',
                name: 'id'
            },
            {
                data: 'plan_name',
                name: 'plan_name'
            },
            {
                data: 'plan_guide',
                name: 'plan_guide',
                width: '20%'
            },
            {
                data: 'plan_description',
                name: 'plan_description'
            },
            {
                data: 'terms_and_conditions',
                name: 'terms_and_conditions'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ]
    });
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $(document).on('click', '.delete', function() {
        var url = $(this).data('url');
        var confirmDelete = confirm("Are you sure want to delete?");
        if (confirmDelete) {
            $.ajax({
                type: "DELETE",
                url: url,
                success: function(data) {
                    location.reload();
                },
                error: function(data) {
                    console.log('Error:', data);
                }
            });
        }
    });

    $(document).on('click', '#add', function() {
        $('#addModal').modal('show');
    });

    $(document).on('click', '.edit', function() {
        var url = $(this).data('url');
        $.ajax({
            type: "get",
            url: url,
            success: function(data) {
                $('#pname').val(data.plan_name);
                var arr = data.plan_guide.split('_');
                console.log(arr);
                $('#guide_1').val(arr[0]);
                $('#guide_2').val(arr[1]);
                $('#guide_3').val(arr[2]);
                $('#guide_4').val(arr[3]);
                $('#guide_5').val(arr[4]);
                $('#guide_6').val(arr[5]);
                $('#description').val(data.plan_description);
                $('#tnc').val(data.terms_and_conditions);
                $('#id').val(data.id);
            },
            error: function(data) {
                console.log('Error:', data);
            }
        });
        $('#editModal').modal('show');
    });

});
</script>
@endsection