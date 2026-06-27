<link rel="stylesheet" type="text/css"
    href="{{ asset('assets/files/bower_components/bootstrap/css/bootstrap.min.css') }}">
<script type="text/javascript" src="{{ asset('assets/files/bower_components/jquery/js/jquery.min.js') }}"></script>
<style>
.profile-vbox-print-caption {
    display: block;
    font-size: 14px;
    color: #000;
   
    padding: 10px;
    border-radius: 6px;
}

.profile-vbox-print {
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 10px;
    margin-top: 20px;
}


</style>

<div class="container">
    <div class="section">

        <div class="row">
            <div class="col-sm-6">
                <div class="profile-vbox-print">
                    @if($member->photo != '')
                    <img class="img-fluid w-100" src="https://himrishtey.com/photos/photo/{{ $member->photo }}">
                    @else
                    @if($member->gender == 'Male')
                    <img src="https://himrishtey.com/photos/photo/boy.jpg">
                    @else
                    <img src="https://himrishtey.com/photos/photo/girl.jpg">
                    @endif
                    @endif
                </div>
            </div>
            <div class="col-sm-6">
                <div class="profile-vbox-print">
                    <span class="profile-vbox-print-caption"><i class="fa fa-address-card" aria-hidden="true"></i>
                        Basic Details</span>
                    <p><b>Profile ID:</b> {{ $member->profile_id }}<br>
                        <b>Wallet Coins:</b> {{ $member->username }} &nbsp; Coins<br>
                        <b>Password:</b> {{ md5($member->password) }}<br>
                        <b>Name : </b>{{ $member->full_name }}<br>
                        <b>Birth Date Time: </b>{{ $member->birth_date_time }}<br>
                        <b>Age</b>{{ \Carbon\Carbon::parse($member->birth_date_time)->diff(\Carbon\Carbon::now())->format('%y years, %m months') }}
                        <b>Height:</b> {{ $member->height }}<br>
                        <b>Gender:</b> {{ $member->gender }}<br>
                        <b>Birth Place: </b>{{ $member->birth_place }}<br>
                        <b>Profile Created By :</b>@if($member->profile_created_for == 'Son' ||
                        $member->profile_created_for ==
                        'Daughter')
                        Parents
                        @elseif($member->profile_created_for == 'Self')
                        Self
                        @elseif($member->profile_created_for == 'Relative')
                        Relative
                        @elseif($member->profile_created_for == 'Brother' || $member->profile_created_for ==
                        'Sister')
                        Sibling
                        @elseif($member->profile_created_for == 'Friend')
                        Friend
                        @else
                        Client (Marriage bureau)
                        @endif

                    </p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-6">
                <div class="profile-vbox-print">
                    <span class="profile-vbox-print-caption"><i class="fa fa-user" aria-hidden="true"></i> Contact
                        Details</span>
                    <p><b>Mobile Number:</b> {{ $member->mobile_number}}<br>
                        <b>EMail:</b> {{ $member->email}}<br>
                        <b>WhatsApp Number:</b> {{ $member->whatsapp_number}}<br>
                        <b>Alternate Number:</b> {{ $member->alternate_number}}<br>
                        <b>Address:</b> {{ $member->address_living_in}}
                    </p>
                </div>
                <div class="profile-vbox-print">
                    <span class="profile-vbox-print-caption"><i class="fa fa-user" aria-hidden="true"></i> About
                        Me</span>
                    <p>
                        <b>Marital Status: </b> {{ $member->marital_status}}<br>
                        @if($member->no_of_child <> 0 )
                            <b>Number Of children : </b>{{ $member->no_of_child}} <br>
                            @endif
                            <b>Blood Group : </b> {{ $member->blood_group}} <br>
                            <b>Any Disability:</b> {{ $member->any_disability}}
                            <b>About Me:</b> {{ $member->about_me}}<br>
                            <b>Diet:</b> {{ $member->diet}}<br>
                            <b>Smoking:</b> {{ $member->is_smoking}}<br>
                            <b>Drinking:</b> {{ $member->is_drinking}}<br>
                    </p>
                </div>
                <div class="profile-vbox-print">
                    <span class="profile-vbox-print-caption"><i class="fa fa-globe" aria-hidden="true"></i> Religious
                        Information</span>
                    <p>
                        <b>Religion:</b> {{ $member->religion }} <br>
                        <b>Mother Tongue:</b> {{ $member->mother_tongue }} <br>
                        <b>Cast: </b>{{ $member->cast }} ({{ $member->sub_cast }} )<br>
                        <b>Gotra:</b> {{ $member->gotra }} <br>
                        <b>Manglik:</b> {{ $member->manglik }} <br>
                        <b>Marital Status: </b>{{ $member->marital_status }} <br>
                        <b>Native Place:</b>{{ $member->native_place }}
                    </p>
                </div>
                <div class="profile-vbox-print">
                    <span class="profile-vbox-print-caption"><i class="fa fa-map-marker" aria-hidden="true"></i> Local
                        Information</span>
                    <p>
                        <b>Country: </b>{{ $member->country_living_in }} <br>
                        <b>State: </b> {{ $member->state_living_in }} <br>
                        <b>City: </b> {{ $member->city_living_in }} <br>
                        <b>Address: </b> {{ $member->address_living_in }} <br>
                    </p>
                </div>
                <div class="profile-vbox-print">
                    <span class="profile-vbox-print-caption"><i class="fa fa-graduation-cap" aria-hidden="true"></i>
                        Education / Profession Information</span>
                    <p>
                        <b>Education: </b>{{ $member->education }} <br>
                        <b>Employed In:</b> {{ $member->employed_in }} <br>
                        <b>Occupation:</b> {{ $member->occupation }} <br>
                        <b>Designation: </b>{{ $member->designation }} <br>
                        <b>Annual Income:</b> {{ $member->annual_income }} <br>
                        <b>Organization:</b> {{ $member->organization_name }} <br>
                        <b>Job Location:</b> {{ $member->job_location }} <br>
                        <b>Any Other Qualification:</b> {{ $member->any_other_qualifications }} <br>
                        <b>About My Education:</b> {{ $member->about_my_education }} <br>
                        <b>About My Career:</b> {{ $member->about_my_career }} <br>
                    </p>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="profile-vbox-print">
                    <span class="profile-vbox-print-caption"><i class="fa fa-users" aria-hidden="true"></i> Family
                        Detail</span>
                    <p>
                        <b>Family Status:</b> {{ $member->family_status }} <br>
                        <b>Family Type:</b> {{ $member->family_type }} <br>
                        <b>Father Name : </b>{{ $member->father_name }} <br>
                        <b>Father Occupation : </b>{{ $member->father_occupation }} <br>
                        <b>Mother Name : </b>{{ $member->mother_name }} <br>
                        <b>Mother Occupation : </b>{{ $member->mother_occupation }} <br>
                        <b>No of Brothers : </b>{{ $member->no_of_brothers }} <br>
                        <b>No of Sisters : </b>{{ $member->no_of_sisters }} <br>
                        <b>Married Brothers : </b>{{ $member->married_brothers }} <br>
                        <b>Married Sisters : </b>{{ $member->married_sisters }} <br>
                        <b>About Family : </b>{{ $member->about_family }}
                    </p>
                </div>
                <div class="profile-vbox-print">
                    <span class="profile-vbox-print-caption"><i class="fa fa-heart" aria-hidden="true"></i> Partner
                        Preference</span>
                    <p>
                        <b>Looking For :</b> {{ $member->looking_for }} <br>
                        <b>Partner Age From :</b> {{ $member->partner_age_from }} <br>
                        <b>Partner Age To :</b> {{ $member->partner_age_to }} <br>
                        <b>Partner Country :</b> {{ $member->partner_country }} <br>
                        <b>Partner Religion :</b> {{ $member->partner_religion }} <br>
                        <b>Partner Mother Tongue :</b> {{ $member->partner_mothertongue }} <br>
                        <b>Partner Cast :</b> {{ $member->partner_cast }} <br>
                        <b>Partner Height From :</b> {{ $member->partner_height_from }} <br>
                        <b>Partner Height To :</b> {{ $member->partner_height_to }} <br>
                        <b>Partner Education :</b> {{ $member->partner_education }} <br>
                        <b>Partner Annual Income :</b> {{ $member->partner_annual_income_from }} -
                        {{ $member->partner_annual_income_to }} <br>
                        <b>Partner State :</b> {{ $member->partner_state }} <br>
                        <b>Partner City :</b> {{ $member->partner_city }} <br>
                        <b>Is Partner Manglik :</b> {{ $member->is_partner_maglik }} <br>
                        <b>Partner Occupation :</b> {{ $member->partner_occupation }} <br>
                        <b>Is Partner Smoking :</b> {{ $member->is_partner_smoking }} <br>
                        <b>Is Partner Drinling :</b> {{ $member->is_partner_drinking }} <br>
                        <b>About My partner:</b> {{ $member->about_my_partner }} <br>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        window.print();
        window.onafterprint = window.close;	
    });
    </script>