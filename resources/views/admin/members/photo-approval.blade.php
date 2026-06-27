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
                            <div class="card" style="overflow-x:auto">
                                <div class="card-header">
                                    <h5>Photo Approval</h5>
                                     <button class="btn btn-success" id="bulk-approve">Approve</button>
                                         <button class="btn btn-danger" id="bulk-reject">Reject</button>
                                </div>
                                <div class="card-block">
                                    <div class="custom-container">
                                        <!-- Custom controls like length, buttons, and filter -->
                                    </div>
                                    <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th class="no-sort"><input type="checkbox" onchange="checkAll(this)" name="chk[]"></th>
                                                <th class="no-sort">Photo</th>
                                                <th>ID</th>
                                                <th>Date</th>
                                                <th>Name</th>
                                                <th>Gender</th>
                                                <th>Religion</th>
                                                <th>Plan</th>
                                                <th>Active</th>
                                                <th class="no-sort" style="width:200px;">Action</th>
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
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('#lang-dt').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: '{{ route("photo-approval") }}',
        columns: [
            {
                data: 'checkbox',
                name: 'checkbox',
                orderable: false,
                searchable: false
            },
            {
                data: 'photo',
                name: 'photo',
            },
            {
                data: 'profile_id',
                name: 'profile_id'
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
                data: 'assigned_to',
                name: 'assigned_to'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ],
    });

});

// function approvePhoto(id) {
//     var memberId = id;
//     if (confirm('Are you sure you want to approve this photo?')) {
//         $.ajax({
//             url: '{{ route("approve-photo") }}',
//             type: 'POST',
//             data: {
//                 id: memberId,
//                 _token: $('meta[name="csrf-token"]').attr('content')
//             },
//             success: function(response) {
//                 if (response.success) {
//                     alert(response.message);
//                     // Optionally, reload the DataTable
//                     $('#lang-dt').DataTable().ajax.reload();
//                 } else {
//                     alert(response.message);
//                 }
//             },
//             error: function(xhr) {
//                 alert('An error occurred: ' + xhr.responseJSON.message);
//             }
//         });
//     }
// }

// function deletePhoto(id) {
//     let memberId = id;

//     if (confirm('Are you sure you want to delete this photo?')) {
        // $.ajax({
        //     url: '{{ route("disapprove-photo") }}', // Adjust the route as needed
        //     type: 'POST',
        //     data: {
        //         id: memberId,
        //         _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
        //     },
        //     success: function(response) {
        //         if (response.success) {
        //             alert(response.message);
        //             $('#lang-dt').DataTable().ajax.reload();
        //         } else {
        //             alert(response.message);
        //         }
        //     },
        //     error: function(xhr) {
        //         alert('An error occurred: ' + xhr.responseJSON.message);
        //     }
        // });
//     }
// }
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

$(document).on('click','#bulk-approve',function(){
    if (confirm('Are you sure you want to approve this photo?')) {
        let selectedValues = [];
        $('#lang-dt .row-checkbox:checked').each(function() {
            selectedValues.push($(this).data('id'));
        });
        if (selectedValues.length > 0) {
            var ids = selectedValues.join(', '); 
            $.ajax({
            url: '{{ route("approve-photo") }}',
            type: 'POST',
            data: {
                ids: ids,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    // Optionally, reload the DataTable
                    $('#lang-dt').DataTable().ajax.reload();
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr) {
                alert('An error occurred: ' + xhr.responseJSON.message);
            }
        });
        }
    }
    
});

$(document).on('click','#bulk-reject',function(){
    if (confirm('Are you sure you want to delete this photo?')) {
        let selectedValues = [];
        $('#lang-dt .row-checkbox:checked').each(function() {
            selectedValues.push($(this).data('id'));
        });
        if (selectedValues.length > 0) {
            var ids = selectedValues.join(', '); 
            $.ajax({
                url: '{{ route("disapprove-photo") }}', // Adjust the route as needed
                type: 'POST',
                data: {
                    ids: ids,
                    _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        $('#lang-dt').DataTable().ajax.reload();
                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr) {
                    alert('An error occurred: ' + xhr.responseJSON.message);
                }
            });
        }
    }
    
});


</script>

@endsection