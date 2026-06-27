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
</style>
<div class="modal" id="myModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Member Logs</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <p><strong>Registration Date:</strong> {{ $data['member']->register_through ? $data['member']->register_through : 'Website' }}</p>
                    <p><strong>Registration Date:</strong> {{ $data['member']->registration_date }}</p>
                    <p><strong>Assigned To:</strong> {{ $data['member']->assigned_to }}</p>
                    <p><strong>Plan Activation Date:</strong> {{ $data['member']->plan_activation_date }}</p>
                    <p><strong>Plan Name:</strong> @if($data['member']->plan_id == 2) SILVER @elseif($data['member']->plan_id == 12 ) SILVER+ @elseif($data['member']->plan_id == 19 ) GOLD @elseif($data['member']->plan_id == 20 ) GOLD+ @else FREE @endif </p>
                    <p><strong>Plan Created BY:</strong> {{ $data['payment'] ? 'Self' : 'Admin' }}</p>
                    <p><strong>Relationship Manager :</strong> {{ $data['member']->relationship_manager }}</p>
                </div>
            </div>
        </div>
    </div>
</div>