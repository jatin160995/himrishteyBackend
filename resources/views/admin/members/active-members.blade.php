@extends('layouts.app')
@section('content')
<style>
    .ml-4 { margin-left: 16px; }
    .mr-2 { margin-right: 8px; }
    .pagination .page-item.active .page-link {
    background-color: #4099de;
    border-color: #4099de;
    color: #fff;
}
.pagination .page-link {
    color: #4099de;
    padding: 4px 10px;
    font-size: 13px;
}
.pagination .page-item.disabled .page-link {
    color: #aaa;
}
</style>

<div class="pcoded-content">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    <div class="row mb-3">
                        <div class="col-sm-12">

                            {{-- Search / Filter Bar --}}
                            <div class="card mb-2">
                                <div class="card-block">
                                    <form method="GET" action="{{ route('active-members') }}">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <input type="text" name="search" class="form-control"
                                                    placeholder="Name / Profile ID / Mobile"
                                                    value="{{ request('search') }}">
                                            </div>
                                            <div class="col-md-2">
                                                <select name="gender" class="form-control">
                                                    <option value="">All Gender</option>
                                                    <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                                    <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                                </select>
                                            </div>
                                            
                                            <div class="col-md-2">
                                                <button type="submit" class="btn btn-primary w-100">Search</button>
                                            </div>
                                            <div class="col-md-2">
                                                <a href="{{ route('active-members') }}" class="btn btn-secondary w-100">Reset</a>
                                            </div>
                                            <div class="col-md-2">
                                                <select name="per_page" class="form-control" onchange="this.form.submit()">
                                                    <option value="10"  {{ request('per_page') == 10  ? 'selected' : '' }}>10 per page</option>
                                                    <option value="25"  {{ request('per_page', 25) == 25 ? 'selected' : '' }}>25 per page</option>
                                                    <option value="50"  {{ request('per_page') == 50  ? 'selected' : '' }}>50 per page</option>
                                                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per page</option>
                                                </select>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            {{-- Members Table --}}
                            <div class="card" style="overflow-x:auto">
                                <div class="card-header">
                                    <h5>Active Members 
                                        <span class="badge badge-primary ml-2">{{ $members->total() }}</span>
                                    </h5>
                                </div>
                                <div class="card-block">
                                    <table class="table table-striped table-bordered nowrap">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Act No.</th>
                                                <th>Profile ID</th>
                                                <th>Name</th>
                                                <th>Gender</th>
                                                <th>Reg. Date</th>
                                                <th>Plan</th>
                                                <th>Profile %</th>
                                                <th>RM</th>
                                                <th>Source</th>
                                                <th style="width:180px;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($members as $index => $member)
                                            <tr>
                                                <td>{{ $members->firstItem() + $index }}</td>
                                                <td>{{ $member->activation_number }}</td>
                                                <td>
                                                    @php
                                                        $colors = [
                                                            'Android Application' => 'red',
                                                            'ios Application'     => 'blue',
                                                            'web'                 => 'green',
                                                            'admin'               => 'brown',
                                                            'himrishtey'          => 'orange',
                                                        ];
                                                        $color = $colors[$member->register_through] ?? 'green';
                                                    @endphp
                                                    {{ $member->profile_id }}
                                                    <sup style="color:{{ $color }};font-size:14px;font-weight:800;">●</sup>
                                                </td>
                                                <td>{{ $member->full_name }}</td>
                                                <td>{{ $member->gender }}</td>
                                                <td>
                                                    {{ $member->registration_date }}<br>
                                                    <small class="text-muted">{{ $member->plan_activation_date }}</small>
                                                </td>
                                                <td>{{ $member->plan_name ?? 'No Plan' }}</td>
                                                <td>{{ $member->profile_completed }}%</td>
                                                <td>{{ $member->relationship_manager }}</td>
                                                <td>{{ $member->register_through }}</td>
                                                <td>
    {{-- View --}}
    <a href="javascript:void(0)" 
       id="viewMember" 
       data-id="{{ $member->id }}" 
       data-url="{{ route('view-member', $member->id) }}" 
       class="small-action-button">
        <i class="feather icon-search"></i>
    </a>

    {{-- Edit --}}
    <a href="{{ url('admin/edit-member/'.$member->id) }}" 
       target="_blank" 
       class="small-action-button edit ml-2">
        <i class="feather icon-edit"></i>
    </a>

    {{-- Print (admin only) --}}
    @if(auth()->user()->user_type == 1)
    <a href="{{ url('admin/print-profile/'.$member->id) }}" 
       target="_blank" 
       class="small-action-button ml-2">
        <i class="feather icon-printer"></i>
    </a>
    @endif

    {{-- Photos --}}
    <a href="{{ url('admin/member-photos/'.$member->id) }}" 
       target="_blank" 
       class="small-action-button ml-2">
        <i class="feather icon-image"></i>
    </a>

    {{-- Misc (admin only) --}}
    @if(auth()->user()->user_type == 1)
    <a href="{{ url('admin/misc-member/'.$member->id) }}" 
       target="_blank" 
       class="small-action-button ml-2">
        <i class="feather icon-bookmark"></i>
    </a>
    @endif

    <br>

    {{-- ID Proof --}}
    <a href="javascript:void(0)" 
       data-url="{{ route('idproof', $member->id) }}" 
       class="small-action-button ml-2">
        <i class="feather icon-credit-card"></i>
    </a>

    {{-- Delete --}}
    <a href="javascript:void(0)" 
       data-url="{{ url('admin/delete-member/'.$member->id) }}" 
       id="deleteMember" 
       class="small-action-button ml-2">
        <i class="feather icon-delete"></i>
    </a>

    {{-- Remark --}}
    <a href="javascript:void(0)" 
       data-id="{{ $member->id }}" 
       id="remarkMember" 
       class="small-action-button ml-2">
        <i class="feather icon-message-circle" 
           data-toggle="tooltip" 
           data-placement="top" 
           title="Remark"></i>
    </a>
</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="11" class="text-center text-muted py-4">
                                                    No active members found.
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                    {{-- Pagination --}}
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="text-muted small">
                                            Showing {{ $members->firstItem() }} to {{ $members->lastItem() }} 
                                            of {{ $members->total() }} members
                                        </div>
                                       {{-- Pagination --}}
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <div class="text-muted small">
                                                Showing {{ $members->firstItem() }} to {{ $members->lastItem() }} 
                                                of {{ $members->total() }} members
                                                &nbsp;|&nbsp; Page {{ $members->currentPage() }} of {{ $members->lastPage() }}
                                            </div>
                                            {{ $members->links('vendor.pagination.custom') }}
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div data-url="{{ url('/') }}" id="data_url"></div>
<script src="{{ asset('assets/files/assets/js/admin.js') }}"></script>
@endsection