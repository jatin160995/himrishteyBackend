
<style>
.profile-vbox {
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 10px;
    margin-top: 20px;
}

.profile-vbox-caption {
    display: block;
    font-size: 14px;
    color: #fff;
    background: #022E5B;
    padding: 10px;
    border-radius: 6px;
}

p {
    line-height: 28px
}
.whtsapp .fab {
    color: #05f143;
    font-size: 26px;
}
.fb-share {
    border-radius: 93%;
    padding: 4px;
}
.fb-share .fab {
    color: #6777ef;
    font-size: 18px;
    padding-left: 9px;
}
.whtsapp1 .fab {
    color: #d72e13;
    font-size: 26px;
}
.mob-whtsapp .fab {
    color: #05f143;
    font-size: 26px;
}
.mobile_whstapp {
     display: none; 
}
@media only screen and (max-width: 576px) {
    .mobile_whstapp {
        display: block !important;
    }
}
@media only screen and (max-width: 576px) {
    .desk_whtsapp {
        display: none;
    }
}
.mr-4{
    margin-right:18px;
}
.ml-4{
    margin-left:18px;
}
</style>
<div class="modal" id="myModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Member Details</h4>
                <div class="row" style="margin-left:120px">
                	<div class="col-md-2 desk_whtsapp mr-4">
                
                		<div class="whtsapp"><a href="https://web.whatsapp.com/send?text=https://himrishtey.com/member_pro.php?uid={{ base64_encode($member->id) }}" target="_blank" data-action="share/whatsapp/share"><i class="fab fa-whatsapp"></i></a></div>
                
                	</div>

                	<div class="col-md-2 mobile_whstapp mr-4">
                
                		<div class="mob-whtsapp"><a href="whatsapp://send?text=https://himrishtey.com/member_pro.php?uid={{ base64_encode($member->id) }}" target="_blank" data-action="share/whatsapp/share"><i class="fab fa-whatsapp"></i></a></div>
                
                	</div>
                
                	<div class="col-md-1 fb-share mr-4">
                
                		<a href="https://www.facebook.com/sharer/sharer.php?u=https://himrishtey.com/member_pro.php?uid={{ base64_encode($member->id) }}" target="_blank">
                
                		    <i class="fab fa-facebook-f"></i>
                
                		</a>
                
                	</div>

                	<div class="col-md-1 desk1_whtsapp mr-4">
                
                		<div class="whtsapp1"><a href="https://api.whatsapp.com/send?phone={{$member->whatsapp_number}}" target="_blank" data-action="share/whatsapp/share"><i class="fab fa-whatsapp"></i></a></div>
                
                	</div>
                	<div class="col-md-2 desk_whtsapp mr-4">
                	    <div style="">
                	       <p id="p1" class="d-none">https://himrishtey.com/member_pro.php?uid={{ base64_encode($member->id) }}</p>
                	       <button class="btn btn-success" onclick="copy('p1')">Copy</button>
                	    </div>
                	</div>
                	<div class="col-md-2 fb-share ml-4">
                
                		<a href="javascript:void(0)" id="remarkMember" data-id="{{ $member->id }}"  class="small-action-button">
                
                		    <i class="feather icon-message-circle"></i>
                
                		</a>
                
                	</div>
	            </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mt-2">
                    <div class="col-md-12">
                        <div id="accordion">
                            <div class="card-header">
                                <a class="collapsed card-link" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThreeu">
                                    <span class="profile-vbox-caption"> Member Logs</span>
                                </a>
                            </div>
                            <div id="collapseThreeu" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <p><strong>Registration Through:</strong> {{ $member->register_through ? $member->register_through : 'Website' }}</p>
                                    <p><strong>Registration Date:</strong> {{ $member->registration_date }}</p>
                                    @foreach($assignto as $assign)
                                    <p><strong>Assigned To:</strong> {{ $assign->purpose }} ({{ $assign->assigned_date }})</p>
                                    @endforeach
                                    @foreach($memberlogs as $mlogs)
                                    <p><b>{{ $mlogs->skey}}</b> >> {{ $mlogs->purpose }} >> {{ $mlogs->assigned_date }}</p>
                                    @endforeach
                                    <p><strong>Plan Activation Date:</strong> {{ $member->plan_activation_date }}</p>
                                    <p><strong>Plan Name:</strong> @if($member->plan_id == 2) SILVER @elseif($member->plan_id == 12 ) SILVER+ @elseif($member->plan_id == 19 ) GOLD @elseif($member->plan_id == 20 ) GOLD+ @else FREE @endif </p>
                                    <p><strong>Plan Created BY:</strong> {{ $payment ? 'Self' : 'Admin' }}</p>
                                    @foreach($rmlogs as $assign)
                                    <p><strong>Relationship Manager:</strong> {{ $assign->purpose }} ({{ $assign->assigned_date }})</p>
                                    @endforeach
                                    
                                    @foreach($rmmemberlogs as $mlogs)
                                    <p><b>{{ $mlogs->skey}}</b> >> {{ $mlogs->purpose }} >> {{ $mlogs->assigned_date }}</p>
                                    @endforeach
                                    <h6 class="mt-2">Wallet Coin Logs</h6>
                                    @foreach($wallet as $w)
                                    <p><b>Coin added:{{ $w->amount_added}}</b> >> Date: {{ $w->created_at }} >> {{ $w->added_by ? $w->added_by : 'Self' }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="profile-vbox">
                            @if($member->photo != '')
                            <img class="img-fluid w-100" src="https://himrishtey.com/photos/photo/{{ $member->photo }}">
                            @else
                            @if($member->gender == 'Male')
                            <img class="img-fluid w-100" src="https://himrishtey.com/photos/photo/boy.jpg">
                            @elseif($member->gender == 'male')
                            <img class="img-fluid w-100" src="https://himrishtey.com/photos/photo/boy.jpg">
                            @else
                            <img class="img-fluid w-100" src="https://himrishtey.com/photos/photo/girl.jpg">
                            @endif
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="profile-vbox">
                            <span class="profile-vbox-caption"><i class="fa fa-address-card" aria-hidden="true"></i>
                                Basic Details</span>
                            <p><b>Profile ID:</b> {{ $member->profile_id }}<br>
                                <b>Wallet Coins:</b> {{ isset($walletAmnt->wallet_balance) ? $walletAmnt->wallet_balance : 0 }} &nbsp; Coins<br>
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
                        <div class="profile-vbox">
                            <span class="profile-vbox-caption"><i class="fa fa-user" aria-hidden="true"></i> Contact
                                Details</span>
                            <p>
                                <b>WhatsApp Number:</b> {{ $member->whatsapp_number}}<br>
                                <b>Alternate Number:</b> {{ $member->alternate_number}}<br>
                                <b>Address:</b> {{ $member->address_living_in}}<br>
                                <div id="accordion">
                                    <a class="collapsed card-link" data-bs-toggle="collapse"
                                            data-bs-target="#collapseThree44" id="staff_contact_view" data-url="{{ route('staff-viewed-contact') }}" data-id="{{ $member->profile_id }}" data-staff="{{ auth()->user()->display_name }}" data-member="{{ $member->full_name }}">
                                        <span class="profile-vbox-caption"> View Primary Contact</span>
                                     </a>
                                    <div id="collapseThree44" class="collapse" data-parent="#accordion">
                                        <b>Contact Number:</b> {{ $member->mobile_number }}<br>
                                        <b>Email Id:</b> {{ $member->email }}<br>
                                        <b>Password: </b> {{ $member->password}}
                                    </div>
                                </div>
                            </p>
                        </div>
                        <div class="profile-vbox">
                            <span class="profile-vbox-caption"><i class="fa fa-user" aria-hidden="true"></i> About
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
                        <div class="profile-vbox">
                            <span class="profile-vbox-caption"><i class="fa fa-globe" aria-hidden="true"></i> Religious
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
                        <div class="profile-vbox">
                            <span class="profile-vbox-caption"><i class="fa fa-map-marker" aria-hidden="true"></i> Local
                                Information</span>
                            <p>
                                <b>Country: </b>{{ $member->country_living_in }} <br>
                                <b>State: </b> {{ $member->state_living_in }} <br>
                                <b>City: </b> {{ $member->city_living_in }} <br>
                                <b>Address: </b> {{ $member->address_living_in }} <br>
                            </p>
                        </div>
                        <div class="profile-vbox">
                            <span class="profile-vbox-caption"><i class="fa fa-graduation-cap" aria-hidden="true"></i>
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
                    <div class="col-md-6">
                        <div class="profile-vbox">
                            <span class="profile-vbox-caption"><i class="fa fa-users" aria-hidden="true"></i> Family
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
                        <div class="profile-vbox">
                            <span class="profile-vbox-caption"><i class="fa fa-heart" aria-hidden="true"></i> Partner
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

                <div class="row mt-3">
                    <div class="col-md-12">
                        <div id="accordion">
                            <div class="card-header">
                                <a class="collapsed card-link" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree">
                                    <span class="profile-vbox-caption"> Shortlisted Profiles
                                        ({{ count($shortlists) }})</span>
                                </a>
                            </div>
                            <div id="collapseThree" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th scope="col"></th>
                                                <th>Date</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Profile ID</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($shortlists as $short)
                                            <tr claa="mb-2">
                                                <th scope="row">**</th>
                                                <th scope="row">{{ $short->created_at }}</th>
                                                <td><?= $short->full_name; ?></td>
                                                <td><?= $short->profile_id; ?></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <div id="accordion">
                            <div class="card-header">
                                <a class="collapsed card-link" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThreea">
                                    <span class="profile-vbox-caption"> Viewed Profiles
                                        ({{ count($viewed) }})</span>
                                </a>
                            </div>
                            <div id="collapseThreea" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th scope="col"></th>
                                                <th>Date</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Profile ID</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($viewed as $short)
                                            <tr claa="mb-2">
                                                <th scope="row">**</th>
                                                <th scope="row">{{ $short->created_at }}</th>
                                                <td><?= $short->full_name; ?></td>
                                                <td><?= $short->profile_id; ?></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <div id="accordion">
                            <div class="card-header">
                                <a class="collapsed card-link" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThreeb">
                                    <span class="profile-vbox-caption"> Viewed Contacts
                                        ({{ count($contacts) }})</span>
                                </a>
                            </div>
                            <div id="collapseThreeb" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th scope="col"></th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Profile ID</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($contacts as $short)
                                            <tr claa="mb-2">
                                                <th scope="row">**</th>
                                                <th scope="row">{{ $short->viewed_date }}</th>
                                                <td><?= $short->full_name; ?></td>
                                                <td><?= $short->profile_id; ?></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <div id="accordion">
                            <div class="card-header">
                                <a class="collapsed card-link" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThreec">
                                    <span class="profile-vbox-caption"> Who Viewed Profile
                                        ({{ count($whos) }})</span>
                                </a>
                            </div>
                            <div id="collapseThreec" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th scope="col"></th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Profile ID</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($whos as $short)
                                            <tr claa="mb-2">
                                                <th scope="row">**</th>
                                                <td>{{ $short->created_at }}</td>
                                                <td><?= $short->full_name; ?></td>
                                                <td><?= $short->profile_id; ?></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <div id="accordion">
                            <div class="card-header">
                                <a class="collapsed card-link" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThreed">
                                    <span class="profile-vbox-caption"> Pending Interests
                                        ({{ count($pints) }})</span>
                                </a>
                            </div>
                            <div id="collapseThreed" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th scope="col"></th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Profile ID</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($pints as $short)
                                            <tr claa="mb-2">
                                                <th scope="row">**</th>
                                                <th scope="row">{{ $short->created_at }}</th>
                                                <td><?= $short->full_name; ?></td>
                                                <td><?= $short->profile_id; ?></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <div id="accordion">
                            <div class="card-header">
                                <a class="collapsed card-link" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThreee">
                                    <span class="profile-vbox-caption"> Accepted Interests
                                        ({{ count($aints) }})</span>
                                </a>
                            </div>
                            <div id="collapseThreee" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th scope="col"></th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Profile ID</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($aints as $short)
                                            <tr claa="mb-2">
                                                <th scope="row">**</th>
                                                <th scope="row">{{ $short->created_at }}</th>
                                                <td><?= $short->full_name; ?></td>
                                                <td><?= $short->profile_id; ?></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <div id="accordion">
                            <div class="card-header">
                                <a class="collapsed card-link" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThreef">
                                    <span class="profile-vbox-caption"> Rejected Interests
                                        ({{ count($rints) }})</span>
                                </a>
                            </div>
                            <div id="collapseThreef" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th scope="col"></th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Profile ID</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($rints as $short)
                                            <tr claa="mb-2">
                                                <th scope="row">**</th>
                                                <th scope="row">{{ $short->created_at }}</th>
                                                <td><?= $short->full_name; ?></td>
                                                <td><?= $short->profile_id; ?></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <div id="accordion">
                            <div class="card-header">
                                <a class="collapsed card-link" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThreeg">
                                    <span class="profile-vbox-caption"> Received Interests
                                        ({{ count($repints) }})</span>
                                </a>
                            </div>
                            <div id="collapseThreeg" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th scope="col"></th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Profile ID</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($repints as $short)
                                            <tr claa="mb-2">
                                                <th scope="row">**</th>
                                                <th scope="row">{{ $short->created_at }}</th>
                                                <td><?= $short->full_name; ?></td>
                                                <td><?= $short->profile_id; ?></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <div id="accordion">
                            <div class="card-header">
                                <a class="collapsed card-link" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThreeh">
                                    <span class="profile-vbox-caption"> Received Accepted Interests
                                        ({{ count($reaints) }})</span>
                                </a>
                            </div>
                            <div id="collapseThreeh" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th scope="col"></th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Profile ID</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($reaints as $short)
                                            <tr claa="mb-2">
                                                <th scope="row">**</th>
                                                <th scope="row">{{ $short->created_at }}</th>
                                                <td><?= $short->full_name; ?></td>
                                                <td><?= $short->profile_id; ?></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <div id="accordion">
                            <div class="card-header">
                                <a class="collapsed card-link" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThreei">
                                    <span class="profile-vbox-caption"> Received Rejected Interests
                                        ({{ count($rerints) }})</span>
                                </a>
                            </div>
                            <div id="collapseThreei" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th scope="col"></th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Profile ID</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($rerints as $short)
                                            <tr claa="mb-2">
                                                <th scope="row">**</th>
                                                <th scope="row">{{ $short->created_at }}</th>
                                                <td><?= $short->full_name; ?></td>
                                                <td><?= $short->profile_id; ?></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>
    <script>
        function copy(element_id){
          var aux = document.createElement("div");
          aux.setAttribute("contentEditable", true);
          aux.innerHTML = document.getElementById(element_id).innerHTML;
          aux.setAttribute("onfocus", "document.execCommand('selectAll',false,null)"); 
          document.body.appendChild(aux);
          aux.focus();
          document.execCommand("copy");
          document.body.removeChild(aux);
          this.innerHTML = "Copied";
        }
    </script>