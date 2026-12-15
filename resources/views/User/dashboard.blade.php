@extends('layouts.student')

@section('title', 'Student Dashboard - Resource Management System')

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
        }

        .dashboard-welcome h1 i {
            margin-right: 8px;
        }

        .dashboard-welcome p {
            color: #718278;
            font-size: 13px;
            line-height: 1.7;
        }

        .student-cards-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .student-stat-card {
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

        .student-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(32,72,53,.08);
        }

        .student-stat-card::after {
            content: "";
            position: absolute;
            width: 105px;
            height: 105px;
            right: -25px;
            bottom: -35px;
            border-radius: 50%;
            pointer-events: none;
        }

        .organizations {
            background: #eff9f1;
            border-color: #d9eee0;
            border-top-color: #22ad68;
        }

        .organizations::after {
            background: rgba(177,226,188,.2);
        }

        .resources {
            background: #eff7ff;
            border-color: #dceafa;
            border-top-color: #429bdd;
        }

        .resources::after {
            background: rgba(160,211,247,.2);
        }

        .requests {
            background: #fff9ed;
            border-color: #f4e7c9;
            border-top-color: #efa72e;
        }

        .requests::after {
            background: rgba(255,211,126,.2);
        }

        .allocations {
            background: #f5f0ff;
            border-color: #e6dcfa;
            border-top-color: #9b7be5;
        }

        .allocations::after {
            background: rgba(196,173,255,.2);
        }

        .stat-card-top {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 18px;
        }

        .stat-card-label {
            color: #64786d;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .35px;
            line-height: 1.6;
        }

        .stat-card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            border-radius: 13px;
            font-size: 18px;
        }

        .organizations .stat-card-icon { background: #d9f3e2; color: #21804c; }
        .resources .stat-card-icon { background: #dceefe; color: #318fc7; }
        .requests .stat-card-icon { background: #fff0cd; color: #b47a20; }
        .allocations .stat-card-icon { background: #e9ddff; color: #9270d9; }

        .stat-card-number {
            position: relative;
            z-index: 1;
            margin-bottom: 10px;
            font-size: 30px;
            font-weight: 800;
            line-height: 1.1;
        }

        .organizations .stat-card-number { color: #26734a; }
        .resources .stat-card-number { color: #2d739b; }
        .requests .stat-card-number { color: #98691e; }
        .allocations .stat-card-number { color: #7655b5; }

        .stat-card-description {
            position: relative;
            z-index: 1;
            color: #819087;
            font-size: 11px;
            line-height: 1.5;
        }

        .student-content-card {
            overflow: hidden;
            background: #fff;
            border: 1px solid #dfece4;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(32,72,53,.04);
            margin-bottom: 25px;
        }

        .student-content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            padding: 23px 25px;
            background: #f3fbf5;
            border-bottom: 1px solid #e1eee5;
        }

        .student-content-header h2 {
            margin-bottom: 7px;
            color: #176b45;
            font-size: 17px;
            font-weight: 750;
        }

        .student-content-header p {
            color: #819087;
            font-size: 12px;
            line-height: 1.6;
        }

        .student-count-badge {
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

        .student-content-body {
            padding: 25px;
        }

        .student-quick-links {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .student-quick-link {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
            padding: 20px;
            background: #fbfdfb;
            border: 1px solid #e2eee5;
            border-radius: 12px;
            color: inherit;
            text-decoration: none;
            transition: .2s ease;
        }

        .student-quick-link:hover {
            background: #f0faf3;
            border-color: #b9e5c8;
            transform: translateY(-2px);
        }

        .quick-link-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 47px;
            height: 47px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #e0f5e7;
            color: #21804c;
            font-size: 18px;
        }

        .student-quick-link h3 {
            margin-bottom: 6px;
            color: #245b40;
            font-size: 14px;
            font-weight: 700;
        }

        .student-quick-link p {
            color: #819087;
            font-size: 12px;
            line-height: 1.5;
        }

        .quick-link-arrow {
            margin-left: auto;
            color: #7ba58a;
            flex-shrink: 0;
        }

        .dashboard-tables-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13px;
        }

        .data-table th {
            padding: 12px 15px;
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
            border-bottom: 1px solid #e2e8f0;
        }

        .data-table td {
            padding: 12px 15px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .badge-pending { background: #fef3c7; color: #b45309; }
        .badge-approved { background: #d1fae5; color: #047857; }
        .badge-rejected { background: #fee2e2; color: #b91c1c; }

        @media (max-width: 1150px) {
            .student-cards-grid, .dashboard-tables-grid {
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

            .student-quick-links, .dashboard-tables-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .student-cards-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .student-stat-card {
                min-height: 145px;
                padding: 20px;
            }
        }
    </style>

    <section class="dashboard-welcome">
        <h1>
            <i class="fa-solid fa-gauge-high"></i>
            Student Dashboard
        </h1>

        <p>
            Welcome to your student organization resource management dashboard.
            View available resources and track your request statuses in one place.
        </p>
    </section>

    <section class="student-cards-grid">

        <div class="student-stat-card organizations">
            <div class="stat-card-top">
                <div class="stat-card-label">Total Organizations</div>
                <div class="stat-card-icon">
                    <i class="fa-solid fa-building-user"></i>
                </div>
            </div>

            <div>
                <div class="stat-card-number">
                    {{ $totalOrganizations ?? 0 }}
                </div>
                <div class="stat-card-description">
                    Registered organizations
                </div>
            </div>
        </div>

        <div class="student-stat-card resources">
            <div class="stat-card-top">
                <div class="stat-card-label">Total Resources</div>
                <div class="stat-card-icon">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
            </div>

            <div>
                <div class="stat-card-number">
                    {{ $totalResources ?? 0 }}
                </div>
                <div class="stat-card-description">
                    Resources recorded in the system
                </div>
            </div>
        </div>

        <div class="student-stat-card requests">
            <div class="stat-card-top">
                <div class="stat-card-label">My Requests</div>
                <div class="stat-card-icon">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
            </div>

            <div>
                <div class="stat-card-number">
                    {{ $myRequestsCount ?? 0 }}
                </div>
                <div class="stat-card-description">
                    Resource requests you submitted
                </div>
            </div>
        </div>

        <div class="student-stat-card allocations">
            <div class="stat-card-top">
                <div class="stat-card-label">My Allocations</div>
                <div class="stat-card-icon">
                    <i class="fa-solid fa-box-open"></i>
                </div>
            </div>

            <div>
                <div class="stat-card-number">
                    {{ $myAllocationsCount ?? 0 }}
                </div>
                <div class="stat-card-description">
                    Resources allocated to you
                </div>
            </div>
        </div>

    </section>

    <div class="dashboard-tables-grid">

        <div class="student-content-card" style="margin-bottom: 0;">
            <div class="student-content-header">
                <div>
                    <h2><i class="fa-solid fa-box-open"></i> Available Resources</h2>
                    <p>Check the list of available items and equipment.</p>
                </div>
                <span class="student-count-badge">
                    <i class="fa-solid fa-circle-check"></i> Ready
                </span>
            </div>
            <div class="student-content-body" style="padding: 15px;">
                <div style="overflow-x: auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Category</th>
                                <th style="text-align: center;">Available Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @isset($availableResources)
                                @forelse($availableResources as $resource)
                                    <tr>
                                        <td style="font-weight: 600; color: #1e293b;">{{ $resource->name }}</td>
                                        <td>{{ $resource->category ?? 'General' }}</td>
                                        <td style="text-align: center;">
                                            <span style="background: #e2f8eb; color: #166534; padding: 4px 10px; border-radius: 12px; font-weight: 700; font-size: 11px;">
                                                {{ $resource->quantity }} units
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" style="text-align: center; color: #94a3b8; padding: 20px;">No available resources found.</td>
                                    </tr>
                                @endforelse
                            @else
                                <tr>
                                    <td colspan="3" style="text-align: center; color: #94a3b8; padding: 20px;">No data passed from controller.</td>
                                </tr>
                            @endisset
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="student-content-card" style="margin-bottom: 0;">
            <div class="student-content-header">
                <div>
                    <h2><i class="fa-solid fa-list-check"></i> Request Statuses</h2>
                    <p>Monitor if your requests are pending, approved, or rejected.</p>
                </div>
                <span class="student-count-badge">
                    <i class="fa-solid fa-clock-rotate-left"></i> Track
                </span>
            </div>
            <div class="student-content-body" style="padding: 15px;">
                <div style="overflow-x: auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Resource</th>
                                <th style="text-align: center;">Qty</th>
                                <th style="text-align: center;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @isset($myRecentRequests)
                                @forelse($myRecentRequests as $req)
                                    <tr>
                                        <td style="font-weight: 600; color: #1e293b;">{{ $req->resource->name ?? 'N/A' }}</td>
                                        <td style="text-align: center;">{{ $req->quantity_requested ?? $req->quantity ?? 0 }}</td>
                                        <td style="text-align: center;">
                                            @php $status = strtolower($req->status ?? 'pending'); @endphp
                                            @if($status == 'approved')
                                                <span class="badge-status badge-approved"><i class="fa-solid fa-check"></i> Approved</span>
                                            @elseif($status == 'rejected')
                                                <span class="badge-status badge-rejected"><i class="fa-solid fa-xmark"></i> Rejected</span>
                                            @else
                                                <span class="badge-status badge-pending"><i class="fa-solid fa-hourglass-half"></i> Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" style="text-align: center; color: #94a3b8; padding: 20px;">No requests submitted yet.</td>
                                    </tr>
                                @endforelse
                            @else
                                <tr>
                                    <td colspan="3" style="text-align: center; color: #94a3b8; padding: 20px;">No data passed from controller.</td>
                                </tr>
                            @endisset
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <section class="student-content-card">

        <div class="student-content-header">
            <div>
                <h2>
                    <i class="fa-solid fa-compass"></i>
                    Quick Access
                </h2>

                <p>
                    Quickly navigate to your resource management pages.
                </p>
            </div>

            <span class="student-count-badge">
                <i class="fa-solid fa-user-graduate"></i>
                Student Portal
            </span>
        </div>

        <div class="student-content-body">
            <div class="student-quick-links">

                <a href="{{ route('user.requests.index') }}" class="student-quick-link">
                    <div class="quick-link-icon">
                        <i class="fa-solid fa-file-circle-plus"></i>
                    </div>

                    <div>
                        <h3>My Requests</h3>
                        <p>Submit and monitor your resource requests.</p>
                    </div>

                    <i class="fa-solid fa-chevron-right quick-link-arrow"></i>
                </a>

                <a href="{{ route('user.allocations.index') }}" class="student-quick-link">
                    <div class="quick-link-icon">
                        <i class="fa-solid fa-box-open"></i>
                    </div>

                    <div>
                        <h3>Allocated Resources</h3>
                        <p>Check the resources allocated to you.</p>
                    </div>

                    <i class="fa-solid fa-chevron-right quick-link-arrow"></i>
                </a>

                <a href="{{ route('user.notifications.index') }}" class="student-quick-link">
                    <div class="quick-link-icon">
                        <i class="fa-solid fa-bell"></i>
                    </div>

                    <div>
                        <h3>Notifications</h3>
                        <p>View updates and admin messages on your requests.</p>
                    </div>

                    <i class="fa-solid fa-chevron-right quick-link-arrow"></i>
                </a>

            </div>
        </div>

    </section>

@endsection
