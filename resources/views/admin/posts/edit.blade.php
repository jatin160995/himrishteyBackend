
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
                                    <h5>Blogs</h5>
                                </div>
                                <div class="card-block">
                                    <form method="POST" action="{{ route('update-blog',$post->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="form-group">
                                                <label for="cast">Title</label>
                                                <input type="text" name="title" id="cast" value="{{ $post->title }}" class="form-control" required>
                                            </div>
                                            <input type="hidden" name="id" value="{{ $post->id }}">
                                            <div class="form-group">
                                                <label for="cast">Meta Title</label>
                                                <input type="text" name="meta_title" id="cast" value="{{ $post->meta_title }}" class="form-control" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="cast">Meta Description</label>
                                                <input type="text" name="meta_description" id="cast" value="{{ $post->meta_description }}" class="form-control" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="annual_income">Featured Image</label>
                                                <input type="file" class="form-control" name="featured_image">
                                                @if($post->featured_image)
                                                    <a class="text-secondry" href="{{ $post->featured_image }}" target="_blank">View Image</a>
                                                @endif
                                            </div>
                                            
                                            <div class="form-group">
                                                <label for="annual_income">Excerpt</label>
                                                <textarea name="excerpt" class="form-control" required>{{ $post->excerpt }}</textarea>
                                            </div>
                                            <div class="col-md-12 col-sm-12">
                                                <label for="description">Description</label>
                                                <textarea id="summernote"
                                                    name="refund_policy" required>{{ $post->content }}</textarea>
                                            </div>
                                            <input type="hidden" name="content" value="{{ $post->content }}" id="content"
                                                value="">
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