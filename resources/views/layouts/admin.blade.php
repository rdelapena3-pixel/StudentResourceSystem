<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resource Management System</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; min-height: 100vh; background-color: #f8fafc; color: #1e293b; }

        .sidebar { width: 260px; background: linear-gradient(180deg, #14532d 0%, #166534 100%); color: #ffffff; padding: 25px 20px; flex-shrink: 0; box-shadow: 4px 0 10px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: space-between; height: 100vh; position: sticky; top: 0; overflow-y: auto; }

        .sidebar-top { display: flex; flex-direction: column; }
        .sidebar h2 { font-size: 20px; font-weight: 700; margin-bottom: 35px; text-align: center; letter-spacing: 0.5px; border-bottom: 1px solid rgba(255,255,255,0.15); padding-bottom: 15px; color: #bbf7d0; }
        .sidebar a { display: flex; align-items: center; color: #dcfce7; text-decoration: none; padding: 12px 16px; border-radius: 10px; margin-bottom: 8px; font-weight: 500; font-size: 14px; transition: all 0.2s ease; }
        .sidebar a i { margin-right: 12px; width: 18px; text-align: center; font-size: 15px; }
        .sidebar a:hover, .sidebar a.active { background-color: #15803d; color: #ffffff; transform: translateX(4px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }

        .logout-container { padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .logout-btn { display: flex; align-items: center; justify-content: center; background-color: #fee2e2; color: #dc2626; border: none; padding: 12px 18px; border-radius: 10px; cursor: pointer; font-weight: 600; font-size: 14px; transition: all 0.2s ease; width: 100%; text-align: center; }
        .logout-btn i { margin-right: 8px; }
        .logout-btn:hover { background-color: #ef4444; color: white; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2); }

        .content { flex-grow: 1; padding: 30px; overflow-y: auto; background-color: #f4fbf7; }

        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background-color: #ffffff; padding: 20px 30px; border-radius: 14px; box-shadow: 0 4px 20px -2px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .topbar h1 { color: #14532d; font-size: 22px; font-weight: 700; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-top">
            <h2>Resource Admin</h2>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i> Dashboard
            </a>
            <a href="{{ route('admin.organizations.index') }}" class="{{ request()->routeIs('admin.organizations.*') ? 'active' : '' }}">
                <i class="fa-solid fa-building-user"></i> Organizations
            </a>
            <a href="{{ route('admin.resources.index') }}" class="{{ request()->routeIs('admin.resources.*') ? 'active' : '' }}">
                <i class="fa-solid fa-boxes-stacked"></i> Resources
            </a>
            <a href="{{ route('admin.requests.index') }}" class="{{ request()->routeIs('admin.requests.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-invoice"></i> Requests
            </a>
            <a href="{{ route('admin.allocations.index') }}" class="{{ request()->routeIs('admin.allocations.*') ? 'active' : '' }}">
                <i class="fa-solid fa-hand-holding-hand"></i> Allocations
            </a>
            <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> Reports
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
