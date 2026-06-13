@extends('layouts.dashboard')

@section('content')
    @php
        $headerScript = <<<'CODE'
<script async src="https://securepubads.g.doubleclick.net/tag/js/gpt.js"></script>
<script>
    window.googletag = window.googletag || {cmd: []};
    googletag.cmd.push(function () {
        googletag.pubads().enableSingleRequest();
        googletag.pubads().collapseEmptyDivs();
        googletag.enableServices();
    });
</script>
CODE;

        $tags = [
            [
                'title' => 'Top Leaderboard 970x90',
                'required' => true,
                'slot' => 'top-leaderboard',
                'code' => "<div id=\"rew-top-leaderboard\"></div>\n<script>\n    googletag.cmd.push(function () {\n        googletag.defineSlot('/123456789/top-leaderboard', [970, 90], 'rew-top-leaderboard').addService(googletag.pubads());\n        googletag.display('rew-top-leaderboard');\n    });\n</script>",
                'note' => 'Place after the opening body tag or above main content.',
            ],
            [
                'title' => 'In-Content Lazy',
                'required' => false,
                'slot' => 'in-content',
                'code' => "<div id=\"rew-in-content\"></div>\n<script>\n    googletag.cmd.push(function () {\n        googletag.defineSlot('/123456789/in-content', [[300, 250], [336, 280]], 'rew-in-content').addService(googletag.pubads());\n        googletag.display('rew-in-content');\n    });\n</script>",
                'note' => 'Recommended after paragraph 2 or 3.',
            ],
            [
                'title' => 'Sticky Sidebar',
                'required' => false,
                'slot' => 'sticky-sidebar',
                'code' => "<aside id=\"rew-sticky-sidebar\"></aside>\n<script>\n    googletag.cmd.push(function () {\n        googletag.defineSlot('/123456789/sticky-sidebar', [300, 600], 'rew-sticky-sidebar').addService(googletag.pubads());\n        googletag.display('rew-sticky-sidebar');\n    });\n</script>",
                'note' => 'Use only on desktop layouts with enough sidebar width.',
            ],
            [
                'title' => 'Bottom Anchor',
                'required' => false,
                'slot' => 'bottom-anchor',
                'code' => "<div id=\"rew-bottom-anchor\"></div>\n<script>\n    googletag.cmd.push(function () {\n        googletag.defineOutOfPageSlot('/123456789/bottom-anchor', googletag.enums.OutOfPageFormat.BOTTOM_ANCHOR).addService(googletag.pubads());\n        googletag.display('rew-bottom-anchor');\n    });\n</script>",
                'note' => 'Recommended for mobile and high viewability pages.',
            ],
        ];
    @endphp

    <div class="ad-tags-page">
        <div class="mb-4">
            <h3 class="mb-1">Ad Tags</h3>
            <p class="text-white-muted mb-0">Generate and copy ad tag snippets for your publisher sites.</p>
        </div>

        <div class="ad-card">
            <h5 class="mb-1"><i class="bi bi-geo-alt me-2"></i>Select Publisher Site</h5>
            <p class="text-white-muted small mb-3">Choose a publisher site to prepare tags and targeting values.</p>

            <select class="form-select">
                <option selected disabled>Select a site</option>
                @foreach($sites as $site)
                    <option value="{{ $site->id }}">{{ $site->site_url }} - {{ $site->publisher->company_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="ad-card">
            <h5 class="mb-1">Mobile Banner <span class="badge text-bg-warning">AdSense</span></h5>
            <p class="text-white-muted small mb-0">Full mobile web banner setup. Follow connection and policy guidance before placing tags.</p>
        </div>

        <div class="ad-card">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <h5 class="mb-1">GAM Header Script <span class="badge text-bg-warning">Required</span></h5>
                    <p class="text-white-muted small mb-0">Add this once inside your site head before any ad slot tags.</p>
                </div>
                <button type="button" class="btn btn-sm btn-dark border border-secondary copy-code" data-copy-target="headerScript">
                    <i class="bi bi-copy me-1"></i>Copy
                </button>
            </div>
            <pre class="code-box mt-3"><code id="headerScript">{{ $headerScript }}</code></pre>
        </div>

        <h5 class="mt-4 mb-3"><i class="bi bi-layout-text-window-reverse me-2"></i>Ad Placements</h5>

        @foreach($tags as $index => $tag)
            <div class="ad-card">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <h5 class="mb-1">
                            {{ $tag['title'] }}
                            @if($tag['required'])
                                <span class="badge text-bg-warning">Required</span>
                            @endif
                        </h5>
                        <p class="text-white-muted small mb-0">{{ $tag['note'] }}</p>
                    </div>
                    <button type="button" class="btn btn-sm btn-dark border border-secondary copy-code" data-copy-target="tagCode{{ $index }}">
                        <i class="bi bi-copy me-1"></i>Copy
                    </button>
                </div>
                <pre class="code-box mt-3"><code id="tagCode{{ $index }}">{{ $tag['code'] }}</code></pre>
                <div class="placement-note mt-2">
                    <i class="bi bi-info-circle me-2"></i>
                    {{ $tag['slot'] }} placement guidance is included in the snippet notes.
                </div>
            </div>
        @endforeach

        <div class="ad-card">
            <h5 class="mb-3"><i class="bi bi-list-check me-2"></i>Implementation Guide</h5>
            <div class="guide-step"><span>1</span><div><strong>Install Header</strong><p>Add the GAM header script to every page that displays ads.</p></div></div>
            <div class="guide-step"><span>2</span><div><strong>Choose Ad Slots</strong><p>Place only the ad slots that match the page layout.</p></div></div>
            <div class="guide-step"><span>3</span><div><strong>Add CSS</strong><p>Reserve enough space for each ad unit to avoid layout shift.</p></div></div>
            <div class="guide-step"><span>4</span><div><strong>Testing</strong><p>Verify delivery in GAM preview tools before launch.</p></div></div>
        </div>

        <div class="ad-card">
            <h5 class="mb-3"><i class="bi bi-bullseye me-2"></i>Page Targeting</h5>
            <div class="row g-3">
                <div class="col-md-3"><div class="target-box">Site ID<br><strong>site_id</strong></div></div>
                <div class="col-md-3"><div class="target-box">Category<br><strong>category</strong></div></div>
                <div class="col-md-3"><div class="target-box">Page Type<br><strong>page_type</strong></div></div>
                <div class="col-md-3"><div class="target-box">User Type<br><strong>user_type</strong></div></div>
            </div>
        </div>

        <div class="ad-card">
            <h5 class="mb-3"><i class="bi bi-code-slash me-2"></i>Laravel API Reference</h5>
            <div class="alert alert-primary bg-primary-subtle border-primary text-white">
                Use these examples when rendering ad slots from Blade templates or reusable components.
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <h6>Blade Include</h6>
                    <pre class="code-box"><code>&commat;include('ads.slot', ['name' => 'top-leaderboard'])</code></pre>
                </div>
                <div class="col-md-6">
                    <h6>Helper Function</h6>
                    <pre class="code-box"><code>&lbrace;!! ad_slot('top-leaderboard') !!&rbrace;</code></pre>
                </div>
            </div>
        </div>

        <div class="ad-card">
            <h5 class="mb-3"><i class="bi bi-speedometer2 me-2"></i>Performance</h5>
            <div class="row g-3">
                <div class="col-md-4"><div class="metric-box"><strong>&lt; 2.5s</strong><span>LCP target</span></div></div>
                <div class="col-md-4"><div class="metric-box"><strong>&lt; 0.1</strong><span>CLS target</span></div></div>
                <div class="col-md-4"><div class="metric-box"><strong>&lt; 200ms</strong><span>Ad request target</span></div></div>
            </div>
            <ul class="text-white-muted small mt-3 mb-0">
                <li>Reserve ad slot dimensions before loading ads.</li>
                <li>Lazy load below-the-fold placements.</li>
                <li>Avoid placing too many units above the fold.</li>
            </ul>
        </div>

        <div class="ad-card">
            <h5 class="mb-3"><i class="bi bi-tools me-2"></i>Troubleshooting</h5>
            <div class="trouble danger"><strong>Ads Not Showing</strong><span>Check GAM status, targeting, and network approval.</span></div>
            <div class="trouble warning"><strong>Revenue Discrepancy</strong><span>Allow reporting delay and compare with GAM timezone.</span></div>
            <div class="trouble info"><strong>Slow Page Load</strong><span>Enable lazy loading and reduce above-the-fold slots.</span></div>
        </div>
    </div>

    <style>
        .ad-tags-page {
            max-width: 880px;
            margin: 0 auto;
        }

        .ad-card {
            background: #151515;
            border: 1px solid #2a2a2a;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 18px;
        }

        .code-box {
            background: #050505;
            border: 1px solid #252525;
            border-radius: 8px;
            color: #23d18b;
            margin: 0;
            padding: 14px;
            white-space: pre-wrap;
        }

        .placement-note {
            background: rgba(35, 209, 139, 0.12);
            border: 1px solid rgba(35, 209, 139, 0.22);
            border-radius: 8px;
            color: #b7f7d5;
            font-size: 13px;
            padding: 10px 12px;
        }

        .guide-step {
            display: flex;
            gap: 12px;
            padding: 10px 0;
        }

        .guide-step span {
            align-items: center;
            background: #2a2a2a;
            border-radius: 50%;
            display: flex;
            flex: 0 0 26px;
            height: 26px;
            justify-content: center;
            width: 26px;
        }

        .guide-step p,
        .trouble span,
        .metric-box span {
            color: #aaa;
            display: block;
            margin: 0;
        }

        .target-box,
        .metric-box {
            background: #101010;
            border: 1px solid #2a2a2a;
            border-radius: 8px;
            padding: 14px;
            text-align: center;
        }

        .trouble {
            border-radius: 8px;
            margin-bottom: 10px;
            padding: 12px;
        }

        .trouble.danger {
            background: rgba(220, 53, 69, 0.14);
            border: 1px solid rgba(220, 53, 69, 0.28);
        }

        .trouble.warning {
            background: rgba(255, 193, 7, 0.14);
            border: 1px solid rgba(255, 193, 7, 0.28);
        }

        .trouble.info {
            background: rgba(13, 110, 253, 0.14);
            border: 1px solid rgba(13, 110, 253, 0.28);
        }
    </style>

    <script>
        document.querySelectorAll('.copy-code').forEach(function (button) {
            button.addEventListener('click', function () {
                const target = document.getElementById(button.dataset.copyTarget);

                if (! target) {
                    return;
                }

                navigator.clipboard.writeText(target.innerText).then(function () {
                    const originalText = button.innerHTML;
                    button.innerHTML = '<i class="bi bi-check2 me-1"></i>Copied';

                    setTimeout(function () {
                        button.innerHTML = originalText;
                    }, 1500);
                });
            });
        });
    </script>
@endsection
