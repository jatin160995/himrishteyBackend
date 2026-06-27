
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
                                    <h5>Blogs</h5>
                                    <a href="{{ route('add-blog') }}" style="float:right" class="btn btn-success waves-effect waves-light" id="add">+ Add Blog</a>
                                    @if (session('success'))
                                        <div class="alert alert-success" id="message">
                                            {{ session('success') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="card-block">
                                    <table id="posts" class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Image</th>
                                                <th>Description</th>
                                                <th>Meta Title</th> 
                                                <th>Meta Description</th>  
                                                <th style="width:88px;">Action</th>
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
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script>
$(function () {
    $('#posts').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('get-blogs') }}",
    columns: [
        { data: 'title', name: 'title' },
        { data: 'image', name: 'image' },
        { 
            data: 'excerpt', 
            name: 'excerpt',
            render: function(data, type, row) {
                // Safely truncate excerpt
                if(!data) return ''; // fallback if null
                let textOnly = data.replace(/(&#039;|<([^>]+)>)/gi, ""); // strip HTML and escaped chars
                return textOnly.substring(0, 10) + '...'; // first 50 chars
            }
        },
        { data: 'meta_title', name: 'meta_title' },
        { 
            data: 'meta_description', 
            name: 'meta_description',
            render: function(data, type, row) {
                if(!data) return '';
                let textOnly = data.replace(/(&#039;|<([^>]+)>)/gi, "");
                return textOnly.substring(0, 10) + '...';
            }
        },
        { data: 'action', name: 'action', orderable: false, searchable: false },
    ]
});

});
</script>

<script src="{{ asset('assets/files/assets/js/admin.js') }}"></script>
@endsection