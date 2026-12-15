<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Panel')</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; min-height: 100vh; background-color: #f8fafc; color: #1e293b; }

        .sidebar { width: 260px; background: linear-gradient(180deg, #14532d 0%, #166534 100%); color: #ffffff; padding: 25px 20px; flex-shrink: 0; box-shadow: 4px 0 10px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: space-between; height: 100vh; position: sticky; top: 0; overflow-y: auto; }

        .sidebar-top { display: flex; flex-direction: column; }
        .sidebar h2 { font-size: 20px; font-weight: 700; margin-bottom: 35px; text-align: center; letter-spacing: 0.5px; border-bottom: 1px solid rgba(255,255,255,0.15); padding-bottom: 15px; color: #bbf7d0; display: flex; align-items: center; justify-content: center; gap: 10px; }
        .sidebar a { display: flex; align-items: center; color: #dcfce7; text-decoration: none; padding: 12px 16px; border-radius: 10px; margin-bottom: 8px; font-weight: 500; font-size: 14px; transition: all 0.2s ease; }
        .sidebar a i { margin-right: 12px; width: 18px; text-align: center; font-size: 15px; }
        .sidebar a:hover, .sidebar a.active { background-color: #15803d; color: #ffffff; transform: translateX(4px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }

        .notif-badge { margin-left: auto; background-color: #ef4444; color: #ffffff; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px; }

        .logout-container { padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .logout-btn { display: flex; align-items: center; justify-content: center; background-color: #fee2e2; color: #dc2626; border: none; padding: 12px 18px; border-radius: 10px; cursor: pointer; font-weight: 600; font-size: 14px; transition: all 0.2s ease; width: 100%; text-align: center; }
        .logout-btn i { margin-right: 8px; }
        .logout-btn:hover { background-color: #ef4444; color: white; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2); }

        .content { flex-grow: 1; padding: 30px; overflow-y: auto; background-color: #f4fbf7; }

        @media (max-width: 900px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: relative; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-top">
            <h2>
                <i class="fa-solid fa-graduation-cap"></i>
                Student Panel
            </h2>

            <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i> Dashboard
            </a>

            <a href="{{ route('user.requests.index') }}" class="{{ request()->routeIs('user.requests.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-lines"></i> My Requests
            </a>

            <a href="{{ route('user.allocations.index') }}" class="{{ request()->routeIs('user.allocations.*') ? 'active' : '' }}">
                <i class="fa-solid fa-box-archive"></i> Allocated Resources
            </a>

            <a href="{{ route('user.notifications.index') }}" class="{{ request()->routeIs('user.notifications.*') ? 'active' : '' }}">
                <i class="fa-solid fa-bell"></i> Notifications
                @php
                    $unreadNotifCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
                @endphp
                @if($unreadNotifCount > 0)
                    <span class="notif-badge">{{ $unreadNotifCount }}</span>
                @endif
            </a>
        </div>

        <div class="logout-container">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>
</body>
</html>
