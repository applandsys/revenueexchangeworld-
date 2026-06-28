@extends('layouts.dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h3 class="mb-1">Manage Publishers</h3>
            <p class="text-white-muted mb-0">Onboard and manage publisher accounts</p>
        </div>

        <div class="d-flex gap-2">
            <button type="button" class="btn btn-dark border border-secondary">
                <i class="bi bi-arrow-clockwise me-1"></i>
                Fetch Missing Network IDs
            </button>

            <button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#addPublisherModal">
                <i class="bi bi-plus-circle me-1"></i>
                Add New Publisher
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            Please fix the errors below and try again.
        </div>
    @endif

    <div class="card bg-transparent border border-secondary">
        <div class="card-header bg-transparent border-secondary py-3">
            <div class="d-flex justify-content-between align-items-center gap-3">
                <div>
                    <h5 class="mb-1">Publisher List</h5>
                    <p class="text-white-muted mb-0">View, add, and manage publisher users.</p>
                </div>

                <form action="{{ route('manage.publishers') }}" method="GET" class="input-group" style="max-width: 320px;">
                    <span class="input-group-text bg-dark border-secondary text-white-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="search" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Search by name, email, or phone">
                </form>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="publisher-table-wrapper">
                <table class="table table-dark table-hover mb-0 align-middle">
                    <thead class="border-bottom border-secondary">
                    <tr>
                        <th>Publisher Name</th>
                        <th>Email</th>
                        <th>WhatsApp Number</th>
                        <th>GAM Type</th>
                        <th>Sites</th>
                        <th>Network ID</th>
                        <th>Revenue Share</th>
                        <th>Status</th>
                        <th>Join Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($publishers as $publisher)
                        <tr>
                            <td>{{ $publisher->company_name }}</td>
                            <td>{{ $publisher->user->email }}</td>
                            <td>{{ $publisher->phone_number ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-primary">{{ strtoupper($publisher->gam_type) }}</span>
                            </td>
                            <td>
                                @forelse($publisher->sites ?? [] as $site)
                                    <a href="https://{{ $site }}" target="_blank" class="d-block">{{ $site }}</a>
                                @empty
                                    N/A
                                @endforelse
                            </td>
                            <td>{{ $publisher->network_id ?? 'N/A' }}</td>
                            <td>
                                <strong>{{ number_format($publisher->revenue_share, 0) }}/{{ 100 - (int) $publisher->revenue_share }}</strong>
                                <span class="d-block small text-white-muted">Parent/Publisher</span>
                            </td>
                            <td>
                                <span class="badge bg-success">{{ strtoupper($publisher->status) }}</span>
                            </td>
                            <td>{{ $publisher->created_at->format('n/j/Y') }}</td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-dark border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots"></i>
                                    </button>

                                    <div class="dropdown-menu dropdown-menu-dark dropdown-menu-end publisher-actions-menu">
                                        <h6 class="dropdown-header text-white">Actions</h6>

                                        <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editPublisherModal-{{ $publisher->id }}">
                                            <i class="bi bi-pencil-square me-2"></i>
                                            Edit
                                        </button>

                                        <button type="button" class="dropdown-item text-danger">
                                            <i class="bi bi-x-circle me-2"></i>
                                            Deactivate Publisher
                                        </button>

                                        <div class="dropdown-divider"></div>

                                        <button type="button" class="dropdown-item text-danger">
                                            <i class="bi bi-trash me-2"></i>
                                            Delete Publisher
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-white-muted">
                                No publishers found.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $publishers->links('pagination::bootstrap-5') }}
    </div>

    <style>
        #addPublisherModal .modal-content,
        .edit-publisher-modal .modal-content {
            max-height: calc(100vh - 2rem);
        }

        #addPublisherModal form,
        .edit-publisher-modal form {
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        #addPublisherModal .modal-body,
        .edit-publisher-modal .modal-body {
            overflow-y: auto;
        }

        .publisher-actions-menu {
            min-width: 220px;
            background: #151515;
            border: 1px solid #343434;
            border-radius: 8px;
            padding: 8px 0;
        }

        .publisher-actions-menu .dropdown-header {
            font-weight: 700;
            padding: 4px 12px 8px;
        }

        .publisher-actions-menu .dropdown-item {
            padding: 9px 12px;
        }

        .publisher-table-wrapper {
            overflow: visible;
        }
    </style>

    <div class="modal fade" id="addPublisherModal" tabindex="-1" aria-labelledby="addPublisherModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content bg-dark text-white border border-secondary">
                <form method="POST" action="{{ route('manage.publishers.store') }}">
                    @csrf

                    <div class="modal-header border-secondary">
                        <div>
                            <h5 class="modal-title" id="addPublisherModalLabel">Add New Publisher</h5>
                            <p class="text-white-muted mb-0 small">Fill out the form to register a new publisher for managed inventory dashboard.</p>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <label class="form-label d-block">GAM Account Type</label>
                        <div class="row g-2 mb-2">
                            <div class="col-sm-6">
                                <input type="radio" class="btn-check" name="gam_type" id="gamMcm" value="mcm" @checked(old('gam_type', 'mcm') === 'mcm')>
                                <label class="btn btn-outline-light w-100 text-start" for="gamMcm">
                                    <i class="bi bi-diagram-3 me-2"></i>
                                    MCM
                                    <span class="d-block small text-white-muted">Child Network ID</span>
                                </label>
                            </div>

                            <div class="col-sm-6">
                                <input type="radio" class="btn-check" name="gam_type" id="gamOao" value="oao" @checked(old('gam_type') === 'oao')>
                                <label class="btn btn-outline-light w-100 text-start" for="gamOao">
                                    <i class="bi bi-globe2 me-2"></i>
                                    OAO
                                    <span class="d-block small text-white-muted">Owned & Operated</span>
                                </label>
                            </div>
                        </div>
                        <p class="text-white-muted small mb-3">MCM requires verified by child network ID. Managed Local Network ID.</p>

                        <div class="mb-3">
                            <label for="companyName" class="form-label">Company Name <span class="text-danger">*</span></label>
                            <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" id="companyName" value="{{ old('company_name') }}" placeholder="PublisherCo">
                            @error('company_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="publisherEmail" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="publisherEmail" value="{{ old('email') }}" placeholder="contact@publisher.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phoneNumber" class="form-label">Phone Number (Optional)</label>
                            <input type="text" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" id="phoneNumber" value="{{ old('phone_number') }}" placeholder="+880123456789">
                            @error('phone_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="publisherPassword" class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="publisherPassword" placeholder="********">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-white-muted">Publisher should change this after first login.</div>
                        </div>

                        <div class="mb-3">
                            <label for="siteUrl" class="form-label">Site URL(s) (Optional)</label>
                            <input type="text" name="sites[]" class="form-control @error('sites.*') is-invalid @enderror" id="siteUrl" value="{{ old('sites.0') }}" placeholder="example.com">
                            <div class="form-text text-white-muted">Publisher's website. Add GAM child Network ID if added automatically.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Additional Sites</label>
                            <div class="input-group">
                                <input type="text" name="sites[]" class="form-control" value="{{ old('sites.1') }}" placeholder="another-domain.com">
                                <button type="button" class="btn btn-outline-light">
                                    <i class="bi bi-plus"></i>
                                    Add
                                </button>
                            </div>
                            <div class="form-text text-white-muted">Add more sites that belong to this publisher.</div>
                        </div>

                        <div class="mb-3">
                            <label for="networkId" class="form-label">Network ID</label>
                            <input type="text" name="network_id" class="form-control @error('network_id') is-invalid @enderror" id="networkId" value="{{ old('network_id') }}" placeholder="1234567890">
                            @error('network_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-white-muted">The GAM child network ID for this publisher's managed inventory.</div>
                        </div>

                        <div class="mb-0">
                            <label for="revenueShare" class="form-label">Revenue Share Percentage <span class="text-danger">*</span></label>
                            <input type="number" name="revenue_share" class="form-control @error('revenue_share') is-invalid @enderror" id="revenueShare" value="{{ old('revenue_share', 90) }}" min="0" max="100">
                            @error('revenue_share')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-white-muted">The percentage of revenue that goes to the parent network. 0-100%.</div>
                        </div>
                    </div>

                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-dark border border-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-light">Create Publisher</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @foreach($publishers as $publisher)
        @php
            $editErrorBag = 'editPublisher'.$publisher->id;
            $editErrors = $errors->getBag($editErrorBag);
            $useOldEditValues = session('edit_publisher_id') === $publisher->id;
            $editSites = $useOldEditValues ? old('sites', []) : ($publisher->sites ?? []);
        @endphp

        <div class="modal fade edit-publisher-modal" id="editPublisherModal-{{ $publisher->id }}" tabindex="-1" aria-labelledby="editPublisherModalLabel-{{ $publisher->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content bg-dark text-white border border-secondary">
                    <form method="POST" action="{{ route('manage.publishers.update', $publisher) }}">
                        @csrf
                        @method('PUT')

                        <div class="modal-header border-secondary">
                            <div>
                                <h5 class="modal-title" id="editPublisherModalLabel-{{ $publisher->id }}">Edit Publisher</h5>
                                <p class="text-white-muted mb-0 small">Update publisher account and managed inventory details.</p>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <label class="form-label d-block">GAM Account Type</label>
                            <div class="row g-2 mb-2">
                                <div class="col-sm-6">
                                    <input type="radio" class="btn-check" name="gam_type" id="editGamMcm-{{ $publisher->id }}" value="mcm" @checked(($useOldEditValues ? old('gam_type') : $publisher->gam_type) === 'mcm')>
                                    <label class="btn btn-outline-light w-100 text-start" for="editGamMcm-{{ $publisher->id }}">
                                        <i class="bi bi-diagram-3 me-2"></i>
                                        MCM
                                        <span class="d-block small text-white-muted">Child Network ID</span>
                                    </label>
                                </div>

                                <div class="col-sm-6">
                                    <input type="radio" class="btn-check" name="gam_type" id="editGamOao-{{ $publisher->id }}" value="oao" @checked(($useOldEditValues ? old('gam_type') : $publisher->gam_type) === 'oao')>
                                    <label class="btn btn-outline-light w-100 text-start" for="editGamOao-{{ $publisher->id }}">
                                        <i class="bi bi-globe2 me-2"></i>
                                        OAO
                                        <span class="d-block small text-white-muted">Owned & Operated</span>
                                    </label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="editCompanyName-{{ $publisher->id }}" class="form-label">Company Name <span class="text-danger">*</span></label>
                                <input type="text" name="company_name" class="form-control {{ $editErrors->has('company_name') ? 'is-invalid' : '' }}" id="editCompanyName-{{ $publisher->id }}" value="{{ $useOldEditValues ? old('company_name') : $publisher->company_name }}" placeholder="PublisherCo">
                                @if ($editErrors->has('company_name'))
                                    <div class="invalid-feedback">{{ $editErrors->first('company_name') }}</div>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label for="editPublisherEmail-{{ $publisher->id }}" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control {{ $editErrors->has('email') ? 'is-invalid' : '' }}" id="editPublisherEmail-{{ $publisher->id }}" value="{{ $useOldEditValues ? old('email') : $publisher->user->email }}" placeholder="contact@publisher.com">
                                @if ($editErrors->has('email'))
                                    <div class="invalid-feedback">{{ $editErrors->first('email') }}</div>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label for="editPhoneNumber-{{ $publisher->id }}" class="form-label">Phone Number (Optional)</label>
                                <input type="text" name="phone_number" class="form-control {{ $editErrors->has('phone_number') ? 'is-invalid' : '' }}" id="editPhoneNumber-{{ $publisher->id }}" value="{{ $useOldEditValues ? old('phone_number') : $publisher->phone_number }}" placeholder="+880123456789">
                                @if ($editErrors->has('phone_number'))
                                    <div class="invalid-feedback">{{ $editErrors->first('phone_number') }}</div>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label for="editPublisherPassword-{{ $publisher->id }}" class="form-label">Password</label>
                                <input type="password" name="password" class="form-control {{ $editErrors->has('password') ? 'is-invalid' : '' }}" id="editPublisherPassword-{{ $publisher->id }}" placeholder="Leave blank to keep current password">
                                @if ($editErrors->has('password'))
                                    <div class="invalid-feedback">{{ $editErrors->first('password') }}</div>
                                @endif
                                <div class="form-text text-white-muted">Leave blank if you do not want to change the password.</div>
                            </div>

                            <div class="mb-3">
                                <label for="editSiteUrl-{{ $publisher->id }}" class="form-label">Site URL(s) (Optional)</label>
                                <input type="text" name="sites[]" class="form-control {{ $editErrors->has('sites.*') ? 'is-invalid' : '' }}" id="editSiteUrl-{{ $publisher->id }}" value="{{ $editSites[0] ?? '' }}" placeholder="example.com">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Additional Sites</label>
                                <div class="input-group">
                                    <input type="text" name="sites[]" class="form-control" value="{{ $editSites[1] ?? '' }}" placeholder="another-domain.com">
                                    <button type="button" class="btn btn-outline-light">
                                        <i class="bi bi-plus"></i>
                                        Add
                                    </button>
                                </div>
                                <div class="form-text text-white-muted">Add more sites that belong to this publisher.</div>
                            </div>

                            <div class="mb-3">
                                <label for="editNetworkId-{{ $publisher->id }}" class="form-label">Network ID</label>
                                <input type="text" name="network_id" class="form-control {{ $editErrors->has('network_id') ? 'is-invalid' : '' }}" id="editNetworkId-{{ $publisher->id }}" value="{{ $useOldEditValues ? old('network_id') : $publisher->network_id }}" placeholder="1234567890">
                                @if ($editErrors->has('network_id'))
                                    <div class="invalid-feedback">{{ $editErrors->first('network_id') }}</div>
                                @endif
                            </div>

                            <div class="mb-0">
                                <label for="editRevenueShare-{{ $publisher->id }}" class="form-label">Revenue Share Percentage <span class="text-danger">*</span></label>
                                <input type="number" name="revenue_share" class="form-control {{ $editErrors->has('revenue_share') ? 'is-invalid' : '' }}" id="editRevenueShare-{{ $publisher->id }}" value="{{ $useOldEditValues ? old('revenue_share') : $publisher->revenue_share }}" min="0" max="100">
                                @if ($editErrors->has('revenue_share'))
                                    <div class="invalid-feedback">{{ $editErrors->first('revenue_share') }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="modal-footer border-secondary">
                            <button type="button" class="btn btn-dark border border-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-light">Update Publisher</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    @if ($errors->getBag('default')->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                new bootstrap.Modal(document.getElementById('addPublisherModal')).show();
            });
        </script>
    @endif

    @if (session('edit_publisher_id'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                new bootstrap.Modal(document.getElementById('editPublisherModal-{{ session('edit_publisher_id') }}')).show();
            });
        </script>
    @endif
@endsection
