@extends('layouts.dashboard')

@section('content')
    @php
        $loaderHtml = <<<'CODE'
<script async src="https://cdn.revenueexchangeworld.com/loader.js"
        data-network="REW_NETWORK_ID"
        data-site="REW_SITE"></script>
CODE;

        $loaderWp = <<<'CODE'
<?php
// functions.php — enqueue the REW loader once in <head>
add_action('wp_head', function () { ?>
<script async src="https://cdn.revenueexchangeworld.com/loader.js"
        data-network="REW_NETWORK_ID"
        data-site="REW_SITE"></script>
<?php }, 5);
CODE;

        $placements = [
            [
                'title' => 'Top Leaderboard ATF',
                'badge' => 'Required',
                'desc' => 'Above-the-fold banner that loads instantly for maximum viewability and RPM.',
                'code' => "<div class=\"rew-ad\" data-unit=\"top-leaderboard\" data-size=\"970x90,728x90,320x50\"></div>",
                'placement' => 'After opening &lt;body&gt; or above main content',
                'pages' => 'All pages',
                'tip' => 'The leaderboard loads instantly (no data-lazy) so it counts as an ATF impression — best for viewability.',
            ],
            [
                'title' => 'In-Content Lazy',
                'badge' => 'Lazy',
                'desc' => 'In-content placement that lazy-loads on scroll.',
                'code' => "<div class=\"rew-ad\" data-unit=\"in-content\" data-size=\"300x250,336x280\" data-lazy=\"true\"></div>",
                'placement' => 'After paragraph 2–3 of article body',
                'pages' => 'Article / blog pages',
                'tip' => null,
            ],
            [
                'title' => 'Bottom BTF',
                'badge' => null,
                'desc' => 'Below-the-fold placement after the post content area.',
                'code' => "<div class=\"rew-ad\" data-unit=\"bottom-btf\" data-size=\"728x90,300x250\" data-lazy=\"true\"></div>",
                'placement' => 'Directly after the article content',
                'pages' => 'Article / blog pages',
                'tip' => null,
            ],
            [
                'title' => 'Sidebar Top ATF',
                'badge' => null,
                'desc' => 'In-sidebar widget area, visible on page load.',
                'code' => "<aside class=\"rew-ad\" data-unit=\"sidebar-top\" data-size=\"300x600,300x250\"></aside>",
                'placement' => 'Top of the sidebar widget area',
                'pages' => 'Desktop layouts',
                'tip' => null,
            ],
            [
                'title' => 'Sticky Outstream',
                'badge' => 'Outstream',
                'desc' => 'Sticky video unit anchored to the viewport.',
                'code' => "<div class=\"rew-ad\" data-unit=\"sticky-outstream\" data-format=\"outstream\" data-lazy=\"true\"></div>",
                'placement' => 'Anywhere inside the body — it self-anchors',
                'pages' => 'All pages',
                'tip' => 'High viewability and RPM. The sticky behavior keeps the unit engaged as the user scrolls.',
            ],
        ];

        $wpSteps = [
            ['Install Ad Inserter', 'Plugins → Add New → search "Ad Inserter" → install & activate.'],
            ['Create Custom Hook', 'In each block, set Insertion to "Before Post" or a manual PHP hook, e.g. rew_ad.'],
            ['Add CDN Script', 'Paste the CDN Loader Script above into the header block (priority 5).'],
            ['Configure Blocks', 'Paste one placement per Ad Inserter block and assign it to the matching pages.'],
        ];

        $apiLazy = "// Lazy (default) — loads when 1% of the unit is visible\nwindow.REW = window.REW || [];\nREW.push(function (loader) {\n    loader.observe('[data-lazy=\"true\"]', { threshold: 0.01 });\n});";
        $apiInstant = "// Instant — render immediately, skip the IntersectionObserver\nwindow.REW = window.REW || [];\nREW.push(function (loader) {\n    loader.render('[data-unit=\"top-leaderboard\"]');\n});";
    @endphp

    <div class="ad-tags-page">
        <div class="mb-4">
            <h3 class="mb-1">Ad Tags</h3>
            <p class="text-white-muted mb-0">Copy and paste these snippets for your site.</p>
        </div>

        {{-- 1. Select Publisher Site --}}
        <div class="ad-card">
            <h5 class="mb-1"><i class="bi bi-geo-alt me-2"></i>Select Publisher Site</h5>
            <p class="text-white-muted small mb-3">Choose a site to generate the correct CDN tags.</p>

            <select class="form-select" id="siteSelect">
                <option selected disabled value="">Choose a site...</option>
                @foreach($sites as $site)
                    <option value="{{ $site->id }}"
                            data-site="{{ $site->site_url }}"
                            data-network="{{ $site->publisher->network_id ?? 'PENDING' }}"
                            data-seller="{{ $site->seller_id ?? 'pending' }}">
                        {{ $site->site_url }} — {{ $site->publisher->company_name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- 2. Ads.txt Setup --}}
        <div class="ad-card">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <h5 class="mb-1">Ads.txt Setup <span class="badge badge-required">Required</span></h5>
                    <p class="text-white-muted small mb-0">Add these lines to your site's <code>ads.txt</code>. We've selected the seller IDs for you.</p>
                </div>
                <button type="button" class="btn btn-sm btn-dark border border-secondary copy-code" data-copy-target="adsTxt">
                    <i class="bi bi-copy me-1"></i>Copy
                </button>
            </div>
            <pre class="code-box mt-3"><code id="adsTxt">google.com, pub-REW_NETWORK_ID, DIRECT, f08c47fec0942fa0
revenueexchangeworld.com, REW_SELLER_ID, DIRECT</code></pre>
            <p class="text-white-muted small mb-0 mt-2 select-hint">Select a site above to view your ads.txt lines.</p>
        </div>

        {{-- 3. CDN Loader Script --}}
        <div class="ad-card">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <h5 class="mb-1">CDN Loader Script <span class="badge badge-required">Required</span></h5>
                    <p class="text-white-muted small mb-0">Add this once before any ad placements.</p>
                </div>
                <button type="button" class="btn btn-sm btn-dark border border-secondary copy-code" id="loaderCopyBtn" data-copy-target="loaderWp">
                    <i class="bi bi-copy me-1"></i>Copy
                </button>
            </div>

            <div class="loader-toggle mt-3">
                <button type="button" class="toggle-btn active" data-loader="wp">WordPress (PHP)</button>
                <button type="button" class="toggle-btn" data-loader="html">HTML</button>
            </div>

            <pre class="code-box mt-3 loader-pane" data-loader-pane="wp"><code id="loaderWp">{{ $loaderWp }}</code></pre>
            <pre class="code-box mt-3 loader-pane d-none" data-loader-pane="html"><code id="loaderHtml">{{ $loaderHtml }}</code></pre>
        </div>

        {{-- 4. Ad Placements --}}
        <h5 class="mt-4 mb-1"><i class="bi bi-layout-text-window-reverse me-2"></i>Ad Placements</h5>
        <p class="text-white-muted small mb-3">Copy and paste the corresponding ad block in your theme template.</p>

        @foreach($placements as $index => $tag)
            <div class="ad-card">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <h5 class="mb-1">
                            {{ $tag['title'] }}
                            @if($tag['badge'])
                                <span class="badge {{ $tag['badge'] === 'Required' ? 'badge-required' : 'badge-soft' }}">{{ $tag['badge'] }}</span>
                            @endif
                        </h5>
                        <p class="text-white-muted small mb-0">{{ $tag['desc'] }}</p>
                    </div>
                    <button type="button" class="btn btn-sm btn-dark border border-secondary copy-code" data-copy-target="placement{{ $index }}">
                        <i class="bi bi-copy me-1"></i>Copy
                    </button>
                </div>
                <pre class="code-box mt-3"><code id="placement{{ $index }}">{{ $tag['code'] }}</code></pre>
                <div class="placement-meta mt-2">
                    <span><strong>Placement:</strong> {!! $tag['placement'] !!}</span>
                    <span><strong>Pages:</strong> {{ $tag['pages'] }}</span>
                </div>
                @if($tag['tip'])
                    <div class="tip-box mt-2">
                        <i class="bi bi-lightbulb me-2"></i><strong>Tip:</strong> {{ $tag['tip'] }}
                    </div>
                @endif
            </div>
        @endforeach

        {{-- 5. WordPress Setup --}}
        <div class="ad-card">
            <h5 class="mb-3"><i class="bi bi-wordpress me-2"></i>WordPress Setup (Ad Inserter)</h5>
            @foreach($wpSteps as $i => $step)
                <div class="guide-step">
                    <span>{{ $i + 1 }}</span>
                    <div><strong>{{ $step[0] }}</strong><p>{{ $step[1] }}</p></div>
                </div>
            @endforeach
        </div>

        {{-- 6. Page Targeting --}}
        <div class="ad-card">
            <h5 class="mb-3"><i class="bi bi-bullseye me-2"></i>Page Targeting</h5>
            <div class="row g-3">
                <div class="col-6 col-md-3"><div class="target-box"><span>Pages</span><strong>All Articles</strong></div></div>
                <div class="col-6 col-md-3"><div class="target-box"><span>Blocks</span><strong>Leaderboard, Sidebar, BTF</strong></div></div>
                <div class="col-6 col-md-3"><div class="target-box"><span>Format</span><strong>Outstream</strong></div></div>
                <div class="col-6 col-md-3"><div class="target-box"><span>Lazy</span><strong>Optional</strong></div></div>
            </div>
        </div>

        {{-- 7. Loader API Reference --}}
        <div class="ad-card">
            <h5 class="mb-2"><i class="bi bi-code-slash me-2"></i>Loader API Reference</h5>
            <div class="api-note mb-3">
                <strong>IntersectionObserver:</strong> the CDN loader uses an IntersectionObserver for prefetching.
                Lazy threshold is 1% visibility.
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h6 class="mb-0">Lazy (default)</h6>
                        <button type="button" class="btn btn-sm btn-dark border border-secondary copy-code" data-copy-target="apiLazy"><i class="bi bi-copy"></i></button>
                    </div>
                    <pre class="code-box"><code id="apiLazy">{{ $apiLazy }}</code></pre>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h6 class="mb-0">Instant (no lazy)</h6>
                        <button type="button" class="btn btn-sm btn-dark border border-secondary copy-code" data-copy-target="apiInstant"><i class="bi bi-copy"></i></button>
                    </div>
                    <pre class="code-box"><code id="apiInstant">{{ $apiInstant }}</code></pre>
                </div>
            </div>
        </div>

        {{-- 8. Performance --}}
        <div class="ad-card">
            <h5 class="mb-3"><i class="bi bi-speedometer2 me-2"></i>Performance</h5>
            <div class="row g-3">
                <div class="col-6 col-md-3"><div class="metric-box"><strong>&lt; 0.1</strong><span>CLS — Ad Prevention</span></div></div>
                <div class="col-6 col-md-3"><div class="metric-box"><strong>&lt; 100ms</strong><span>Lazy Loading</span></div></div>
                <div class="col-6 col-md-3"><div class="metric-box"><strong>Async</strong><span>Non-blocking load</span></div></div>
                <div class="col-6 col-md-3"><div class="metric-box"><strong>90+</strong><span>Mobile Optimized</span></div></div>
            </div>
        </div>

        {{-- 9. Troubleshooting --}}
        <div class="ad-card">
            <h5 class="mb-3"><i class="bi bi-tools me-2"></i>Troubleshooting</h5>
            <div class="trouble danger"><strong>Ads Not Showing</strong><span>Check the browser console for errors, verify the CDN script loads, and confirm ad units do not have <code>display:none</code>.</span></div>
            <div class="trouble warning"><strong>Wrong Placements</strong><span>Verify the ad unit <code>data-unit</code> attributes match exactly (case-sensitive).</span></div>
            <div class="trouble info"><strong>Slow Page Load</strong><span>Confirm the CDN script tag is <code>async</code> and enable lazy loading on below-the-fold units.</span></div>
        </div>

        <div class="ad-footer">
            Need help? <a href="mailto:support@revenueexchangeworld.com">support@revenueexchangeworld.com</a>
            &middot; <a href="#">Blog &amp; Tutorial</a>
        </div>
    </div>

    <style>
        .ad-tags-page {
            max-width: 900px;
            margin: 0 auto;
        }

        .ad-card {
            background: var(--card-bg);
            border: 1px solid #2a2a2a;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 18px;
        }

        .badge-required {
            background: rgba(230, 184, 68, 0.18);
            border: 1px solid rgba(230, 184, 68, 0.40);
            color: var(--rew-gold-light);
        }

        .badge-soft,
        .badge-required {
            font-size: 11px;
            font-weight: 600;
            vertical-align: middle;
        }

        .badge-soft {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #d7d7d7;
        }

        .code-box {
            background: #050505;
            border: 1px solid #252525;
            border-radius: 8px;
            color: #23d18b;
            margin: 0;
            padding: 14px;
            font-size: 12.5px;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .loader-toggle {
            display: inline-flex;
            background: #0f0f10;
            border: 1px solid #2a2a2a;
            border-radius: 8px;
            padding: 4px;
            gap: 4px;
        }

        .toggle-btn {
            background: transparent;
            border: none;
            border-radius: 6px;
            color: #cfcfcf;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 14px;
        }

        .toggle-btn.active {
            background: linear-gradient(135deg, var(--rew-gold), var(--rew-gold-dark));
            color: #000;
        }

        .placement-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 22px;
            color: #b6b6b6;
            font-size: 12.5px;
        }

        .placement-meta code {
            color: #f0c462;
        }

        .tip-box {
            background: rgba(35, 209, 139, 0.10);
            border: 1px solid rgba(35, 209, 139, 0.24);
            border-radius: 8px;
            color: #b7f7d5;
            font-size: 13px;
            padding: 10px 12px;
        }

        .api-note {
            background: rgba(230, 184, 68, 0.08);
            border: 1px solid rgba(230, 184, 68, 0.22);
            border-radius: 8px;
            color: #e8dcb6;
            font-size: 13px;
            padding: 12px 14px;
        }

        .guide-step {
            display: flex;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #202020;
        }

        .guide-step:last-child {
            border-bottom: none;
        }

        .guide-step span {
            align-items: center;
            background: linear-gradient(135deg, var(--rew-gold), var(--rew-gold-dark));
            border-radius: 50%;
            color: #000;
            display: flex;
            flex: 0 0 26px;
            font-weight: 700;
            height: 26px;
            justify-content: center;
            width: 26px;
        }

        .guide-step p {
            color: #aaa;
            display: block;
            margin: 2px 0 0;
            font-size: 13px;
        }

        .target-box,
        .metric-box {
            background: #101010;
            border: 1px solid #2a2a2a;
            border-radius: 8px;
            padding: 14px;
            text-align: center;
            height: 100%;
        }

        .target-box span,
        .metric-box span {
            color: #8f8f8f;
            display: block;
            font-size: 12px;
            margin-bottom: 4px;
        }

        .target-box strong,
        .metric-box strong {
            color: #fff;
            font-size: 15px;
        }

        .metric-box strong {
            color: var(--rew-gold);
            font-size: 20px;
        }

        .trouble {
            border-radius: 8px;
            margin-bottom: 10px;
            padding: 12px;
        }

        .trouble strong {
            display: block;
            margin-bottom: 2px;
        }

        .trouble span,
        .metric-box span {
            color: #c9c9c9;
            display: block;
            font-size: 13px;
        }

        .trouble.danger { background: rgba(220, 53, 69, 0.14); border: 1px solid rgba(220, 53, 69, 0.28); }
        .trouble.warning { background: rgba(255, 193, 7, 0.12); border: 1px solid rgba(255, 193, 7, 0.26); }
        .trouble.info { background: rgba(78, 161, 255, 0.12); border: 1px solid rgba(78, 161, 255, 0.26); }

        .ad-footer {
            color: #9a9a9a;
            font-size: 13px;
            padding: 18px 0 6px;
            text-align: center;
        }

        code { color: #f0c462; }
    </style>

    <script>
        // Copy buttons
        document.querySelectorAll('.copy-code').forEach(function (button) {
            button.addEventListener('click', function () {
                const target = document.getElementById(button.dataset.copyTarget);
                if (! target) { return; }
                navigator.clipboard.writeText(target.innerText).then(function () {
                    const original = button.innerHTML;
                    button.innerHTML = '<i class="bi bi-check2 me-1"></i>Copied';
                    setTimeout(function () { button.innerHTML = original; }, 1400);
                });
            });
        });

        // Loader WP/HTML toggle
        document.querySelectorAll('.toggle-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                document.querySelectorAll('.loader-pane').forEach(function (pane) {
                    pane.classList.toggle('d-none', pane.dataset.loaderPane !== btn.dataset.loader);
                });
                // keep the visible loader pane as the copy target
                const visible = document.querySelector('.loader-pane:not(.d-none) code');
                document.getElementById('loaderCopyBtn')?.setAttribute('data-copy-target', visible.id);
            });
        });

        // Fill network/site/seller placeholders from the selected site
        const select = document.getElementById('siteSelect');
        select?.addEventListener('change', function () {
            const opt = select.options[select.selectedIndex];
            const net = opt.dataset.network || 'REW_NETWORK_ID';
            const site = opt.dataset.site || 'REW_SITE';
            const seller = opt.dataset.seller || 'REW_SELLER_ID';

            document.querySelectorAll('code').forEach(function (code) {
                code.innerHTML = code.innerHTML
                    .replaceAll('REW_NETWORK_ID', net)
                    .replaceAll('REW_SITE', site)
                    .replaceAll('REW_SELLER_ID', seller);
            });
            document.querySelectorAll('.select-hint').forEach(el => el.remove());
        });
    </script>
@endsection
