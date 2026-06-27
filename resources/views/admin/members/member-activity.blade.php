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
    margin: 10px 0 14px;
}
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<div class="pcoded-content">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    <div class="row mb-3">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Search Member Activities</h5>
                                </div>
                                <div class="card-block">
                                    <form action="{{ url('admin/member-activities') }}" method="get">
                                        <div id="datatable-error" style="display:none; padding: 10px; background: #ffe0e0; color: #a00; border: 1px solid #a00; margin-top: 15px; white-space: pre-wrap;"></div>

                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Search Member</label>
                                            <div class="col-sm-3 d-flex">
                                                <select id="search_string" class="form-select">
                                                    <option value="">Choose and option</option>
                                                    <option value="<?= date("Y-m-d"); ?>">Today</option>
    												<option value="<?= date('Y-m-d',strtotime("-1 days")); ?>">Yesterday</option>
    												<option value="<?= date('Y-m-d',strtotime("-7 days")); ?>">Last 7 Days</option>
    												<option value="<?= date('Y-m-d',strtotime("-30 days")); ?>">One Month</option>
    												<option value="<?= date('Y-m-d',strtotime("-175 days")); ?>">Six Month</option>
                                                </select>
                                            </div>
                                            <div class="col-sm-3 d-flex">
                                                <input type="text" name="name" id="start_date" class="form-control"
                                                    placeholder="Enter Start Date">
                                            </div>
                                            <div class="col-sm-3 d-flex">
                                                <input type="text" name="name" id="end_date" class="form-control"
                                                    placeholder="Eneter End Date">
                                            </div>
                                            <div class="col-sm-1">
                                                <button type="submit" class="btn btn-info ml-2">Search</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="card d-none" id="searched-table" style="overflow-x:auto">
                                <div class="card-header">
                                    <h5>Member Activities</h5>
                                </div>
                                <div class="card-block">
                                    <div class="table-responsive">
                                        <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Sr. No.</th>
                                                    <th>ID</th>
                                                    <th>Name</th>
                                                    <th>Plan</th>
                                                    <th>Profiles Viewed</th>
                                                    <th>Contacts Viewed</th>
                                                    <!--<th>Last Active Date</th>-->
                                                    <!--<th>Last Active Days</th>-->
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
</div>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script>
    $("#end_date").flatpickr();
    $("#start_date").flatpickr();

        $.fn.dataTable.ext.errMode = 'none'; // Disable default popup

$(function() {
    var table = $('#lang-dt').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('member-activities-search') }}",
            data: function (d) {
                d.search_string = $('#search_string').val();
                d.start_date = $('#start_date').val();
                d.end_date = $('#end_date').val();
            },
            error: function(xhr, textStatus, errorThrown) {
                // Fallback in case DataTables' own handler misses it
                console.error("AJAX error:", xhr.responseText);
                $('#datatable-error').html(xhr.responseText).show();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'profile_id', name: 'profile_id', type: 'num' },
            { data: 'full_name', name: 'full_name' },
            { data: 'plan_name', name: 'plan_name' },
            { data: 'profile_view_count', name: 'profile_view_count', searchable: true, orderable: true, type: 'num' },
            { data: 'contact_view_count', name: 'contact_view_count', searchable: false, orderable: true, type: 'num' },
        ],
        order: [[3, 'desc']]
    });

    $('#lang-dt').on('error.dt', function(e, settings, techNote, message) {
        $('#datatable-error').html(message).show();
        console.error("DataTables error:", message);
    });

    $('form').on('submit', function(e) {
        e.preventDefault(); 
        table.draw();
        $('#searched-table').removeClass('d-none');
        $('#lang-dt').css('width', '100%'); 
    });
});

    </script>
@endsection
