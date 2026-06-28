@extends('layouts.dashboard')

@section('content')
    <div class="earnings-page">
        <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h3 class="mb-1">Earnings Management</h3>
                <p class="text-white-muted mb-0">Publisher ledger overview - click a publisher to view details, edit earnings, or record payments</p>
            </div>

            <form method="POST" action="{{ route('earnings.generate') }}">
                @csrf
                <input type="hidden" name="month" value="{{ $month->format('Y-m') }}">
                <button type="submit" class="btn btn-light">
                    <i class="bi bi-arrow-clockwise me-2"></i>
                    Generate Earnings
                </button>
            </form>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="earning-stat">
                    <div class="d-flex justify-content-between align-items-start">
                        <span>Publishers</span>
                        <i class="bi bi-people"></i>
                    </div>
                    <strong>{{ number_format($summary['publishers']) }}</strong>
                </div>
            </div>

            <div class="col-md-3">
                <div class="earning-stat">
                    <div class="d-flex justify-content-between align-items-start">
                        <span>Total Earned</span>
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <strong>${{ number_format($summary['total_earned'], 2) }}</strong>
                </div>
            </div>

            <div class="col-md-3">
                <div class="earning-stat">
                    <div class="d-flex justify-content-between align-items-start">
                        <span>Total Paid</span>
                        <i class="bi bi-credit-card"></i>
                    </div>
                    <strong class="text-success">${{ number_format($summary['total_paid'], 2) }}</strong>
                </div>
            </div>

            <div class="col-md-3">
                <div class="earning-stat">
                    <div class="d-flex justify-content-between align-items-start">
                        <span>Outstanding Balance</span>
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <strong>${{ number_format($summary['outstanding'], 2) }}</strong>
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('earnings.index') }}" class="earning-filter-card mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-10">
                    <label for="search" class="form-label">Search</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary text-white-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="search" name="search" id="search" value="{{ $search }}" class="form-control" placeholder="Search by publisher, email, or company...">
                    </div>
                </div>

                <div class="col-md-2">
                    <label for="month" class="form-label">Month</label>
                    <input type="month" name="month" id="month" value="{{ $month->format('Y-m') }}" class="form-control" onchange="this.form.submit()">
                </div>
            </div>
        </form>

        <div class="earning-table-card">
            <table class="table table-dark table-hover mb-0 align-middle">
                <thead>
                <tr>
                    <th>Publisher</th>
                    <th>Company</th>
                    <th>Account By</th>
                    <th class="text-end">Total Earned</th>
                    <th class="text-end">Total Paid</th>
                    <th class="text-end">Adjustments</th>
                    <th class="text-end">Balance</th>
                </tr>
                </thead>
                <tbody>
                @forelse($earnings as $earning)
                    <tr>
                        <td>
                            <strong>{{ $earning->publisher->user->name }}</strong>
                            <span class="d-block small text-white-muted">{{ $earning->publisher->user->email }}</span>
                        </td>
                        <td>{{ $earning->publisher->company_name }}</td>
                        <td>
                            <span class="manager-pill">{{ $earning->publisher->manager->name ?? 'N/A' }}</span>
                        </td>
                        <td class="text-end fw-bold">${{ number_format($earning->total_earned, 2) }}</td>
                        <td class="text-end text-success">${{ number_format($earning->total_paid, 2) }}</td>
                        <td class="text-end fw-bold">${{ number_format($earning->adjustments, 2) }}</td>
                        <td class="text-end fw-bold">${{ number_format($earning->balance, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-white-muted">
                            No earnings found for {{ $month->format('F Y') }}. Click "Generate Earnings" to create monthly ledger rows.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <style>
        .earnings-page {
            max-width: 1250px;
            margin: 0 auto;
        }

        .earning-stat,
        .earning-filter-card,
        .earning-table-card {
            background: #151515;
            border: 1px solid #2a2a2a;
            border-radius: 12px;
        }

        .earning-stat {
            min-height: 138px;
            padding: 26px;
        }

        .earning-stat span {
            color: #fff;
            font-weight: 700;
        }

        .earning-stat i {
            color: #8d8d8d;
        }

        .earning-stat strong {
            display: block;
            font-size: 30px;
            margin-top: 28px;
        }

        .earning-filter-card {
            padding: 26px;
        }

        .earning-table-card {
            overflow: hidden;
        }

        .earning-table-card table th,
        .earning-table-card table td {
            padding: 14px 12px;
            white-space: nowrap;
        }

        .manager-pill {
            background: rgba(212, 175, 55, 0.16);
            border: 1px solid rgba(212, 175, 55, 0.28);
            border-radius: 6px;
            color: var(--rew-gold-light);
            font-size: 12px;
            padding: 4px 8px;
        }
    </style>
@endsection
