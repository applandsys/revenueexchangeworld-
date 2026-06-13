<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REW - Revenue Exchange World</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* --- Color Schema based on logo.png --- */
        :root {
            --rew-gold: #D4AF37;       /* Primary Gold */
            --rew-gold-dark: #AA8B2C;  /* Hover/Darker Gold */
            --rew-gold-light: #F4E09E; /* Text Highlights */
            --bg-dark: #0A0A0B;        /* Deep background */
            --card-bg: #141416;        /* Slightly lighter for cards */
            --border-color: rgba(212, 175, 55, 0.3);
            --text-bright: #F8F9FA;    /* Very bright off-white */
            --text-secondary: #E9ECEF; /* Lighter alternative to muted text */
        }

        body {
            background-color: var(--bg-dark);
            color: #FFFFFF;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        /* Utilities */
        .text-gold { color: var(--rew-gold) !important; }
        .bg-gold { background-color: var(--rew-gold) !important; color: #000 !important; }
        .text-secondary-bright { color: var(--text-secondary) !important; }

        /* Buttons */
        .btn-gold {
            background: linear-gradient(135deg, var(--rew-gold), var(--rew-gold-dark));
            color: #000;
            font-weight: 700;
            border: none;
            padding: 12px 28px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-gold:hover {
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.5);
            transform: translateY(-2px);
            color: #000;
        }
        .btn-outline-gold {
            background: transparent;
            color: var(--rew-gold-light);
            font-weight: 700;
            border: 2px solid var(--rew-gold);
            padding: 11px 28px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-outline-gold:hover {
            background: var(--rew-gold);
            color: #000;
        }

        /* Navbar */
        .navbar {
            background-color: rgba(10, 10, 11, 0.98);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
        }
        .navbar-nav .nav-link {
            color: #FFFFFF;
            font-size: 0.95rem;
            font-weight: 500;
            margin: 0 10px;
            cursor: pointer;
        }
        .navbar-nav .nav-link:hover {
            color: var(--rew-gold-light);
        }
        .navbar-brand img {
            height: 40px;
        }

        /* Hover Dropdown Mega Menu */
        .nav-item.dropdown .bi-chevron-down {
            transition: transform 0.3s ease;
            display: inline-block;
        }

        @media (min-width: 992px) {
            .nav-item.dropdown:hover .bi-chevron-down {
                transform: rotate(180deg);
            }
            .nav-item.dropdown:hover .dropdown-menu {
                display: block;
                visibility: visible;
                opacity: 1;
                transform: translateY(0);
            }
            .navbar .dropdown-menu {
                display: block;
                visibility: hidden;
                opacity: 0;
                transform: translateY(15px);
                transition: all 0.3s ease;
                margin-top: 0;
            }
        }

        .mega-menu {
            width: 480px;
            background-color: rgba(20, 20, 22, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.6);
            left: 50%;
            transform: translateX(-50%) !important; /* Centers dropdown under the nav item */
        }

        .mega-menu-item {
            display: block;
            padding: 12px 15px;
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.2s ease;
        }
        .mega-menu-item:hover {
            background-color: rgba(212, 175, 55, 0.1);
        }
        .mega-menu-item .title {
            font-weight: 700;
            font-size: 1rem;
            color: #FFFFFF;
            display: block;
            margin-bottom: 2px;
            transition: color 0.2s ease;
        }
        .mega-menu-item:hover .title {
            color: var(--rew-gold-light);
        }
        .mega-menu-item .subtitle {
            font-size: 0.85rem;
            color: var(--text-secondary);
            display: block;
        }

        /* Hero Section */
        .hero-section {
            padding: 120px 0 80px;
            background: radial-gradient(circle at top center, rgba(212, 175, 55, 0.2) 0%, var(--bg-dark) 60%);
            text-align: center;
        }
        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            color: #FFFFFF;
        }

        /* Cards */
        .rew-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 30px;
            height: 100%;
            transition: all 0.3s ease;
        }
        .rew-card:hover {
            border-color: var(--rew-gold-light);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.15);
            transform: translateY(-5px);
        }
        .rew-card h5, .rew-card h6 {
            color: #FFFFFF;
            font-weight: 600;
        }
        .icon-box {
            width: 48px;
            height: 48px;
            background: rgba(212, 175, 55, 0.15);
            color: var(--rew-gold-light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        /* Stats & Numbers */
        .stat-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
        }
        .stat-card h2 {
            color: var(--rew-gold-light);
            font-weight: 800;
            font-size: 2.5rem;
        }

        /* Footer */
        footer {
            border-top: 1px solid var(--border-color);
            padding-top: 60px;
            margin-top: 80px;
        }
        .footer-link {
            color: var(--text-bright);
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            font-size: 0.95rem;
        }
        .footer-link:hover {
            color: var(--rew-gold-light);
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="{{ asset('images/logo.png') }}" style="width: 100px; height: auto" class="logo">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="bi bi-list text-white fs-1"></i>
        </button>
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link">Home</a>
                </li>
                <!-- Dropdown Implementation as per image -->
                <li class="nav-item dropdown position-relative">
                    <a class="nav-link" id="solutionsDropdown" role="button" aria-expanded="false">
                        Solutions <i class="bi bi-chevron-down ms-1" style="font-size: 0.7rem;"></i>
                    </a>
                    <!-- Mega Menu -->
                    <div class="dropdown-menu mega-menu border-0" aria-labelledby="solutionsDropdown">
                        <div class="row g-3">
                            <!-- Column 1 -->
                            <div class="col-6">
                                <a href="#" class="mega-menu-item mb-3">
                                    <span class="title">All Solutions</span>
                                    <span class="subtitle">Overview</span>
                                </a>
                                <a href="#" class="mega-menu-item mb-3">
                                    <span class="title">App Monetization</span>
                                    <span class="subtitle">Mobile apps</span>
                                </a>
                                <a href="#" class="mega-menu-item">
                                    <span class="title">Header Bidding</span>
                                    <span class="subtitle">Real-time bidding</span>
                                </a>
                            </div>
                            <!-- Column 2 -->
                            <div class="col-6">
                                <a href="#" class="mega-menu-item mb-3">
                                    <span class="title">Web Monetization</span>
                                    <span class="subtitle">Website revenue</span>
                                </a>
                                <a href="#" class="mega-menu-item mb-3">
                                    <span class="title">CTV/FAST</span>
                                    <span class="subtitle">Connected TV</span>
                                </a>
                                <a href="#" class="mega-menu-item">
                                    <span class="title">IVT Protection</span>
                                    <span class="subtitle">Bot detection</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="nav-item"><a class="nav-link">Technology</a></li>
                <li class="nav-item"><a class="nav-link">Industries</a></li>
                <li class="nav-item"><a class="nav-link">Blog</a></li>
                <li class="nav-item"><a class="nav-link">About</a></li>
                <li class="nav-item"><a class="nav-link">Publishers FAQ</a></li>
            </ul>
        </div>
        <div class="d-none d-lg-block">
            <button class="btn btn-gold">Get Started <i class="bi bi-arrow-right ms-2"></i></button>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1>Unlock Your Monetization<br>Potential with REW</h1>
                <p class="lead text-white mb-5 fw-normal">An App monetization, apps, and CPI platforms maximization network through Google Ad Manager, Google AdX, and direct Ad requests with partners.</p>
                <div class="d-flex justify-content-center gap-3 mb-5">
                    <button class="btn btn-gold">Meet a gaming rep <i class="bi bi-arrow-right ms-2"></i></button>
                    <button class="btn btn-outline-gold">Sign up now <i class="bi bi-arrow-right ms-2"></i></button>
                </div>
                <div class="d-flex justify-content-center gap-4 text-white small fw-bold">
                    <span><i class="bi bi-shield-check text-gold fs-5 align-middle me-2"></i> Rating on G2 4.9 stars</span>
                    <span><i class="bi bi-check-circle text-gold fs-5 align-middle me-2"></i> Publisher Operations</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Services -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-white">Our services</h2>
            <p class="text-secondary-bright fs-5">Direct monetization partners for Google AdX. We provide exclusive ad valuation and target filters across both web and app inventory through our REW Platform.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4"><div class="rew-card"><div class="icon-box"><i class="bi bi-graph-up-arrow"></i></div><h5>AdOps Management</h5><p class="text-secondary-bright small">We handle everything from account setup to optimizing programmatic yield, and account management for GAM/AdX.</p></div></div>
            <div class="col-md-4"><div class="rew-card"><div class="icon-box"><i class="bi bi-phone"></i></div><h5>Software Rollout</h5><p class="text-secondary-bright small">Custom frameworks and tools for specific cases that push ad revenue to the highest scale possible.</p></div></div>
            <div class="col-md-4"><div class="rew-card"><div class="icon-box"><i class="bi bi-code-slash"></i></div><h5>Mobile App Monetization</h5><p class="text-secondary-bright small">Maximize ad revenue with premium demand models targeting in-app ad formats.</p></div></div>
            <div class="col-md-4"><div class="rew-card"><div class="icon-box"><i class="bi bi-headset"></i></div><h5>Expert Support</h5><p class="text-secondary-bright small">Continuous guidance 24/7. We aim to scale ROI metrics with personal support via chat.</p></div></div>
            <div class="col-md-4"><div class="rew-card"><div class="icon-box"><i class="bi bi-badge-ad"></i></div><h5>Alternative Ad Formats</h5><p class="text-secondary-bright small">From rewarded video to playables, we provide access to distinct formats for your traffic.</p></div></div>
            <div class="col-md-4"><div class="rew-card"><div class="icon-box"><i class="bi bi-globe"></i></div><h5>Header Bidding Setup</h5><p class="text-secondary-bright small">Prebid setups integrating top global SSPs to bid simultaneously for your ad units.</p></div></div>
        </div>
    </div>
</section>

<!-- Why Us Section -->
<section class="py-5" style="background: rgba(255,255,255,0.03);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h6 class="text-gold fw-bold tracking-wide">WHY US</h6>
                <h2 class="fw-bold mb-4 text-white">What makes us different?</h2>

                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="rew-card p-3">
                            <i class="bi bi-person-check text-gold fs-3 mb-2 d-block"></i>
                            <h6>Personalized solutions</h6>
                            <p class="text-secondary-bright small mb-0">We tailor strategies specifically matched to achieving your goals.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="rew-card p-3">
                            <i class="bi bi-people text-gold fs-3 mb-2 d-block"></i>
                            <h6>Industry Relationships</h6>
                            <p class="text-secondary-bright small mb-0">Strong ties with exclusive networks and Tier 1 direct advertisers.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="rew-card p-3">
                            <i class="bi bi-lightning text-gold fs-3 mb-2 d-block"></i>
                            <h6>Proven Expertise</h6>
                            <p class="text-secondary-bright small mb-0">Years of experience in navigating the complex world of programmatic.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="rew-card p-3">
                            <i class="bi bi-chat-dots text-gold fs-3 mb-2 d-block"></i>
                            <h6>Exceptional Support</h6>
                            <p class="text-secondary-bright small mb-0">Dedicated account managers ensuring smooth integrations.</p>
                        </div>
                    </div>
                </div>
                <button class="btn btn-outline-gold mt-4">Get Started <i class="bi bi-arrow-right ms-2"></i></button>
            </div>
            <div class="col-lg-6 text-center">
                <div class="p-5 rounded-circle" style="background: radial-gradient(circle, rgba(212, 175, 55, 0.25) 0%, transparent 70%);">
                    <i class="bi bi-bar-chart-fill" style="font-size: 15rem; color: var(--rew-gold-light); opacity: 0.9;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Impact in Numbers -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-3 text-white">Our Impact in Numbers</h2>
        <p class="text-secondary-bright fs-5 mb-5">Our results translate globally. Connect with a network that produces.</p>

        <div class="row g-4 mb-4">
            <div class="col-md-4"><div class="stat-card"><h2>2B+</h2><p class="mb-0 text-white fw-bold small">MONTHLY AD IMPRESSIONS</p></div></div>
            <div class="col-md-4"><div class="stat-card"><h2>600+</h2><p class="mb-0 text-white fw-bold small">ACTIVE PUBLISHERS</p></div></div>
            <div class="col-md-4"><div class="stat-card"><h2>1M$+</h2><p class="mb-0 text-white fw-bold small">MONTHLY REVENUE GENERATED</p></div></div>
        </div>
        <div class="row g-4">
            <div class="col-md-3"><div class="stat-card py-3"><h4 class="text-gold mb-1 fw-bold">35-45%</h4><p class="mb-0 text-white fw-bold" style="font-size: 0.8rem;">AVG REVENUE UPLIFT</p></div></div>
            <div class="col-md-3"><div class="stat-card py-3"><h4 class="text-gold mb-1 fw-bold">70%+</h4><p class="mb-0 text-white fw-bold" style="font-size: 0.8rem;">VIEWABILITY RATE</p></div></div>
            <div class="col-md-3"><div class="stat-card py-3"><h4 class="text-gold mb-1 fw-bold">24/7</h4><p class="mb-0 text-white fw-bold" style="font-size: 0.8rem;">EXPERT SUPPORT</p></div></div>
            <div class="col-md-3"><div class="stat-card py-3"><h4 class="text-gold mb-1 fw-bold">15+</h4><p class="mb-0 text-white fw-bold" style="font-size: 0.8rem;">AD FORMATS</p></div></div>
        </div>
    </div>
</section>

<!-- Trusted & Certified -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-3 text-white">Trusted & Certified</h2>
        <p class="text-secondary-bright fs-5 mb-5">We hold industry standards and partnerships that validate our expertise.</p>

        <div class="row justify-content-center g-4">
            <div class="col-md-3">
                <div class="rew-card text-center">
                    <i class="bi bi-patch-check text-gold fs-1 mb-3"></i>
                    <h5>MCM<br>Partners</h5>
                    <p class="text-secondary-bright small">Working with Google AdX Partners</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="rew-card text-center">
                    <i class="bi bi-shield-lock text-gold fs-1 mb-3"></i>
                    <h5>Policy-First</h5>
                    <p class="text-secondary-bright small">Strict Google Compliance</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="rew-card text-center">
                    <i class="bi bi-file-earmark-lock text-gold fs-1 mb-3"></i>
                    <h5>GDPR/CCPA</h5>
                    <p class="text-secondary-bright small">Privacy Compliant</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="rew-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-gold rounded-circle d-flex align-items-center justify-content-center text-dark fw-bold fs-5 me-3" style="width: 50px; height: 50px;">J</div>
                        <div>
                            <h6 class="mb-0 text-white">Josua</h6>
                            <span class="text-secondary-bright small">Blogger</span>
                        </div>
                    </div>
                    <p class="text-white">"REW took over our monetization strategy and increased our eCPM rates within the first month. Highly recommend their setup!"</p>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <h5 class="text-gold mb-0 fw-bold">60% Revenue Share</h5>
                        <div class="text-gold fs-5"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="rew-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-gold rounded-circle d-flex align-items-center justify-content-center text-dark fw-bold fs-5 me-3" style="width: 50px; height: 50px;">B</div>
                        <div>
                            <h6 class="mb-0 text-white">Batool</h6>
                            <span class="text-secondary-bright small">App Developer</span>
                        </div>
                    </div>
                    <p class="text-white">"The team at REW knows exactly what they are doing. Our mobile app revenue has never been higher since we integrated their SDKs."</p>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <h5 class="text-gold mb-0 fw-bold">30% Revenue Increase</h5>
                        <div class="text-gold fs-5"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Partners Footer CTA -->
<section class="py-5">
    <div class="container text-center">
        <h3 class="fw-bold mb-4 text-white">Our Partners</h3>
        <div class="d-flex flex-wrap justify-content-center gap-4 mb-5 opacity-75">
            <h4 class="text-secondary-bright mx-3 fw-bold">PUBMATIC</h4>
            <h4 class="text-secondary-bright mx-3 fw-bold">INDEX EXCHANGE</h4>
            <h4 class="text-secondary-bright mx-3 fw-bold">OPENX</h4>
            <h4 class="text-secondary-bright mx-3 fw-bold">MAGNITE</h4>
        </div>

        <div class="py-5">
            <h2 class="fw-bold mb-3 text-white">Ready to scale smarter with us?</h2>
            <p class="text-secondary-bright fs-5 mb-4">Join 600+ publishers worldwide who trust REW to manage their high-performing monetization.</p>
            <div class="d-flex justify-content-center gap-3">
                <button class="btn btn-gold">Meet a gaming rep</button>
                <button class="btn btn-outline-gold">Sign up now</button>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="pb-4">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-lg-4">
                <img src="{{ asset('images/logo.png') }}" alt="REW Logo" height="40" class="mb-3 bg-white p-1 rounded">
                <p class="text-secondary-bright pe-lg-5">Maximize your app and web revenue through exclusive Google AdX access, direct demand, and top-tier ad ops management tailored for the gaming ecosystem.</p>
            </div>
            <div class="col-lg-2 col-6">
                <h5 class="text-white fw-bold mb-3">Contact Us</h5>
                <a href="#" class="footer-link"><i class="bi bi-envelope me-2 text-gold"></i> info@rew.com</a>
                <a href="#" class="footer-link"><i class="bi bi-geo-alt me-2 text-gold"></i> Global Headquarters</a>
            </div>
            <div class="col-lg-2 col-6">
                <h5 class="text-white fw-bold mb-3">Solutions</h5>
                <a href="#" class="footer-link">Publishers</a>
                <a href="#" class="footer-link">Brands</a>
                <a href="#" class="footer-link">AdTech</a>
                <a href="#" class="footer-link">App Devs</a>
                <a href="#" class="footer-link">Agencies</a>
            </div>
            <div class="col-lg-2 col-6">
                <h5 class="text-white fw-bold mb-3">Quick Links</h5>
                <a href="#" class="footer-link">Apply to Manage Account</a>
                <a href="#" class="footer-link">Case Studies</a>
                <a href="#" class="footer-link">Log into Account</a>
                <a href="#" class="footer-link">API Documentation</a>
                <a href="#" class="footer-link">FAQ</a>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center border-top border-secondary pt-4 text-white">
            <div>
                <a href="#" class="text-white me-3 text-decoration-none hover-gold">Apply to REW</a>
                <a href="#" class="text-white me-3 text-decoration-none hover-gold">Terms of Service</a>
                <a href="#" class="text-white me-3 text-decoration-none hover-gold">Privacy Policy</a>
            </div>
            <div>&copy; 2026 REW Platform. All rights reserved.</div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
