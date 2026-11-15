<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Student Organization Resource System</title>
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

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 6px;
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
        }

        input {
            width: 100%;
            padding: 11px 14px 11px 40px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            font-size: 13px;
            background: #f8fafc;
            color: #0f172a;
            transition: all 0.2s ease;
        }

        input:focus {
            border-color: #16a34a;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1);
        }

        .btn-submit {
            width: 100%;
            background: #14532d;
            color: #ffffff;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-submit:hover {
            background: #166534;
            box-shadow: 0 4px 14px rgba(20, 83, 45, 0.25);
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 16px;
        }

        .login-link {
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #64748b;
        }

        .login-link a {
            color: #14532d;
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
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
                    <h1>Join the Student Portal</h1>
                    <p>Create your account to start requesting equipment, booking venues, and monitoring allocations easily.</p>
                </div>
            </div>

            <div class="design-footer">
                &copy; {{ date('Y') }} Student Resource Management System
            </div>
        </div>

        <div class="form-side">

            <div class="form-header">
                <h2>Create Account</h2>
                <p class="subtitle">Fill in your details to register as a student</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <div class="input-wrapper">
                        <i class="fa-regular fa-user"></i>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Student Email</label>
                    <div class="input-wrapper">
                        <i class="fa-regular fa-envelope"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="student@gmail.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="At least 8 characters" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter password" required>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-user-plus"></i>
                    Register Account
                </button>
            </form>

            <div class="login-link">
                Do you have an account? <a href="{{ route('login') }}">Sign In</a>
            </div>

        </div>
    </div>

</body>
</html>
