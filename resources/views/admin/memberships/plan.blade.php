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
                                    <h5>Membership Plans</h5>
                                    <a href="javascript:void(0)" style="float:right"
                                        class="btn btn-success waves-effect waves-light" id="add">+ Add Membership
                                        Plan</a>
                                </div>
                                <div class="card-block">
                                    <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Membership Type</th>
                                                <th>Plan Name</th>
                                                <th>Duration Days</th>
                                                <th>View Contact</th>
                                                <th>View Profile</th>
                                                <th>Plan Cost</th>
                                                <th>Discount (in %)</th>
                                                <th>Final Cost</th>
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
            <form action="{{ route('store-membership-plan') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Membership Type<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <select class="form-control" name="membership_type" id="membership_type">

                            </select>
                        </div>
                    </div>
                    <div id="hidden"></div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Name <span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" class="form-control" name="plan_name" id="plan_name" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Duration Days<span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="number" class="form-control" id="duration_days" name="duration_days" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">View Contacts <span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" class="form-control" name="view_contacts" id="view_contacts" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">View Profile <span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" class="form-control" name="view_profile" id="view_profile" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Plan Cost <span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" class="form-control" id="plan_cost" name="plan_cost" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Discount (%) <span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" class="form-control" id="discount" name="discount_percentage" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Calculated Amount </label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <input type="text" name="final_cost" readonly class="form-control" id="calculated_amount"
                                required>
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
        ajax: '{{ route("membership-plans") }}',
        columns: [{
                data: 'id',
                name: 'id'
            },
            {
                data: 'membership_name',
                name: 'membership_name'
            },
            {
                data: 'plan_name',
                name: 'plan_name',
            },
            {
                data: 'duration_days',
                name: 'duration_days'
            },
            {
                data: 'view_contact',
                name: 'view_contact'
            },
            {
                data: 'view_profile',
                name: 'view_profile'
            },
            {
                data: 'plan_cost',
                name: 'plan_cost'
            },
            {
                data: 'discount_percentage',
                name: 'discount_percentage'
            },
            {
                data: 'final_cost',
                name: 'final_cost'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ]
    });

    $(document).on('click', '#add', function() {
        $.ajax({
            url: '{{ route("get-membership-types") }}',
            type: 'GET',
            success: function(data) {
                let membersipType = $('#membership_type');
                data.forEach(function(category) {
                    membersipType.append('<option value="' + category.id + '">' +
                        category
                        .plan_name + '</option>');
                        $('#addModal').modal('show');
                });
            }
        });

    });


    $(document).on('focusout', '#discount', function() {
        let cost = $('#plan_cost').val();
        let discount = $(this).val();
        let calculatedAmount = cost - (cost * (discount / 100));
        $('#calculated_amount').val(calculatedAmount);
    });

    $(document).on('click', '.edit', function() {
        var id = $(this).data('id');
        $.ajax({
            url: '{{ route('getplan') }}',
            type: 'GET',
            data: {
                id: id
            },
            success: function(data) {
                $('#hidden').html('<input type="hidden" name="id" value="' + data.id +
                '">');
                $('#plan_name').val(data.plan_name);
                $('#duration_days').val(data.duration_days);
                $('#view_contacts').val(data.view_contact);
                $('#view_profile').val(data.view_profile);
                $('#plan_cost').val(data.plan_cost);
                $('#discount').val(data.discount_percentage);
                $('#calculated_amount').val(data.final_cost);
                // $('#membership_type').val(data.membership_type_id);
                let ccid = data.membership_type.id;
                $.ajax({
                    url: '{{ route("get-membership-types") }}',
                    type: 'GET',
                    success: function(data) {
                        data.forEach(function(category) {
                            $('#membership_type').append('<option value="' + category.id + '"' + (category.id == ccid ? ' selected' : '') + '>' +
                            category.plan_name + '</option>');
                            $('#addModal').modal('show');
                        });
                    }
                });
                $('#addModal').modal('show');
            }
        })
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

});
</script>
@endsection