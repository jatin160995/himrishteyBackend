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

    .custom-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .custom-container .dataTables_length,
    .custom-container .dataTables_filter {
        margin-bottom: 0;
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
                                    <h5>Active Member</h5>
                                </div>
                                <div class="card-block">
                                    <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th>Photo</th>
                                                <th>ID</th>
                                                <th>Date</th>
                                                <th>Name</th>
                                                <th>Gender</th>
                                                <th class="no-sort">Completed</th>
                                                <th>Plan</th>
                                                <th>Relationhip Manager</th>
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
<div data-url="{{ url('/') }}" id="data_url"></div>

<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    const url = window.location.href;
    const lastSegment = url.split('/').pop();
    const baseUrl = $('#data_url').data('url');
    $('#lang-dt').DataTable({
        processing: true,
        serverSide: false,
        autoWidth: false,
        ajax: `${baseUrl}/admin/my-active-members/${lastSegment}`,
        columns: [{
                data: 'photo',
                name: 'photo'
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
                name: 'full_name',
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
                data: 'relationship_manager',
                name: 'relationship_manager'
            },

            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ],
        dom: '<"custom-container"lfB>rtip',
        buttons: [
            'excel', 'pdf', 'print'
        ]
    });
    // Adjust the layout
    let length = $('.dataTables_length');
    let buttons = $('.dt-buttons');
    let filter = $('.dataTables_filter');

    // Append elements to the custom container
    $('.custom-container').append(length).append(buttons).append(filter);
});
</script>
<script src="{{ asset('assets/files/assets/js/admin.js') }}"></script>
@endsection