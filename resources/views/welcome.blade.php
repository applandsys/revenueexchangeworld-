<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publisher Dashboard | REW - Revenue Exchange World</title>
    <meta name="description" content="Publisher Dashboard by REW - Professional Google Ad Manager reporting and management platform for publishers.">
    <meta name="keywords" content="GAM, Google Ad Manager, AdTech, Reporting, Analytics, MCM, Publisher Dashboard, REW">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="Publisher Dashboard | REW">
    <meta property="og:description" content="Professional Google Ad Manager Reporting & Management Platform for Publishers">
    <meta property="og:type" content="website">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --rew-gold: #E6B844;
            --rew-gold-dark: #B5891F;
            --rew-gold-light: #F8E5A1;
            --bg-dark: #0A0A0B;
            --card-bg: #141416;
            --border-color: rgba(212, 175, 55, 0.3);
            --text-secondary: #E9ECEF;
        }

        body {
            background-color: var(--bg-dark);
            color: #FFFFFF;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            margin: 0;
        }

        .portal-wrap {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 6rem 1.5rem;
            position: relative;
            background:
                radial-gradient(circle at 50% 0%, rgba(212, 175, 55, 0.18) 0%, transparent 55%),
                radial-gradient(circle at 50% 100%, rgba(170, 139, 44, 0.12) 0%, transparent 50%);
        }

        .portal-logo {
            width: 72px;
            height: 72px;
            object-fit: contain;
            border-radius: 16px;
            background: #FFFFFF;
            padding: 8px;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 30px rgba(212, 175, 55, 0.25);
        }

        .portal-title {
            font-size: clamp(2.2rem, 5vw, 3rem);
            font-weight: 800;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--rew-gold-light), var(--rew-gold));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .portal-subtitle {
            font-size: 1.15rem;
            color: var(--text-secondary);
            max-width: 36rem;
            margin: 0 auto 2.25rem;
            line-height: 1.6;
        }

        .btn-gold {
            background: linear-gradient(135deg, var(--rew-gold), var(--rew-gold-dark));
            color: #000;
            font-weight: 700;
            border: none;
            padding: 13px 32px;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-gold:hover {
            box-shadow: 0 0 22px rgba(212, 175, 55, 0.55);
            transform: translateY(-2px);
            color: #000;
        }

        .portal-footer {
            position: absolute;
            bottom: 1.25rem;
            left: 0;
            right: 0;
            font-size: 0.85rem;
            color: rgba(233, 236, 239, 0.6);
        }
    </style>
</head>
<body>
    <main class="portal-wrap">
        <div>
            <img src="{{ asset('images/logo.png') }}" alt="REW" class="portal-logo">
            <h1 class="portal-title">Publisher Dashboard</h1>
            <p class="portal-subtitle">Professional GAM reporting and analytics platform for publishers.</p>
            <div>
                <a href="{{ route('login') }}" class="btn-gold">
                    Access Dashboard <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
        <footer class="portal-footer">
            &copy; {{ date('Y') }} Revenue Exchange World. All rights reserved.
        </footer>
    </main>
</body>
</html>
