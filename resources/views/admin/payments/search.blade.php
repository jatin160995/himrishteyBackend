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
                            <div class="card">
                                <div class="card-header">
                                    <h5>Search Payments</h5>
                                </div>
                                <div class="card-block">
                                    <div action="#">
                                        <div class="form-group row">
                                            <div class="col-sm-3">
                                                <input type="text" name="membername" id="member" class="form-control"
                                                    placeholder="Enter member Name" autocomplete="off">
                                                <input type="hidden" value="all" id="selected_mem" name="member">
                                                <div id="member_search_result" style="display: none;"></div>
                                            </div>
                                            <div class="col-sm-3">
                                                <input type="text" class="form-control" name="start_date"
                                                    id="start_date" placeholder="Start Date">
                                            </div>
                                            <div class="col-sm-3">
                                                <input type="text" class="form-control" name="end_date" id="end_date"
                                                    placeholder="End Date">
                                            </div>
                                            <div class="col-sm-2">
                                                <input type="submit" name="Search" id="search" value="submit"
                                                    class="btn btn-danger">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card d-none" id="searched-table">
                                <div class="card-header">
                                    <h5>Searched Member</h5>
                                </div>
                                <div class="card-block ">
                                    <div class="table-responsive">
                                        <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
													<th>Member</th>
													<th class="aright">Amount</th>
													<th>Payment ID</th>
													<th>Remarks</th>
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
<script type="text/javascript">
$(document).ready(function() {
    $("#start_date").flatpickr();
    $("#end_date").flatpickr();
});
$(document).on('keypress', '#member', function() {
    var name = $(this).val();
    var myLength = $(this).val().length;
    if (myLength > 2) {
        $.ajax({
            url: "{{ url('admin/members') }}",
            type: "GET",
            data: {
                'name': name
            },
            success: function(data) {
                $('#member_search_result').empty();
                $('#member_search_result').css('display', 'block');
                $html =
                    '<select id="selected-member" class="form-select" size="8"aria-label="Default select example">';
                $html += '<option value="all">All</option>';
                $.each(data, function(index, item) {
                    $html += '<option value="' +
                        item.id + '">' + item.full_name + '</option>';
                });
                $html += '</select>';
                $('#member_search_result').append($html);
            }
        });
    }
});

$(document).on('change', '#selected-member', function() {
    var name = $(this).find(':selected').text();
    var id = $(this).find(':selected').val();
    $('#selected_mem').val(id);
    $('#member').val(name);
    $('#member_search_result').empty();
})

$(document).on('click', '#search', function() {
    var member_id = $('#selected_mem').val();
    var start_date = $('#start_date').val();
    var end_date = $('#end_date').val();
    $('#searched-table').removeClass('d-none');
    if ($.fn.DataTable.isDataTable('#lang-dt')) {
        $('#lang-dt').DataTable().clear().destroy(); 
        $('#lang-dt').empty(); 
    }
    var table = $('#lang-dt').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ url("admin/searched-member") }}', // Your route here
            data: function(d) {
                d.member_id = member_id; // Pass the member_id parameter
                d.start_date = start_date; // Pass the start_date parameter
                d.end_date = end_date;
            }
        },
        columns: [{
                data: 'payment_date',
                name: 'payment_date'
            },
            {
                data: 'full_name',
                name: 'full_name',
            },
            
            {
                data: 'amount',
                name: 'amount'
            },
            {
                data: 'payment_id',
                name: 'payment_id'
            },
            {
                data: 'remarks',
                name: 'remarks'
            }
        ],
    });
});
</script>
@endsection