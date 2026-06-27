@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<div class="pcoded-content">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Terms and Conditions</h5>
                                </div>
                                <div class="card-block">
                                    <form method="POST" action="{{ route('update-pages') }}">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-12 col-sm-12">
                                                <textarea id="summernote"
                                                    name="refund_policy">{!! $about->about_us !!}</textarea>
                                            </div>
                                            <input type="hidden" name="content" id="content"
                                                value="{{ $about->about_us }}">
                                            <input type="hidden" name="page" value="ab">
                                        </div>
                                        <div class="text-center m-t-20">
                                            <input type="submit" class="btn btn-primary" name="submit" value="Submit">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    $('#summernote').summernote();
});
$(document).on('focusout', '.note-editable', function() {
    $('#content').val($(this).html());
});
</script>
@endsection