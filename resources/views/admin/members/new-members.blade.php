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
.custom-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}
.dataTables_filter {
    margin: 0;
}
.dataTables_length {
    margin-right: 15px;
}
.dt-buttons {
    margin-right: 15px;
}
</style>
<div class="pcoded-content">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    <div class="row mb-3">
                        <div class="col-sm-12">
                            <div class="card"  style="overflow-x:auto">
                                <div class="card-header">
                                    <h5>New Member</h5>
                                    @if(auth()->user()->user_type == 1 || auth()->user()->user_type == 11)
                                    <button class="btn btn-danger" data-toggle="modal" data-target="#assign_staff"
                                        id="assign_staff">Assign Staff</button>
                                    @endif
                                    @if(auth()->user()->user_type == 1)
                                    <button class="btn btn-info" id="delete_bulk_member">Delete Members</button>
                                    @endif
                                </div>
                                <div class="card-block">
                                    <div class="custom-container">
                                        <!-- Custom controls like length, buttons, and filter -->
                                    </div>
                                    <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th class="no-sort"><input type="checkbox" onchange="checkAll(this)" name="chk[]"></th>
                                                <!--<th>Photo</th>-->
                                                <th>Profile Id</th>
                                                <th>Date</th>
                                                <th>Name</th>
                                                <th>Gender</th>
                                                <th class="no-sort">Completed</th>
                                                <th>Plan</th>
                                                <th>Assigned To</th>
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
<div class="modal fade show" id="assign_staff_modal" tabindex="-1" role="dialog" aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Staff</h5>
            </div>
            <form data-toggle="validator" method="post" action="{{ route('assign-staff') }}">
                <div class="modal-body">
                    <div class="row">
                        @csrf
                        <input type="hidden" name="member_id" id="selected_members" value="">
                        <label class="col-lg-4 col-md-12 col-sm-12 form-control-label">Staff Name <span
                                class="req-star">*</span></label>
                        <div class="col-lg-8 col-md-12 col-sm-12">
                            <select name="staff" class="form-control">
                                @if($users->isNotEmpty())
                                @foreach($users as $user)
                                <option value="{{$user->display_name}}">{{$user->display_name}}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke br">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
                    <button type="button" class="btn btn-success" data-dismiss="modal"><i class="fas fa-times"></i>
                        Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div data-url="{{ url('/') }}" id="data_url"></div>
<div id="csrf_token" data-token="{{ csrf_token() }}"></div>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('#lang-dt').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: '{{ route("new-members") }}',
        columns: [
            
            {
                data: 'checkbox',
                name: 'checkbox',
                orderable: false,
                searchable: false
            },
            // {
            //     data: 'photo',
            //     name: 'photo'
            // },
            {
                data: 'device',
                name: 'device'
            },
            {
                data: 'registration_date',
                name: 'registration_date'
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
                data: 'profile_completed',
                name: 'profile_completed'
            },
            {
                data: 'plan_name',
                name: 'plan_name'
            },
            {
                data : 'assigned_to',
                name : 'assigned_to'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ],
        dom: 'lBfrtip',
        buttons: ['excel', 'pdf', 'print']
    });
    // Move DataTable controls into custom container
    let length = $('.dataTables_length');
    let buttons = $('.dt-buttons');
    let filter = $('.dataTables_filter');
    $('.custom-container').append(length).append(buttons).append(filter);
});
function checkAll(ele) {
    var checkboxes = document.querySelectorAll('#lang-dt input[type="checkbox"]');
    var selectedIds = [];
    for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = ele.checked;
        if (checkboxes[i].checked) {
            selectedIds.push(checkboxes[i].getAttribute('data-id'));
        }
    }
}
$(document).on('click', '#assign_staff', function() {
    let selectedValues = [];
    $('#lang-dt .row-checkbox:checked').each(function() {
        selectedValues.push($(this).data('id'));
    });
    if (selectedValues.length > 0) {
        $('#selected_members').val(selectedValues.join(', ')); 
        $('#assign_staff_modal').modal('show'); 
    } else {
        alert('Please select at least one member to assign staff.');
    }
});

$(document).on('click', '#delete_bulk_member', function() {
    let selectedValues = [];
    $('#lang-dt .row-checkbox:checked').each(function() {
        selectedValues.push($(this).data('id'));
    });

    if (selectedValues.length > 0) {
        if (!confirm("Are you sure you want to delete selected members?")) return;

        $.ajax({
            url: "{{ route('delete-bulk-member') }}",   // your Laravel route
            type: "POST",
            data: {
                ids: selectedValues,
                _token: $('#csrf_token').data('token') // CSRF token
            },
            success: function(response) {
                if (response.success) {
                    // reload yajra datatable
                    $('#lang-dt').DataTable().ajax.reload(null, false); 
                    alert(response.message);
                } else {
                    alert("Something went wrong!");
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                alert("Error deleting members.");
            }
        });
    } else {
        alert('Please select at least one member to delete.');
    }
});


</script>
@endsection