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
<link rel="stylesheet" type="text/css" href="{{ asset('assets/files/bower_components/bootstrap-multiselect/css/bootstrap-multiselect.css')}}" />
 <link rel="stylesheet" type="text/css" href="{{ asset('assets/files/bower_components/multiselect/css/multi-select.css')}}" />
<div class="pcoded-content">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    <div class="row">
                        <form action="{{route('store-member') }}" method="POST" autocomplete="off">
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
                                                        <option value="{{ $profilecreatedfor->value }}">
                                                            {{ $profilecreatedfor->title }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Name</label><span class="text-danger"><sup>*</sup></span>
                                                    <input type="text" class="form-control no-numbers mt-2" id="full_name"
                                                        name="full_name" required placeholder="Enter Full Name" />
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Email</label><span class="text-danger"><sup>*</sup></span>
                                                    <input type="email" placeholder="Enter Email Address"
                                                        class="form-control mt-2" id="email" name="email" required autocomplete="off"/>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Mobile Number</label><span
                                                        class="text-danger"><sup>*</sup></span>
                                                    <input type="text" placeholder="Enter Mobile Number"
                                                        class="form-control mt-2" pattern="[0-9]{1,13}" onkeypress="return isNumberKey(event)" maxlength="13" id="phone" name="mobile_number" required />
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Password</label><span class="text-danger"><sup>*</sup></span>
                                                    <input type="password" class="form-control mt-2" id="password"
                                                        name="password" placeholder="Enter Password" required />
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">Gender:<span
                                                        class="text-danger"><sup>*</sup></span></label>
                                                    <select class="form-control mt-2 hmborder" name="gender"
                                                        id="gender" required>
                                                        <option value="">Select Option</option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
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
                                                        <option value="{{ $height->height_value }}">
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
                                                        name="birth_time" required placeholder="Time of Birth" />
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Birth Date</label><span
                                                        class="text-danger"><sup>*</sup></span>
                                                    <input type="text" class="form-control mt-2" id="birth_date"
                                                        name="birth_date" required placeholder="Date of Birth" />
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Birth Place</label>
                                                    <input type="text" class="form-control no-numbers mt-2" id="birth_place"
                                                        name="birth_place" placeholder="Enter Birth Place">
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Whatsapp Number</label>
                                                    <input type="text" class="form-control mt-2" id="whatsapp_number"
                                                        name="whatsapp_number" pattern="[0-9]{1,13}" onkeypress="return isNumberKey(event)" maxlength="13" placeholder="Enter Whatsapp Number">
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Alternate Whatsapp Number</label>
                                                    <input type="text" class="form-control mt-2"
                                                        id="alternate_whatapp_number"  pattern="[0-9]{1,13}" onkeypress="return isNumberKey(event)" maxlength="13" name="alternate_number"
                                                        placeholder="Alternate whatsapp number">
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">Country Living in :</label>
                                                    <select class="form-control mt-2 hmborder" name="country"
                                                        id="country">
                                                        <option value="">Select Option</option>
                                                        @foreach($countries as $country)
                                                        <option value="{{ $country->name }}" pid="{{ $country->name }}" >{{ $country->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">State Living In:</label>
                                                    <select class="form-control mt-2 hmborder" name="state" id="state">
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">City Living In:</label>
                                                    <select class="form-control mt-2 hmborder" name="city" id="city">
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Address Living In</label><span
                                                        class="text-danger"><sup>*</sup></span>
                                                    <input type="text" class="form-control mt-2 no-numbers" id="address"
                                                        name="address_living_in" required placeholder="Enter Your address" />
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
                                                        <option value="{{ $education->education }}">{{ $education->education }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">Employed In:</label>
                                                    <select class="form-control mt-2 hmborder fill" name="employed_in"
                                                        id="employed_in">
                                                        <option value="">Select Option</option>e
                                                        @foreach($employers as $employer)
                                                        <option value="{{ $employer->employer }}">{{ $employer->employer }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">Occupation:</label>
                                                    <select class="form-control mt-2 hmborder fill" name="occupation"
                                                        id="occupation">
                                                        <option value="">Select Option</option>e
                                                        @foreach($occupations as $occupation)
                                                        <option value="{{ $occupation->occupation }}">
                                                            {{ $occupation->occupation }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">Annual Income:</label>
                                                    <select class="form-control mt-2 hmborder fill" name="annual_income"
                                                        id="annual_income">
                                                        <option value="">Select Option</option>e
                                                        @foreach($annualincomes as $annualincome)
                                                        <option value="{{ $annualincome->annual_income }}">
                                                            {{ $annualincome->annual_income }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">Designation:</label>
                                                    <input type="text" class="form-control mt-2 no-numbers" id="designation"
                                                        name="designation">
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
                                                        <option value="{{ $mothertongue->mother_tongue }}">
                                                            {{ $mothertongue->mother_tongue }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">Religion:</label>
                                                    <select class="form-control mt-2 hmborder fill"
                                                        name="religion" id="religion">
                                                        <option value="">Select Option</option>
                                                        @foreach($religions as $religion)
                                                        <option value="{{ $religion->religion }}" >{{ $religion->religion }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">Cast:</label>
                                                    <select class="form-control mt-2 hmborder fill"
                                                        name="cast" id="cast">
                                                        
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <label>Manglik</label><span class="req-star"></span>
                                                <select class="form-control mt-2 hmborder fill" id="manglik"
                                                    name="manglik">
                                                    <option>Select Option</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <label>Horoscope Needed</label>
                                                <select class="form-control mt-2 hmborder fill" id="horoscope_needed"
                                                    name="horoscope_needed">
                                                    <option>Select Option</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <label>Marital Status</label>
                                                <select class="form-control mt-2 hmborder fill" id="marital_status"
                                                    name="marital_status" onchange="myfunction()">
                                                    <option>Select Option</option>
                                                    @foreach($maritalstatus as $mstatus)
                                                    <option value="{{ $mstatus->marital_status }}">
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
                                                style="display:none">
                                                <label>No. of Child</label>
                                                <select class="form-control mt-2 hmborder fill" id="no_of_child"
                                                    name="no_of_child" style="display:none">
                                                    <option value="0"></option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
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
                                                    <option value="A+">A+</option>
                                                    <option value="A-">A-</option>
                                                    <option value="B+">B+</option>
                                                    <option value="B-">B-</option>
                                                    <option value="O+">O+</option>
                                                    <option value="O-">O-</option>
                                                    <option value="AB+">AB+</option>
                                                    <option value="AB-">AB-</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Gotra:</label>
                                                    <input type="text" class="form-control no-numbers mt-2" id="gotra" name="gotra"
                                                        placeholder="Gotra">
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>About My education</label>
                                                    <textarea class="form-control no-numbers mt-2" id="about_my_education"
                                                        name="about_my_education"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>About My Career</label>
                                                    <textarea class="form-control no-numbers mt-2" id="about_my_career"
                                                        name="about_my_career"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Any Other Qualification</label>
                                                    <textarea class="form-control no-numbers mt-2" id="any_other_qualification"
                                                        name="any_other_qualification"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Oraganization Name</label>
                                                    <input type="text" class="form-control no-numbers" id="organization_name"
                                                        name="organization_name" />
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Job Location</label>
                                                    <input type="text" class="form-control no-numbers" id="job_location"
                                                        name="job_location" />
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <label>Any Disability</label>
                                                <select class="form-control mt-2 hmborder fill" id="any_disability"
                                                    onchange="myFunction3()">
                                                    <option>Select Option</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 col-sm-12" id="explain_dis" style="display:none">
                                                <div class="form-group">
                                                    <label>Explain Disability</label>
                                                    <textarea class="form-control no-numbers" name="any_disability"></textarea>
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
                                                    <select class="form-control  mt-2 hmborder fill" id="family_status"
                                                        name="family_status">
                                                        <option></option>
                                                        <option value="Rich">Rich</option>
                                                        <option value="Upper Middle Class">Upper Middle Class</option>
                                                        <option value="Middle Class">Middle Class</option>
                                                        <option value="Lower Middle Class">Lower Middle Class</option>
                                                        <option value="Poor Family">Poor Family</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>Family Type</label><span class="req-star"></span>
                                                    <select class="form-control mt-2 hmborder fill" id="family_type"
                                                        name="family_type">
                                                        <option></option>
                                                        <option value="Joint">Joint</option>
                                                        <option value="Nuclear">Nuclear</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>Father Name</label><span class="req-star"></span>
                                                    <input type="text" class="form-control no-numbers" id="father_name"
                                                        name="father_name" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>Father Occupation</label><span class="req-star"></span>
                                                    <input type="text" class="form-control no-numbers" id="father_occupation"
                                                        name="father_occupation" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>Mother Name</label><span class="req-star"></span>
                                                    <input type="text" class="form-control no-numbers" id="mother_name"
                                                        name="mother_name" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>Mother Occupation</label><span class="req-star"></span>
                                                    <input type="text" class="form-control no-numbers" id="mother_occupation"
                                                        name="mother_occupation" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>No of Brothers</label><span class="req-star"></span>
                                                    <input type="number" maxlength="2" class="form-control" id="no_of_brothers"
                                                        name="no_of_brothers" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>No of Sisters</label><span class="req-star"></span>
                                                    <input type="number"  maxlength="2" class="form-control" id="no_of_sisters"
                                                        name="no_of_sisters" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>Married Brothers</label><span class="req-star"></span>
                                                    <input type="number" maxlength="2" class="form-control" id="married_brothers"
                                                        name="married_brothers" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>Married Sisters</label><span class="req-star"></span>
                                                    <input type="number" maxlength="2" class="form-control" id="married_sisters"
                                                        name="married_sisters" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>About Family</label><span class="req-star"></span>
                                                    <textarea id="about_family" name="about_family "
                                                        class="form-control no-numbers"></textarea>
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
                                                        <option value="veg">Veg</option>
                                                        <option value="non veg">Non Veg</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <label>Is Smoking</label>
                                                <select class="form-control mt-2 hmborder fill" id="is_smoking"
                                                    name="is_smoking">
                                                    <option></option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <label>Is Drinking</label>
                                                <select class="form-control mt-2 hmborder fill" id="is_drinking"
                                                    name="is_drinking">
                                                    <option></option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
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
                                                <select class="form-select js-example-basic-multiple col-sm-12 hmborder mt-2" id="looking_for"
                                                    name="looking_for[]"  multiple="multiple">
                                                    <option>Select Option</option>
                                                    @foreach($maritalstatus as $mstatus)
                                                    <option value="{{ $mstatus->marital_status }}">
                                                        {{ $mstatus->marital_status }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>Partner Age From</label><span class="req-star"></span>
                                                    <input type="number" maxlength="2" class="form-control mt-2" min="18" id="partner_age_from"
                                                        name="partner_age_from" />
                                                    <div id="age-error" style="color: red; display: none;">Age must be at least 18.</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>Partner Age To</label><span class="req-star"></span>
                                                    <input type="number" maxlength="2" class="form-control mt-2" id="partner_age_to"
                                                        name="partner_age_to" />
                                                    <div id="age-to-error" style="color: red; display: none;">Age To must be greater than Age From.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">Partner Country :</label>
                                                    <select
                                                        class="form-select js-example-basic-multiple col-sm-12 hmborder mt-2"
                                                        id="partner_country"
                                                        name="partner_country[]"  multiple="multiple">
                                                        <option value="">Select Option</option>
                                                        @foreach($countries as $country)
                                                        <option value="{{ $country->name }}">{{ $country->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">Partner Religion :</label>
                                                    <select
                                                        class="form-select js-example-basic-multiple col-sm-12 hmborder mt-2"
                                                        id="partner_religion"
                                                        name="partner_religion[]"  multiple="multiple">
                                                        <option value="">Select Option</option>
                                                        @foreach($religions as $religion)
                                                        <option value="{{ $religion->religion }}">{{ $religion->religion }}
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
                                                        id="partner_cast" name="partner_cast[]"  multiple="multiple">
                                                        <option value="">Select Option</option>
                                                        @foreach($casts as $cast)
                                                        <option value="{{ $cast->cast }}">{{ $cast->cast }}</option>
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
                                                        <option value="{{ $height->height_value }}">
                                                            {{ $height->height_value }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">Partner Height To:</label>
                                                    <select class="form-control mt-2 hmborder" name="partner_height_to"
                                                        id="partner_height_to">
                                                        <option value="">Select Option</option>
                                                        @foreach($heights as $height)
                                                        <option value="{{ $height->height_value }}">
                                                            {{ $height->height_value }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    <div id="height-error" style="color: red; display: none;">Partner Height To must be greater than Partner Height From.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">Partner Education:</label>
                                                    <select class="form-select js-example-basic-multiple col-sm-12 hmborder mt-2"
                                                        name="partner_education[]" id="partner_education" multiple="multiple">
                                                        <option value="">Select Option</option>
                                                        @foreach($educations as $education)
                                                        <option value="{{ $education->education }}">{{ $education->education }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">Partner Mother Tongue:</label>
                                                    <select class="form-select js-example-basic-multiple col-sm-12 hmborder mt-2"
                                                        name="partner_mother_tongue[]" multiple="multiple">
                                                        <option value="">Select Option</option>
                                                        @foreach($mothertongues as $mothertongue)
                                                        <option value="{{ $mothertongue->mother_tongue }}">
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
                                                        <option value="{{ $annualincome->annual_income }}">
                                                            {{ $annualincome->annual_income }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label for="name">Partner Annual Income to:</label>
                                                    <select class="form-control mt-2 hmborder fill"
                                                        name="partner_annual_income_to" id="partner_annual_income_to">
                                                        <option value="">Select Option</option>e
                                                        @foreach($annualincomes as $annualincome)
                                                        <option value="{{ $annualincome->annual_income }}">
                                                            {{ $annualincome->annual_income }}</option>
                                                        @endforeach
                                                    </select>
                                                    <div id="income-error" style="color: red; display: none;">Partner Annual Income To must be greater than Partner Annual Income From.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>About Partner</label>
                                                    <textarea class="form-control no-numbers mt-2" id="about_partner"
                                                        name="about_my_partner"></textarea>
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
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>Referral Code</label><span class="req-star"></span>
                                                    <input type="text" class="form-control mt-2" id="referral_code"
                                                        name="referral_code" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>Set Profile View Count (If Necessary)</label><span
                                                        class="req-star"></span>
                                                    <input type="text" class="form-control mt-2"
                                                        name="profile_view_count" autocomplete="off" />
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-6">
                                                <div class="border-checkbox-section" style="margin-top:34px">
                                                    <div class="border-checkbox-group border-checkbox-group-danger">
                                                        <input class="form-label border-checkbox" type="checkbox"
                                                            id="checkbox0" name="is_verified">
                                                        <label class="border-checkbox-label" for="checkbox0">Is
                                                            Verified</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-6">
                                                <div class="border-checkbox-section" style="margin-top:34px">
                                                    <div class="border-checkbox-group border-checkbox-group-success">
                                                        <input class="form-label border-checkbox" type="checkbox"
                                                            id="checkbox1" name="is_trusted">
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
                                        <h5>Profile View Rate</h5>
                                    </div>
                                    <div class="card-block">
                                        <div class="row">
                                            <div class="col-md-4">
                                                From
                                            </div>
                                            <div class="col-md-4">
                                                To
                                            </div>
                                            <div class="col-md-4">
                                                Price
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 mb-2">
                                                <select name="range_from[]" class="form-control hmborder mt-2">
                                                    <option selected disabled>Choose you option</option>
                                                    <option value="1">1</option>
                                                    <option value="21">21</option>
                                                    <option value="51">51</option>
                                                    <option value="101">101</option>
                                                    <option value="201">201</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <select name="range_to[]" class="form-control mt-2 hmborder">
                                                    <option selected disabled>Choose you option</option>
                                                    <option value="20">20</option>
                                                    <option value="50">50</option>
                                                    <option value="100">100</option>
                                                    <option value="200">200</option>
                                                    <option value="1000">1000</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <input type="number" name="price[]" class="form-control"
                                                    placeholder="Enter Amount">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 mb-2">
                                                <select name="range_from[]" class="form-control  mt-2 hmborder">
                                                    <option selected disabled>Choose you option</option>
                                                    <option value="1">1</option>
                                                    <option value="21">21</option>
                                                    <option value="51">51</option>
                                                    <option value="101">101</option>
                                                    <option value="201">201</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <select name="range_to[]" class="form-control  mt-2 hmborder">
                                                    <option selected disabled>Choose you option</option>
                                                    <option value="20">20</option>
                                                    <option value="50">50</option>
                                                    <option value="100">100</option>
                                                    <option value="200">200</option>
                                                    <option value="1000">1000</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <input type="number" name="price[]" class="form-control"
                                                    placeholder="Enter Amount">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 mb-2">
                                                <select name="range_from[]" class="form-control  mt-2 hmborder">
                                                    <option selected disabled>Choose you option</option>
                                                    <option value="1">1</option>
                                                    <option value="21">21</option>
                                                    <option value="51">51</option>
                                                    <option value="101">101</option>
                                                    <option value="201">201</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <select name="range_to[]" class="form-control  mt-2 hmborder">
                                                    <option selected disabled>Choose you option</option>
                                                    <option value="20">20</option>
                                                    <option value="50">50</option>
                                                    <option value="100">100</option>
                                                    <option value="200">200</option>
                                                    <option value="1000">1000</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <input type="number" name="price[]" class="form-control"
                                                    placeholder="Enter Amount">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 mb-2">
                                                <select name="range_from[]" class="form-control  mt-2 hmborder">
                                                    <option selected disabled>Choose you option</option>
                                                    <option value="1">1</option>
                                                    <option value="21">21</option>
                                                    <option value="51">51</option>
                                                    <option value="101">101</option>
                                                    <option value="201">201</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <select name="range_to[]" class="form-control  mt-2 hmborder">
                                                    <option selected disabled>Choose you option</option>
                                                    <option value="20">20</option>
                                                    <option value="50">50</option>
                                                    <option value="100">100</option>
                                                    <option value="200">200</option>
                                                    <option value="1000">1000</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <input type="number" name="price[]" class="form-control"
                                                    placeholder="Enter Amount">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 mb-2">
                                                <select name="range_from[]" class="form-control  mt-2 hmborder">
                                                    <option selected disabled>Choose you option</option>
                                                    <option value="1">1</option>
                                                    <option value="21">21</option>
                                                    <option value="51">51</option>
                                                    <option value="101">101</option>
                                                    <option value="201">201</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <select name="range_to[]" class="form-control mt-2 hmborder">
                                                    <option selected disabled>Choose you option</option>
                                                    <option value="20">20</option>
                                                    <option value="50">50</option>
                                                    <option value="100">100</option>
                                                    <option value="200">200</option>
                                                    <option value="1000">1000</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <input type="number" name="price[]" class="form-control mt-1"
                                                    placeholder="Enter Amount">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center m-t-20">
                                <button class="btn btn-primary">Save Member</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    // $("#birth_date").flatpickr();
    const today = new Date();
    today.setFullYear(today.getFullYear() - 18);
    flatpickr("#birth_date", {
        maxDate: today,
    });
    $('#birth_time').flatpickr({
        enableTime: true,
        noCalendar: true,
        enableSeconds: true,
        dateFormat: "H:i:S"
    });
    $('#plan_activation_date').flatpickr();
    $(document).on('change', '#country', function() {
        var id = $('#country option:selected').attr('pid');
        if (id) {
            $.ajax({
                type: "GET",
                url: "{{url('admin/state')}}?id=" + id,
                success: function(res) {
                    if (res) {
                        $("#state").empty();
                        $("#state").append('<option>Select State</option>');
                        $.each(res, function(index, item) {
                            $("#state").append('<option sid="'+ item.name +'" value="' + item.name +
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
        var id = $('#state option:selected').attr('sid');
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
function isNumberKey(event) {
    const charCode = event.which || event.keyCode;
    if (charCode >= 48 && charCode <= 57 || charCode === 8) {
        return true;
    }
    return false;
}
$('.no-numbers').on('keypress', function (e) {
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
    const heightFrom = document.getElementById('partner_height_from').value;
    console.log(heightFrom);
    const heightTo = document.getElementById('partner_height_to').value;
    console.log(heightTo);
    const errorDiv = document.getElementById('height-error');
    if (heightTo >= heightFrom && heightTo !== "") {
        errorDiv.style.display = 'block';
    } else {
        errorDiv.style.display = 'none';
    }
}
document.getElementById('partner_height_from').addEventListener('change', validateHeight);
document.getElementById('partner_height_to').addEventListener('change', validateHeight);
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
 $('#partner_age_from, #partner_age_to').on('keyup', function () {
    var value = $(this).val();
    if (!/^\d{0,2}$/.test(value)) {
      $(this).val(value.slice(0, 2)); // Limit input to 2 digits
    }
 });
 
$(document).ready(function () {
  $('#no_of_brothers, #no_of_sisters, #married_brothers, #married_sisters').on('keyup', function () {
    var value = $(this).val();
    if (!/^\d{0,1}$/.test(value)) {
      $(this).val(value.slice(0, 1)); 
    }
  });
});
$(document).ready(function(){
    setTimeout(function() {
        $('.select2-container--default').css('width','100%');
    }, 2000);
    
})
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