@extends('layouts.admin')

@section('title', 'Resource Requests')

@section('content')

<style>
    .requests-page {
        color: #263b2e;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
        padding: 22px 26px;
        background: linear-gradient(120deg, #e4f8ec, #f0f9ff);
        border: 1px solid #d6eee0;
        border-radius: 14px;
    }

    .page-heading h2 {
        margin: 0 0 5px;
        color: #244b35;
        font-size: 25px;
        font-weight: 700;
    }

    .page-heading p {
        margin: 0;
        color: #718176;
        font-size: 14px;
        line-height: 1.6;
    }

    .request-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .summary-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
        overflow: hidden;
        padding: 22px 20px;
        border-radius: 15px;
        border: 1px solid var(--card-border);
        background: var(--card-background);
        box-shadow: 0 4px 15px rgba(34, 75, 53, 0.045);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(34, 75, 53, 0.09);
    }

    .summary-card.total {
        --card-background: #f0faf2;
        --card-border: #d9efde;
        --icon-background: #dff4e4;
        --icon-color: #318451;
        --value-color: #246a41;
    }

    .summary-card.pending {
        --card-background: #fff9e9;
        --card-border: #f3e8c9;
        --icon-background: #fff0cb;
        --icon-color: #a77725;
        --value-color: #90661f;
    }

    .summary-card.approved {
        --card-background: #eef8ff;
        --card-border: #d7eaf7;
        --icon-background: #dceffc;
        --icon-color: #367ca5;
        --value-color: #2b6f95;
    }

    .summary-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        border-radius: 14px;
        background: var(--icon-background);
        color: var(--icon-color);
        font-size: 21px;
    }

    .summary-info {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .summary-card h3 {
        margin: 0 0 7px;
        color: #718176;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.5;
    }

    .summary-card strong {
        display: block;
        color: var(--value-color);
        font-size: 28px;
        font-weight: 800;
        line-height: 1.2;
    }

    .request-panel {
        margin-bottom: 24px;
        padding: 24px;
        background: #ffffff;
        border: 1px solid #e1eee4;
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(34, 75, 53, 0.04);
    }

    .panel-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }

    .panel-heading > i {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        background: #e8f5eb;
        color: #27834b;
        border-radius: 11px;
        font-size: 17px;
    }

    .panel-heading h3 {
        margin: 0 0 5px;
        color: #244b35;
        font-size: 18px;
        font-weight: 700;
    }

    .panel-heading p {
        margin: 0;
        color: #829087;
        font-size: 13px;
        line-height: 1.5;
    }

    .request-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e4eee6;
        border-radius: 10px;
    }

    .request-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .request-table thead {
        background: #f0f8f1;
    }

    .request-table th {
        padding: 14px 16px;
        text-align: left;
        color: #42634c;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        border-bottom: 1px solid #e1eee4;
    }

    .request-table td {
        padding: 15px 16px;
        border-bottom: 1px solid #edf3ee;
        color: #53645a;
        font-size: 13px;
        vertical-align: middle;
    }

    .request-table tbody tr {
        transition: background 0.2s;
    }

    .request-table tbody tr:hover {
        background: #f7fcf8;
    }

    .request-id {
        display: inline-block;
        padding: 6px 9px;
        background: #e8f5eb;
        color: #27834b;
        border-radius: 7px;
        font-weight: 700;
    }

    .request-name {
        color: #304b39;
        font-weight: 600;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-pending {
        background: #fff4d8;
        color: #9a6a00;
    }

    .status-approved {
        background: #e2f6e8;
        color: #207a3d;
    }

    .status-rejected {
        background: #fde8e7;
        color: #b93832;
    }

    .status-other {
        background: #edf0ee;
        color: #59675e;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-action-view {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 6px 10px;
        border: 1px solid #cbe4f5;
        border-radius: 6px;
        background: #eef8ff;
        color: #2b6f95;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-action-edit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 6px 10px;
        border: 1px solid #f0dfa8;
        border-radius: 6px;
        background: #fff9e6;
        color: #9a6a00;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-action-approve {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 6px 10px;
        border: 1px solid #bbf7d0;
        border-radius: 6px;
        background: #f0fdf4;
        color: #166534;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-action-reject {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 6px 10px;
        border: 1px solid #fecaca;
        border-radius: 6px;
        background: #fef2f2;
        color: #991b1b;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-delete-request {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 6px 10px;
        border: 1px solid #f2cecb;
        border-radius: 6px;
        background: #fff5f4;
        color: #bf3c35;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
    }

    .empty-requests {
        padding: 45px 20px !important;
        text-align: center;
        white-space: normal;
    }

    .request-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        padding: 14px 16px;
        border: 1px solid #bce4c7;
        border-radius: 9px;
        background: #eaf8ee;
        color: #236c3a;
        font-size: 14px;
    }

    /* Accept Modal Styling */
    .custom-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(20, 40, 29, 0.55);
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .custom-modal-backdrop.active {
        display: flex;
    }

    .custom-modal-box {
        width: 100%;
        max-width: 500px;
        background: #ffffff;
        border: 1px solid #d6eee0;
        border-radius: 16px;
        box-shadow: 0 18px 40px rgba(20, 50, 34, 0.2);
        overflow: hidden;
        animation: modalPop 0.18s ease-out;
    }

    @keyframes modalPop {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .custom-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 22px;
        background: linear-gradient(120deg, #e4f8ec, #f0f9ff);
        border-bottom: 1px solid #d6eee0;
    }

    .custom-modal-header h3 {
        margin: 0;
        color: #1f5c3a;
        font-size: 17px;
        font-weight: 700;
    }

    .custom-modal-close {
        background: transparent;
        border: none;
        font-size: 22px;
        color: #53645a;
        cursor: pointer;
        line-height: 1;
    }

    .custom-modal-body {
        padding: 20px 22px;
    }

    .modal-request-summary {
        padding: 12px 14px;
        margin-bottom: 15px;
        background: #f6fbf8;
        border: 1px solid #dceee2;
        border-radius: 10px;
        font-size: 13px;
        color: #2f4d3b;
        line-height: 1.6;
    }

    .custom-modal-body label {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
        font-weight: 700;
        color: #244b35;
    }

    .custom-modal-textarea {
        width: 100%;
        min-height: 115px;
        padding: 11px 12px;
        border: 1px solid #cde5d6;
        border-radius: 10px;
        font-size: 13px;
        font-family: inherit;
        color: #263b2e;
        line-height: 1.5;
        resize: vertical;
        box-sizing: border-box;
    }

    .custom-modal-textarea:focus {
        outline: none;
        border-color: #27834b;
        box-shadow: 0 0 0 3px rgba(39, 131, 75, 0.12);
    }

    .custom-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 14px 22px 18px;
        border-top: 1px solid #edf3ee;
    }

    .btn-modal-cancel {
        padding: 9px 16px;
        border: 1px solid #d5e2da;
        border-radius: 8px;
        background: #f8faf9;
        color: #53645a;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-modal-confirm {
        padding: 9px 18px;
        border: none;
        border-radius: 8px;
        background: #27834b;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-modal-confirm:hover {
        background: #1f6b3c;
    }
</style>

<div class="requests-page">

    <div class="page-heading">
        <div>
            <h2>Resource Requests</h2>
            <p>Monitor student organization resource requests, view details, edit, approve, or reject them.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="request-alert" id="requestSuccessAlert">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="request-summary">
        <div class="summary-card total">
            <div class="summary-icon"><i class="fa-solid fa-file-invoice"></i></div>
            <div class="summary-info">
                <h3>Total Requests</h3>
                <strong>{{ $requests->count() }}</strong>
            </div>
        </div>

        <div class="summary-card pending">
            <div class="summary-icon"><i class="fa-solid fa-clock"></i></div>
            <div class="summary-info">
                <h3>Pending Requests</h3>
                <strong>{{ $requests->where('status', 'Pending')->count() }}</strong>
            </div>
        </div>

        <div class="summary-card approved">
            <div class="summary-icon"><i class="fa-solid fa-circle-check"></i></div>
            <div class="summary-info">
                <h3>Approved Requests</h3>
                <strong>{{ $requests->where('status', 'Approved')->count() }}</strong>
            </div>
        </div>
    </div>

    <div class="request-panel">
        <div class="panel-heading">
            <i class="fa-solid fa-list-check"></i>
            <div>
                <h3>Student Requests Management</h3>
                <p>Review incoming requests from student organizations and update their status.</p>
            </div>
        </div>

        <div class="request-table-wrap">
            <table class="request-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Requester</th>
                        <th>Organization</th>
                        <th>Resource</th>
                        <th>Quantity</th>
                        <th>Date Needed</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($requests as $req)
                        <tr>
                            <td><span class="request-id">#{{ $req->id }}</span></td>
                            <td>
                                <span class="request-name">{{ $req->requester_name ?? ($req->user->name ?? 'N/A') }}</span><br>
                                <small style="color:#829087;">ID: {{ $req->school_id ?? 'N/A' }}</small>
                            </td>
                            <td><span class="request-name">{{ $req->organization->name ?? 'N/A' }}</span></td>
                            <td>{{ $req->resource->name ?? 'N/A' }}</td>
                            <td>{{ $req->quantity_requested }}</td>
                            <td>
                                @if($req->date_needed)
                                    {{ \Illuminate\Support\Carbon::parse($req->date_needed)->format('M d, Y') }}
                                @else
                                    <span style="color:#94a39a;">N/A</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusClass = 'status-other';
                                    if ($req->status === 'Pending') $statusClass = 'status-pending';
                                    elseif ($req->status === 'Approved') $statusClass = 'status-approved';
                                    elseif ($req->status === 'Rejected') $statusClass = 'status-rejected';
                                @endphp

                                <span class="status-badge {{ $statusClass }}">
                                    @if($req->status === 'Pending')
                                        <i class="fa-solid fa-clock"></i>
                                    @elseif($req->status === 'Approved')
                                        <i class="fa-solid fa-circle-check"></i>
                                    @elseif($req->status === 'Rejected')
                                        <i class="fa-solid fa-circle-xmark"></i>
                                    @else
                                        <i class="fa-solid fa-circle-info"></i>
                                    @endif
                                    {{ $req->status }}
                                </span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <!-- View Details (Always Visible) -->
                                    <a href="{{ route('admin.requests.show', $req->id) }}" class="btn-action-view" title="View Details">
                                        <i class="fa-solid fa-eye"></i> View
                                    </a>

                                    <!-- Edit, Accept, Reject (Shown ONLY when Pending; hidden once Approved/Rejected) -->
                                    @if($req->status === 'Pending')
                                        <a href="{{ route('admin.requests.edit', $req->id) }}" class="btn-action-edit" title="Edit Request">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </a>

                                        <button type="button"
                                            class="btn-action-approve"
                                            title="Approve Request & Send Consequences Message"
                                            onclick="openAcceptModal(
                                                '{{ route('admin.requests.update', $req->id) }}',
                                                '{{ addslashes($req->requester_name ?? ($req->user->name ?? 'Student')) }}',
                                                '{{ addslashes($req->resource->name ?? 'Resource') }}',
                                                '{{ $req->quantity_requested }}'
                                            )">
                                            <i class="fa-solid fa-check"></i> Accept
                                        </button>

                                        <form action="{{ route('admin.requests.update', $req->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to reject this request?');">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="Rejected">
                                            <button type="submit" class="btn-action-reject" title="Reject Request">
                                                <i class="fa-solid fa-xmark"></i> Reject
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Delete (Always Visible) -->
                                    <form action="{{ route('admin.requests.destroy', $req->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this request?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete-request" title="Delete Request">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-requests">
                                <strong>No resource requests found</strong>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL: Send Consequences Message & Approve Request -->
<div class="custom-modal-backdrop" id="acceptRequestModal">
    <div class="custom-modal-box">
        <div class="custom-modal-header">
            <h3><i class="fa-solid fa-circle-check" style="color:#27834b;"></i> Approve Request & Notify User</h3>
            <button type="button" class="custom-modal-close" onclick="closeAcceptModal()">&times;</button>
        </div>

        <form id="acceptRequestForm" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Approved">

            <div class="custom-modal-body">
                <div class="modal-request-summary">
                    <strong>Requester:</strong> <span id="modalRequesterName"></span><br>
                    <strong>Item Requested:</strong> <span id="modalResourceName"></span> (<span id="modalQty"></span> unit/s)
                </div>

                <label for="admin_message">
                    Message / Consequences Reminder (Lost or Damaged Item):
                </label>
                <textarea name="admin_message" id="admin_message" class="custom-modal-textarea" required>Your resource request has been APPROVED. Please be reminded that you and your organization are fully responsible for taking care of the borrowed item(s). Any loss or damage incurred while in your possession will require full replacement or payment of repair/replacement costs.</textarea>
            </div>

            <div class="custom-modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeAcceptModal()">Cancel</button>
                <button type="submit" class="btn-modal-confirm">
                    <i class="fa-solid fa-paper-plane"></i> Confirm Accept & Send
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAcceptModal(actionUrl, requesterName, resourceName, qty) {
        document.getElementById('acceptRequestForm').action = actionUrl;
        document.getElementById('modalRequesterName').textContent = requesterName;
        document.getElementById('modalResourceName').textContent = resourceName;
        document.getElementById('modalQty').textContent = qty;
        document.getElementById('acceptRequestModal').classList.add('active');
    }

    function closeAcceptModal() {
        document.getElementById('acceptRequestModal').classList.remove('active');
    }

    // Close modal when clicking outside the box
    document.getElementById('acceptRequestModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeAcceptModal();
        }
    });
</script>

@endsection
