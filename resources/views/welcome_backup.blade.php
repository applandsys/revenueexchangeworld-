<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Revenue Exchange World</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>

        :root{
            --primary:#4b138b;
            --secondary:#6f2cff;
            --dark:#250048;
            --card:#3a0b6f;
            --border:rgba(255,255,255,.08);
            --text:#ffffff;
            --muted:#d6c6ff;
        }

        body{
            font-family: 'Inter', sans-serif;
            background: var(--dark);
            color: white;
            overflow-x: hidden;
        }

        a{
            text-decoration: none;
        }

        /* NAVBAR */

        .navbar{
            background: #2d0057;
            padding: 18px 0;
            border-bottom:1px solid rgba(255,255,255,.06);
        }

        .navbar-brand{
            font-size: 28px;
            font-weight: 800;
            color: white;
        }

        .navbar-nav .nav-link{
            color: #eee;
            margin: 0 10px;
            font-size: 14px;
            font-weight: 500;
        }

        .navbar-nav .nav-link:hover{
            color: white;
        }

        .btn-primary-custom{
            background: linear-gradient(135deg,#7b2fff,#5e16c5);
            border: none;
            color: white;
            padding: 12px 22px;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-outline-custom{
            border:1px solid rgba(255,255,255,.2);
            color: white;
            padding: 12px 22px;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-outline-custom:hover{
            background: white;
            color: #2d0057;
        }

        /* HERO */

        .hero{
            padding: 120px 0;
            background:
                linear-gradient(rgba(45,0,87,.92), rgba(45,0,87,.95)),
                url('https://images.unsplash.com/photo-1516321497487-e288fb19713f?q=80&w=1600&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            text-align: center;
        }

        .hero h1{
            font-size: 64px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 25px;
        }

        .hero p{
            max-width: 800px;
            margin: auto;
            color: var(--muted);
            font-size: 18px;
            line-height: 1.8;
        }

        .hero-btns{
            margin-top: 40px;
        }

        .hero-btns .btn{
            margin: 10px;
        }

        .hero-badges{
            margin-top: 50px;
        }

        .badge-custom{
            padding: 12px 20px;
            background: rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.1);
            border-radius: 50px;
            margin: 10px;
            display: inline-block;
            color: #eee;
            font-size: 14px;
        }

        /* SECTION */

        section{
            padding: 100px 0;
        }

        .section-title{
            text-align: center;
            margin-bottom: 70px;
        }

        .section-title h2{
            font-size: 48px;
            font-weight: 800;
        }

        .section-title p{
            color: var(--muted);
            max-width: 700px;
            margin: auto;
            line-height: 1.8;
        }

        /* CARDS */

        .service-card,
        .feature-card,
        .stat-card,
        .cert-card,
        .testimonial-card{
            background: rgba(255,255,255,.03);
            border:1px solid var(--border);
            border-radius: 22px;
            padding: 35px;
            height: 100%;
            transition: .3s;
        }

        .service-card:hover,
        .feature-card:hover,
        .stat-card:hover,
        .cert-card:hover,
        .testimonial-card:hover{
            transform: translateY(-6px);
            border-color: rgba(255,255,255,.18);
        }

        .icon-box{
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: linear-gradient(135deg,#7b2fff,#4d1b95);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 25px;
        }

        .service-card h4,
        .feature-card h4,
        .cert-card h4{
            font-weight: 700;
            margin-bottom: 15px;
        }

        .service-card p,
        .feature-card p,
        .cert-card p,
        .testimonial-card p{
            color: var(--muted);
            line-height: 1.8;
        }

        /* WHY US */

        .why-us{
            background: #2a0051;
        }

        .illustration{
            background: rgba(255,255,255,.03);
            border-radius: 30px;
            padding: 30px;
            border:1px solid var(--border);
        }

        .illustration img{
            width: 100%;
        }

        /* STATS */

        .stats{
            background: #330061;
        }

        .stat-card{
            text-align: center;
            padding: 40px 20px;
        }

        .stat-card h3{
            font-size: 52px;
            font-weight: 800;
        }

        .stat-card span{
            color: var(--muted);
            font-size: 14px;
        }

        /* TESTIMONIAL */

        .testimonial-card h5{
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stars{
            color: gold;
            letter-spacing: 3px;
        }

        /* PARTNERS */

        .partner-box{
            background: rgba(255,255,255,.04);
            border:1px solid rgba(255,255,255,.05);
            border-radius: 18px;
            padding: 30px;
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            color: white;
        }

        /* CTA */

        .cta{
            background: linear-gradient(135deg,#4b138b,#250048);
            text-align: center;
            border-top:1px solid rgba(255,255,255,.05);
            border-bottom:1px solid rgba(255,255,255,.05);
        }

        .cta h2{
            font-size: 52px;
            font-weight: 800;
        }

        .cta p{
            max-width: 700px;
            margin: 25px auto;
            color: var(--muted);
        }

        /* FOOTER */

        footer{
            background: #220040;
            padding-top: 90px;
        }

        .footer-title{
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        footer p,
        footer a{
            color: #cbb5ff;
            line-height: 2;
            font-size: 15px;
        }

        footer a:hover{
            color: white;
        }

        .footer-bottom{
            border-top:1px solid rgba(255,255,255,.08);
            margin-top: 70px;
            padding: 30px 0;
        }

        /* RESPONSIVE */

        @media(max-width:991px){

            .hero h1{
                font-size: 44px;
            }

            .section-title h2{
                font-size: 38px;
            }

            .cta h2{
                font-size: 40px;
            }

        }

        @media(max-width:767px){

            .hero{
                padding: 90px 0;
            }

            .hero h1{
                font-size: 36px;
            }

            .section-title h2{
                font-size: 32px;
            }

            .stat-card h3{
                font-size: 36px;
            }

        }

    </style>
</head>
<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">

        <a class="navbar-brand" href="#">
            <img src="{{ asset('images/logo.png') }}" style="width: 100px" class="logo">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a href="#" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Solutions</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Technology</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Industries</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Blog</a></li>
                <li class="nav-item"><a href="#" class="nav-link">About</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Apply For MCM</a></li>
            </ul>

            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-custom">
                    Login
                </a>

                <a href="#" class="btn btn-primary-custom">
                    Get Started →
                </a>
            </div>

        </div>

    </div>
</nav>

<!-- HERO -->

<section class="hero">

    <div class="container">

        <h1>
            Unlock Your Monetization
            Potential with Revenue Exchange World
        </h1>

        <p>
            We help websites, apps, and CTV platforms maximize revenue through
            Google Ad Manager, Google AdX, and advanced programmatic solutions.
        </p>

        <div class="hero-btns">

            <a href="#" class="btn btn-primary-custom">
                Book a Strategy Call
            </a>

            <a href="#" class="btn btn-outline-custom">
                See Solutions
            </a>

        </div>

        <div class="hero-badges">

            <span class="badge-custom">✔ Working with MCM Partners</span>

            <span class="badge-custom">✔ Policy First Operations</span>

        </div>

    </div>

</section>

<!-- SERVICES -->

<section>

    <div class="container">

        <div class="section-title">
            <h2>Our Services</h2>
            <p>
                Smart monetization powered by Google AdX.
                We provide ad tech for websites and help publishers
                boost web and app inventory through MCM Partners.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="icon-box">⚙</div>
                    <h4>AdOps Management</h4>
                    <p>
                        We handle everything from setup to optimization,
                        ensuring your inventory performs at its best.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="icon-box">📊</div>
                    <h4>Advanced AdTech</h4>
                    <p>
                        Custom lightweight scripts built for speed,
                        visibility, and seamless integration.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="icon-box">📱</div>
                    <h4>Web & App Monetization</h4>
                    <p>
                        Monetize your traffic on desktop, mobile,
                        or app using our certified Google AdX connection.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="icon-box">🎧</div>
                    <h4>Expert Support</h4>
                    <p>
                        Real humans, real help. We’re here when you need us.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="icon-box">🖥</div>
                    <h4>Advanced Ad Formats</h4>
                    <p>
                        From rewarded ads to sticky banners,
                        we offer formats that engage users and boost revenue.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="icon-box">🛡</div>
                    <h4>Payout & Transparency</h4>
                    <p>
                        Transparency is our priority because
                        what we see in Google, you see too.
                    </p>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- WHY US -->

<section class="why-us">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <div class="mb-5">
                    <h6 class="text-uppercase text-light mb-3">Why Us</h6>
                    <h2 class="fw-bold display-5">
                        What makes us different?
                    </h2>
                </div>

                <div class="row g-4">

                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="icon-box">👤</div>
                            <h4>Personalized Guidance</h4>
                            <p>
                                Our team adapts to your unique goals,
                                ensuring growth support.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="icon-box">🤝</div>
                            <h4>Industry Relationships</h4>
                            <p>
                                We stay connected with many industry
                                leaders for informed decisions.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="icon-box">📈</div>
                            <h4>Proven Expertise</h4>
                            <p>
                                Our team knows the ins and outs
                                of AdX and revenue potential.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="icon-box">🚀</div>
                            <h4>Exceptional Support</h4>
                            <p>
                                Beyond approval, we're with you
                                for optimization and monetization success.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="illustration">

                    <img src="https://cdn-icons-png.flaticon.com/512/4149/4149647.png" alt="">

                </div>

            </div>

        </div>

    </div>

</section>

<!-- STATS -->

<section class="stats">

    <div class="container">

        <div class="section-title">
            <h2>Our Impact In Numbers</h2>
            <p>
                Real results from real publishers.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-lg-4">
                <div class="stat-card">
                    <h3>2B+</h3>
                    <span>Monthly Ad Impressions</span>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="stat-card">
                    <h3>600+</h3>
                    <span>Active Publishers</span>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="stat-card">
                    <h3>1M$+</h3>
                    <span>Monthly Revenue Generated</span>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- CERTIFICATIONS -->

<section>

    <div class="container">

        <div class="section-title">
            <h2>Trusted & Certified</h2>
            <p>
                Industry-recognized certifications and partnerships
                that validate our expertise.
            </p>
        </div>

        <div class="row g-4 justify-content-center">

            <div class="col-lg-3 col-md-6">
                <div class="cert-card text-center">
                    <div class="icon-box mx-auto">🛡</div>
                    <h4>MCM Partners</h4>
                    <p>Working with Google MCM Partners</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="cert-card text-center">
                    <div class="icon-box mx-auto">✔</div>
                    <h4>Policy-First</h4>
                    <p>AdX Policy Compliance</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="cert-card text-center">
                    <div class="icon-box mx-auto">🔒</div>
                    <h4>GDPR/CCPA</h4>
                    <p>Privacy Compliant</p>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- TESTIMONIAL -->

<section class="why-us">

    <div class="container">

        <div class="row g-4">

            <div class="col-lg-6">

                <div class="testimonial-card">

                    <h5>Josue</h5>

                    <small class="text-light">Blogger</small>

                    <p class="mt-4">
                        Revenue Exchange World Team provides friendly support,
                        fair customized AdTech solutions and helps
                        optimize revenue.
                    </p>

                    <div class="d-flex justify-content-between align-items-center mt-4">

                        <strong>98% Revenue Share</strong>

                        <div class="stars">★★★★★</div>

                    </div>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="testimonial-card">

                    <h5>Safeer</h5>

                    <small class="text-light">Ads Publisher</small>

                    <p class="mt-4">
                        The M4 on AdX gives timely support and
                        helped increase AdMob and AdX revenue.
                    </p>

                    <div class="d-flex justify-content-between align-items-center mt-4">

                        <strong>30% Revenue Increase</strong>

                        <div class="stars">★★★★★</div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- PARTNERS -->

<section>

    <div class="container">

        <div class="section-title">
            <h2>Our Partners</h2>
        </div>

        <div class="row g-4">

            <div class="col-lg col-md-4 col-6">
                <div class="partner-box">OKO</div>
            </div>

            <div class="col-lg col-md-4 col-6">
                <div class="partner-box">AdSpark</div>
            </div>

            <div class="col-lg col-md-4 col-6">
                <div class="partner-box">FUN</div>
            </div>

            <div class="col-lg col-md-4 col-6">
                <div class="partner-box">eTops</div>
            </div>

            <div class="col-lg col-md-4 col-6">
                <div class="partner-box">MCM</div>
            </div>

        </div>

    </div>

</section>

<!-- CTA -->

<section class="cta">

    <div class="container">

        <h2>
            Ready to scale smarter with us?
        </h2>

        <p>
            Join 600+ publishers worldwide who trust
            Revenue Exchange Worldfor transparent high-performing monetization.
        </p>

        <div class="mt-5">

            <a href="#" class="btn btn-primary-custom me-3">
                Book a Strategy Call
            </a>

            <a href="#" class="btn btn-outline-custom">
                Explore Solutions
            </a>

        </div>

    </div>

</section>

<!-- FOOTER -->

<footer>

    <div class="container">

        <div class="row g-5">

            <div class="col-lg-4">

                <h4 class="footer-title">Revenue Exchange World</h4>

                <p>
                    Revenue Exchange World helps publishers boost their
                    revenue through smart monetization solutions
                    for websites, apps, and CTV platforms.
                </p>

            </div>

            <div class="col-lg-3">

                <h4 class="footer-title">Contact Us</h4>

                <p>+447883410083</p>
                <p>Support@revenueexchangeworld.com</p>

            </div>

            <div class="col-lg-2">

                <h4 class="footer-title">Follow Us</h4>

                <a href="#">Facebook</a><br>
                <a href="#">LinkedIn</a><br>
                <a href="#">Instagram</a><br>
                <a href="#">Youtube</a>

            </div>

            <div class="col-lg-3">

                <h4 class="footer-title">Quick Links</h4>

                <a href="#">Apply for MCM</a><br>
                <a href="#">Web Monetization</a><br>
                <a href="#">App Monetization</a><br>
                <a href="#">Blog</a>

            </div>

        </div>

        <div class="footer-bottom text-center">

            <p class="mb-0">
                © 2026 Revenue Exchange World. All rights reserved.
            </p>

        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
