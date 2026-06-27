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
                                    <h5>Shortlisted Profiles</h5>
                                </div>
                                <div class="card-block">
                                    <div action="#" method="get">
                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Search Member</label>
                                            <div class="col-sm-6">
                                                <input type="text" name="name" id="customSearch" class="form-control"
                                                    placeholder="Enter Profile Id">
                                            </div>
                                            <div class="col-sm-2">
                                                <button type="submit" id="search" class="btn btn-info ml-2">Search</button>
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
                                                    <th>Photo</th>
                                                    <th>Profile Id</th>
                                                    <th>Name</th>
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
$(document).on('click','#search', function() {
    var url = window.location.href;
    var segments = url.split('/');
    var lastSegment = segments[segments.length - 1];
    var inputLength = $('#customSearch').val().length;
    var keywrd = $('#customSearch').val();
    console.log(inputLength);
    if (inputLength == 8) {
        var table = $('#lang-dt').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{url("admin/get-useractivity-data")}}', // Your route here
                data: function(d) {
                    d.search = keywrd; 
                    d.page = lastSegment;
                }
            },
            columns: [

                {
                    data: 'image',
                    name: 'image'
                },
                {
                    data: 'profile_id',
                    name: 'profile_id'
                },
                
                {
                    data: 'full_name',
                    name: 'full_name',
                }
            ],
        });
        table.draw(); 
        $('#searched-table').removeClass('d-none');
        $('#lang-dt').css('width', '100%');
    }

});


</script>
@endsection