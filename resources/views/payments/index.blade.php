@extends('layouts.dashboard')

@section('content')
    <div class="payments-page">
        <div class="mb-4">
            <h3 class="mb-1">Payment Details</h3>
            <p class="text-white-muted mb-0">View all publisher payment information</p>
        </div>

        <div class="payments-card">
            <div class="payments-card-header">
                <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                    <div>
                        <h5 class="mb-1">Publisher Payments</h5>
                        <p class="text-white-muted mb-0">{{ $publishers->count() }} publishers with payment details</p>
                    </div>

                    <form action="{{ route('payment.details') }}" method="GET" class="input-group" style="max-width: 320px;">
                        <span class="input-group-text bg-dark border-secondary text-white-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Search by publisher or email...">
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>Publisher Name</th>
                        <th>Email</th>
                        <th>Payment Method</th>
                        <th>Date Added</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($publishers as $publisher)
                        <tr>
                            <td class="fw-semibold">{{ $publisher->user->email ? \Illuminate\Support\Str::before($publisher->user->email, '@') . '.' . \Illuminate\Support\Str::afterLast($publisher->user->email, '.') : $publisher->company_name }}</td>
                            <td class="text-white-muted">{{ $publisher->user->email }}</td>
                            <td>
                                <span class="method-pill">
                                    <i class="bi bi-coin me-1"></i>{{ $publisher->payment_method }}
                                </span>
                            </td>
                            <td>{{ $publisher->payment_added_at?->format('M d, Y') ?? 'N/A' }}</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-link text-decoration-none p-0 view-details"
                                        data-bs-toggle="modal" data-bs-target="#paymentModal-{{ $publisher->id }}">
                                    <i class="bi bi-eye me-1"></i>View Details
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-credit-card-2-front text-white-muted" style="font-size: 30px;"></i>
                                <p class="text-white-muted mt-2 mb-0">No payment details found.</p>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @foreach($publishers as $publisher)
        <div class="modal fade" id="paymentModal-{{ $publisher->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-dark text-white border border-secondary">
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title">{{ $publisher->company_name }} — Payment Details</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="detail-row">
                            <span>Email</span>
                            <strong>{{ $publisher->user->email }}</strong>
                        </div>
                        <div class="detail-row">
                            <span>Payment Method</span>
                            <strong>{{ $publisher->payment_method }}</strong>
                        </div>
                        <div class="detail-row">
                            <span>Wallet Address</span>
                            <strong class="text-break">{{ $publisher->payment_wallet }}</strong>
                        </div>
                        <div class="detail-row">
                            <span>Date Added</span>
                            <strong>{{ $publisher->payment_added_at?->format('M d, Y') ?? 'N/A' }}</strong>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <a href="{{ route('invoices.create') }}" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-receipt me-1"></i>Generate Invoice
                        </a>
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <style>
        .payments-page {
            max-width: 1150px;
            margin: 0 auto;
        }

        .payments-card {
            background: var(--card-bg);
            border: 1px solid #2a2a2a;
            border-radius: 14px;
            overflow: hidden;
        }

        .payments-card-header {
            border-bottom: 1px solid #2a2a2a;
            padding: 22px 24px;
        }

        .payments-card table th,
        .payments-card table td {
            padding: 14px 24px;
            white-space: nowrap;
        }

        .method-pill {
            background: rgba(212, 175, 55, 0.12);
            border: 1px solid rgba(212, 175, 55, 0.30);
            border-radius: 6px;
            color: var(--rew-gold-light);
            font-size: 12px;
            font-weight: 600;
            padding: 5px 10px;
        }

        .view-details {
            color: var(--rew-gold) !important;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 0;
            border-bottom: 1px solid #2a2a2a;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row span {
            color: #9a9a9a;
        }
    </style>
@endsection
