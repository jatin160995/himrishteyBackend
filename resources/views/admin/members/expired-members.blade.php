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
.custom-container{
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding:2vw 0;
}
div#lang-dt_filter {
    float: right;
    margin: 0 0 0px;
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
                                    <h5>Plan Expired Members</h5>
                                </div>
                                <div class="card-block">
                                    <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th>Profile</th>
                                                <th>Name</th>
                                                <th>Plan</th>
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
        // Initialize DataTable
        let table = $('#lang-dt').DataTable({
            processing: true,
            serverSide: true,
            autoWidth: false,
            ajax: '{{ route("expired-members") }}',
            columns: [
                { data: 'profile_id', name: 'profile_id' },
                { data: 'full_name', name: 'full_name' },
                { data: 'plan_name', name: 'plan_name' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            dom: '<"custom-container"lfB>rtip',
            buttons: [
                'excel', 'pdf', 'print'
            ]
        });

        // Adjust styling for combined container
        let length = $('.dataTables_length');
        let buttons = $('.dt-buttons');
        let filter = $('.dataTables_filter');

        // Append filter and buttons next to length
        $('.custom-container').append(length).append(buttons).append(filter);
    });
</script>
<script src="{{ asset('assets/files/assets/js/admin.js') }}"></script>
@endsection