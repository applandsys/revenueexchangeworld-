<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Publisher Dashboard | Revenue Exchange World</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    @php
        $titles = [
            'home' => 'Dashboard',
            'manage.publishers' => 'Manage Publishers',
            'manage.sites' => 'Manage Sites',
            'ad.tags' => 'Ad Tags',
            'reports.index' => 'Reports',
            'earnings.index' => 'Earnings',
            'payment.details' => 'Payment Details',
            'invoices.index' => 'Payment Details',
            'profile.edit' => 'Profile',
        ];
        $currentTitle = collect($titles)->first(fn ($t, $name) => request()->routeIs($name)) ?? 'Dashboard';

        $authUser = auth()->user();
        $initials = collect(explode(' ', (string) ($authUser->name ?? '')))
            ->filter()
            ->map(fn ($part) => mb_substr($part, 0, 1))
            ->take(2)
            ->implode('') ?: 'RW';
    @endphp

    <style>
        :root {
            --rew-gold: #E6B844;
            --rew-gold-dark: #B5891F;
            --rew-gold-light: #F8E5A1;
            --bg-dark: #0A0A0B;
            --card-bg: #141416;
            --border-color: rgba(212, 175, 55, 0.30);
        }

        body {
            background-color: var(--bg-dark);
            color: #fff;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #16130b, #0a0a0b);
            border-right: 1px solid var(--border-color);
            min-height: 100vh;
            position: fixed;
            display: flex;
            flex-direction: column;
            padding: 18px 14px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 6px 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            margin-bottom: 14px;
        }

        .sidebar-brand img {
            width: 38px;
            height: 38px;
            object-fit: contain;
            border-radius: 9px;
            background: #fff;
            padding: 4px;
        }

        .sidebar-brand .brand-name {
            font-weight: 800;
            font-size: 15px;
            line-height: 1.1;
            background: linear-gradient(135deg, var(--rew-gold-light), var(--rew-gold));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-brand small {
            color: #9a9a9a;
            font-size: 11px;
        }

        .sidebar a,
        .sidebar .sidebar-link {
            color: #cfcfcf;
            text-decoration: none;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            border-radius: 8px;
            background: transparent;
            border: 0;
            border-left: 3px solid transparent;
            text-align: left;
            width: 100%;
            font-size: 14px;
            font-weight: 500;
        }

        .sidebar a i,
        .sidebar .sidebar-link i {
            font-size: 16px;
            width: 22px;
        }

        .sidebar a:hover,
        .sidebar .sidebar-link:hover {
            background: rgba(212, 175, 55, 0.08);
            color: #fff;
        }

        .sidebar a.active {
            background: rgba(212, 175, 55, 0.14);
            border-left-color: var(--rew-gold);
            color: #fff;
        }

        .sidebar a.active i {
            color: var(--rew-gold);
        }

        .sidebar-section {
            color: #6f6f6f;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 14px 12px 6px;
        }

        .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            margin-top: auto;
            padding-top: 12px;
        }

        /* Main */
        .main {
            margin-left: 260px;
        }

        /* Topbar */
        .topbar {
            height: 62px;
            background: rgba(10, 10, 11, 0.92);
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 10;
            backdrop-filter: blur(6px);
        }

        .topbar .page-title {
            font-size: 15px;
            font-weight: 600;
            color: #e9e9e9;
        }

        .avatar-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: none;
            font-weight: 700;
            color: #1a1400;
            background: linear-gradient(135deg, var(--rew-gold-light), var(--rew-gold));
        }

        /* Cards / stat */
        .stat-card {
            background: var(--card-bg);
            border: 1px solid #222;
            border-radius: 14px;
            padding: 20px;
        }

        .stat-card small {
            color: #aaa;
        }

        /* ---- Gold accent overrides (cascade to all pages) ---- */
        .btn-light {
            background: linear-gradient(135deg, var(--rew-gold), var(--rew-gold-dark));
            border: none;
            color: #000;
            font-weight: 700;
        }

        .btn-light:hover,
        .btn-light:focus {
            background: linear-gradient(135deg, var(--rew-gold-light), var(--rew-gold));
            color: #000;
            box-shadow: 0 0 18px rgba(212, 175, 55, 0.45);
        }

        .btn-outline-light {
            border-color: var(--border-color);
            color: #f1e6c4;
        }

        .btn-outline-light:hover,
        .btn-check:checked + .btn-outline-light {
            background: rgba(212, 175, 55, 0.16);
            border-color: var(--rew-gold);
            color: #fff;
        }

        .badge.bg-primary,
        .bg-primary {
            background-color: var(--rew-gold) !important;
            color: #000 !important;
        }

        .text-primary {
            color: var(--rew-gold) !important;
        }

        a {
            color: var(--rew-gold);
        }

        .text-white-muted {
            color: #b6b6b6 !important;
        }

        .form-control,
        .form-select {
            color: #fff;
            background-color: #151515;
            border: 1px solid #2a2a2a;
        }

        .form-control::placeholder {
            color: #777;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #151515;
            color: #fff;
            border-color: var(--rew-gold);
            box-shadow: 0 0 0 0.15rem rgba(212, 175, 55, 0.30);
        }

        .form-select option {
            background: #151515;
        }

        .form-label,
        label {
            color: #dcdcdc;
        }

        h1, h2, h3, h4, h5, h6 {
            color: #fff;
        }

        .table-dark {
            --bs-table-bg: transparent;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <img src="{{ asset('images/logo.png') }}" alt="REW">
        <div>
            <div class="brand-name">Revenue Exchange World</div>
            <small>Publisher Dashboard</small>
        </div>
    </div>

    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}"><i class="bi bi-grid me-2"></i>Dashboard</a>

    <div class="sidebar-section">Management</div>
    <a href="{{ route('manage.publishers') }}" class="{{ request()->routeIs('manage.publishers') ? 'active' : '' }}"><i class="bi bi-people me-2"></i>Manage Publishers</a>
    <a href="{{ route('manage.sites') }}" class="{{ request()->routeIs('manage.sites') ? 'active' : '' }}"><i class="bi bi-globe me-2"></i>Manage Sites</a>

    <div class="sidebar-section">Resources</div>
    <a href="{{ route('ad.tags') }}" class="{{ request()->routeIs('ad.tags') ? 'active' : '' }}"><i class="bi bi-tags me-2"></i>Ad Tags</a>

    <div class="sidebar-section">Operations</div>
    <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}"><i class="bi bi-bar-chart me-2"></i>Reports</a>

    <div class="sidebar-section">Payment</div>
    <a href="{{ route('earnings.index') }}" class="{{ request()->routeIs('earnings.*') ? 'active' : '' }}"><i class="bi bi-wallet2 me-2"></i>Earnings</a>
    <a href="{{ route('payment.details') }}" class="{{ request()->routeIs('payment.details') || request()->routeIs('invoices.*') ? 'active' : '' }}"><i class="bi bi-credit-card me-2"></i>Payment Details</a>

    <div class="sidebar-footer">
        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}"><i class="bi bi-person-gear me-2"></i>User Profile</a>
        <a href="#"><i class="bi bi-life-preserver me-2"></i>Support</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link"><i class="bi bi-box-arrow-left me-2"></i>Logout</button>
        </form>
    </div>
</div>

<div class="main">
    <!-- Topbar -->
    <div class="topbar d-flex align-items-center justify-content-between px-4">
        <span class="page-title">{{ $currentTitle }}</span>

        <div class="dropdown">
            <button class="avatar-btn" data-bs-toggle="dropdown" aria-expanded="false">
                {{ $initials }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                <li class="px-3 py-2">
                    <strong>{{ $authUser->name ?? '' }}</strong><br>
                    <small class="text-muted">{{ $authUser->email ?? '' }}</small>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                <li><a class="dropdown-item" href="#">Support</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <!-- Content -->
    <div class="container-fluid p-4">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
