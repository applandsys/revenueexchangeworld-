<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Publisher Dashboard - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top, #2b0a3d, #05010a);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, BlinkMacSystemFont;
        }

        .login-card {
            background: rgba(20, 20, 20, 0.9);
            border-radius: 16px;
            padding: 40px 35px;
            width: 100%;
            max-width: 420px;
            color: #fff;
            box-shadow: 0 20px 60px rgba(0,0,0,0.6);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
        }

        .brand-icon {
            font-size: 34px;
            font-weight: 800;
            color: #c084fc;
        }

        .brand-title {
            font-size: 22px;
            font-weight: 700;
            background: linear-gradient(90deg, #c084fc, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .form-control {
            background-color: #1f1f1f;
            border: 1px solid #333;
            color: #fff;
        }

        .form-control:focus {
            background-color: #1f1f1f;
            border-color: #a855f7;
            box-shadow: none;
            color: #fff;
        }

        .login-btn {
            background: #e5e5e5;
            border: none;
            color: #000;
            font-weight: 600;
            padding: 10px;
        }

        .login-btn:hover {
            background: #fff;
        }

        .text-muted {
            color: #9ca3af !important;
        }

        a {
            color: #c084fc;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9ca3af;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand">
        <div class="brand-icon">
            <img src="{{ asset('images/logo.png') }}" style="width: 100px" class="logo">
        </div>
        <div class="brand-title">Publisher Dashboard</div>
    </div>

    <h4 class="fw-bold mb-1">Welcome Back</h4>
    <p class="text-muted mb-4">Enter your credentials to access your dashboard.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="you@example.com"
                required
            >
        </div>

        <div class="mb-2 d-flex justify-content-between align-items-center">
            <label class="form-label mb-0">Password</label>
            <a href="{{ route('password.request') }}" class="small">Forgot password?</a>
        </div>

        <div class="mb-4 password-wrapper">
            <input
                type="password"
                name="password"
                class="form-control"
                id="password"
                required
            >
            <i class="bi bi-eye toggle-password" onclick="togglePassword()"></i>
        </div>

        <button type="submit" class="btn login-btn w-100 mb-4">
            Login
        </button>
    </form>

    <p class="text-center text-muted mb-3">
        New publisher?
        <a href="{{ route('register') }}">Sign up here</a>
    </p>

    <p class="text-center text-muted small mb-0">
        © 2026 Revenue Exchange World. All rights reserved.
    </p>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>

</body>
</html>
