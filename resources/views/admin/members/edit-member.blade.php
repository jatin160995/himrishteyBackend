@extends('layouts.app')
@section('content')
<style>
.border-checkbox-section .border-checkbox-group-danger .border-checkbox-label:before {
    border: 3px solid #ff5370;
}
.border-checkbox-section .border-checkbox-group-success .border-checkbox-label:before {
    border: 3px solid #2ed8b6;
}
</style>
<link rel="stylesheet" type="text/css"
    href="{{ asset('assets/files/bower_components/bootstrap-multiselect/css/bootstrap-multiselect.css')}}" />
<link rel="stylesheet" type="text/css"
    href="{{ asset('assets/files/bower_components/multiselect/css/multi-select.css')}}" />
<div class="pcoded-content">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    <div class="row">
                        <div class="col-md-3 col-sm-12">
                            <form method="post" action="{{route('update-photo',$member->id)}}"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="card">
                                    <div class="drop-zone">
                                        @if(isset($member->photo))
                                        @else
                                        <span class="drop-zone__prompt">Drop file here or click to upload Photo</span>
                                        @endif
                                        <input type="file" name="photo" class="drop-zone__input">
                                        <div class="drop-zone__thumb" data-label="{{ $member->photo }}"
                                            style="background-image:url('https://himrishtey.com/photos/photo/{{$member->photo}}')">
                                        </div>
                                    </div>
                                    <h5 class="text-center">{{ $member->full_name }}</h5>
                                    <h6 class="text-center">{{ $member->profile_id }}</h6>
                                    <div class="text-center m-t-10m-b-10">
                                        <button class="btn btn-primary">Save Member</button>
                                    </div>
                                </div>
                            </form>
                            <form method="post" action="{{route('update-idproof',$member->id)}}"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="card">
                                    <div class="drop-zone">
                                        <span class="drop-zone__prompt">Drop file here or click to upload
                                            Document</span>
                                        <input type="file" name="document" class="drop-zone__input">
                                    </div>
                                    <div class="text-center m-t-10 m-b-10">
                                        <button class="btn btn-primary">Save Member</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-9">
                            <form method="post" action="{{route('update-member',$member->id)}}"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Information 1</h5>
                                        </div>
                                        <div class="card-block">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name">Profile Created For:</label>
                                                        <select class="form-control mt-2 hmborder"
                                                            name="profile_created_for" id="profile_created_for">
                                                            <option value="">Select Option</option>
                                                            @foreach($profileCreatedFor as $profilecreatedfor)
                                                            <option
                                                                {{ $profilecreatedfor->value == $member->profile_created_for ? 'selected' : ''}}
                                                                value="{{ $profilecreatedfor->value }}">
                                                                {{ $profilecreatedfor->title }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Name</label><span class="text-danger"><sup>*</sup></span>
                                                        <input type="text" class="form-control mt-2" id="full_name"
                                                            name="full_name" value="{{ $member->full_name }}" required
                                                            placeholder="Enter Full Name" />
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Gender:</label>
                                                        <select class="form-control mt-2 hmborder" name="gender"
                                                            id="gender">
                                                            <option value="Male"
                                                                {{ $member->gender == "Male" ? 'selected' : '' }}>Male
                                                            </option>
                                                            <option value="Female"
                                                                {{ $member->gender == "Female" ? 'selected' : '' }}>
                                                                Female
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Information 2</h5>
                                        </div>
                                        <div class="card-block">
                                            <div class="row">
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Height:</label>
                                                        <select class="form-control mt-2 hmborder" name="height"
                                                            id="height">
                                                            <option value="">Select Option</option>
                                                            @foreach($heights as $height)
                                                            <option
                                                                {{ $member->height === $height->height_value ? 'selected' : '' }}
                                                                value="{{ $height->height_value }}">
                                                                {{ $height->height_value }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Birth Time</label><span
                                                            class="text-danger"><sup>*</sup></span>
                                                        <input type="text" class="form-control mt-2" id="birth_time"
                                                            name="birth_time"
                                                            value="{{ \Carbon\Carbon::parse($member->birth_date_time)->format('H:i:s') }}"
                                                            required placeholder="Time of Birth" />
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Birth Date</label><span
                                                            class="text-danger"><sup>*</sup></span>
                                                        <input type="text" class="form-control mt-2" id="birth_date"
                                                            name="birth_date" value="{{ $member->birth_date_time }}"
                                                            required placeholder="Date of Birth" />
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Country Living in :</label>
                                                        <select class="form-control mt-2 hmborder"
                                                            name="country_living_in" id="country">
                                                            <option value="">Select Option</option>
                                                            @foreach($countries as $country)
                                                            <option
                                                                {{ $country->name == $member->country_living_in ? 'selected' : '' }}
                                                                value="{{ $country->name }}">{{ $country->name }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">State Living In:</label>
                                                        <select class="form-control mt-2 hmborder"
                                                            name="state_living_in" id="state">
                                                            <option value="">Select Option</option>
                                                            @foreach($states as $state)
                                                            <option
                                                                {{ $state->name == $member->state_living_in ? 'selected' : '' }}
                                                                value="{{ $state->name }}">{{ $state->name }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">City Living In:</label>
                                                        <select class="form-control mt-2 hmborder" name="city_living_in"
                                                            id="city">
                                                            @foreach($cities as $city)
                                                            <option
                                                                {{ $city->name == $member->city_living_in ? 'selected' : '' }}
                                                                value="{{ $city->name }}">{{ $city->name }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Address Living In</label><span
                                                            class="text-danger"><sup>*</sup></span>
                                                        <input type="text" class="form-control mt-2" id="address"
                                                            name="address_living_in" required
                                                            placeholder="Enter Your address"
                                                            value="{{ $member->address_living_in }}" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Information 3</h5>
                                        </div>
                                        <div class="card-block">
                                            <div class="row">
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Education:</label>
                                                        <select class="form-control mt-2 hmborder fill" name="education"
                                                            id="education">
                                                            <option value="">Select Option</option>
                                                            @foreach($educations as $education)
                                                            <option value="{{ $education->education }}"
                                                                {{ preg_replace('/\s+/', '', $education->education) == preg_replace('/\s+/', '', $member->education) ? 'selected' : '' }}>
                                                                {{ $education->education }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Employed In:</label>
                                                        <select class="form-control mt-2 hmborder fill"
                                                            name="employed_in" id="employed_in">
                                                            <option value="">Select Option</option>
                                                            @foreach($employers as $employer)
                                                            <option value="{{ $employer->employer }}"
                                                                {{ $employer->employer == $member->employed_in ? 'selected' : '' }}>
                                                                {{ $employer->employer }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Occupation:</label>
                                                        <select class="form-control mt-2 hmborder fill"
                                                            name="occupation" id="occupation">
                                                            <option value="">Select Option</option>e
                                                            @foreach($occupations as $occupation)
                                                            <option value="{{ $occupation->occupation }}"
                                                                {{ $occupation->occupation == $member->occupation ? 'selected' : '' }}>
                                                                {{ $occupation->occupation }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Annual Income:</label>
                                                        <select class="form-control mt-2 hmborder fill"
                                                            name="annual_income" id="annual_income">
                                                            <option value="">Select Option</option>e
                                                            @foreach($annualincomes as $annualincome)
                                                            <option value="{{ $annualincome->annual_income }}"
                                                                {{ $annualincome->annual_income == $member->annual_income ? 'selected' : '' }}>
                                                                {{ $annualincome->annual_income }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Designation:</label>
                                                        <input type="text" class="form-control mt-2" id="designation"
                                                            name="designation" value="{{ $member->designation }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Information 4</h5>
                                        </div>
                                        <div class="card-block">
                                            <div class="row">
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Mother Tongue:</label>
                                                        <select class="form-control mt-2 hmborder fill"
                                                            name="mother_tongue">
                                                            <option value="">Select Option</option>
                                                            @foreach($mothertongues as $mothertongue)
                                                            <option value="{{ $mothertongue->mother_tongue }}"
                                                                {{ $mothertongue->mother_tongue == $member->mother_tongue ? 'selected' : '' }}>
                                                                {{ $mothertongue->mother_tongue }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Religion:</label>
                                                        <select class="form-control mt-2 hmborder fill" name="religion"
                                                            id="religion">
                                                            <option value="">Select Option</option>
                                                            @foreach($religions as $religion)
                                                            <option value="{{ $religion->religion }}"
                                                                {{ $religion->religion == $member->religion ? 'selected' : '' }}>
                                                                {{ $religion->religion }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Cast:</label>
                                                        <select class="form-control mt-2 hmborder fill" name="cast"
                                                            id="cast">
                                                            <option value="">Select Option</option>
                                                            @foreach($casts as $cast)
                                                            <option value="{{ $cast->cast }}"
                                                                {{ $cast->cast == $member->cast ? 'selected' : '' }}>
                                                                {{ $cast->cast }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <label>Manglik</label><span class="req-star"></span>
                                                    <select class="form-control mt-2 hmborder fill" id="manglik"
                                                        name="manglik">
                                                        <option>Select Option</option>
                                                        <option value="Yes"
                                                            {{ $member->manglik == 'Yes' ? 'selected' : '' }}>Yes
                                                        </option>
                                                        <option value="No"
                                                            {{ $member->manglik == 'No' ? 'selected' : '' }}>
                                                            No</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <label>Horoscope Needed</label>
                                                    <select class="form-control mt-2 hmborder fill"
                                                        id="horoscope_needed" name="horoscope_needed">
                                                        <option>Select Option</option>
                                                        <option value="Yes"
                                                            {{ $member->horoscope_needed == 'Yes' ? 'selected' : '' }}>
                                                            Yes
                                                        </option>
                                                        <option value="No"
                                                            {{ $member->horoscope_needed == 'No' ? 'selected' : '' }}>No
                                                        </option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <label>Marital Status</label>
                                                    <select class="form-control mt-2 hmborder fill" id="marital_status"
                                                        name="marital_status" onchange="myfunction()">
                                                        <option>Select Option</option>Oraganization Name
                                                        @foreach($maritalstatus as $mstatus)
                                                        <option value="{{ $mstatus->marital_status }}"
                                                            {{ $mstatus->marital_status == $member->marital_status ? 'selected' : '' }}>
                                                            {{ $mstatus->marital_status }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12" id="have_child"
                                                    style="display:none">
                                                    <label>Having Child</label>
                                                    <select class="form-control mt-2 hmborder fill" id="having_child"
                                                        style="display:none" onchange="myfunction2()">
                                                        <option></option>
                                                        <option value="yes">Yes</option>
                                                        <option value="no">No</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12" id="no_child"
                                                    {{ $member->no_of_child > 0 ? 'style=display:block' : 'style=display:none' }}>
                                                    <label>No. of Child</label>
                                                    <select class="form-control mt-2 hmborder fill" id="no_of_child"
                                                        name="no_of_child"
                                                        {{ $member->no_of_child > '0' ? 'style=display:block' : 'style=display:none' }}>
                                                        <option></option>
                                                        <option value="1"
                                                            {{ $member->no_of_child == '1' ? 'selected' : '' }}>1
                                                        </option>
                                                        <option value="2"
                                                            {{ $member->no_of_child == '2' ? 'selected' : '' }}>2
                                                        </option>
                                                        <option value="3"
                                                            {{ $member->no_of_child == '3' ? 'selected' : '' }}>3
                                                        </option>
                                                        <option value="4"
                                                            {{ $member->no_of_child == '4' ? 'selected' : '' }}>4
                                                        </option>
                                                        <option value="5"
                                                            {{ $member->no_of_child == '5' ? 'selected' : '' }}>5
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Detailed Information</h5>
                                        </div>
                                        <div class="card-block">
                                            <div class="row">
                                                <div class="col-md-6 col-sm-12">
                                                    <label>Blood Group</label>
                                                    <select class="form-control mt-2 hmborder fill" id="blood_group"
                                                        name="blood_group">
                                                        <option>Select Option</option>
                                                        <option value="A+"
                                                            {{ $member->blood_group == 'A+' ? 'selected' : '' }}>A+
                                                        </option>
                                                        <option value="A-"
                                                            {{ $member->blood_group == 'A-' ? 'selected' : '' }}>A-
                                                        </option>
                                                        <option value="B+"
                                                            {{ $member->blood_group == 'B+' ? 'selected' : '' }}>B+
                                                        </option>
                                                        <option value="B-"
                                                            {{ $member->blood_group == 'B-' ? 'selected' : '' }}>B-
                                                        </option>
                                                        <option value="O+"
                                                            {{ $member->blood_group == 'O+' ? 'selected' : '' }}>O+
                                                        </option>
                                                        <option value="O-"
                                                            {{ $member->blood_group == 'O-' ? 'selected' : '' }}>O-
                                                        </option>
                                                        <option value="AB+"
                                                            {{ $member->blood_group == 'AB+' ? 'selected' : '' }}>AB+
                                                        </option>
                                                        <option value="AB-"
                                                            {{ $member->blood_group == 'AB-' ? 'selected' : '' }}>AB-
                                                        </option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Birth Place</label>
                                                        <input type="text" class="form-control mt-2" id="birth_place"
                                                            name="birth_place" placeholder="Enter Birth Place"
                                                            value="{{ $member->birth_place }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Whatsapp Number</label>
                                                        <input type="text" class="form-control mt-2" id="whatapp_number"
                                                            name="whatsapp_number" placeholder="Enter Whatsapp Number"
                                                            value="{{ $member->whatsapp_number }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Alternate Whatsapp Number</label>
                                                        <input type="text" class="form-control mt-2"
                                                            id="alternate_number" name="alternate_number"
                                                            placeholder="Alternate number"
                                                            value="{{ $member->alternate_number }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Gotra:</label>
                                                        <input type="text" class="form-control mt-2" id="gotra"
                                                            name="gotra" placeholder="Gotra"
                                                            value="{{ $member->gotra }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>About My education</label>
                                                        <textarea class="form-control mt-2" id="about_my_education"
                                                            name="about_my_education">{{ $member->about_my_education }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>About My Career</label>
                                                        <textarea class="form-control mt-2" id="about_my_career"
                                                            name="about_my_career">{{ $member->about_my_career }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Any Other Qualification</label>
                                                        <textarea class="form-control mt-2" id="any_other_qualification"
                                                            name="any_other_qualifications">{{ $member->any_other_qualifications }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Oraganization Name</label>
                                                        <input type="text" class="form-control" id="organization_name"
                                                            name="organization_name"
                                                            value="{{ $member->organization_name }}" />
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Job Location</label>
                                                        <input type="text" class="form-control" id="job_location"
                                                            name="job_location" value="{{ $member->job_location }}" />
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <label>Any Disability</label>
                                                    <select class="form-control mt-2 hmborder fill" id="any_disability"
                                                        onchange="myFunction3()">
                                                        <option>Select Option</option>
                                                        <option value="Yes"
                                                            {{ $member->any_disability  ? 'selected':'' }}>Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-sm-12" id="explain_dis"
                                                    style="{{ $member->any_disability ? '' : 'display:none' }}">
                                                    <div class="form-group">
                                                        <label>Explain Disability</label>
                                                        <textarea class="form-control"
                                                            name="any_disability">{{ $member->any_disability }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Family Details</h5>
                                        </div>
                                        <div class="card-block">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Family Status</label><span class="req-star"></span>
                                                        <select class="form-control  mt-2 hmborder fill"
                                                            id="family_status" name="family_status">
                                                            <option></option>
                                                            <option value="Rich"
                                                                {{ $member->family_status == 'Rich' ? 'selected' : '' }}>
                                                                Rich</option>
                                                            <option value="Upper Middle Class"
                                                                {{ $member->family_status == 'Upper Middle Class' ? 'selected' : '' }}>
                                                                Upper Middle Class
                                                            </option>
                                                            <option value="Middle Class"
                                                                {{ $member->family_status == 'Middle Class' ? 'selected' : '' }}>
                                                                Middle Class</option>
                                                            <option value="Lower Middle Class"
                                                                {{ $member->family_status == 'Lower Middle Class' ? 'selected' : '' }}>
                                                                Lower Middle Class
                                                            </option>
                                                            <option value="Poor Family"
                                                                {{ $member->family_status == 'Poor Family' ? 'selected' : '' }}>
                                                                Poor Family</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Family Type</label><span class="req-star"></span>
                                                        <select class="form-control mt-2 hmborder fill" id="family_type"
                                                            name="family_type">
                                                            <option></option>
                                                            <option value="Joint"
                                                                {{ $member->family_type == 'Joint' ? 'selected' : '' }}>
                                                                Joint</option>
                                                            <option value="Nuclear"
                                                                {{ $member->family_type == 'Nuclear' ? 'selected' : '' }}>
                                                                Nuclear</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Father Name</label><span class="req-star"></span>
                                                        <input type="text" class="form-control" id="father_name"
                                                            name="father_name" value="{{ $member->father_name }}" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Father Occupation</label><span class="req-star"></span>
                                                        <input type="text" class="form-control" id="father_occupation"
                                                            name="father_occupation"
                                                            value="{{ $member->father_occupation }}" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Mother Name</label><span class="req-star"></span>
                                                        <input type="text" class="form-control" id="mother_name"
                                                            name="mother_name" value="{{ $member->mother_name }}" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Mother Occupation</label><span class="req-star"></span>
                                                        <input type="text" class="form-control" id="mother_occupation"
                                                            name="mother_occupation"
                                                            value="{{ $member->mother_occupation }}" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>No of Brothers</label><span class="req-star"></span>
                                                        <input type="number" class="form-control" id="no_of_brothers"
                                                            name="no_of_brothers"
                                                            value="{{ $member->no_of_brothers }}" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>No of Sisters</label><span class="req-star"></span>
                                                        <input type="number" class="form-control" id="no_of_sisters"
                                                            name="no_of_sisters" value="{{ $member->no_of_sisters }}" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Married Brothers</label><span class="req-star"></span>
                                                        <input type="number" class="form-control" id="married_brothers"
                                                            name="married_brothers"
                                                            value="{{ $member->married_brothers }}" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Married Sisters</label><span class="req-star"></span>
                                                        <input type="number" class="form-control" id="married_sisters"
                                                            name="married_sisters"
                                                            value="{{ $member->married_sisters }}" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>About Family</label><span class="req-star"></span>
                                                        <textarea id="about_family" name="about_family"
                                                            class="form-control">{{ $member->about_family }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Information</h5>
                                        </div>
                                        <div class="card-block">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Diet</label>
                                                        <select class="form-control mt-2 hmborder fill" id="diet"
                                                            name="diet">
                                                            <option>Select option</option>
                                                            <option value="veg"
                                                                {{ $member->diet == "veg" ? 'selected' : ''}}>Veg
                                                            </option>
                                                            <option value="non veg"
                                                                {{ $member->diet == "non veg" ? 'selected' : ''}}>Non
                                                                Veg</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <label>Is Smoking</label>
                                                    <select class="form-control mt-2 hmborder fill" id="is_smoking"
                                                        name="is_smoking">
                                                        <option></option>
                                                        <option value="Yes"
                                                            {{ $member->is_smoking == "Yes" ? 'selected' : '' }}>Yes
                                                        </option>
                                                        <option value="No"
                                                            {{ $member->is_smoking == "No" ? 'selected' : '' }}>No
                                                        </option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <label>Is Drinking</label>
                                                    <select class="form-control mt-2 hmborder fill" id="is_drinking"
                                                        name="is_drinking">
                                                        <option></option>
                                                        <option value="Yes"
                                                            {{ $member->is_drinking == "Yes" ? 'selected' : '' }}>Yes
                                                        </option>
                                                        <option value="No"
                                                            {{ $member->is_drinking == "No" ? 'selected' : '' }}>No
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Partners Preferences</h5>
                                        </div>
                                        <div class="card-block">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <label>Looking For:</label>
                                                    <select class="form-control mt-2 hmborder fill" id="looking_for"
                                                        name="looking_for">
                                                        <option>Select Option</option>
                                                        @foreach($maritalstatus as $mstatus)
                                                        <option value="{{ $mstatus->marital_status }}"
                                                            {{ $member->looking_for == $mstatus->marital_status ? 'selected' : '' }}>
                                                            {{ $mstatus->marital_status }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Partner Age From</label><span class="req-star"></span>
                                                        <input type="number" class="form-control mt-2"
                                                            id="partner_age_from" name="partner_age_from"
                                                            value="{{ (int) $member->partner_age_from }}" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Partner Age To</label><span class="req-star"></span>
                                                        <input type="number" class="form-control mt-2"
                                                            id="partner_age_to" name="partner_age_to"
                                                            value="{{ (int) $member->partner_age_to }}" />
                                                        <div id="age-to-error" style="color: red; display: none;">Age To
                                                            must be greater than Age From.</div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Partner Country :</label>
                                                        <select
                                                            class="form-select js-example-basic-multiple col-sm-12 hmborder mt-2"
                                                            id="partner_country" name="partner_country[]"
                                                            multiple="multiple">
                                                            <option value="">Select Option</option>
                                                            @foreach($countries as $country)
                                                            <option value="{{ $country->name }}"
                                                                {{ $country->name == $member->partner_country ? 'selected' : '' }}>
                                                                {{ $country->name }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Partner Religion :</label>
                                                        <select
                                                            class="form-select js-example-basic-multiple col-sm-12 hmborder mt-2"
                                                            id="partner_religion" name="partner_religion[]"
                                                            multiple="multiple">
                                                            <option value="">Select Option</option>
                                                            @php
                                                            $religion_array = explode(',',$member->partner_religion);
                                                            @endphp
                                                            @foreach($religions as $religion)
                                                            <option value="{{ $religion->religion }}"
                                                                {{ in_array($religion->religion, $religion_array) ? 'selected' : '' }}>
                                                                {{ $religion->religion }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Partner Cast :</label>
                                                        <select
                                                            class="form-select js-example-basic-multiple col-sm-12 hmborder mt-2"
                                                            id="partner_cast" name="partner_cast[]" multiple="multiple">
                                                            <option value="">Select Option</option>
                                                            @php
                                                            $cast_array = explode(',',$member->partner_cast);
                                                            @endphp
                                                            @foreach($casts as $cast)
                                                            <option value="{{ $cast->cast }}"
                                                                {{ in_array($cast->cast, $cast_array) ? 'selected' : '' }}>
                                                                {{ $cast->cast }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Partner Height From:</label>
                                                        <select class="form-control mt-2 hmborder"
                                                            name="partner_height_from" id="partner_height_from">
                                                            <option value="">Select Option</option>
                                                            @foreach($heights as $height)
                                                            <option value="{{ $height->height_value }}"
                                                                {{ $height->height_value == $member->partner_height_from ? 'selected' : '' }}>
                                                                {{ $height->height }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Partner Height To:</label>
                                                        <select class="form-control mt-2 hmborder"
                                                            name="partner_height_to" id="partner_height_to">
                                                            <option value="">Select Option</option>
                                                            @foreach($heights as $height)
                                                            <option value="{{ $height->height_value }}"
                                                                {{ $height->height_value == $member->partner_height_to ? 'selected' : '' }}>
                                                                {{ $height->height }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                        <div id="height-error" style="color: red; display: none;">
                                                            Partner Height To must be greater than Partner Height From.
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Partner Education:</label>
                                                        <select
                                                            class="form-select js-example-basic-multiple col-sm-12 hmborder mt-2"
                                                            name="partner_education[]" id="partner_education"
                                                            multiple="multiple">
                                                            @php
                                                            $education_array = explode(',',$member->partner_education);
                                                            @endphp
                                                            <option value="">Select Option</option>
                                                            @foreach($educations as $education)
                                                            <option value="{{ $education->education }}"
                                                                {{ in_array($education->education,$education_array) ? 'selected' : '' }}>
                                                                {{ $education->education }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Partner Mother Tongue:</label>
                                                        <select class="form-control mt-2 hmborder fill"
                                                            name="partner_mothertongue">
                                                            <option value="">Select Option</option>
                                                            @foreach($mothertongues as $mothertongue)
                                                            <option value="{{ $mothertongue->mother_tongue }}"
                                                                {{ $mothertongue->mother_tongue == $member->partner_mothertongue ? 'selected' : '' }}>
                                                                {{ $mothertongue->mother_tongue }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Partner Annual Income from:</label>
                                                        <select class="form-control mt-2 hmborder fill"
                                                            name="partner_annual_income_from"
                                                            id="partner_annual_income_from">
                                                            <option value="">Select Option</option>e
                                                            @foreach($annualincomes as $annualincome)
                                                            <option value="{{ $annualincome->annual_income }}"
                                                                {{ $annualincome->annual_income == $member->partner_annual_income_from ? 'selected' : '' }}>
                                                                {{ $annualincome->annual_income }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Partner Annual Income to:</label>
                                                        <select class="form-control mt-2 hmborder fill"
                                                            name="partner_annual_income_to"
                                                            id="partner_annual_income_to">
                                                            <option value="">Select Option</option>
                                                            @foreach($annualincomes as $annualincome)
                                                            <option value="{{ $annualincome->annual_income }}"
                                                                {{ $annualincome->annual_income == $member->partner_annual_income_to ? 'selected' : '' }}>
                                                                {{ $annualincome->annual_income }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div id="income-error" style="color: red; display: none;">
                                                            Partner Annual Income To must be greater than Partner Annual
                                                            Income From.</div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label>About Partner</label>
                                                        <textarea class="form-control no-numbers mt-2"
                                                            id="about_partner"
                                                            name="about_my_partner">{{ $member->about_my_partner }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Misc</h5>
                                        </div>
                                        <div class="card-block">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Promoted</label>
                                                        <select class="form-control mt-2 hmborder fill" id="promoted"
                                                            name="promoted">
                                                            <option></option>
                                                            <option value="Yes"
                                                                {{ $member->promoted == 'Yes' ? 'selected' : '' }}>Yes
                                                            </option>
                                                            <option value="No"
                                                                {{ $member->promoted == 'No' ? 'selected' : '' }}>No
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>Referral Code</label><span class="req-star"></span>
                                                        <input type="text" class="form-control mt-2" id="referral_code"
                                                            name="referral_code" value="{{ $member->referral_code }}" />
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group">
                                                        <label for="name">Profile Hide:</label>
                                                        <select class="form-control mt-2 hmborder" name="profile_hide"
                                                            id="profile_hide">
                                                            <option value="yes"
                                                                {{ $member->profile_hide == 'yes' ? 'selected' : '' }}>
                                                                Yes</option>
                                                            <option value=" "
                                                                {{ $member->profile_hide == '' ? 'selected' : '' }}>
                                                                No</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-sm-6">
                                                    <div class="border-checkbox-section" style="margin-top:34px">
                                                        <div class="border-checkbox-group border-checkbox-group-danger">
                                                            <input class="form-label border-checkbox" type="checkbox"
                                                                id="checkbox0" value="Verified" name="member_type"
                                                                {{ $member->member_type == "Verified" ? 'checked' : ''}}>
                                                            <label class="border-checkbox-label" for="checkbox0">Is
                                                                Verified</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-sm-6">
                                                    <div class="border-checkbox-section" style="margin-top:34px">
                                                        <div
                                                            class="border-checkbox-group border-checkbox-group-success">
                                                            <input class="form-label border-checkbox" type="checkbox"
                                                                id="checkbox1" value="Trusted" name="is_trusted"
                                                                {{ $member->is_trusted == "Trusted" ? 'checked' : ''}}>
                                                            <label class="border-checkbox-label" for="checkbox1">Is
                                                                Trusted</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Remarks</h5>
                                        </div>
                                        <div class="card-block">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>#1</label>
                                                        <input type="text" class="form-control" name="remark[]">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>#2</label>
                                                        <input type="text" class="form-control" name="remark[]">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>#3</label>
                                                        <input type="text" class="form-control" name="remark[]">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>#4</label>
                                                        <input type="text" class="form-control" name="remark[]">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>#5</label>
                                                        <input type="text" class="form-control" name="remark[]">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12 col-sm-12">
                                                    <div class="form-group">
                                                        <label>#6</label>
                                                        <input type="text" class="form-control" name="remark[]">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                        </div>
                                        <div class="text-center m-t-20">
                                            <button class="btn btn-primary">Save Member</button>
                                        </div>
                                    </div>
                                </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @if(session('member_success'))
        <script>
        setTimeout(function() {
            // Close the current window
            window.close();
            // Move focus to the parent or left window
            if (window.opener) {
                window.opener.focus(); // Focus the parent window
            }
        }, 2000);
        </script>
        @endif
        <script>
        $(document).ready(function() {
            $("#birth_date").flatpickr();
            $('#birth_time').flatpickr({
                enableTime: true,
                noCalendar: true,
                enableSeconds: true,
                dateFormat: "H:i:S"
            });
            $('#plan_activation_date').flatpickr();
            $(document).on('change', '#country', function() {
                var id = $(this).val();
                if (id) {
                    $.ajax({
                        type: "GET",
                        url: "{{url('admin/state')}}?id=" + id,
                        success: function(res) {
                            if (res) {
                                $("#state").empty();
                                $("#state").append('<option>Select State</option>');
                                $.each(res, function(index, item) {
                                    $("#state").append('<option value="' + item
                                        .name +
                                        '">' +
                                        item.name + '</option>');
                                });
                            } else {
                                $("#state").empty();
                            }
                        }
                    });
                }
            });
            $(document).on('change', '#state', function() {
                var id = $(this).val();
                if (id) {
                    $.ajax({
                        type: "GET",
                        url: "{{url('admin/city')}}?id=" + id,
                        success: function(res) {
                            if (res) {
                                $("#city").empty();
                                $("#city").append('<option>Select City</option>');
                                $.each(res, function(index, item) {
                                    $("#city").append('<option value="' + item.name +
                                        '">' +
                                        item.name + '</option>');
                                });
                            } else {
                                $("#state").empty();
                            }
                        }
                    });
                }
            });
        });
        function myfunction() {
            var test = document.getElementById("having_child");
            var havec = document.getElementById("have_child");
            var test2 = document.getElementById("no_of_child");
            var test3 = document.getElementById("no_child");
            var xyz = $('#marital_status').find(':selected').val();
            if (xyz === "Widow" || xyz === "Divorcee" || xyz === "Separated" || xyz === "Widow/Widower") {
                test.style.display = "block";
                havec.style.display = "block";
            } else {
                test.style.display = "none";
                havec.style.display = "none";
            }
            if (xyz == "Never Married") {
                test2.style.display = "none";
                test3.style.display = "none";
            }
        }
        function myfunction2() {
            var test = document.getElementById("no_of_child");
            var test2 = document.getElementById("no_child");
            var xyz = $('#having_child').find(':selected').val();
            if (xyz === "yes") {
                test.style.display = "block";
                test2.style.display = "block";
            } else {
                test.style.display = "none";
                test2.style.display = "none";
            }
        }
        function myFunction3() {
            var test = document.getElementById("explain_dis");
            var xyz = $('#any_disability').find(':selected').val();
            if (xyz === "Yes") {
                test.style.display = "block";
            } else {
                test.style.display = "none";
            }
        }
        document.querySelectorAll(".drop-zone__input").forEach((inputElement) => {
            const dropZoneElement = inputElement.closest(".drop-zone");
            dropZoneElement.addEventListener("click", (e) => {
                inputElement.click();
            });
            inputElement.addEventListener("change", (e) => {
                if (inputElement.files.length) {
                    updateThumbnail(dropZoneElement, inputElement.files[0]);
                }
            });
            dropZoneElement.addEventListener("dragover", (e) => {
                e.preventDefault();
                dropZoneElement.classList.add("drop-zone--over");
            });
            ["dragleave", "dragend"].forEach((type) => {
                dropZoneElement.addEventListener(type, (e) => {
                    dropZoneElement.classList.remove("drop-zone--over");
                });
            });
            dropZoneElement.addEventListener("drop", (e) => {
                e.preventDefault();
                if (e.dataTransfer.files.length) {
                    inputElement.files = e.dataTransfer.files;
                    updateThumbnail(dropZoneElement, e.dataTransfer.files[0]);
                }
                dropZoneElement.classList.remove("drop-zone--over");
            });
        });
        /**
         * Updates the thumbnail on a drop zone element.
         *
         * @param {HTMLElement} dropZoneElement
         * @param {File} file
         */
        function updateThumbnail(dropZoneElement, file) {
            let thumbnailElement = dropZoneElement.querySelector(".drop-zone__thumb");
            // First time - remove the prompt
            if (dropZoneElement.querySelector(".drop-zone__prompt")) {
                dropZoneElement.querySelector(".drop-zone__prompt").remove();
            }
            // First time - there is no thumbnail element, so lets create it
            if (!thumbnailElement) {
                thumbnailElement = document.createElement("div");
                thumbnailElement.classList.add("drop-zone__thumb");
                dropZoneElement.appendChild(thumbnailElement);
            }
            thumbnailElement.dataset.label = file.name;
            // Show thumbnail for image files
            if (file.type.startsWith("image/")) {
                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = () => {
                    thumbnailElement.style.backgroundImage = `url('${reader.result}')`;
                };
            } else {
                thumbnailElement.style.backgroundImage = null;
            }
        }
        function isNumberKey(event) {
            const charCode = event.which || event.keyCode;
            if (charCode >= 48 && charCode <= 57 || charCode === 8) {
                return true;
            }
            return false;
        }
        $('.no-numbers').on('keypress', function(e) {
            const charCode = e.which || e.keyCode;
            if (charCode >= 48 && charCode <= 57) {
                e.preventDefault();
            }
        });
        document.getElementById('partner_age_from').addEventListener('input', function() {
            const age = this.value;
            const errorDiv = document.getElementById('age-error');
            if (age < 18) {
                errorDiv.style.display = 'block';
            } else {
                errorDiv.style.display = 'none';
            }
        });
        function validateAge() {
            const ageFrom = parseInt(document.getElementById('partner_age_from').value);
            const ageTo = parseInt(document.getElementById('partner_age_to').value);
            const errorDiv = document.getElementById('age-to-error');
            if (ageTo <= ageFrom) {
                errorDiv.style.display = 'block';
            } else {
                errorDiv.style.display = 'none';
            }
        }
        document.getElementById('partner_age_from').addEventListener('input', validateAge);
        document.getElementById('partner_age_to').addEventListener('input', validateAge);
        function validateHeight() {
            const heightFrom = parseInt(document.getElementById('partner_height_from').value);
            const heightTo = parseInt(document.getElementById('partner_height_to').value);
            const errorDiv = document.getElementById('height-error');
            if (heightTo <= heightFrom && heightTo !== "") {
                errorDiv.style.display = 'block';
            } else {
                errorDiv.style.display = 'none';
            }
        }
        document.getElementById('partner_height_from').addEventListener('change', validateHeight);
        document.getElementById('partner_height_to').addEventListener('change', validateHeight);
        function validateIncome() {
            const incomeFrom = parseInt(document.getElementById('partner_annual_income_from').value);
            const incomeTo = parseInt(document.getElementById('partner_annual_income_to').value);
            const errorDiv = document.getElementById('income-error');
            if (incomeTo <= incomeFrom && incomeTo !== "") {
                errorDiv.style.display = 'block';
            } else {
                errorDiv.style.display = 'none';
            }
        }
        document.getElementById('partner_annual_income_from').addEventListener('change', validateIncome);
        document.getElementById('partner_annual_income_to').addEventListener('change', validateIncome);
        $(document).ready(function() {
            setTimeout(function() {
                $('.select2-container--default').css('width', '100%');
            }, 2000);
        });
        $(document).on('change', '#religion', function() {
            var id = $('#religion option:selected').val();
            if (id) {
                $.ajax({
                    type: "GET",
                    url: "{{url('admin/getCasts')}}?religion=" + id,
                    success: function(res) {
                        if (res) {
                            $("#cast").empty();
                            $("#cast").append('<option>Select Cast</option>');
                            $.each(res, function(index, item) {
                                $("#cast").append('<option value="' + item.cast +
                                    '">' +
                                    item.cast + '</option>');
                            });
                        } else {
                            $("#cast").empty();
                        }
                    }
                });
            }
        });
        </script>
        @endsection