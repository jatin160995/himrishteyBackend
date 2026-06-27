@extends('layouts.app')
@section('content')

<div class="pcoded-content">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    <div class="row mb-3">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Settings</h5>
                                    <a href="javascript:void(0)" style="float:right" class="btn btn-success waves-effect waves-light" id="add">+ Add Story</a>
                                    @if (session('success'))
                                        <div class="alert alert-success" id="message">
                                            {{ session('success') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="card-block">
                                    <form method="POST" action="#">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="annual_income">Email</label>
                                                    <input type="text" name="email" id="email" value="{{ $data->email }}" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="annual_income">Phone</label>
                                                    <input type="text" name="mobile_number" id="mobile_number" value="{{ $data->mobile_number }}" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="annual_income">Marquee</label>
                                                    <textarea name="marquee" rows="5" class="form-control">{{$data->marquee}}</textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="annual_income">Marquee 2</label>
                                                    <textarea name="marquee2" rows="5" class="form-control">{{$data->marquee2}}</textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="annual_income">1 Point Cost</label>
                                                    <input type="text" name="point_cost" id="point_cost" value="{{ $data->point_cost }}" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="annual_income">Hits</label>
                                                    <input type="text" name="hits" id="hits" value="{{ $data->hits }}" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="text-center m-t-20">
                                                <input type="submit" class="btn btn-primary" name="submit" value="Submit">
                                            </div>
                                        <div>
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

@endsection