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
        gap: 8px;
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
        gap: 6px;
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
</style>

<div class="requests-page">

    <div class="page-heading">
        <div>
            <h2>Resource Requests</h2>
            <p>Monitor student organization resource requests, approve or reject them.</p>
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
                                    <form action="{{ route('admin.requests.update', $req->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="Approved">
                                        <button type="submit" class="btn-action-approve" title="Approve Request">
                                            <i class="fa-solid fa-check"></i> Accept
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.requests.update', $req->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="Rejected">
                                        <button type="submit" class="btn-action-reject" title="Reject Request">
                                            <i class="fa-solid fa-xmark"></i> Reject
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.requests.destroy', $req->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this request?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete-request" title="Delete Request">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-requests">
                                <strong>No resource requests found</strong>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
