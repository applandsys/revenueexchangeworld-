<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Publisher Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('style.css')}}">
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #0d0d0d;
            color: #fff;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #2b124c, #120018);
            min-height: 100vh;
            position: fixed;
            display: flex;
            flex-direction: column;
        }

        .sidebar a,
        .sidebar .sidebar-link {
            color: #cfcfcf;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            border-radius: 6px;
            background: transparent;
            border: 0;
            text-align: left;
            width: 100%;
        }

        .sidebar a:hover,
        .sidebar .sidebar-link:hover,
        .sidebar a.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }

        .sidebar-footer {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: auto;
            padding-top: 18px;
        }

        /* Main */
        .main {
            margin-left: 260px;
        }

        /* Topbar */
        .topbar {
            height: 60px;
            background: #111;
            border-bottom: 1px solid #222;
        }

        /* Cards */
        .stat-card {
            background: #151515;
            border: 1px solid #222;
            border-radius: 14px;
            padding: 20px;
        }

        .stat-card small {
            color: #aaa;
        }

        .stat-down {
            color: #ff4d4f;
            font-size: 13px;
        }

        .form-control::placeholder {
            color: #777;
        }
        .form-select option {
            background: #151515;
        }

        /* Base text color for dark UI */
        .text-white {
            color: #ffffff !important;
        }

        /* Muted white (labels, hints, small text) */
        .text-white-muted {
            color: #e7e6e6 !important;
        }

        /* Secondary white (subtitles) */
        .text-white-soft {
            color: #d6d6d6 !important;
        }

        /* Disabled text */
        .text-white-disabled {
            color: #7a7a7a !important;
        }

        /* Labels */
        .form-label {
            color: #dcdcdc;
        }

        /* Inputs, textarea, select */
        .form-control,
        .form-select {
            color: #ffffff;
            background-color: #151515;
            border: 1px solid #2a2a2a;
        }

        /* Placeholder text */
        .form-control::placeholder,
        textarea::placeholder {
            color: #7c7c7c;
        }

        /* Focus state */
        .form-control:focus,
        .form-select:focus {
            background-color: #151515;
            color: #ffffff;
            border-color: #6f42c1;
            box-shadow: 0 0 0 0.15rem rgba(111, 66, 193, 0.35);
        }

        h1, h2, h3, h4, h5, h6 {
            color: #ffffff;
        }

        p, span, li {
            color: #e0e0e0;
        }
        label{
            color: #ffffff;
        }


    </style>
</head>
<body>

<div class="sidebar p-3">
    <h5 class="mb-4">H Publisher Dashboard</h5>

    <small class="text-uppercase text-muted">Menu</small>
    <a href="{{route('home')}}" class="{{ request()->routeIs('home') ? 'active' : '' }} mt-2"><i class="bi bi-grid me-2"></i>Dashboard</a>

    <small class="text-uppercase text-muted mt-4 d-block">Management</small>
    <a href="{{ route('manage.publishers') }}" class="{{ request()->routeIs('manage.publishers') ? 'active' : '' }}"><i class="bi bi-people me-2"></i>Manage Publishers</a>
    <a href="{{ route('manage.sites') }}" class="{{ request()->routeIs('manage.sites') ? 'active' : '' }}"><i class="bi bi-globe me-2"></i>Manage Sites</a>

    <small class="text-uppercase text-muted mt-4 d-block">Resources</small>
    <a href="{{ route('ad.tags') }}" class="{{ request()->routeIs('ad.tags') ? 'active' : '' }}"><i class="bi bi-tags me-2"></i>Ad Tags</a>

    <small class="text-uppercase text-muted mt-4 d-block">Operations</small>
    <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}"><i class="bi bi-bar-chart me-2"></i>Reports</a>

    <small class="text-uppercase text-muted mt-4 d-block">Payment</small>
    <a href="{{ route('earnings.index') }}" class="{{ request()->routeIs('earnings.*') ? 'active' : '' }}"><i class="bi bi-wallet2 me-2"></i>Earnings</a>
    <a href="{{route('invoices.index')}}" class="{{ request()->routeIs('invoices.*') ? 'active' : '' }}"><i class="bi bi-wallet2 me-2"></i>Invoice</a>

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
    <div class="topbar d-flex align-items-center justify-content-end px-4">
        <div class="dropdown">
            <button class="btn btn-dark rounded-circle" data-bs-toggle="dropdown">
                IN
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                <li class="px-3 py-2">
                    <strong>{{auth()->user()->name}}</strong><br>
                    <small class="text-muted">{{auth()->user()->email}}</small>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                <li><a class="dropdown-item" href="#">Support</a></li>
{{--                <li><a class="dropdown-item text-danger" href="#">Logout</a></li>--}}
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            Logout
                        </button>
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
