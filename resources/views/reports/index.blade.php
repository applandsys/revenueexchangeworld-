@extends('layouts.dashboard')

@section('content')
    @php
        $dimensions = [
            'overview' => ['label' => 'Overview', 'icon' => 'bi-columns-gap', 'grouped' => 'Account'],
            'site' => ['label' => 'Site', 'icon' => 'bi-window', 'grouped' => 'Site'],
            'traffic_source' => ['label' => 'Traffic Source', 'icon' => 'bi-share', 'grouped' => 'Traffic Source'],
            'device_category' => ['label' => 'Device Category', 'icon' => 'bi-laptop', 'grouped' => 'Device Category'],
            'country' => ['label' => 'Country', 'icon' => 'bi-globe2', 'grouped' => 'Country'],
            'ad_unit_name' => ['label' => 'Ad Unit Name', 'icon' => 'bi-badge-ad', 'grouped' => 'Ad Unit Name'],
            'inventory_format' => ['label' => 'Inventory Format', 'icon' => 'bi-file-earmark-text', 'grouped' => 'Inventory Format'],
            'browser' => ['label' => 'Browser', 'icon' => 'bi-display', 'grouped' => 'Browser'],
        ];

        $query = request()->query();
    @endphp

    <div class="reports-page">
        <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h3 class="mb-1">Detailed Reports</h3>
                <p class="text-white-muted mb-0">Query and export your ad performance data</p>
            </div>

            <div class="d-flex gap-2">
                <form action="{{ route('reports.index') }}" method="GET" class="report-date-form">
                    @foreach(request()->except('date') as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <label class="btn btn-dark border border-secondary mb-0">
                        <i class="bi bi-calendar3 me-2"></i>
                        <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()">
                        <span>{{ \Carbon\Carbon::parse($date)->format('M j, Y') }}</span>
                    </label>
                </form>

                <a href="{{ route('reports.export', request()->query()) }}" class="btn btn-dark border border-secondary">
                    <i class="bi bi-download me-2"></i>
                    Export CSV
                </a>
            </div>
        </div>

        <form action="{{ route('reports.index') }}" method="GET" class="report-card mb-4">
            <input type="hidden" name="date" value="{{ $date }}">
            <input type="hidden" name="dimension" value="{{ $dimension }}">

            <div class="report-card-header">
                <h5 class="mb-1">Filters</h5>
                <p class="text-white-muted mb-0">Refine your report by selecting data filters. Press "Apply" to see changes.</p>
            </div>

            <div class="row align-items-end g-4 p-4">
                <div class="col-md-4">
                    <label for="publisherFilter" class="form-label">Filter by Publisher</label>
                    <select id="publisherFilter" name="publisher" class="form-select">
                        <option value="">All Publishers</option>
                        @foreach($publishers as $publisher)
                            <option value="{{ $publisher->id }}" @selected((string) $publisher->id === $selectedPublisher)>
                                {{ $publisher->company_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <button type="submit" class="btn btn-light w-100">Apply Filters</button>
                </div>
            </div>
        </form>

        <div class="report-card">
            <div class="report-card-header">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <h5 class="mb-1">Report Dimensions</h5>
                        <p class="text-white-muted mb-0">Select a dimension to view the corresponding report data.</p>
                    </div>

                    <a href="{{ route('reports.index', $query) }}" class="btn btn-sm btn-dark border border-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i>
                        Refresh
                    </a>
                </div>
            </div>

            <div class="p-4">
                <div class="dimension-tabs mb-4">
                    @foreach($dimensions as $key => $item)
                        <a href="{{ route('reports.index', array_merge($query, ['dimension' => $key])) }}" class="dimension-tab {{ $dimension === $key ? 'active' : '' }}">
                            <i class="bi {{ $item['icon'] }} me-2"></i>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="metric-card metric-blue">
                            <span>Total Revenue</span>
                            <strong>${{ number_format($metrics['revenue'], 2) }}</strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="metric-card metric-green">
                            <span>Total Impressions</span>
                            <strong>{{ number_format($metrics['impressions']) }}</strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="metric-card metric-purple">
                            <span>Total Clicks</span>
                            <strong>{{ number_format($metrics['clicks']) }}</strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="metric-card metric-orange">
                            <span>Avg eCPM</span>
                            <strong>${{ number_format($metrics['ecpm'], 2) }}</strong>
                        </div>
                    </div>
                </div>

                <div class="report-table-wrapper">
                    <table class="table table-dark table-hover mb-0 align-middle">
                        <thead>
                        <tr>
                            <th>Account <i class="bi bi-arrow-down-up ms-1"></i></th>
                            <th class="text-end">Revenue <i class="bi bi-arrow-down-up ms-1"></i></th>
                            <th class="text-end">Impressions <i class="bi bi-arrow-down-up ms-1"></i></th>
                            <th class="text-end">Ad Requests <i class="bi bi-arrow-down-up ms-1"></i></th>
                            <th class="text-end">Fill Rate <i class="bi bi-arrow-down-up ms-1"></i></th>
                            <th class="text-end">eCPM <i class="bi bi-arrow-down-up ms-1"></i></th>
                            <th class="text-end">Clicks <i class="bi bi-arrow-down-up ms-1"></i></th>
                            <th class="text-end">CTR <i class="bi bi-arrow-down-up ms-1"></i></th>
                            <th class="text-end">Viewability <i class="bi bi-arrow-down-up ms-1"></i></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($rows as $row)
                            <tr>
                                <td>{{ $row['account'] }}</td>
                                <td class="text-end">${{ number_format($row['revenue'], 2) }}</td>
                                <td class="text-end">{{ number_format($row['impressions']) }}</td>
                                <td class="text-end">{{ number_format($row['ad_requests']) }}</td>
                                <td class="text-end">{{ $row['fill_rate'] }}</td>
                                <td class="text-end">${{ number_format($row['ecpm'], 2) }}</td>
                                <td class="text-end">{{ number_format($row['clicks']) }}</td>
                                <td class="text-end">{{ $row['ctr'] }}</td>
                                <td class="text-end">{{ $row['viewability'] }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <p class="text-white-muted text-center mt-4 mb-0">
                    Showing {{ $dimensions[$dimension]['label'] ?? 'overview' }} data grouped by {{ $dimensions[$dimension]['grouped'] ?? 'Account' }}.
                </p>
            </div>
        </div>
    </div>

    <style>
        .reports-page {
            max-width: 1200px;
            margin: 0 auto;
        }

        .report-card {
            background: #151515;
            border: 1px solid #2a2a2a;
            border-radius: 14px;
            overflow: hidden;
        }

        .report-card-header {
            border-bottom: 1px solid #2a2a2a;
            padding: 22px 28px;
        }

        .report-date-form input[type="date"] {
            height: 0;
            opacity: 0;
            position: absolute;
            width: 0;
        }

        .dimension-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .dimension-tab {
            background: #222;
            border: 1px solid #383838;
            border-radius: 8px;
            color: #f1f1f1;
            display: inline-flex;
            font-weight: 600;
            padding: 10px 14px;
            text-decoration: none;
        }

        .dimension-tab.active,
        .dimension-tab:hover {
            background: #f1f1f1;
            color: #151515;
        }

        .metric-card {
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 18px;
        }

        .metric-card span {
            display: block;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .metric-card strong {
            color: #fff;
            display: block;
            font-size: 26px;
        }

        .metric-blue {
            background: #102033;
        }

        .metric-blue span {
            color: #4ea1ff;
        }

        .metric-green {
            background: #0f3020;
        }

        .metric-green span {
            color: #32d583;
        }

        .metric-purple {
            background: #251735;
        }

        .metric-purple span {
            color: #d266ff;
        }

        .metric-orange {
            background: #351d12;
        }

        .metric-orange span {
            color: #ff9f43;
        }

        .report-table-wrapper {
            overflow: visible;
        }

        .report-table-wrapper table th,
        .report-table-wrapper table td {
            white-space: nowrap;
        }
    </style>
@endsection
