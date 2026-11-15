@extends('layouts.student')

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

    .summary-card::after {
        content: '';
        position: absolute;
        right: -24px;
        bottom: -35px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: var(--icon-background);
        opacity: 0.55;
        pointer-events: none;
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
        overflow-wrap: anywhere;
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
        min-width: 950px;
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

    .request-table tbody tr:last-child td {
        border-bottom: none;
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

    .btn-cancel-request {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 12px;
        border: 1px solid #f2cecb;
        border-radius: 6px;
        background: #fff5f4;
        color: #bf3c35;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-cancel-request:hover {
        background: #fde5e3;
    }

    .empty-requests {
        padding: 45px 20px !important;
        text-align: center;
        white-space: normal;
    }

    .empty-requests i {
        display: block;
        margin-bottom: 12px;
        color: #80b88e;
        font-size: 35px;
    }

    .empty-requests strong {
        display: block;
        margin-bottom: 7px;
        color: #365440;
        font-size: 15px;
    }

    .empty-requests span {
        color: #829087;
        font-size: 13px;
        line-height: 1.6;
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

    .request-alert button {
        margin-left: auto;
        padding: 0 4px;
        border: none;
        background: transparent;
        color: inherit;
        font-size: 20px;
        cursor: pointer;
    }

    .request-error-alert {
        align-items: flex-start;
        border-color: #f0c7c4;
        background: #fff0ef;
        color: #a8322b;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        font-size: 13px;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d6eee0;
        border-radius: 8px;
        font-size: 13px;
        outline: none;
    }

    .form-control:focus {
        border-color: #27834b;
        box-shadow: 0 0 0 3px rgba(39, 131, 75, 0.1);
    }

    .btn-submit {
        background: #27834b;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-submit:hover {
        background: #1f6b3c;
    }
</style>

<div class="requests-page">

    <div class="page-heading">
        <div>
            <h2>My Resource Requests</h2>
            <p>Submit and track your organization's resource requests to the admin.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="request-alert" id="requestSuccessAlert" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
            <button type="button" onclick="document.getElementById('requestSuccessAlert').remove()" aria-label="Close">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="request-alert request-error-alert" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @php
        $listRequests = $myRequests ?? $requests ?? collect();
    @endphp

    <div class="request-summary">
        <div class="summary-card total">
            <div class="summary-icon"><i class="fa-solid fa-file-invoice"></i></div>
            <div class="summary-info">
                <h3>Total Requests</h3>
                <strong>{{ $listRequests->count() }}</strong>
            </div>
        </div>

        <div class="summary-card pending">
            <div class="summary-icon"><i class="fa-solid fa-clock"></i></div>
            <div class="summary-info">
                <h3>Pending</h3>
                <strong>{{ $listRequests->where('status', 'Pending')->count() }}</strong>
            </div>
        </div>

        <div class="summary-card approved">
            <div class="summary-icon"><i class="fa-solid fa-circle-check"></i></div>
            <div class="summary-info">
                <h3>Approved</h3>
                <strong>{{ $listRequests->where('status', 'Approved')->count() }}</strong>
            </div>
        </div>
    </div>

    <!-- 1. Form para sa paghimo og Request - Naa na sa ibabaw -->
    <div class="request-panel">
        <div class="panel-heading">
            <i class="fa-solid fa-plus-circle"></i>
            <div>
                <h3>Request a New Resource</h3>
                <p>Fill out the form below to request equipment or resources from the admin.</p>
            </div>
        </div>

        <form action="{{ route('user.requests.store') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px;">
                <div class="form-group">
                    <label for="resource_id">Select Resource</label>
                    <select name="resource_id" id="resource_id" class="form-control" required>
                        <option value="">-- Choose Resource --</option>
                        @foreach($resources as $resource)
                            <option value="{{ $resource->id }}">{{ $resource->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity_requested">Quantity</label>
                    <input type="number" name="quantity_requested" id="quantity_requested" class="form-control" min="1" required>
                </div>

                <div class="form-group">
                    <label for="date_needed">Date Needed</label>
                    <input type="date" name="date_needed" id="date_needed" class="form-control" required>
                </div>
            </div>

            <div style="margin-top: 15px;">
                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-paper-plane"></i> Submit Request
                </button>
            </div>
        </form>
    </div>

    <!-- 2. Listahan sa mga Requests (Tracker) - Naa na sa ubos -->
    <div class="request-panel">
        <div class="panel-heading">
            <i class="fa-solid fa-list-check"></i>
            <div>
                <h3>My Request Status Tracker</h3>
                <p>Monitor whether your requests have been approved or rejected by the admin.</p>
            </div>
        </div>

        <div class="request-table-wrap">
            <table class="request-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Resource</th>
                        <th>Quantity</th>
                        <th>Date Needed</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($listRequests as $req)
                        <tr>
                            <td><span class="request-id">#{{ $req->id }}</span></td>
                            <td><span class="request-name">{{ $req->resource->name ?? 'N/A' }}</span></td>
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
                                @if($req->status === 'Pending')
                                    <form action="{{ route('user.requests.destroy', $req->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to cancel this request?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-cancel-request" title="Cancel Request">
                                            <i class="fa-solid fa-xmark"></i> Cancel
                                        </button>
                                    </form>
                                @else
                                    <span style="color: #829087; font-size: 12px; font-weight: 600;">No action needed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-requests">
                                <i class="fa-solid fa-folder-open"></i>
                                <strong>No resource requests found</strong>
                                <span>You have not made any resource requests yet. Use the form above to submit one.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
