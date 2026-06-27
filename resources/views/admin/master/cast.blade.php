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
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between">
                                    <h5>Casts</h5>
                                    <div class="col-md-2">
                                        <select class="form-control" id="religion_select">
                                            <option vaue="all">All</option>
                                            @foreach($religion as $rel)
                                            <option value="{{ $rel->religion }}">{{ $rel->religion }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <a href="javascript:void(0)" style="float:right" class="btn btn-success waves-effect waves-light" id="add">+ Add Cast</a>
                                </div>
                                <div class="card-block">
                                    <table id="lang-dt" class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Cast</th>
                                                <th>Religion</th>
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
<div class="modal" id="myModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add / Edit Cast</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('update-cast') }}" method="post">
                <div class="modal-body">
                    @csrf
                    <div class="form-group">
                        <label for="cast">Religion</label>
                        <select class="form-control" id="religion" name="religion">
                            <option value="">Choose an option</option>
                            @foreach($religion as $rel)
                            <option value="{{ $rel->religion }}">{{ $rel->religion }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="cast">Cast</label>
                        <input type="text" name="cast" id="cast" class="form-control">
                    </div>
                    <input type="hidden" name="id" id="id">
                </div>
                <div class="modal-footer">
                    <input type="submit" name="save" id="save" class="btn btn-primary" value="Save">
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
   const table =  $('#lang-dt').DataTable({
        processing: true,
        serverSide: true,
        // ajax: '{{ route("get-casts") }}',
        ajax: {
            url: '{{ route("get-casts") }}',
            data: function (d) {
                d.category_id = $('#religion_select').val(); // Send selected value
            }
        },
        columns: [
            {
                data: null, // Set to null for custom rendering
                name: 'serial_number',
                orderable: false,
                searchable: false,
                render: function (data, type, row, meta) {
                    return meta.row + 1; // Calculate serial number
                }
            },
            {
                data: 'cast',
                name: 'cast'
            },
            {
                data: 'religion',
                name: 'religion'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ]
    });
    $('#religion_select').change(function () {
        table.ajax.reload();
    });
    $(document).on('click', '.edit', function() {
        var id = $(this).data('id');
        var cast = $(this).data('name');
        var religion = $(this).data('religion');
        $('#myModal').modal('show');
        $('#id').val(id);
        $('#cast').val(cast);
        $('#religion').val(religion);
    });

    $(document).on('click', '#add', function() {
        $('#cast').val('');
        $('#id').val('');
        $('#religion').val();
        var religion = $('#religion_select').val();
        if(religion == 'All'){
            $('#religion').val('Hindu');
        }else{
            $('#religion').val(religion);
        }
        $('#myModal').modal('show');
    });
    
   
});

</script>
@endsection