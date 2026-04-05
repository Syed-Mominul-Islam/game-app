@extends('layouts.admin')

@section('title', 'Agency Management')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">Agency Management</h1>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAgencyModal">
                    <i class="bi bi-plus-circle me-1"></i> Create Agency
                </button>
            </div>
        </div>
    </div>

    <!-- Filters and Controls Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('agencies.index') }}" id="filterForm">
                <div class="row g-3">
                    <!-- Search Bar -->
                    <div class="col-md-3">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control"
                                   placeholder="Search by name, email, or phone..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="deactivated" {{ request('status') == 'deactivated' ? 'selected' : '' }}>Deactivated</option>
                            <option value="terminated" {{ request('status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="cancel" {{ request('status') == 'cancel' ? 'selected' : '' }}>Cancel</option>
                        </select>
                    </div>

                    <!-- Date Range Filter -->
                    <div class="col-md-4">
                        <div class="row g-2">
                            <div class="col">
                                <input type="date" name="start_date" class="form-control"
                                       placeholder="Start Date" value="{{ request('start_date') }}">
                            </div>
                            <div class="col">
                                <input type="date" name="end_date" class="form-control"
                                       placeholder="End Date" value="{{ request('end_date') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Apply Filters Button -->
                    <div class="col-md-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-outline-primary w-100">
                                <i class="bi bi-funnel me-1"></i> Apply Filters
                            </button>
                            <a href="{{ route('agencies.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table Section -->
    <div class="card">
        <div class="card-body">
            <!-- Records Per Page Selector -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <form method="GET" action="{{ route('agencies.index') }}" class="d-flex align-items-center">
                        <span class="me-2">Show:</span>
                        <select name="per_page" class="form-select w-auto" onchange="this.form.submit()">
                            <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="20" {{ request('per_page', 10) == 20 ? 'selected' : '' }}>20</option>
                            <option value="50" {{ request('per_page', 10) == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('per_page', 10) == 100 ? 'selected' : '' }}>100</option>
                            <option value="500" {{ request('per_page', 10) == 500 ? 'selected' : '' }}>500</option>
                            <option value="0" {{ request('per_page', 10) == 0 ? 'selected' : '' }}>All</option>
                        </select>
                        <span class="ms-2">entries</span>

                        {{-- Keep existing query string --}}
                        @foreach(request()->except(['per_page','page']) as $k => $v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endforeach
                    </form>
                </div>
                <div class="col-md-6 text-end">
                    <div class="btn-group" role="group" id="quickFilters">
                        <a href="{{ route('agencies.index', array_merge(request()->except('start_date', 'end_date'), ['start_date' => \Carbon\Carbon::now()->subDays(7)->format('Y-m-d'), 'end_date' => \Carbon\Carbon::now()->format('Y-m-d')])) }}"
                           class="btn btn-outline-secondary">Last 7 Days</a>
                        <a href="{{ route('agencies.index', array_merge(request()->except('start_date', 'end_date'), ['start_date' => \Carbon\Carbon::now()->subDays(30)->format('Y-m-d'), 'end_date' => \Carbon\Carbon::now()->format('Y-m-d')])) }}"
                           class="btn btn-outline-secondary">Last 30 Days</a>
                        <a href="{{ route('agencies.index', array_merge(request()->except('start_date', 'end_date'), ['start_date' => \Carbon\Carbon::now()->subDays(90)->format('Y-m-d'), 'end_date' => \Carbon\Carbon::now()->format('Y-m-d')])) }}"
                           class="btn btn-outline-secondary">Last 90 Days</a>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="">
                        <tr>
                            <th>ID</th>
                            <th>Logo</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Commission</th>
                            <th>Country</th>
                            <th>Unique ID</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($agencies as $agency)
                        <tr>
                            <td>{{ $agency->id }}</td>
                            <td>
                                @if($agency->logo)
                                    <img src="{{ asset($agency->logo) }}" alt="Logo" class="rounded-circle" width="40" height="40">
                                @else
                                    <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="bi bi-building text-white"></i>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $agency->agency }}</td>
                            <td>{{ $agency->email }}</td>
                            <td>{{ $agency->phone_number ?? 'N/A' }}</td>
                            <td>{{ $agency->commission ?? 0 }}%</td>
                            <td>
                                @if($agency->country && isset($countries[$agency->country]))
                                    {{ $countries[$agency->country] }}
                                @else
                                    {{ $agency->country ?? 'N/A' }}
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $agency->unique_id }}</span>
                            </td>

                            {{-- Status (UNCHANGED as you requested) --}}
                            <td>
                                <form action="{{ route('users.toggle-status', $agency->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                
                                    {{-- next status to set --}}
                                    <input type="hidden" name="status" value="{{ $agency->status === 'active' ? 'deactivated' : 'active' }}">
                                
                                    <div class="form-check form-switch">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               role="switch"
                                               id="statusSwitch{{ $agency->id }}"
                                               {{ $agency->status === 'active' ? 'checked' : '' }}
                                               onchange="this.form.submit()">
                                
                                        <label class="form-check-label small" for="statusSwitch{{ $agency->id }}">
                                            
                                        </label>
                                    </div>
                                </form>
                            </td>

                            <td>{{ $agency->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    {{-- Edit --}}
                                    <button type="button" class="btn btn-outline-primary edit-agency-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editAgencyModal"
                                            data-id="{{ $agency->id }}"
                                            data-name="{{ $agency->agency }}"
                                            data-email="{{ $agency->email }}"
                                            data-phone="{{ $agency->phone_number ?? '' }}"
                                            data-description="{{ $agency->description ?? '' }}"
                                            data-status="{{ $agency->status }}"
                                            data-commission="{{ $agency->commission ?? 0 }}"
                                            data-country="{{ $agency->country ?? '' }}"
                                            data-photo="{{ $agency->logo ? asset($agency->logo) : '' }}">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>

                                    {{-- Commission History (NEW) --}}
                                    <button type="button" class="btn btn-outline-secondary commission-history-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#commissionHistoryModal"
                                            data-id="{{ $agency->id }}"
                                            data-name="{{ $agency->agency }}"
                                            data-unique="{{ $agency->unique_id }}"
                                            data-logo="{{ $agency->logo ? asset($agency->logo) : '' }}">
                                        <i class="fas fa-history"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center">No agencies found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            Showing {{ $agencies->firstItem() }} to {{ $agencies->lastItem() }} of {{ $agencies->total() }} entries
                        </div>
                        <div>
                            {{ $agencies->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================
     Commission History Modal (RIGHT)
========================= -->
<div class="modal fade modal-right" id="commissionHistoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content commission-modal">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-semibold">Commission History</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-2">
                <!-- Header Card -->
                <div class="commission-head-card mb-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-wrap">
                                <img id="ch_logo" src="" alt="Logo" class="avatar-img" style="display:none;">
                                <div id="ch_logo_fallback" class="avatar-fallback">
                                    <i class="bi bi-building"></i>
                                </div>
                            </div>
                            <div>
                                <div class="fw-semibold" id="ch_agency_name">Agency</div>
                                <div class="text-muted small" id="ch_unique_id">AG-XXXXX</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <div class="total-icon">
                                <i class="fas fa-coins"></i>
                            </div>
                            <div class="text-end">
                                <div class="text-muted small">Total</div>
                                <div class="fw-bold" id="ch_total">0 $</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Button -->
                <button type="button" class="btn btn-outline-primary w-100 mb-3" id="ch_toggle_filter">
                    <i class="bi bi-calendar3 me-2"></i> Filter by Date
                </button>

                <!-- Filter Box -->
                <div id="ch_filter_box" class="border rounded p-2 mb-3" style="display:none;">
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="date" class="form-control" id="ch_start_date">
                        </div>
                        <div class="col-6">
                            <input type="date" class="form-control" id="ch_end_date">
                        </div>
                        <div class="col-12 d-flex gap-2">
                            <button class="btn btn-primary w-100" id="ch_apply_filter" type="button">Apply</button>
                            <button class="btn btn-outline-secondary w-100" id="ch_clear_filter" type="button">Clear</button>
                        </div>
                    </div>
                </div>

                <div class="text-muted small mb-2">
                    <span id="ch_count">0</span> Transactions
                </div>

                <!-- List -->
                <div id="ch_list" class="d-grid gap-2">
                    <div class="text-muted small">Loading...</div>
                </div>

                <div class="text-center text-muted small mt-3" id="ch_end_text" style="display:none;">
                    No more transactions
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================
     Create Agency Modal
========================= -->
<div class="modal fade" id="createAgencyModal" tabindex="-1" aria-labelledby="createAgencyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('agencies.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="createAgencyModalLabel">Create New Agency</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- User Selection with Select2 -->
                        <div class="col-12 mb-3">
                            <label for="user_id" class="form-label">Select User <span class="text-danger">*</span></label>
                            <select class="form-control select2-user" id="user_id" name="user_id" required>
                                <option value="">Select a user...</option>
                                @foreach($regularUsers as $user)
                                    <option value="{{ $user->id }}"
                                            data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}"
                                            data-phone="{{ $user->phone_number }}">
                                        {{ $user->name }} ({{ $user->email }}) - {{ $user->unique_id ?? 'ID: ' . $user->id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Agency Name -->
                        <div class="col-md-6 mb-3">
                            <label for="agency" class="form-label">Agency Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="agency" name="agency" required>
                        </div>

                        <!-- Email Address -->
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>

                        <!-- Phone Number -->
                        <div class="col-md-6 mb-3">
                            <label for="phone_number" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="phone_number" name="phone_number">
                        </div>

                        <!-- Country Dropdown -->
                        <div class="col-md-6 mb-3">
                            <label for="country" class="form-label">Country <span class="text-danger">*</span></label>
                            <select class="form-control select2-country" id="country" name="country" required>
                                <option value="">Select Country</option>
                                @foreach($countries as $code => $name)
                                    <option value="{{ $code }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Commission Rate -->
                        <div class="col-md-6 mb-3">
                            <label for="commission" class="form-label">Commission Rate (%)</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="commission" name="commission"
                                       min="0" max="100" step="0.01" value="0">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                            </select>
                        </div>

                        <!-- Logo -->
                        <div class="col-md-6 mb-3">
                            <label for="logo" class="form-label">Logo</label>
                            <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                            <small class="text-muted">Max size: 2MB, Formats: JPG, JPEG, PNG, WebP</small>
                        </div>

                        <!-- Description -->
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Agency</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =========================
     Edit Agency Modal
========================= -->
<div class="modal fade" id="editAgencyModal" tabindex="-1" aria-labelledby="editAgencyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editAgencyForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editAgencyModalLabel">Edit Agency</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Agency Name -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_name" class="form-label">Agency Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_name" name="agency" required>
                        </div>

                        <!-- Email Address -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_email" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>

                        <!-- Phone Number -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_phone_number" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="edit_phone_number" name="phone_number">
                        </div>

                        <!-- Country Dropdown -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_country" class="form-label">Country <span class="text-danger">*</span></label>
                            <select class="form-control select2-country-edit" id="edit_country" name="country" >
                                <option value="">Select Country</option>
                                @foreach($countries as $code => $name)
                                    <option value="{{ $code }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Commission Rate -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_commission" class="form-label">Commission Rate (%)</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="edit_commission" name="commission"
                                       min="0" max="100" step="0.01">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_status" class="form-label">Status</label>
                            <select class="form-select" id="edit_status" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="deactivated">Deactivated</option>
                                <option value="terminated">Terminated</option>
                                <option value="approved">Approved</option>
                                <option value="pending">Pending</option>
                                <option value="cancel">Cancel</option>
                            </select>
                        </div>

                        <!-- Logo -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_logo" class="form-label">Logo</label>
                            <input type="file" class="form-control" id="edit_logo" name="logo" accept="image/*">
                            <small class="text-muted">Max size: 2MB, Formats: JPG, JPEG, PNG, WebP</small>
                            <div class="mt-2" id="current_logo_container" style="display: none;">
                                <p class="mb-1">Current Logo:</p>
                                <img id="current_logo_preview" src="" alt="Current Logo" class="img-thumbnail" style="max-width: 150px;">
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-12 mb-3">
                            <label for="edit_description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Agency</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =========================
     Delete Agency Modal
========================= -->
<div class="modal fade" id="deleteAgencyModal" tabindex="-1" aria-labelledby="deleteAgencyModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteAgencyModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to deactivate agency "<span id="deleteAgencyName"></span>"?</p>
                <p class="text-danger"><small>The agency will be marked as deactivated and can be restored later.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteAgencyForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Deactivate Agency</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- =========================
     CSS (Select2 + Commission Modal Right)
========================= -->
<style>
    /* Base Select2 styles */
    .select2-container { z-index: 1060 !important; width: 100% !important; }
    .select2-dropdown { z-index: 1061 !important; }

    /* LIGHT MODE */
    .select2-container .select2-selection {
        background-color: #ffffff !important;
        border: 1px solid #ced4da !important;
        color: #212529 !important;
        min-height: 38px;
    }
    .select2-container .select2-selection__rendered {
        color: #212529 !important;
        line-height: 36px !important;
        padding-left: 12px !important;
    }
    .select2-container .select2-dropdown {
        background-color: #ffffff !important;
        border: 1px solid #ced4da !important;
        color: #212529 !important;
    }
    .select2-container .select2-results__option {
        background-color: #ffffff !important;
        color: #212529 !important;
        padding: 8px 12px !important;
    }
    .select2-container .select2-results__option--highlighted[aria-selected] {
        background-color: #007bff !important;
        color: white !important;
    }
    .select2-container .select2-search__field {
        background-color: #ffffff !important;
        color: #212529 !important;
        border: 1px solid #ced4da !important;
    }
    .select2-container .select2-selection__arrow { height: 36px !important; }

    /* DARK MODE */
    [data-bs-theme="dark"] .select2-container .select2-selection {
        background-color: #2d2d2d !important;
        border: 1px solid #404040 !important;
        color: #ffffff !important;
        min-height: 38px;
    }
    [data-bs-theme="dark"] .select2-container .select2-selection__rendered {
        color: #ffffff !important;
        line-height: 36px !important;
        padding-left: 12px !important;
    }
    [data-bs-theme="dark"] .select2-container .select2-dropdown {
        background-color: #2d2d2d !important;
        border: 1px solid #404040 !important;
        color: #ffffff !important;
    }
    [data-bs-theme="dark"] .select2-container .select2-results__option {
        background-color: #2d2d2d !important;
        color: #ffffff !important;
        padding: 8px 12px !important;
    }
    [data-bs-theme="dark"] .select2-container .select2-results__option--highlighted[aria-selected] {
        background-color: #4a90e2 !important;
        color: #ffffff !important;
    }
    [data-bs-theme="dark"] .select2-container .select2-search__field {
        background-color: #2d2d2d !important;
        color: #ffffff !important;
        border: 1px solid #404040 !important;
    }

    .modal-open .select2-container { z-index: 1060 !important; }
    .select2-container--open .select2-dropdown { z-index: 1061 !important; }
    .modal .select2-container { width: 100% !important; }
    .select2-container .select2-selection--single .select2-selection__clear { margin-right: 25px; color: #999; }
    [data-bs-theme="dark"] .select2-container .select2-selection--single .select2-selection__clear { color: #bbb; }

    /* RIGHT SLIDE MODAL */
    .modal.modal-right .modal-dialog {
        position: fixed;
        margin: 0;
        width: 420px;
        max-width: 95%;
        height: 100%;
        right: 0;
        top: 0;
        transform: translateX(100%);
        transition: transform .3s ease-out;
    }
    .modal.modal-right.show .modal-dialog { transform: translateX(0); }
    .modal.modal-right .modal-content { height: 100%; border-radius: 0; border: 0; }
    .modal.modal-right .modal-body { overflow-y: auto; }

    /* Commission Modal UI (matches screenshot vibe) */
    .commission-head-card {
        border: 1px solid #e9ecef;
        border-radius: 14px;
        padding: 12px;
        background: #fff;
    }
    [data-bs-theme="dark"] .commission-head-card {
        background: #1f1f1f;
        border-color: #2b2b2b;
    }
    .avatar-wrap {
        width: 44px; height: 44px;
        border-radius: 50%;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,.06);
        background: #f8f9fa;
        display: flex; align-items: center; justify-content: center;
    }
    [data-bs-theme="dark"] .avatar-wrap { background:#2b2b2b; border-color:#333; }
    .avatar-img { width: 44px; height: 44px; object-fit: cover; }
    .avatar-fallback { width: 44px; height: 44px; display:flex; align-items:center; justify-content:center; color:#6c757d; }

    .total-icon {
        width: 46px; height: 46px;
        border-radius: 50%;
        background: #6c63ff;
        color: #fff;
        display:flex; align-items:center; justify-content:center;
    }

    .commission-item {
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 12px;
        background: #fff;
    }
    [data-bs-theme="dark"] .commission-item {
        background: #1f1f1f;
        border-color: #2b2b2b;
    }
    .chip {
        display:inline-flex;
        align-items:center;
        padding: 2px 10px;
        border-radius: 8px;
        font-size: 12px;
        border: 1px solid;
        line-height: 20px;
        white-space: nowrap;
    }
    .chip-call { background:#ffe3e3; border-color:#ffd1d1; color:#d6336c; }
    .chip-code { background:#e7f5ff; border-color:#a5d8ff; color:#1971c2; }
    [data-bs-theme="dark"] .chip-code { background:#0b2942; border-color:#123a5a; color:#74c0fc; }
    [data-bs-theme="dark"] .chip-call { background:#3a1c26; border-color:#522433; color:#ffb3c7; }

    .money-plus { color:#2f9e44; font-weight:700; }
    .muted-row { color:#6c757d; font-size: 12px; }
</style>

<script>
$(document).ready(function() {

    // ========= Select2 =========
    function initializeSelect2() {
        if ($('.select2-user').data('select2')) $('.select2-user').select2('destroy');
        if ($('#country').data('select2')) $('#country').select2('destroy');
        if ($('#edit_country').data('select2')) $('#edit_country').select2('destroy');

        $('.select2-user').select2({
            width: '100%',
            allowClear: true,
            placeholder: 'Search and select a user...',
            theme: 'bootstrap-5',
            dropdownParent: $('#createAgencyModal')
        });

        $('#country').select2({
            width: '100%',
            allowClear: true,
            placeholder: 'Search and select a country...',
            theme: 'bootstrap-5',
            dropdownParent: $('#createAgencyModal')
        });

        $('#edit_country').select2({
            width: '100%',
            allowClear: true,
            placeholder: 'Search and select a country...',
            theme: 'bootstrap-5',
            dropdownParent: $('#editAgencyModal')
        });
    }

    initializeSelect2();

    $('#user_id').on('change', function() {
        const selectedOption = $(this).find(':selected');
        const name = selectedOption.data('name');
        const email = selectedOption.data('email');
        const phone = selectedOption.data('phone');

        if (name) $('#agency').val(name);
        if (email) $('#email').val(email);
        if (phone) $('#phone_number').val(phone);
    });

    $('#editAgencyModal').on('show.bs.modal', function(event) {
        const button = $(event.relatedTarget);
        const id = button.data('id');
        const name = button.data('name');
        const email = button.data('email');
        const phone = button.data('phone');
        const description = button.data('description');
        const status = button.data('status');
        const commission = button.data('commission');
        const country = button.data('country');
        const photo = button.data('photo');

        $('#editAgencyForm').attr('action', '/agencies/' + id);

        $('#edit_name').val(name || '');
        $('#edit_email').val(email || '');
        $('#edit_phone_number').val(phone || '');
        $('#edit_description').val(description || '');
        $('#edit_status').val(status || 'active');
        $('#edit_commission').val(commission || 0);

        setTimeout(function() {
            if (country) $('#edit_country').val(country).trigger('change');
            else $('#edit_country').val('').trigger('change');
        }, 200);

        if (photo && photo.trim() !== '') {
            $('#current_logo_preview').attr('src', photo);
            $('#current_logo_container').show();
        } else {
            $('#current_logo_container').hide();
        }
    });

    $('#editAgencyModal').on('shown.bs.modal', function() {
        if ($('#edit_country').data('select2')) $('#edit_country').select2('destroy');

        $('#edit_country').select2({
            width: '100%',
            allowClear: true,
            dropdownParent: $('#editAgencyModal'),
            placeholder: 'Search and select a country...',
            theme: 'bootstrap-5'
        });
    });

    $('#createAgencyModal').on('hidden.bs.modal', function() {
        $(this).find('form')[0].reset();
        $('#user_id').val('').trigger('change');
        $('#country').val('').trigger('change');
    });

    $('#editAgencyModal').on('hidden.bs.modal', function() {
        $('#editAgencyForm')[0].reset();
        $('#edit_country').val('').trigger('change');
        $('#current_logo_container').hide();
    });

    $('#createAgencyModal').on('shown.bs.modal', function() {
        setTimeout(function() {
            if ($('.select2-user').data('select2')) $('.select2-user').select2('destroy');
            if ($('#country').data('select2')) $('#country').select2('destroy');

            $('.select2-user').select2({
                width: '100%',
                allowClear: true,
                dropdownParent: $('#createAgencyModal'),
                placeholder: 'Search and select a user...',
                theme: 'bootstrap-5'
            });

            $('#country').select2({
                width: '100%',
                allowClear: true,
                dropdownParent: $('#createAgencyModal'),
                placeholder: 'Search and select a country...',
                theme: 'bootstrap-5'
            });
        }, 100);
    });

    $(document).on('themeChanged', function() { setTimeout(initializeSelect2, 100); });
    $('[data-bs-theme-toggle]').on('click', function() { setTimeout(initializeSelect2, 300); });

    // ========= Commission History Modal (Design + Ajax) =========
    let currentAgencyId = null;

    $('#ch_toggle_filter').on('click', function () {
        $('#ch_filter_box').toggle();
    });

    $('#ch_apply_filter').on('click', function () {
        if (!currentAgencyId) return;
        loadCommissionHistory(currentAgencyId);
    });

    $('#ch_clear_filter').on('click', function () {
        $('#ch_start_date').val('');
        $('#ch_end_date').val('');
        if (!currentAgencyId) return;
        loadCommissionHistory(currentAgencyId);
    });

    $('.commission-history-btn').on('click', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const unique = $(this).data('unique');
        const logo = $(this).data('logo');

        currentAgencyId = id;

        $('#ch_agency_name').text(name || 'Agency');
        $('#ch_unique_id').text(unique || '');
        $('#ch_total').text('0 $');
        $('#ch_count').text('0');
        $('#ch_list').html('<div class="text-muted small">Loading...</div>');
        $('#ch_end_text').hide();

        // logo
        if (logo && (''+logo).trim() !== '') {
            $('#ch_logo').attr('src', logo).show();
            $('#ch_logo_fallback').hide();
        } else {
            $('#ch_logo').hide();
            $('#ch_logo_fallback').show();
        }

        loadCommissionHistory(id);
    });

    function loadCommissionHistory(agencyId) {
        const start = $('#ch_start_date').val();
        const end = $('#ch_end_date').val();

        $.get("{{ url('/agencies') }}/" + agencyId + "/commission-history", {
            start_date: start,
            end_date: end
        }, function (res) {

            $('#ch_total').text((res.total ?? 0) + ' $');
            $('#ch_count').text(res.count ?? (res.transactions ? res.transactions.length : 0));

            if (!res.transactions || res.transactions.length === 0) {
                $('#ch_list').html('<div class="text-muted small">No transactions found.</div>');
                $('#ch_end_text').show();
                return;
            }

            let html = '';
            res.transactions.forEach(t => {
                html += `
                    <div class="commission-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex align-items-center gap-2">
                                <div class="text-muted small">Commission</div>
                                ${t.call_badge ? `<span class="chip chip-call">Call</span>` : ``}
                            </div>
                            ${t.code ? `<span class="chip chip-code">${t.code}</span>` : ``}
                        </div>

                        <div class="money-plus mt-1">+${Number(t.amount ?? 0).toLocaleString()} $</div>

                        <div class="d-flex justify-content-between muted-row mt-1">
                            <div>Base: ${Number(t.base ?? 0).toLocaleString()} $</div>
                            <div>Rate: ${t.rate ?? 0}%</div>
                        </div>

                        <div class="d-flex justify-content-between muted-row mt-1">
                            <div>From: ${t.from ?? ''}</div>
                            <div>To: ${t.to ?? ''}</div>
                        </div>

                        <div class="muted-row mt-1">${t.date ?? ''}</div>
                    </div>
                `;
            });

            $('#ch_list').html(html);
            $('#ch_end_text').show();
        }).fail(function () {
            $('#ch_list').html('');
        });
    }

    // ========= Toast =========
    @if(session('success'))
        showToast('success', '{{ session('success') }}');
    @endif

    @if(session('error'))
        showToast('error', '{{ session('error') }}');
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            showToast('error', '{{ $error }}');
        @endforeach
    @endif
});

function showToast(type, message) {
    const toastContainer = document.createElement('div');
    toastContainer.innerHTML = `
        <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    document.body.appendChild(toastContainer);

    const toastElement = document.body.lastChild;
    const toast = new bootstrap.Toast(toastElement);
    toast.show();

    toastElement.addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}
</script>
@endsection
