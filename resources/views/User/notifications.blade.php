@extends('layouts.student')

@section('title', 'Notifications - Resource Management System')

@section('content')

    <style>
        .page-banner {
            position: relative;
            overflow: hidden;
            padding: 27px 30px;
            margin-bottom: 25px;
            border: 1px solid #d6eee0;
            border-radius: 16px;
            background: linear-gradient(110deg, #e4f8ec, #edf7ff);
            box-shadow: 0 5px 18px rgba(32,72,53,.04);
        }

        .page-banner h1 {
            margin-bottom: 8px;
            color: #176b45;
            font-size: 27px;
            font-weight: 800;
        }

        .page-banner h1 i {
            margin-right: 8px;
        }

        .page-banner p {
            color: #718278;
            font-size: 13px;
            line-height: 1.7;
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

        .notification-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .notification-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 16px 20px;
            border-radius: 12px;
            border: 1px solid #e2eee5;
            background: #ffffff;
            transition: background 0.2s ease;
        }

        .notification-item.unread {
            background: #f1fbf4;
            border-color: #bce4c7;
            border-left: 4px solid #22ad68;
        }

        .notification-info h4 {
            margin: 0 0 5px;
            font-size: 14px;
            font-weight: 700;
            color: #1e4b34;
        }

        .notification-info p {
            margin: 0 0 6px;
            font-size: 13px;
            color: #53645a;
            line-height: 1.6;
        }

        .notification-time {
            font-size: 11px;
            color: #819087;
        }

        .btn-notif-read {
            padding: 7px 14px;
            border-radius: 8px;
            border: 1px solid #bce4c7;
            background: #e4f8ec;
            color: #1c6e42;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: background 0.2s;
        }

        .btn-notif-read:hover {
            background: #cceed9;
        }

        .badge-read {
            padding: 6px 12px;
            border-radius: 20px;
            background: #f1f5f9;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .alert-success-box {
            padding: 14px 18px;
            margin-bottom: 20px;
            border-radius: 12px;
            background: #e4f8ec;
            border: 1px solid #bce4c7;
            color: #176b45;
            font-size: 13px;
            font-weight: 600;
        }
    </style>

    <section class="page-banner">
        <h1>
            <i class="fa-solid fa-bell"></i>
            Notifications
        </h1>
        <p>
            Stay updated with admin responses, approval notices, and resource allocation schedules.
        </p>
    </section>

    @if(session('success'))
        <div class="alert-success-box">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <section class="student-content-card">
        <div class="student-content-header">
            <div>
                <h2>
                    <i class="fa-solid fa-inbox"></i>
                    All Notifications
                </h2>
                <p>Complete list of updates regarding your submitted resource requests and allocations.</p>
            </div>

            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="student-count-badge">
                    <i class="fa-solid fa-envelope"></i> {{ $unreadCount }} Unread
                </span>

                @if($unreadCount > 0)
                    <form action="{{ route('user.notifications.readAll') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn-notif-read">
                            <i class="fa-solid fa-check-double"></i> Mark All Read
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="student-content-body">
            <div class="notification-list">
                @forelse($notifications as $notif)
                    <div class="notification-item {{ !$notif->is_read ? 'unread' : '' }}">
                        <div class="notification-info">
                            <h4>
                                @if(!$notif->is_read)
                                    <i class="fa-solid fa-circle" style="font-size: 8px; color: #22ad68; margin-right: 6px; vertical-align: middle;"></i>
                                @endif
                                {{ $notif->title }}
                            </h4>
                            <p>{{ $notif->message }}</p>
                            <span class="notification-time">
                                <i class="fa-regular fa-clock"></i> {{ $notif->created_at->diffForHumans() }}
                            </span>
                        </div>

                        @if(!$notif->is_read)
                            <form action="{{ route('user.notifications.read', $notif->id) }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="btn-notif-read">
                                    <i class="fa-solid fa-check"></i> Mark Read
                                </button>
                            </form>
                        @else
                            <span class="badge-read">
                                <i class="fa-solid fa-check-double"></i> Read
                            </span>
                        @endif
                    </div>
                @empty
                    <div style="text-align: center; color: #819087; padding: 30px 20px; font-size: 13px;">
                        <i class="fa-regular fa-bell-slash" style="font-size: 28px; display: block; margin-bottom: 10px; color: #a3b8ac;"></i>
                        No notifications yet. You will be notified here once the admin updates your request.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

@endsection
