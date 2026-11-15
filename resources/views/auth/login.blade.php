<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Organization Resource System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .page-container {
            display: flex;
            background: #ffffff;
            width: 100%;
            max-width: 900px;
            min-height: 520px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        .design-side {
            flex: 1;
            background: linear-gradient(150deg, #114227 0%, #166534 50%, #15803d 100%);
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #ffffff;
            position: relative;
        }

        .design-side::after {
            content: "";
            position: absolute;
            bottom: -50px;
            left: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 50%;
            pointer-events: none;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
        }

        .logo-icon {
            width: 44px;
            height: 44px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #bbf7d0;
            backdrop-filter: blur(5px);
        }

        .logo-text {
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #dcfce7;
        }

        .design-content h1 {
            font-size: 30px;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 14px;
            color: #ffffff;
        }

        .design-content p {
            font-size: 14px;
            color: #dcfce7;
            opacity: 0.9;
            line-height: 1.6;
        }

        .design-footer {
            font-size: 12px;
            color: #bbf7d0;
            opacity: 0.7;
        }

        .form-side {
            flex: 1;
            padding: 45px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .form-header {
            margin-bottom: 24px;
        }

        h2 {
            color: #14532d;
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .subtitle {
            color: #64748b;
            font-size: 13px;
        }

        .tabs {
            display: flex;
            background: #f1f5f9;
            border-radius: 12px;
            padding: 5px;
            margin-bottom: 24px;
        }

        .tab {
            flex: 1;
            text-align: center;
            padding: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            border-radius: 9px;
            color: #64748b;
            background: transparent;
            transition: all 0.2s ease;
        }

        .tab.active {
            background: #14532d;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(20, 83, 45, 0.2);
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 7px;
            color: #475569;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i {
            position: absolute;
            left: 14px;
            color: #94a3b8;
            font-size: 14px;
            transition: color 0.2s;
        }

        input {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            font-size: 13px;
            background: #f8fafc;
            transition: all 0.2s ease;
            color: #0f172a;
        }

        input:focus {
            border-color: #16a34a;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1);
        }

        input:focus + i,
        .input-wrapper:focus-within i {
            color: #16a34a;
        }

        .btn-submit {
            width: 100%;
            background: #14532d;
            color: #ffffff;
            border: none;
            padding: 13px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-submit:hover {
            background: #166534;
            box-shadow: 0 4px 14px rgba(20, 83, 45, 0.25);
            transform: translateY(-1px);
        }

        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 20px;
            border: 1px solid;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border-color: #fecaca;
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border-color: #bbf7d0;
        }

        .form-container {
            display: none;
        }

        .form-container.active {
            display: block;
        }

        @media (max-width: 768px) {
            .page-container {
                flex-direction: column;
            }
            .design-side, .form-side {
                padding: 35px 30px;
            }
        }
    </style>
</head>

<body>

    <div class="page-container">

        <div class="design-side">
            <div>
                <div class="brand-logo">
                    <div class="logo-icon">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <span class="logo-text">Resource System</span>
                </div>

                <div class="design-content">
                    <h1>Student Organization Resources</h1>
                    <p>Streamline your organization's equipment requests, venue bookings, and resource allocations in one platform.</p>
                </div>
            </div>

            <div class="design-footer">
                &copy; {{ date('Y') }} Student Resource Management System
            </div>
        </div>

        <div class="form-side">

            <div class="form-header">
                <h2>Sign In</h2>
                <p class="subtitle">Select your account type to proceed</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="tabs">
                <button type="button" class="tab active" id="admin-tab" onclick="switchTab('admin')">Admin</button>
                <button type="button" class="tab" id="user-tab" onclick="switchTab('user')">Student</button>
            </div>

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <div id="admin-form" class="form-container active">
                    <div class="form-group">
                        <label for="admin-email">Admin Email</label>
                        <div class="input-wrapper">
                            <i class="fa-regular fa-envelope"></i>
                            <input type="email" id="admin-email" name="email" value="{{ old('email', 'admin@gmail.com') }}" placeholder="Enter admin email" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="admin-password">Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" id="admin-password" name="password" value="password123" placeholder="Enter password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Login as Admin
                    </button>
                </div>

                <div id="user-form" class="form-container">
                    <div class="form-group">
                        <label for="user-email">Student Email</label>
                        <div class="input-wrapper">
                            <i class="fa-regular fa-envelope"></i>
                            <input type="email" id="user-email" name="email" value="student@gmail.com" placeholder="Enter student email" disabled required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="user-password">Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" id="user-password" name="password" value="password123" placeholder="Enter password" disabled required>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Login as Student
                    </button>
                </div>
            </form>

            <div style="text-align: center; margin-top: 18px; font-size: 13px; color: #64748b;">
                Don't have an account yet? <a href="{{ route('register') }}" style="color: #14532d; font-weight: 700; text-decoration: none;">Register</a>
            </div>

        </div>
    </div>

    <script>
        function switchTab(role) {
            const adminTab = document.getElementById('admin-tab');
            const userTab = document.getElementById('user-tab');
            const adminForm = document.getElementById('admin-form');
            const userForm = document.getElementById('user-form');
            const adminEmail = document.getElementById('admin-email');
            const adminPassword = document.getElementById('admin-password');
            const userEmail = document.getElementById('user-email');
            const userPassword = document.getElementById('user-password');

            const isAdmin = role === 'admin';

            adminTab.classList.toggle('active', isAdmin);
            userTab.classList.toggle('active', !isAdmin);

            adminForm.classList.toggle('active', isAdmin);
            userForm.classList.toggle('active', !isAdmin);

            adminEmail.disabled = !isAdmin;
            adminPassword.disabled = !isAdmin;
            userEmail.disabled = isAdmin;
            userPassword.disabled = isAdmin;
        }
    </script>

</body>
</html>
