@extends('layouts.dashboard')

@section('content')
    <div class="mb-4">
        <h3 class="mb-1">Manage Sites</h3>
        <p class="text-white-muted mb-0">Manage publisher websites and ads.txt verification</p>
    </div>

    <div class="card bg-transparent border border-secondary manage-sites-card">
        <div class="card-header bg-transparent border-secondary py-3">
            <div class="d-flex justify-content-between align-items-center gap-3">
                <div>
                    <h5 class="mb-1">Sites List</h5>
                    <p class="text-white-muted mb-0">View and manage publisher sites with GAM and ads.txt status.</p>
                </div>

                <form action="{{ route('manage.sites') }}" method="GET" class="input-group" style="max-width: 320px;">
                    <span class="input-group-text bg-dark border-secondary text-white-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Search by URL, publisher...">
                </form>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="sites-table-wrapper">
                <table class="table table-dark table-hover mb-0 align-middle">
                    <thead class="border-bottom border-secondary">
                    <tr>
                        <th>Site URL</th>
                        <th>Publisher</th>
                        <th>Seller ID</th>
                        <th>GAM Status</th>
                        <th>Ads.txt Status</th>
                        <th>Last Checked</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($sites as $site)
                        <tr>
                            <td>
                                <a href="https://{{ $site->site_url }}" target="_blank">{{ $site->site_url }}</a>
                            </td>
                            <td>
                                <strong>{{ $site->publisher->company_name }}</strong>
                                <span class="d-block small text-white-muted">{{ $site->publisher->user->email }}</span>
                            </td>
                            <td>{{ $site->seller_id ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $site->gam_status === 'approved' ? 'success' : 'secondary' }}">
                                    {{ strtoupper(str_replace('_', ' ', $site->gam_status)) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $site->ads_txt_status === 'verified' ? 'success' : 'secondary' }}">
                                    {{ strtoupper(str_replace('_', ' ', $site->ads_txt_status)) }}
                                </span>
                            </td>
                            <td>{{ $site->last_checked_at?->format('n/j/Y g:i A') ?? 'N/A' }}</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-dark border-0">
                                    <i class="bi bi-three-dots"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="empty-sites-state">
                                    <i class="bi bi-search"></i>
                                    <p class="text-white-muted mt-2 mb-5">No sites found matching your search.</p>
                                    <p class="text-white-muted mb-0">No sites registered yet.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $sites->links('pagination::bootstrap-5') }}
    </div>

    <style>
        .manage-sites-card {
            border-radius: 14px;
            overflow: hidden;
        }

        .sites-table-wrapper {
            overflow: visible;
        }

        .empty-sites-state {
            min-height: 160px;
        }

        .empty-sites-state .bi-search {
            color: #777;
            font-size: 34px;
        }
    </style>
@endsection
