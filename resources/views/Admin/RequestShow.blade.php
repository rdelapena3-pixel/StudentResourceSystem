@extends('layouts.admin')

@section('title', 'Request Details')

@section('content')
<style>
    .detail-panel {
        padding: 24px;
        background: #ffffff;
        border: 1px solid #e1eee4;
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(34, 75, 53, 0.04);
        color: #263b2e;
    }
    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e1eee4;
    }
    .detail-header h2 {
        margin: 0;
        color: #244b35;
        font-size: 20px;
    }
    .btn-back {
        padding: 8px 14px;
        background: #f0f8f1;
        color: #27834b;
        border: 1px solid #d6eee0;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }
    .detail-table {
        width: 100%;
        border-collapse: collapse;
    }
    .detail-table th, .detail-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #edf3ee;
        text-align: left;
        font-size: 14px;
    }
    .detail-table th {
        width: 30%;
        color: #42634c;
        background: #f7fcf8;
    }
</style>

<div class="detail-panel">
    <div class="detail-header">
        <h2><i class="fa-solid fa-file-lines"></i> Request Details (#{{ $resourceRequest->id }})</h2>
        <a href="{{ route('admin.requests.index') }}" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Requests</a>
    </div>

    <table class="detail-table">
        <tr>
            <th>Requester Full Name</th>
            <td>{{ $resourceRequest->requester_name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>School ID</th>
            <td>{{ $resourceRequest->school_id ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Address</th>
            <td>{{ $resourceRequest->address ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Account Email</th>
            <td>{{ $resourceRequest->user->email ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Organization</th>
            <td>{{ $resourceRequest->organization->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Resource Requested</th>
            <td>{{ $resourceRequest->resource->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Quantity Requested</th>
            <td>{{ $resourceRequest->quantity_requested }}</td>
        </tr>
        <tr>
            <th>Date Needed</th>
            <td>{{ \Illuminate\Support\Carbon::parse($resourceRequest->date_needed)->format('M d, Y') }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td><strong>{{ $resourceRequest->status }}</strong></td>
        </tr>
    </table>
</div>
@endsection
