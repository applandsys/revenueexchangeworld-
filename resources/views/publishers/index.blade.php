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

    <div class="card bg-transparent border border-secondary">
        <div class="card-header bg-transparent border-secondary py-3">
            <div class="d-flex justify-content-between align-items-center gap-3">
                <div>
                    <h5 class="mb-1">Publisher List</h5>
                    <p class="text-white-muted mb-0">View, add, and manage publisher users.</p>
                </div>

                <div class="input-group" style="max-width: 320px;">
                    <span class="input-group-text bg-dark border-secondary text-white-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="search" class="form-control" placeholder="Search by name, email, or phone">
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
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
                    <tr>
                        <td colspan="10" class="text-center py-5 text-white-muted">
                            No publishers found.
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addPublisherModal" tabindex="-1" aria-labelledby="addPublisherModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content bg-dark text-white border border-secondary">
                <div class="modal-header border-secondary">
                    <div>
                        <h5 class="modal-title" id="addPublisherModalLabel">Add New Publisher</h5>
                        <p class="text-white-muted mb-0 small">Fill out the form to register a new publisher for managed inventory dashboard.</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form>
                        <label class="form-label d-block">GAM Account Type</label>
                        <div class="row g-2 mb-2">
                            <div class="col-sm-6">
                                <input type="radio" class="btn-check" name="gam_type" id="gamMcm" checked>
                                <label class="btn btn-outline-light w-100 text-start" for="gamMcm">
                                    <i class="bi bi-diagram-3 me-2"></i>
                                    MCM
                                    <span class="d-block small text-white-muted">Child Network ID</span>
                                </label>
                            </div>

                            <div class="col-sm-6">
                                <input type="radio" class="btn-check" name="gam_type" id="gamOao">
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
                            <input type="text" class="form-control" id="companyName" placeholder="PublisherCo">
                        </div>

                        <div class="mb-3">
                            <label for="publisherEmail" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="publisherEmail" placeholder="contact@publisher.com">
                        </div>

                        <div class="mb-3">
                            <label for="phoneNumber" class="form-label">Phone Number (Optional)</label>
                            <input type="text" class="form-control" id="phoneNumber" placeholder="+880123456789">
                        </div>

                        <div class="mb-3">
                            <label for="publisherPassword" class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="publisherPassword" placeholder="********">
                            <div class="form-text text-white-muted">Publisher should change this after first login.</div>
                        </div>

                        <div class="mb-3">
                            <label for="siteUrl" class="form-label">Site URL(s) (Optional)</label>
                            <input type="url" class="form-control" id="siteUrl" placeholder="example.com">
                            <div class="form-text text-white-muted">Publisher's website. Add GAM child Network ID if added automatically.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Additional Sites</label>
                            <div class="input-group">
                                <input type="url" class="form-control" placeholder="another-domain.com">
                                <button type="button" class="btn btn-outline-light">
                                    <i class="bi bi-plus"></i>
                                    Add
                                </button>
                            </div>
                            <div class="form-text text-white-muted">Add more sites that belong to this publisher.</div>
                        </div>

                        <div class="mb-3">
                            <label for="networkId" class="form-label">Network ID</label>
                            <input type="text" class="form-control" id="networkId" placeholder="1234567890">
                            <div class="form-text text-white-muted">The GAM child network ID for this publisher's managed inventory.</div>
                        </div>

                        <div class="mb-0">
                            <label for="revenueShare" class="form-label">Revenue Share Percentage <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="revenueShare" value="90" min="0" max="100">
                            <div class="form-text text-white-muted">The percentage of revenue that goes to the parent network. 0-100%.</div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-dark border border-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-light">Create Publisher</button>
                </div>
            </div>
        </div>
    </div>
@endsection
