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
                        <li class="pcoded-hasmenu">
                            <a href="javascript:void(0)" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Member Activities</span>
                            </a>
                            <ul class="pcoded-submenu">
                                <li>
                                    <a href="{{ route('member-activities') }}" class="waves-effect waves-dark">
                                        <span class="pcoded-mtext">Active Members</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('new-member-activities') }}" class="waves-effect waves-dark">
                                        <span class="pcoded-mtext">New Members</span>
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
                    </ul>
                </li>
                
               
                
                
                <li class="pcoded-hasmenu" dropdown-icon="style1" subitem-icon="style1">
                    <a href="javascript:void(0)" class="waves-effect waves-dark">
                        <span class="pcoded-micon">
                            <i class="feather icon-users"></i>
                        </span>
                        <span class="pcoded-mtext">My Account</span>
                    </a>
                    <ul class="pcoded-submenu" style="">
                        <li class="">
                            <a href="{{ url('admin/my-active-members', auth()->user()->username) }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Active Member</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="{{ url('admin/my-new-members', auth()->user()->username) }}" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">New Member</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="#" class="waves-effect waves-dark">
                                <span class="pcoded-mtext">Sale Member</span>
                            </a>
                        </li>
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