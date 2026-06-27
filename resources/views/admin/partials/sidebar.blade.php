<nav class="pcoded-navbar">
    <div class="nav-list">
        <div class="pcoded-inner-navbar main-menu">
            <div class="pcoded-navigation-label"></div>
            <ul class="pcoded-item pcoded-left-item">
                <li class="">
                    <a href="{{ url('admin/dashboard') }}" class="waves-effect waves-dark">
                        <span class="pcoded-micon"><i class="feather icon-home"></i></span>
                        <span class="pcoded-mtext">Dashboard</span>
                    </a>
                </li>
                <li class="pcoded-hasmenu {{ request()->is('admin/annual-incomes', 'admin/casts', 'admin/educations', 'admin/employers', 'admin/marital-status', 'admin/mother-tongues', 'admin/occupations', 'admin/religions', 'admin/countries', 'admin/profile-ranges') ? 'pcoded-trigger' : '' }}" dropdown-icon="style1" subitem-icon="style1">
                    <a href="javascript:void(0)" class="waves-effect waves-dark">
                        <span class="pcoded-micon">
                            <i class="feather icon-users"></i>
                        </span>
                        <span class="pcoded-mtext">Master</span>
                    </a>
                    <ul class="pcoded-submenu" style="{{ request()->is('admin/annual-incomes', 'admin/casts', 'admin/educations', 'admin/employers', 'admin/marital-status', 'admin/mother-tongues', 'admin/occupations', 'admin/religions', 'admin/countries', 'admin/profile-ranges') ? 'display: block;' : '' }}">
                        <li class="{{ request()->is('admin/annual-incomes') ? 'active' : '' }}">
                            <a href="{{ url('admin/annual-incomes') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Annual Incomes</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/casts') ? 'active' : '' }}">
                            <a href="{{ url('admin/casts') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Casts</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/educations') ? 'active' : '' }}">
                            <a href="{{ url('admin/educations') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Educations</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/employers') ? 'active' : '' }}">
                            <a href="{{ url('admin/employers') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Employers</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/marital-status') ? 'active' : '' }}">
                            <a href="{{ url('admin/marital-status') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Marital Status</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/mother-tongues') ? 'active' : '' }}">
                            <a href="{{ url('admin/mother-tongues') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Mother Tongues</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/occupations') ? 'active' : '' }}">
                            <a href="{{ url('admin/occupations') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Occupations</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/religions') ? 'active' : '' }}">
                            <a href="{{ url('admin/religions') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Religions</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/countries') ? 'active' : '' }}">
                            <a href="{{ url('admin/countries') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Countries</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/profile-ranges') ? 'active' : '' }}">
                            <a href="{{ url('admin/profile-ranges') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Profile Ranges</span>
                            </a>
                        </li>
                    </ul>
                </li>                
                <li class="pcoded-hasmenu {{ request()->is('admin/membership-*') ? 'pcoded-trigger' : '' }}" dropdown-icon="style1" subitem-icon="style1">
                    <a href="javascript:void(0)" class="waves-effect waves-dark">
                        <span class="pcoded-micon">
                            <i class="feather icon-users"></i>
                        </span>
                        <span class="pcoded-mtext">Memberships</span>
                    </a>
                    <ul class="pcoded-submenu" style="{{ request()->is('admin/membership-*') ? 'display: block;' : '' }}">
                        <li class="{{ request()->is('admin/membership-types') ? 'active' : '' }}">
                            <a href="{{ url('admin/membership-types') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Membership Types</span>
                            </a>
                        </li>
                        <li  class="{{ request()->is('admin/membership-plans') ? 'active' : '' }}">
                            <a href="{{ url('admin/membership-plans') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Membership Plans</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="pcoded-hasmenu {{ request()->is('admin/search-member', 'admin/paid-members', 'admin/add-member', 'admin/new-members', 'admin/active-members', 'admin/expired-members', 'admin/inactive-members', 'admin/banned-members', 'admin/free-members','admin/advance-search','admin/member-activities','admin/new-member-activities') ? 'pcoded-trigger' : '' }}" dropdown-icon="style1" subitem-icon="style1">
                    <a href="javascript:void(0)" class="waves-effect waves-dark">
                        <span class="pcoded-micon">
                            <i class="feather icon-users"></i>
                        </span>
                        <span class="pcoded-mtext">Members</span>
                    </a>
                    <ul class="pcoded-submenu" style="{{ request()->is('admin/search-member', 'admin/paid-members', 'admin/add-member', 'admin/new-members', 'admin/active-members', 'admin/expired-members', 'admin/inactive-members', 'admin/banned-members', 'admin/free-members','admin/advance-search','admin/member-activities','admin/new-member-activities') ? 'display: block;' : '' }}">
                        <li class="{{ request()->is('admin/search-member') ? 'active' : '' }}">
                            <a href="{{ url('admin/search-member') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Search Member</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/paid-members') ? 'active' : '' }}">
                            <a href="{{ url('admin/paid-members') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Paid Members</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/add-member') ? 'active' : '' }}">
                            <a href="{{ url('admin/add-member') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Add Member</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/new-members') ? 'active' : '' }}">
                            <a href="{{ url('admin/new-members') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">New Members</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/all-new-members') ? 'active' : '' }}">
                            <a href="{{ url('admin/all-new-members') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">All New Members</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/active-members') ? 'active' : '' }}">
                            <a href="{{ url('admin/active-members') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Active Members</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/expired-members') ? 'active' : '' }}">
                            <a href="{{ url('admin/expired-members') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Expired Members</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/hidden-members') ? 'active' : '' }}">
                            <a href="{{ url('admin/hidden-members') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Hidden Members</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/advance-search') ? 'active' : '' }}">
                            <a href="{{route('search.advance')}}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Advance Search</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/photo-approval') ? 'active' : '' }} ">
                            <a href="{{ route('photo-approval') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Photo Approval</span>
                            </a>
                        </li>
                        <li class="pcoded-hasmenu {{ request()->is('member-activities','admin/new-member-activities') ? 'pcoded-trigger' : '' }}">
                            <a href="javascript:void(0)" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Member Activities</span>
                            </a>
                            <ul class="pcoded-submenu">
                                <li>
                                    <a href="{{ url('admin/member-activities') }}" class="waves-effect waves-dark">
                                        <span class="pcoded-mtext">Active Member</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('admin/new-member-activities') }}" class="waves-effect waves-dark">
                                        <span class="pcoded-mtext">New Member</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="{{ request()->is('admin/inactive-members') ? 'active' : '' }}">
                            <a href="{{ url('admin/inactive-members') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Inactive Members</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/banned-members') ? 'active' : '' }}">
                            <a href="{{ url('admin/banned-members') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Banned Members</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/free-members') ? 'active' : '' }}">
                            <a href="{{ url('admin/free-members') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Free Members</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/delete-requests') ? 'active' : '' }}">
                            <a href="{{ url('admin/delete-requests') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Delete Members</span>
                            </a>
                        </li>
                    </ul>
                </li>
                
                <li class="pcoded-hasmenu {{ request()->is('admin/terms-and-conditions', 'admin/refund-policy', 'admin/privacy-policy', 'admin/about-us') ? 'pcoded-trigger' : '' }}" dropdown-icon="style1" subitem-icon="style1">
                    <a href="javascript:void(0)" class="waves-effect waves-dark">
                        <span class="pcoded-micon">
                            <i class="feather icon-users"></i>
                        </span>
                        <span class="pcoded-mtext">Pages</span>
                    </a>
                    <ul class="pcoded-submenu" style="{{ request()->is('admin/terms-and-conditions', 'admin/refund-policy', 'admin/privacy-policy', 'admin/about-us') ? 'display:block;' : '' }}">
                        <li class="{{ request()->is('admin/terms-and-conditions') ? 'active' : '' }}">
                            <a href="{{ url('admin/terms-and-conditions') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Terms & Conditions</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/refund-policy') ? 'active' : '' }}">
                            <a href="{{ url('admin/refund-policy') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Refund Policy</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/privacy-policy') ? 'active' : '' }}">
                            <a href="{{ url('admin/privacy-policy') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Privacy Policy</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/about-us') ? 'active' : '' }}">
                            <a href="{{ url('admin/about-us') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">About Us</span>
                            </a>
                        </li>
                    </ul>
                </li>
                
                <li class="pcoded-hasmenu {{ request()->is('admin/search-payments') ? 'pcoded-trigger' : '' }}" dropdown-icon="style1" subitem-icon="style1">
                    <a href="javascript:void(0)" class="waves-effect waves-dark">
                        <span class="pcoded-micon">
                            <i class="feather icon-users"></i>
                        </span>
                        <span class="pcoded-mtext">Payments</span>
                    </a>
                    <ul class="pcoded-submenu" style="{{ request()->is('admin/search-payments') ? 'display:block;' : '' }}">
                        <li class="{{ request()->is('admin/search-payments') ? 'active' : '' }}">
                            <a href="{{ url('admin/search-payments') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Payment Search</span>
                            </a>
                        </li>
                    </ul>
                </li>
                
                <li class="pcoded-hasmenu {{ request()->is('admin/shortlisted-profiles', 'admin/sent-interests', 'admin/received-interests', 'admin/viewed-contacts', 'admin/viewed-profiles', 'admin/wallet-payments') ? 'pcoded-trigger' : '' }}" dropdown-icon="style1" subitem-icon="style1">
                    <a href="javascript:void(0)" class="waves-effect waves-dark">
                        <span class="pcoded-micon">
                            <i class="feather icon-users"></i>
                        </span>
                        <span class="pcoded-mtext">User Activity Logs</span>
                    </a>
                    <ul class="pcoded-submenu" style="{{ request()->is('admin/shortlisted-profiles', 'admin/sent-interests', 'admin/received-interests', 'admin/viewed-contacts', 'admin/viewed-profiles', 'admin/wallet-payments') ? 'display:block;' : '' }}">
                        <li class="{{ request()->is('admin/shortlisted-profiles') ? 'active' : '' }}">
                            <a href="{{ url('admin/shortlisted-profiles') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Shortlisted Profiles</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/sent-interests') ? 'active' : '' }}">
                            <a href="{{ url('admin/sent-interests') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Send Interest Logs</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/received-interests') ? 'active' : '' }}">
                            <a href="{{ url('admin/received-interests') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Received Interest</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/viewed-contacts') ? 'active' : '' }}">
                            <a href="{{ url('admin/viewed-contacts') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Viewed Contacts</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/viewed-profiles') ? 'active' : '' }}">
                            <a href="{{ url('admin/viewed-profiles') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Viewed Profiles</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/wallet-payments') ? 'active' : '' }}">
                            <a href="{{ url('admin/wallet-payments') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">User Wallet Payments</span>
                            </a>
                        </li>
                    </ul>
                </li>
                
                <li class="pcoded-hasmenu {{ request()->is('admin/offers', 'admin/services', 'admin/wallet-offers') ? 'pcoded-trigger' : '' }}" dropdown-icon="style1" subitem-icon="style1">
                    <a href="javascript:void(0)" class="waves-effect waves-dark">
                        <span class="pcoded-micon">
                            <i class="feather icon-users"></i>
                        </span>
                        <span class="pcoded-mtext">Offer & Services</span>
                    </a>
                    <ul class="pcoded-submenu" style="{{ request()->is('admin/offers', 'admin/services', 'admin/wallet-offers') ? 'display:block;' : '' }}">
                        <li class="{{ request()->is('admin/offers') ? 'active' : '' }}">
                            <a href="{{ url('admin/offers') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Offers</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/services') ? 'active' : '' }}">
                            <a href="{{ url('admin/services') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Services</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/wallet-offers') ? 'active' : '' }}">
                            <a href="{{ url('/admin/wallet-offers') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Wallet</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="pcoded-hasmenu {{ request()->is('admin/employee-activities') ? 'pcoded-trigger' : '' }}" dropdown-icon="style1" subitem-icon="style1">
                    <a href="javascript:void(0)" class="waves-effect waves-dark">
                        <span class="pcoded-micon">
                            <i class="feather icon-users"></i>
                        </span>
                        <span class="pcoded-mtext">Emp Activity Logs</span>
                    </a>
                    <ul class="pcoded-submenu" style="{{ request()->is('admin/employee-activities','admin/employee-member-activities','admin/employee-logs') ? 'display:block;' : '' }}">
                        <li class="{{ request()->is('admin/employee-activities') ? 'active' : '' }}">
                            <a href="{{ url('admin/employee-activities') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Employee Activity</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/employee-member-activities') ? 'active' : '' }}">
                            <a href="{{ url('admin/employee-member-activities') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Emp Member Activity</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/employee-logs') ? 'active' : '' }}">
                            <a href="{{ url('admin/employee-logs') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Employee Logs</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('admin/contact-viewed-logs') ? 'active' : '' }}">
                            <a href="{{ url('admin/contact-viewed-logs') }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Contact Viewed</span>
                            </a>
                        </li>
                    </ul>
                </li>
                
                <li class="{{ request()->is('admin/user-ratings') ? 'active' : '' }}">
                    <a href="{{ url('admin/user-ratings') }}" class="waves-effect waves-dark">
                        <span class="pcoded-micon"><i class="feather icon-home"></i></span>
                        <span class="pcoded-mtext">User Ratings</span>
                    </a>
                </li>
                
                <li class="{{ request()->is('admin/delete-profile-requests') ? 'active' : '' }}">
                    <a href="{{ url('admin/delete-profile-requests') }}" class="waves-effect waves-dark">
                        <span class="pcoded-micon"><i class="feather icon-home"></i></span>
                        <span class="pcoded-mtext">Delete Profile Request</span>
                    </a>
                </li>
                
                <li class="{{ request()->is('admin/success-stories') ? 'active' : '' }}">
                    <a href="{{ url('admin/success-stories') }}" class="waves-effect waves-dark">
                        <span class="pcoded-micon"><i class="feather icon-home"></i></span>
                        <span class="pcoded-mtext">Success Stories</span>
                    </a>
                </li>
                
                <li class="{{ request()->is('admin/blogs') ? 'active' : '' }}">
                    <a href="{{ url('admin/blogs') }}" class="waves-effect waves-dark">
                        <span class="pcoded-micon"><i class="feather icon-home"></i></span>
                        <span class="pcoded-mtext">Blogs</span>
                    </a>
                </li>
                
                <li class="{{ request()->is('admin/settings') ? 'active' : '' }}">
                    <a href="{{ url('admin/settings') }}" class="waves-effect waves-dark">
                        <span class="pcoded-micon"><i class="feather icon-home"></i></span>
                        <span class="pcoded-mtext">Settings</span>
                    </a>
                </li>
                
                <li class="{{ request()->is('admin/users') ? 'active' : '' }}">
                    <a href="{{ url('admin/users') }}" class="waves-effect waves-dark">
                        <span class="pcoded-micon"><i class="feather icon-home"></i></span>
                        <span class="pcoded-mtext">Users</span>
                    </a>
                </li>
                
                <li class="pcoded-hasmenu">
                    <a href="javascript:void(0)" class="waves-effect waves-dark">
                        <span class="pcoded-micon"><i class="feather icon-sidebar"></i></span>
                        <span class="pcoded-mtext">Employee Account</span>
                    </a>
                    <ul class="pcoded-submenu">
                        @foreach($myusers as $user)
                        <li class="pcoded-hasmenu">
                            <a href="javascript:void(0)" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">{{ $user->display_name }}</span>
                            </a>
                            <ul class="pcoded-submenu">
                                <li>
                                    <a href="{{ url('admin/my-active-members', $user->username) }}" class="waves-effect waves-dark">
                                        <span class="pcoded-mtext">Active Member</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('admin/my-new-members', $user->username) }}" class="waves-effect waves-dark">
                                        <span class="pcoded-mtext">New Member</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="waves-effect waves-dark">
                                        <span class="pcoded-mtext">Sale Member</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endforeach
                    </ul>
                </li>
                
                <li class=" ">
                    @if (Route::has('login'))
                    @auth
                    <a href="{{ url('admin/logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        class="waves-effect waves-dark">
                        <span class="pcoded-micon">
                            <i class="feather icon-log-out"></i>
                        </span>
                        <span class="pcoded-mtext">Logout</span>
                    </a>
                    <form id="logout-form" action="{{ url('logout') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                    </form>
                    @endauth
                    @endif
                </li>
            </ul>
        </div>
    </div>
</nav>