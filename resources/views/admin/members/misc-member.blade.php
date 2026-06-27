@extends('layouts.app')
@section('content')
<div class="pcoded-content">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    <form method="post" action="{{ route('save-misc-member',$member->id) }}"
                        enctype="multipart/form-data">
                        <div class="card">
                            <div class="card-header">
                                <h5>Information 1</h5>
                            </div>
                            <div class="card-block">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label>Email</label><span class="text-danger"><sup>*</sup></span>
                                            <input type="email" placeholder="Enter Email Address"
                                                        class="form-control mt-2" value="{{ $member->email }}"
                                                        id="email" name="email" required />
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label>Mobile Number</label><span
                                                        class="text-danger"><sup>*</sup></span>
                                            <input type="text" placeholder="Enter Mobile Number"
                                                        class="form-control mt-2" id="phone"
                                                        value="{{ $member->mobile_number }}" name="mobile_number" required />
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label>Password</label><span class="text-danger"><sup>*</sup></span>
                                            <input type="text" class="form-control mt-2" id="password"
                                                        name="password" placeholder="Enter Password"
                                                        value="{{ $member->password }}" required />
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="name">Active:</label>
                                            <select class="form-control mt-2 hmborder" name="active" id="active">
                                                <option value=" ">New</option>
                                                <option value="Yes" {{ $member->active == 'Yes' ? 'selected' : '' }}>
                                                    Active</option>
                                                <option value="No" {{ $member->active == 'No' ? 'selected' : '' }}>
                                                    Inactive</option>
                                                <option value="pre_active"
                                                    {{ $member->active == 'pre_active' ? 'selected' : '' }}>Pre Active
                                                </option>
                                                <option value="Banned"
                                                    {{ $member->active == 'Banned' ? 'selected' : '' }}>Banned</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="name">Membership Type:</label>
                                            <select class="form-control mt-2 hmborder" name="membership_type"
                                                id="membership_type">
                                                <option></option>
                                                @foreach($membershiptypes as $membershiptype)
                                                <option value="{{ $membershiptype->id }}"
                                                    {{ $selectedmembershipType->id  == $membershiptype->id ? 'selected' : ''}}>
                                                    {{ $membershiptype->plan_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="name">Membership Plan:</label>
                                            <select class="form-control mt-2 hmborder" name="membership_plan"
                                                id="membership_plan">
                                                @foreach($plans as $plan)
                                                <option value="{{ $plan->id }}"
                                                    {{ $member->plan_id == $plan->id ? 'selected' : ''}}>
                                                    {{ $plan->plan_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="name">Relationship Manager:</label>
                                            <select class="form-control mt-2 hmborder" name="relationship_manager"
                                                id="relationship_manager" required>
                                                <option value=""></option>
                                                @foreach($users as $user)
                                                <option value="{{ $user->display_name }}"
                                                    {{ $user->display_name == $member->relationship_manager ? 'selected' : ''  }}>
                                                    {{ $user->display_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="name">Profile Hide:</label>
                                            <select class="form-control mt-2 hmborder" name="profile_hide" id="profile_hide">
                                                <option value="yes" {{ $member->profile_hide == 'yes' ? 'selected' : '' }}>
                                                    Yes</option>
                                                <option value=" " {{ $member->profile_hide == '' ? 'selected' : '' }}>
                                                    No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="name">Add Wallet Amount</label>
                                            <input type="text" name="wallet_amount" value="{{ isset($wallet->wallet_balance) ? $wallet->wallet_balance : 10}}"
                                                class="form-control mt-2">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="name">Start Date</label>
                                            @php
                                                $activationDate = $member->plan_activation_date;
                                                if ($activationDate && $activationDate !== '0000-00-00' && $activationDate !== '1970-01-01') {
                                                    $formattedDate = (new DateTime($activationDate))->format('Y-m-d'); // Or any format you need
                                                } else {
                                                    $formattedDate = "";
                                                }
                                            @endphp
                                            <input type="text" name="plan_activation_date"
                                                value="{{ $formattedDate }}" id="start_date"
                                                class="form-control mt-2">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="name">Set Profile View Count (if necessary)</label>
                                            <input type="text" name="profile_view_count"
                                                value="{{ $member->profile_view_count }}" class="form-control mt-2">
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
                                    <div class="col-md-4">From</div>
                                    <div class="col-md-4">To</div>
                                    <div class="col-md-4">Price</div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <select name="range_from[]" class="form-control hmborder mt-2">
                                            <option selected disabled>Choose you option</option>
                                            <option value="1" selected>1</option>
                                            <option value="21">21</option>
                                            <option value="51">51</option>
                                            <option value="101">101</option>
                                            <option value="201">201</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <select name="range_to[]" class="form-control mt-2 hmborder">
                                            <option selected disabled>Choose you option</option>
                                            <option value="20" selected>20</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="200">200</option>
                                            <option value="1000">1000</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="number" name="price[]"
                                            value="{{ isset($ranges[0]->price) ? $ranges[0]->price : '3'; }}"
                                            class="form-control mt-2" placeholder="Enter Amount">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <select name="range_from[]" class="form-control  mt-2 hmborder">
                                            <option selected disabled>Choose you option</option>
                                            <option value="1">1</option>
                                            <option value="21" selected>21</option>
                                            <option value="51">51</option>
                                            <option value="101">101</option>
                                            <option value="201">201</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <select name="range_to[]" class="form-control  mt-2 hmborder">
                                            <option selected disabled>Choose you option</option>
                                            <option value="20">20</option>
                                            <option value="50" selected>50</option>
                                            <option value="100">100</option>
                                            <option value="200">200</option>
                                            <option value="1000">1000</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="number" name="price[]"
                                            value="{{ isset($ranges[1]->price) ? $ranges[1]->price : '8'; }}"
                                            class="form-control mt-2" placeholder="Enter Amount">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <select name="range_from[]" class="form-control  mt-2 hmborder">
                                            <option selected disabled>Choose you option</option>
                                            <option value="1">1</option>
                                            <option value="21">21</option>
                                            <option value="51" selected>51</option>
                                            <option value="101">101</option>
                                            <option value="201">201</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <select name="range_to[]" class="form-control  mt-2 hmborder">
                                            <option selected disabled>Choose you option</option>
                                            <option value="20">20</option>
                                            <option value="50">50</option>
                                            <option value="100" selected>100</option>
                                            <option value="200">200</option>
                                            <option value="1000">1000</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="number" name="price[]"
                                            value="{{ isset($ranges[2]->price) ? $ranges[2]->price : '15'; }}"
                                            class="form-control mt-2" placeholder="Enter Amount">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <select name="range_from[]" class="form-control  mt-2 hmborder">
                                            <option selected disabled>Choose you option</option>
                                            <option value="1">1</option>
                                            <option value="21">21</option>
                                            <option value="51">51</option>
                                            <option value="101" selected>101</option>
                                            <option value="201">201</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <select name="range_to[]" class="form-control  mt-2 hmborder">
                                            <option selected disabled>Choose you option</option>
                                            <option value="20">20</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="200" selected>200</option>
                                            <option value="1000">1000</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="number" name="price[]"
                                            value="{{ isset($ranges[3]->price) ? $ranges[3]->price : '25'; }}"
                                            class="form-control mt-2" placeholder="Enter Amount">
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
                                            <option value="201" selected>201</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <select name="range_to[]" class="form-control mt-2 hmborder">
                                            <option selected disabled>Choose you option</option>
                                            <option value="20">20</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="200">200</option>
                                            <option value="1000" selected>1000</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="number" name="price[]"
                                            value="{{ isset($ranges[4]->price) ? $ranges[4]->price : '50'; }}"
                                            class="form-control mt-2" placeholder="Enter Amount">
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
@if(session('misc'))
        <script>
            setTimeout(function () {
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
document.addEventListener("DOMContentLoaded", function () {
    flatpickr("#start_date", {
        onReady: function (selectedDates, dateStr, instance) {
            setTimeout(function () { // Ensure the calendar is fully loaded
                let calendarContainer = instance.calendarContainer;

                if (calendarContainer && !document.querySelector(".flatpickr-footer-btn")) {
                    let footer = document.createElement("div");
                    footer.classList.add("flatpickr-footer");
                    footer.style.textAlign = "center";
                    footer.style.padding = "8px";
                    footer.style.borderTop = "1px solid #ddd";
                    footer.style.background = "#f8f9fa";

                    let todayButton = document.createElement("button");
                    todayButton.innerHTML = '<i class="fa fa-calendar-day"></i> Today'; // FontAwesome icon
                    todayButton.type = "button";
                    todayButton.classList.add("flatpickr-footer-btn");

                    // Style the button
                    todayButton.style.background = "#007bff";
                    todayButton.style.color = "white";
                    todayButton.style.border = "none";
                    todayButton.style.padding = "6px 12px";
                    todayButton.style.cursor = "pointer";
                    todayButton.style.borderRadius = "4px";
                    todayButton.style.fontSize = "14px";
                    todayButton.style.display = "flex";
                    todayButton.style.alignItems = "center";
                    todayButton.style.justifyContent = "center";
                    todayButton.style.gap = "5px"; // Space between icon and text

                    // Button Click Event
                    todayButton.addEventListener("click", function () {
                        instance.setDate(new Date()); // Set to today's date
                        instance.jumpToDate(new Date()); // Jump to current month
                    });

                    // Append button to footer and footer to calendar
                    footer.appendChild(todayButton);
                    calendarContainer.appendChild(footer);
                }
            }, 50); // Delay to ensure elements are fully loaded
        }
    });
});
$(document).ready(function() {
    $(document).on('change', '#membership_type', function() {
        $("#membership_plan").html('');
        var id = $(this).val();
        $.ajax({
            url: '{{ route('getplans') }}',
            type: 'GET',
            data: {
                id: id
            },
            success: function(data) {
                $("#membership_plan").html();
                $.each(data, function(index, item) {
                    $("#membership_plan").append('<option value="' + item.id +
                        '">' + item.plan_name + '</option>');
                });
            }
        });
    });
})
</script>
@endsection