@extends('layouts.dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-start gap-3 mb-4 flex-wrap">
        <div>
            <h2 class="fw-bold mb-1">Dashboard Overview</h2>
            <p class="text-white-muted mb-0">Monitor your publisher performance and revenue analytics</p>
        </div>

        <div class="date-pill">
            <i class="bi bi-calendar3 me-2"></i>{{ now()->format('M j, Y') }}
        </div>
    </div>

    <div class="financial-summary">
        <div class="fs-header">
            <i class="bi bi-briefcase me-2"></i>
            <span>Financial Summary</span>
        </div>

        <div class="fs-row">
            <span>Gross Revenue</span>
            <strong>${{ number_format($summary['gross'], 2) }}</strong>
        </div>

        <div class="fs-row">
            <span>Parent Share</span>
            <strong class="text-gold">${{ number_format($summary['parent_share'], 2) }}</strong>
        </div>

        <div class="fs-row highlight">
            <span>Publisher Share</span>
            <strong class="text-success">${{ number_format($summary['publisher_share'], 2) }}</strong>
        </div>

        <a href="{{ route('reports.index') }}" class="btn btn-outline-light w-100 mt-3">
            <i class="bi bi-file-earmark-text me-2"></i>View Reports
        </a>
    </div>

    <style>
        .date-pill {
            background: var(--card-bg);
            border: 1px solid #2a2a2a;
            border-radius: 8px;
            color: #e3e3e3;
            font-weight: 500;
            padding: 9px 16px;
        }

        .financial-summary {
            background: var(--card-bg);
            border: 1px solid #2a2a2a;
            border-radius: 14px;
            max-width: 380px;
            padding: 22px;
        }

        .fs-header {
            align-items: center;
            display: flex;
            font-weight: 700;
            font-size: 16px;
            padding-bottom: 16px;
            margin-bottom: 8px;
            border-bottom: 1px solid #2a2a2a;
        }

        .fs-header i {
            color: var(--rew-gold);
        }

        .fs-row {
            align-items: center;
            background: #0f0f10;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            margin-top: 12px;
            padding: 14px 16px;
        }

        .fs-row span {
            color: #b6b6b6;
            font-size: 14px;
        }

        .fs-row strong {
            font-size: 17px;
        }

        .fs-row.highlight {
            background: rgba(50, 213, 131, 0.07);
            border: 1px solid rgba(50, 213, 131, 0.18);
        }

        .text-gold {
            color: var(--rew-gold);
        }
    </style>
@endsection
