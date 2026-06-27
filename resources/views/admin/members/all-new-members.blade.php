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
                                </div>
                                <div class="card-block">
                                    <div class="custom-container">
                                        <!-- Custom controls like length, buttons, and filter -->
                                    </div>
                                    <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Profile Id</th>
                                                <th>Date</th>
                                                <th>Name</th>
                                                <th>Gender</th>
                                                <th>Address</th>
                                                <th>City</th>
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
    $('#lang-dt').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: '{{ route("all-new-members") }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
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
                data: 'address_living_in',
                name: 'address_living_in'
            },
            {
                data : 'city_living_in',
                name : 'city_living_in'
            },
            { data: 'action', name: 'action', orderable: false, searchable: false }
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


</script>

@endsection