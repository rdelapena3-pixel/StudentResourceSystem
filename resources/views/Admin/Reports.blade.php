@extends('layouts.admin')

@section('title', 'Reports')

@section('content')

<style>
    .report-page {
        padding: 8px;
        color: #294536;
    }

    .report-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
        padding: 24px 26px;
        background: linear-gradient(120deg, #e9f8ee, #f2fbf5);
        border: 1px solid #d7eddd;
        border-radius: 16px;
    }

    .report-page-header h2 {
        margin: 0 0 6px;
        color: #24623d;
        font-size: 25px;
        font-weight: 800;
    }

    .report-page-header p {
        margin: 0;
        color: #728779;
        font-size: 14px;
        line-height: 1.6;
    }

    .report-header-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #d8f2df;
        color: #27834b;
        font-size: 23px;
    }

    /* Summary Cards */

    .report-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 26px;
    }

    .report-summary-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
        overflow: hidden;
        padding: 22px 19px;
        background: #ffffff;
        border: 1px solid #e0eee4;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(43, 94, 61, 0.045);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .report-summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(43, 94, 61, 0.09);
    }

    .report-summary-card::after {
        content: '';
        position: absolute;
        right: -20px;
        bottom: -30px;
        width: 95px;
        height: 95px;
        border-radius: 50%;
        background: var(--card-decoration);
        opacity: 0.42;
        pointer-events: none;
    }

    .report-summary-card.organizations {
        --card-decoration: #c8efd4;
        --icon-background: #e4f7e9;
        --icon-color: #318451;
        --value-color: #246a41;
    }

    .report-summary-card.resources {
        --card-decoration: #cce8fa;
        --icon-background: #e5f3fc;
        --icon-color: #367ca5;
        --value-color: #2b6f95;
    }

    .report-summary-card.requests {
        --card-decoration: #f8e4bd;
        --icon-background: #fff4dc;
        --icon-color: #a77725;
        --value-color: #90661f;
    }

    .report-summary-card.allocations {
        --card-decoration: #e4dafa;
        --icon-background: #f0eafd;
        --icon-color: #7c63b2;
        --value-color: #6b52a0;
    }

    .report-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        flex-shrink: 0;
        border-radius: 13px;
        background: var(--icon-background);
        color: var(--icon-color);
        font-size: 20px;
    }

    .report-card-info {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .report-label {
        margin-bottom: 7px;
        color: #7b8c80;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.5;
    }

    .report-value {
        color: var(--value-color);
        font-size: 28px;
        font-weight: 800;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    /* Report Table Panel */

    .report-card {
        margin-bottom: 25px;
        padding: 25px;
        background: #ffffff;
        border: 1px solid #e0eee4;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(43, 94, 61, 0.04);
    }

    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .report-title-group {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .report-title-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #e7f7eb;
        color: #328451;
        font-size: 18px;
    }

    .report-header h3 {
        margin: 0 0 5px;
        color: #285f3d;
        font-size: 18px;
        font-weight: 750;
    }

    .report-header p {
        margin: 0;
        color: #829087;
        font-size: 13px;
        line-height: 1.5;
    }

    .report-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        background: #eaf7ed;
        border: 1px solid #d7eddd;
        color: #2d7747;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .report-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e5eee7;
        border-radius: 11px;
    }

    .report-table {
        width: 100%;
        min-width: 720px;
        border-collapse: collapse;
    }

    .report-table thead {
        background: #eff9f1;
    }

    .report-table th {
        padding: 15px 16px;
        text-align: left;
        color: #45694f;
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #deece1;
        white-space: nowrap;
    }

    .report-table td {
        padding: 16px;
        color: #566b5d;
        font-size: 13px;
        border-bottom: 1px solid #edf3ee;
        vertical-align: middle;
    }

    .report-table tbody tr {
        transition: background 0.2s ease;
    }

    .report-table tbody tr:hover {
        background: #f7fcf8;
    }

    .report-table tbody tr:last-child td {
        border-bottom: none;
    }

    .allocation-id {
        display: inline-block;
        padding: 7px 10px;
        background: #e5f6e9;
        border: 1px solid #d5eddb;
        color: #287345;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 750;
        white-space: nowrap;
    }

    .report-name {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #345b42;
        font-weight: 600;
        line-height: 1.5;
    }

    .report-name i {
        color: #64ae7b;
        font-size: 14px;
        flex-shrink: 0;
    }

    .date-value {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #53695a;
        white-space: nowrap;
    }

    .date-value i {
        color: #83ad8d;
        font-size: 12px;
    }

    .date-na {
        display: inline-block;
        padding: 5px 9px;
        background: #f3f6f3;
        color: #8b998f;
        border-radius: 6px;
        font-size: 12px;
        font-style: italic;
    }

    /* Empty State */

    .empty-state {
        padding: 48px 20px !important;
        text-align: center;
        color: #829189 !important;
    }

    .empty-state i {
        display: block;
        margin-bottom: 14px;
        color: #9bc9a6;
        font-size: 38px;
    }

    .empty-state strong {
        display: block;
        color: #456052;
        font-size: 15px;
    }

    .empty-state div {
        margin-top: 8px;
        color: #829189;
        font-size: 13px;
        line-height: 1.6;
    }

    /* Responsive Design */

    @media (max-width: 1100px) {
        .report-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .report-page {
            padding: 2px;
        }

        .report-page-header {
            padding: 19px;
        }

        .report-page-header h2 {
            font-size: 22px;
        }

        .report-summary {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .report-summary-card {
            padding: 18px;
        }

        .report-value {
            font-size: 25px;
        }

        .report-card {
            padding: 17px;
        }

        .report-header h3 {
            font-size: 16px;
        }

        .report-count {
            font-size: 11px;
        }
    }
</style>

<div class="report-page">

    <div class="report-page-header">
        <div>
            <h2>Reports &amp; Analytics</h2>
            <p>Review resource requests, organizations, resources, and allocation records.</p>
        </div>

        <div class="report-header-icon">
            <i class="fa-solid fa-chart-pie"></i>
        </div>
    </div>

    <div class="report-summary">

        <div class="report-summary-card organizations">
            <div class="report-icon">
                <i class="fa-solid fa-building-user"></i>
            </div>

            <div class="report-card-info">
                <div class="report-label">Total Organizations</div>
                <div class="report-value">{{ $totalOrganizations }}</div>
            </div>
        </div>

        <div class="report-summary-card resources">
            <div class="report-icon">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>

            <div class="report-card-info">
                <div class="report-label">Total Resources</div>
                <div class="report-value">{{ $totalResources }}</div>
            </div>
        </div>

        <div class="report-summary-card requests">
            <div class="report-icon">
                <i class="fa-solid fa-file-invoice"></i>
            </div>

            <div class="report-card-info">
                <div class="report-label">Total Requests</div>
                <div class="report-value">{{ $totalRequests }}</div>
            </div>
        </div>

        <div class="report-summary-card allocations">
            <div class="report-icon">
                <i class="fa-solid fa-hand-holding-hand"></i>
            </div>

            <div class="report-card-info">
                <div class="report-label">Total Allocations</div>
                <div class="report-value">{{ $totalAllocations }}</div>
            </div>
        </div>

    </div>

    <div class="report-card">

        <div class="report-header">
            <div class="report-title-group">
                <div class="report-title-icon">
                    <i class="fa-solid fa-chart-line"></i>
                </div>

                <div>
                    <h3>Recent Allocations Summary</h3>
                    <p>View the latest recorded resource allocations.</p>
                </div>
            </div>

            <span class="report-count">
                <i class="fa-solid fa-list"></i>
                {{ $recentAllocations->count() }}
                {{ $recentAllocations->count() == 1 ? 'Record' : 'Records' }}
            </span>
        </div>

        <div class="report-table-wrapper">
            <table class="report-table">

                <thead>
                    <tr>
                        <th>Allocation ID</th>
                        <th>Organization</th>
                        <th>Resource</th>
                        <th>Date Allocated</th>
                        <th>Return Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentAllocations as $alloc)

                        <tr>
                            <td>
                                <span class="allocation-id">
                                    #{{ $alloc->id }}
                                </span>
                            </td>

                            <td>
                                <div class="report-name">
                                    <i class="fa-solid fa-building"></i>
                                    <span>
                                        {{ $alloc->resourceRequest->organization->name ?? 'N/A' }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                <div class="report-name">
                                    <i class="fa-solid fa-box"></i>
                                    <span>
                                        {{ $alloc->resourceRequest->resource->name ?? 'N/A' }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                @if ($alloc->date_allocated)
                                    <span class="date-value">
                                        <i class="fa-regular fa-calendar"></i>
                                        {{ \Carbon\Carbon::parse($alloc->date_allocated)->format('M d, Y') }}
                                    </span>
                                @else
                                    <span class="date-na">N/A</span>
                                @endif
                            </td>

                            <td>
                                @if ($alloc->return_date)
                                    <span class="date-value">
                                        <i class="fa-regular fa-calendar-check"></i>
                                        {{ \Carbon\Carbon::parse($alloc->return_date)->format('M d, Y') }}
                                    </span>
                                @else
                                    <span class="date-na">N/A</span>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="fa-solid fa-chart-simple"></i>

                                <strong>No allocation records yet.</strong>

                                <div>
                                    Allocation records will appear here once resources have been allocated.
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection

