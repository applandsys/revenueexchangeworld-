<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Join as Publisher | Revenue Exchange World</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --rew-gold: #E6B844;
            --rew-gold-dark: #B5891F;
            --rew-gold-light: #F8E5A1;
        }

        body {
            min-height: 100vh;
            background: radial-gradient(circle at top, #1a1407, #05040a);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
            font-family: system-ui, -apple-system, BlinkMacSystemFont;
        }

        .signup-card {
            background: rgba(20, 20, 20, 0.92);
            border: 1px solid rgba(212, 175, 55, 0.18);
            border-radius: 16px;
            padding: 38px 34px;
            width: 100%;
            max-width: 460px;
            color: #fff;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .brand img {
            width: 46px;
            height: 46px;
            object-fit: contain;
            border-radius: 10px;
            background: #fff;
            padding: 5px;
        }

        .brand-title {
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(90deg, var(--rew-gold-light), var(--rew-gold));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .form-control {
            background-color: #1f1f1f;
            border: 1px solid #333;
            color: #fff;
        }

        .form-control::placeholder {
            color: #777;
        }

        .form-control:focus {
            background-color: #1f1f1f;
            border-color: var(--rew-gold);
            box-shadow: 0 0 0 0.15rem rgba(212, 175, 55, 0.30);
            color: #fff;
        }

        .form-label {
            color: #e3e3e3;
            font-weight: 600;
            font-size: 14px;
        }

        .form-hint {
            color: #8a8a8a;
            font-size: 12px;
        }

        .signup-btn {
            background: linear-gradient(135deg, var(--rew-gold), var(--rew-gold-dark));
            border: none;
            color: #000;
            font-weight: 700;
            padding: 12px;
        }

        .signup-btn:hover {
            background: linear-gradient(135deg, var(--rew-gold-light), var(--rew-gold));
            color: #000;
            box-shadow: 0 0 18px rgba(212, 175, 55, 0.45);
        }

        .info-box {
            background: rgba(212, 175, 55, 0.08);
            border: 1px solid rgba(212, 175, 55, 0.22);
            border-radius: 10px;
            color: #e8dcb6;
            font-size: 13px;
            padding: 12px 14px;
            display: flex;
            gap: 10px;
        }

        a {
            color: var(--rew-gold);
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .text-muted {
            color: #9ca3af !important;
        }
    </style>
</head>
<body>

<div class="signup-card">
    <div class="brand">
        <img src="{{ asset('images/logo.png') }}" alt="REW">
        <div class="brand-title">Publisher Dashboard</div>
    </div>

    <h4 class="fw-bold text-center mb-1">Join as Publisher</h4>
    <p class="text-muted text-center mb-4">Sign up to get started with managed inventory delegation</p>

    @if ($errors->any())
        <div class="alert alert-danger py-2">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Full Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="John Doe" required>
        </div>

        <div class="mb-3">
            <label class="form-label">WhatsApp Phone Number <span class="text-danger">*</span></label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+1234567890" required>
            <div class="form-hint mt-1">Format: +1234567890 (include country code)</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Email Address <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="publisher@example.com" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Website URL <span class="text-danger">*</span></label>
            <input type="text" name="website" class="form-control" value="{{ old('website') }}" placeholder="https://example.com" required>
            <div class="form-hint mt-1">Your website URL.</div>
        </div>

        <div class="mb-3">
            <label class="form-label">GAM Network ID</label>
            <input type="text" name="network_id" class="form-control" value="{{ old('network_id') }}" placeholder="e.g., 123456789">
        </div>

        <div class="info-box mb-4">
            <i class="bi bi-info-circle"></i>
            <span>By signing up, you agree to receive a Google AdManager invitation.</span>
        </div>

        <button type="submit" class="btn signup-btn w-100 mb-4">Sign Up</button>
    </form>

    <p class="text-center text-muted mb-3">
        Already a publisher?
        <a href="{{ route('login') }}">Sign in here</a>
    </p>

    <p class="text-center text-muted small mb-0">
        &copy; 2026 Revenue Exchange World. All rights reserved.
    </p>
</div>

</body>
</html>
