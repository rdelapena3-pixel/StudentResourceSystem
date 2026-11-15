@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')

<style>
    .dashboard-welcome {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        margin-bottom: 25px;
        border: 1px solid #d6eee0;
        border-radius: 16px;
        background: linear-gradient(110deg, #e4f8ec, #edf7ff);
        box-shadow: 0 5px 18px rgba(32,72,53,.04);
    }

    .dashboard-welcome h1 {
        margin-bottom: 8px;
        color: #176b45;
        font-size: 27px;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dashboard-welcome p {
        color: #718278;
        font-size: 13px;
        line-height: 1.7;
    }

    /* Summary Cards Grid - Mula sa Student Design */

    .cards-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        min-width: 0;
        min-height: 178px;
        padding: 23px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        border: 1px solid transparent;
        border-top: 4px solid;
        border-radius: 14px;
        box-shadow: 0 5px 18px rgba(32,72,53,.045);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(32,72,53,.08);
    }

    .stat-card::after {
        content: "";
        position: absolute;
        width: 105px;
        height: 105px;
        right: -25px;
        bottom: -35px;
        border-radius: 50%;
        pointer-events: none;
    }

    .card-organizations {
        background: #eff9f1;
        border-color: #d9eee0;
        border-top-color: #22ad68;
    }

    .card-organizations::after {
        background: rgba(177,226,188,.25);
    }

    .card-resources {
        background: #eff7ff;
        border-color: #dceafa;
        border-top-color: #429bdd;
    }

    .card-resources::after {
        background: rgba(160,211,247,.25);
    }

    .card-requests {
        background: #fff9ed;
        border-color: #f4e7c9;
        border-top-color: #efa72e;
    }

    .card-requests::after {
        background: rgba(255,211,126,.25);
    }

    .card-allocations {
        background: #f5f0ff;
        border-color: #e6dcfa;
        border-top-color: #9b7be5;
    }

    .card-allocations::after {
        background: rgba(196,173,255,.25);
    }

    .stat-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 18px;
    }

    .stat-label {
        color: #64786d;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
        line-height: 1.6;
    }

    .stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 44px;
        height: 44px;
        border-radius: 13px;
        font-size: 18px;
    }

    .card-organizations .stat-icon { background: #d9f3e2; color: #21804c; }
    .card-resources .stat-icon { background: #dceefe; color: #318fc7; }
    .card-requests .stat-icon { background: #fff0cd; color: #b47a20; }
    .card-allocations .stat-icon { background: #e9ddff; color: #9270d9; }

    .stat-number {
        position: relative;
        z-index: 1;
        margin-bottom: 10px;
        font-size: 30px;
        font-weight: 800;
        line-height: 1.1;
    }

    .card-organizations .stat-number { color: #26734a; }
    .card-resources .stat-number { color: #2d739b; }
    .card-requests .stat-number { color: #98691e; }
    .card-allocations .stat-number { color: #7655b5; }

    .stat-description {
        position: relative;
        z-index: 1;
        color: #819087;
        font-size: 11px;
        line-height: 1.5;
    }

    /* Table Panel Design */

    .organizations-panel {
        overflow: hidden;
        background: #fff;
        border: 1px solid #dfece4;
        border-radius: 15px;
        box-shadow: 0 5px 18px rgba(32,72,53,.04);
        margin-bottom: 24px;
    }

    .panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        padding: 23px 25px;
        background: #f3fbf5;
        border-bottom: 1px solid #e1eee5;
    }

    .panel-header h3 {
        margin-bottom: 5px;
        color: #176b45;
        font-size: 17px;
        font-weight: 750;
    }

    .panel-header p {
        color: #819087;
        font-size: 12px;
        line-height: 1.6;
    }

    .organization-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        background: #e0f5e7;
        color: #217348;
        border-radius: 25px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    .organization-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 570px;
    }

    .organization-table thead {
        background: #f0fbf3;
    }

    .organization-table th {
        padding: 16px 25px;
        color: #567363;
        font-size: 11px;
        font-weight: 750;
        letter-spacing: 0.6px;
        text-align: left;
        text-transform: uppercase;
        border-bottom: 1px solid #e1eee5;
    }

    .organization-table td {
        padding: 18px 25px;
        color: #53665c;
        font-size: 13px;
        border-bottom: 1px solid #edf2ee;
        vertical-align: middle;
    }

    .organization-table tbody tr {
        transition: background 0.2s ease;
    }

    .organization-table tbody tr:hover {
        background: #f3fbf5;
    }

    .organization-table tbody tr:last-child td {
        border-bottom: none;
    }

    .organization-name {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #2d5942;
        font-weight: 700;
    }

    .organization-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #e3f6e9;
        color: #21804c;
        font-size: 17px;
        font-weight: 800;
    }

    .adviser-name {
        color: #3f6650;
        font-weight: 650;
    }

    .empty-state {
        padding: 45px 20px !important;
        text-align: center;
        color: #839188 !important;
    }

    .empty-icon {
        font-size: 30px;
        color: #27ae60;
        margin-bottom: 10px;
    }

    @media (max-width: 1150px) {
        .cards-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {
        .dashboard-welcome {
            padding: 22px;
        }

        .dashboard-welcome h1 {
            font-size: 23px;
        }

        .panel-header {
            padding: 19px;
        }
    }

    @media (max-width: 480px) {
        .cards-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .stat-card {
            min-height: 145px;
            padding: 20px;
        }
    }
</style>

<section class="dashboard-welcome">
    <h1>
        <i class="fa-solid fa-gauge-high"></i>
        Admin Dashboard
    </h1>
    <p>Welcome to your resource management system overview.</p>
</section>

<section class="cards-grid">

    <div class="stat-card card-organizations">
        <div class="stat-top">
            <span class="stat-label">Total Organizations</span>
            <div class="stat-icon">
                <i class="fa-solid fa-building-user"></i>
            </div>
        </div>
        <div>
            <div class="stat-number">{{ $totalOrganizations }}</div>
            <div class="stat-description">Registered organizations</div>
        </div>
    </div>

    <div class="stat-card card-resources">
        <div class="stat-top">
            <span class="stat-label">Total Resources</span>
            <div class="stat-icon">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
        </div>
        <div>
            <div class="stat-number">{{ $totalResources }}</div>
            <div class="stat-description">Available resource records</div>
        </div>
    </div>

    <div class="stat-card card-requests">
        <div class="stat-top">
            <span class="stat-label">Total Requests</span>
            <div class="stat-icon">
                <i class="fa-solid fa-file-invoice"></i>
            </div>
        </div>
        <div>
            <div class="stat-number">{{ $totalRequests }}</div>
            <div class="stat-description">Resource requests submitted</div>
        </div>
    </div>

    <div class="stat-card card-allocations">
        <div class="stat-top">
            <span class="stat-label">Total Allocations</span>
            <div class="stat-icon">
                <i class="fa-solid fa-hand-holding-hand"></i>
            </div>
        </div>
        <div>
            <div class="stat-number">{{ $totalAllocations }}</div>
            <div class="stat-description">Resources allocated</div>
        </div>
    </div>

</section>

<section class="organizations-panel">

    <div class="panel-header">
        <div>
            <h3>Registered Organizations &amp; Advisers</h3>
            <p>Overview of registered student organizations.</p>
        </div>

        <span class="organization-count">
            <i class="fa-solid fa-building-user"></i>
            {{ $totalOrganizations }}
            {{ $totalOrganizations == 1 ? 'Organization' : 'Organizations' }}
        </span>
    </div>

    <div class="table-scroll">
        <table class="organization-table">
            <thead>
                <tr>
                    <th>Organization Name</th>
                    <th>Description</th>
                    <th>Adviser Name</th>
                </tr>
            </thead>

            <tbody>
                @forelse($organizations as $org)
                    <tr>
                        <td>
                            <div class="organization-name">
                                <div class="organization-avatar">
                                    <i class="fa-solid fa-building-user"></i>
                                </div>
                                <span>{{ $org->name }}</span>
                            </div>
                        </td>

                        <td>
                            {{ $org->description ?: 'No description provided' }}
                        </td>

                        <td>
                            <span class="adviser-name">
                                {{ $org->adviser_name ?: 'Not assigned' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="empty-state">
                            <div class="empty-icon">
                                <i class="fa-solid fa-building-user"></i>
                            </div>
                            <strong>No organizations registered yet.</strong>
                            <div style="margin-top: 7px;">
                                Registered organizations will appear here.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</section>

@endsection
