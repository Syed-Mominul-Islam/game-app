@extends('layouts.admin')

@section('title', 'Coin Trader Management')

@section('content')
<style>
/* ============================================
   PROFESSIONAL SELECT2 STYLING
   ============================================ */

/* Container */
.select2-container {
    width: 100% !important;
}

/* Selection box */
.select2-container--bootstrap-5 .select2-selection {
    min-height: 45px !important;
    border-radius: 10px !important;
    border: 1.5px solid #e9ecef !important;
    background: #fff !important;
    transition: all 0.2s ease !important;
}

.select2-container--bootstrap-5.select2-container--focus .select2-selection,
.select2-container--bootstrap-5.select2-container--open .select2-selection {
    border-color: #4361ee !important;
    box-shadow: 0 5px 15px rgba(67, 97, 238, 0.1) !important;
}

/* Selected text */
.select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
    line-height: 42px !important;
    padding-left: 15px !important;
    padding-right: 40px !important;
    color: #212529 !important;
}

/* Arrow */
.select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
    height: 42px !important;
    right: 12px !important;
}

.select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow b {
    border-color: #adb5bd transparent transparent transparent !important;
    border-width: 6px 5px 0 5px !important;
}

.select2-container--bootstrap-5.select2-container--open .select2-selection--single .select2-selection__arrow b {
    border-color: transparent transparent #4361ee transparent !important;
    border-width: 0 5px 6px 5px !important;
}

/* Placeholder */
.select2-container--bootstrap-5 .select2-selection__placeholder {
    color: #adb5bd !important;
    font-size: 14px !important;
}

/* Dropdown */
.select2-container--bootstrap-5 .select2-dropdown {
    border: none !important;
    border-radius: 12px !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
    overflow: hidden !important;
    margin-top: 5px !important;
}

/* Search box */
.select2-search--dropdown {
    padding: 15px !important;
    background: #f8f9fa !important;
    border-bottom: 1px solid #e9ecef !important;
}

.select2-search--dropdown .select2-search__field {
    border: 1.5px solid #e9ecef !important;
    border-radius: 30px !important;
    padding: 10px 18px !important;
    font-size: 14px !important;
    background: white !important;
    transition: all 0.2s ease !important;
}

.select2-search--dropdown .select2-search__field:focus {
    border-color: #4361ee !important;
    box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1) !important;
    outline: none !important;
}

/* Results */
.select2-results {
    padding: 8px !important;
    background: white !important;
}

.select2-results__options {
    max-height: 350px !important;
    overflow-y: auto !important;
    scrollbar-width: thin !important;
    scrollbar-color: #cbd5e0 #f1f5f9 !important;
}

.select2-results__options::-webkit-scrollbar {
    width: 6px !important;
}

.select2-results__options::-webkit-scrollbar-track {
    background: #f1f5f9 !important;
    border-radius: 10px !important;
}

.select2-results__options::-webkit-scrollbar-thumb {
    background: #cbd5e0 !important;
    border-radius: 10px !important;
}

.select2-results__options::-webkit-scrollbar-thumb:hover {
    background: #94a3b8 !important;
}

.select2-results__option {
    padding: 0 !important;
    margin: 2px 0 !important;
    border-radius: 10px !important;
    background: transparent !important;
}

/* User Option Card - Flexbox layout */
.user-option-card {
    display: flex !important;
    align-items: center !important;
    padding: 12px 15px !important;
    border-radius: 10px !important;
    transition: all 0.2s ease !important;
    cursor: pointer;
    gap: 15px !important;
}

.select2-results__option--highlighted .user-option-card {
    background: #f0f4ff !important;
}

.select2-results__option[aria-selected="true"] .user-option-card {
    background: #e8f0fe !important;
}

/* Avatar - Perfectly rounded 50% with max dimensions */
.user-avatar {
    width: 56px !important;
    height: 56px !important;
    min-width: 56px !important; /* Prevent shrinking */
    max-width: 100px !important; /* Max width constraint */
    max-height: 100px !important; /* Max height constraint */
    border-radius: 50% !important; /* Perfect circle */
    background: linear-gradient(135deg, #4361ee, #7250e4);
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
    overflow: hidden !important;
    position: relative !important;
    border: 2px solid white !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
}

/* For users with photos - maintain circle and max dimensions */
.user-avatar.has-photo {
    background: transparent !important;
    border: 2px solid #4361ee !important;
}

.user-avatar img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    border-radius: 50% !important; /* Keep image perfectly rounded */
    transition: transform 0.3s ease !important;
    max-width: 100px !important;
    max-height: 100px !important;
}

.user-option-card:hover .user-avatar img {
    transform: scale(1.05);
}

.user-avatar span {
    font-size: 20px !important;
    font-weight: 600 !important;
    color: white !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
}

/* User info - Flex column for details */
.user-info {
    flex: 1 !important;
    min-width: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 5px !important;
}

.user-name {
    font-weight: 600 !important;
    color: #1e293b !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    font-size: 15px !important;
    flex-wrap: wrap !important;
}

.user-badge {
    background: #f1f5f9 !important;
    color: #475569 !important;
    padding: 3px 10px !important;
    border-radius: 30px !important;
    font-size: 11px !important;
    font-weight: 500 !important;
    letter-spacing: 0.3px !important;
    white-space: nowrap !important;
}

.user-details {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    color: #64748b !important;
    font-size: 13px !important;
    flex-wrap: wrap !important;
}

.user-details-item {
    display: flex !important;
    align-items: center !important;
    gap: 5px !important;
}

.user-details-item i {
    font-size: 12px !important;
    color: #94a3b8 !important;
}

/* Selected item display - Flexbox layout */
.selected-user {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
}

.selected-avatar {
    width: 32px !important;
    height: 32px !important;
    min-width: 32px !important;
    max-width: 100px !important;
    max-height: 100px !important;
    border-radius: 50% !important; /* Perfect circle */
    background: linear-gradient(135deg, #4361ee, #7250e4);
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
    overflow: hidden !important;
    border: 2px solid white !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1) !important;
}

.selected-avatar.has-photo {
    background: transparent !important;
    border: 2px solid #4361ee !important;
}

.selected-avatar img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    border-radius: 50% !important;
    max-width: 100px !important;
    max-height: 100px !important;
}

.selected-avatar span {
    color: white !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    text-transform: uppercase !important;
}

.selected-info {
    display: flex !important;
    flex-direction: column !important;
    line-height: 1.3 !important;
}

.selected-name {
    font-weight: 600 !important;
    color: #1e293b !important;
    font-size: 14px !important;
}

.selected-email {
    font-size: 11px !important;
    color: #64748b !important;
}

/* No results message */
.select2-results__option--disabled {
    padding: 30px 20px !important;
    text-align: center !important;
    color: #94a3b8 !important;
    font-size: 14px !important;
}

.select2-results__option--disabled i {
    font-size: 40px;
    margin-bottom: 10px;
    color: #cbd5e0;
}

/* Loading state */
.select2-results__message {
    padding: 30px 20px !important;
    text-align: center !important;
    color: #94a3b8 !important;
    font-size: 14px !important;
}

/* Highlighted state colors */
.select2-results__option--highlighted .user-name {
    color: #1e293b !important;
}

.select2-results__option--highlighted .user-badge {
    background: rgba(67, 97, 238, 0.1) !important;
    color: #4361ee !important;
}

.select2-results__option[aria-selected="true"] .user-badge {
    background: #4361ee !important;
    color: white !important;
}

/* ============================================
   MODAL STYLING
   ============================================ */
.modal-content {
    border: none !important;
    border-radius: 20px !important;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1) !important;
}

.modal-header {
    border-bottom: 1px solid #e9ecef !important;
    padding: 1.5rem !important;
}

.modal-title {
    font-weight: 600 !important;
    color: #1e293b !important;
    font-size: 1.25rem !important;
}

.modal-body {
    padding: 1.5rem !important;
}

.modal-footer {
    border-top: 1px solid #e9ecef !important;
    padding: 1.5rem !important;
}

/* Form controls */
.form-label {
    font-weight: 500 !important;
    color: #475569 !important;
    margin-bottom: 0.5rem !important;
    font-size: 0.9rem !important;
}

.form-control, .input-group-text {
    border: 1.5px solid #e9ecef !important;
    border-radius: 10px !important;
    padding: 10px 15px !important;
    font-size: 14px !important;
    transition: all 0.2s ease !important;
}

.form-control:focus {
    border-color: #4361ee !important;
    box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1) !important;
    outline: none !important;
}

.input-group-text {
    background: #f8fafc !important;
    color: #475569 !important;
}

/* Buttons */
.btn {
    padding: 10px 20px !important;
    border-radius: 10px !important;
    font-weight: 500 !important;
    font-size: 14px !important;
    transition: all 0.2s ease !important;
}

.btn-primary {
    background: #4361ee !important;
    border: none !important;
    box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2) !important;
}

.btn-primary:hover {
    background: #3651d4 !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 16px rgba(67, 97, 238, 0.3) !important;
}

.btn-secondary {
    background: #f1f5f9 !important;
    border: none !important;
    color: #475569 !important;
}

.btn-secondary:hover {
    background: #e2e8f0 !important;
    color: #1e293b !important;
}

/* Table styling */
.table {
    border-radius: 12px !important;
    overflow: hidden !important;
}

.table th {
    background: #f8fafc !important;
    color: #475569 !important;
    font-weight: 600 !important;
    font-size: 0.85rem !important;
    padding: 1rem !important;
    border-bottom: 1px solid #e9ecef !important;
}

.table td {
    padding: 1rem !important;
    color: #1e293b !important;
    vertical-align: middle !important;
}

.badge {
    padding: 0.5rem 1rem !important;
    border-radius: 30px !important;
    font-weight: 500 !important;
    font-size: 0.75rem !important;
}

/* Toast styling */
.toast {
    border-radius: 12px !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
    border: none !important;
}
</style>



<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0" style="color: #1e293b; font-weight: 700;">Coin Trader Management</h1>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCoinTraderModal">
                    <i class="bi bi-plus-circle me-1"></i> Assign Coin Trader
                </button>
            </div>
        </div>
    </div>

    <!-- Filters and Controls Section -->
    <div class="card mb-4" style="border: none; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
        <div class="card-body">
            <form method="GET" action="{{ route('coin-traders.index') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control"
                               placeholder="Search by name, email, or phone..."
                               value="{{ request('search') }}">
                    </div>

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

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="bi bi-funnel me-1"></i> Apply Filters
                        </button>
                    </div>

                    <div class="col-md-2">
                        <a href="{{ route('coin-traders.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-x-circle me-1"></i> Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table Section -->
    <div class="card" style="border: none; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <form method="GET" action="{{ route('coin-traders.index') }}" class="d-flex align-items-center">
                        <span class="me-2" style="color: #475569;">Show:</span>
                        <select name="per_page" class="form-select w-auto" style="width: auto !important;" onchange="this.form.submit()">
                            <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="20" {{ request('per_page', 10) == 20 ? 'selected' : '' }}>20</option>
                            <option value="50" {{ request('per_page', 10) == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('per_page', 10) == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <span class="ms-2" style="color: #475569;">entries</span>

                        @foreach(request()->except(['per_page','page']) as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Coins</th>
                            <th>Unique ID</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($coinTraders as $trader)
                        <tr>
                            <td><span style="font-weight: 500;">#{{ $trader->id }}</span></td>
                            <td style="font-weight: 500;">{{ $trader->name }}</td>
                            <td>{{ $trader->email }}</td>
                            <td>{{ $trader->phone_number ?? 'N/A' }}</td>
                            <td>
                                <span class="badge" style="background: #fff3cd; color: #856404;">
                                    {{ number_format($trader->coin, 2) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge" style="background: #e3f2fd; color: #0d47a1;">
                                    {{ $trader->unique_id }}
                                </span>
                            </td>
                            <td style="color: #64748b;">{{ $trader->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-outline-primary edit-coin-trader"
                                            style="border-radius: 8px; padding: 6px 12px;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editCoinTraderModal"
                                            data-id="{{ $trader->id }}"
                                            data-name="{{ $trader->name }}"
                                            data-email="{{ $trader->email }}"
                                            data-phone="{{ $trader->phone_number ?? '' }}"
                                            data-coin="{{ $trader->coin ?? 0 }}">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center" style="padding: 3rem; color: #64748b;">
                                <i class="fas fa-users" style="font-size: 3rem; color: #cbd5e0; margin-bottom: 1rem;"></i>
                                <br>No coin traders found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div style="color: #64748b;">
                            Showing {{ $coinTraders->firstItem() }} to {{ $coinTraders->lastItem() }} of {{ $coinTraders->total() }} entries
                        </div>
                        <div>
                            {{ $coinTraders->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create Coin Trader Modal -->
<div class="modal fade" id="createCoinTraderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('coin-traders.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Assign Coin Trader</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- User Selection -->
                        <div class="col-12 mb-3">
                            <label for="user_id" class="form-label">Select User <span class="text-danger">*</span></label>
                            <select class="form-control user-select2" id="user_id" name="user_id" required>
                                <option value=""></option>
                                @foreach($regularUsers as $user)
                                    <option value="{{ $user->id }}"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}"
                                            data-phone="{{ $user->phone_number }}"
                                            data-unique="{{ $user->unique_id ?? '' }}"
                                            data-photo="{{ $user->photo ?? '' }}">
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Coins -->
                        <div class="col-12 mb-3">
                            <label for="coin" class="form-label">Coins <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="coin" name="coin"
                                       min="0" step="0.01" required>
                                <span class="input-group-text">
                                    <i class="fas fa-coins" style="color: #ffc107;"></i>
                                </span>
                            </div>
                        </div>

                        <!-- Phone Number -->
                        <div class="col-12 mb-3">
                            <label for="phone_number" class="form-label">Phone Number</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="phone_number" name="phone_number">
                                <span class="input-group-text">
                                    <i class="fas fa-phone" style="color: #4361ee;"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Assign Coin Trader</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Coin Trader Modal -->
<div class="modal fade" id="editCoinTraderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editCoinTraderForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Coin Trader</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label">User</label>
                            <div class="form-control bg-light" style="background: #f8fafc !important;">
                                <span id="display_user_name" style="font-weight: 500;"></span> 
                                <span style="color: #64748b;" id="display_user_email"></span>
                            </div>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="edit_coin" class="form-label">Coins <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="edit_coin" name="coin"
                                       min="0" step="0.01" required>
                                <span class="input-group-text">
                                    <i class="fas fa-coins" style="color: #ffc107;"></i>
                                </span>
                            </div>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="edit_phone_number" class="form-label">Phone Number</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="edit_phone_number" name="phone_number">
                                <span class="input-group-text">
                                    <i class="fas fa-phone" style="color: #4361ee;"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Coin Trader</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>

<script>
$(document).ready(function() {
    
    function getInitials(name) {
        return name.split(' ')
            .map(word => word.charAt(0))
            .join('')
            .toUpperCase()
            .substring(0, 2);
    }

    function formatUserResult(user) {
        if (!user.id) {
            return null; // Show nothing until typing
        }

        const el = user.element;
        if (!el) return user.text;

        const id = el.getAttribute('data-id') || '';
        const name = el.getAttribute('data-name') || '';
        const email = el.getAttribute('data-email') || '';
        const phone = el.getAttribute('data-phone') || '';
        const unique = el.getAttribute('data-unique') || '';
        const photo = el.getAttribute('data-photo') || '';
        const initials = getInitials(name);

        // Create avatar HTML with photo if available
        let avatarHtml = '';
        let avatarClass = 'user-avatar';
        
        if (photo) {
            avatarClass += ' has-photo';
            avatarHtml = `<img src="${photo}" alt="${name}" loading="lazy">`;
        } else {
            avatarHtml = `<span>${initials}</span>`;
        }

        return $(`
            <div class="user-option-card">
                <div class="${avatarClass}">
                    ${avatarHtml}
                </div>
                <div class="user-info">
                    <div class="user-name">
                        ${name}
                        <span class="user-badge">ID: ${id}</span>
                    </div>
                    <div class="user-details">
                        <div class="user-details-item">
                            <i class="fas fa-envelope"></i>
                            <span>${email}</span>
                        </div>
                        ${phone ? `
                            <div class="user-details-item">
                                <i class="fas fa-phone"></i>
                                <span>${phone}</span>
                            </div>
                        ` : ''}
                        ${unique ? `
                            <div class="user-details-item">
                                <i class="fas fa-id-card"></i>
                                <span>${unique}</span>
                            </div>
                        ` : ''}
                    </div>
                </div>
            </div>
        `);
    }

    function formatUserSelection(user) {
        if (!user.id) return "Select a user...";

        const el = user.element;
        if (!el) return user.text;

        const name = el.getAttribute('data-name') || '';
        const email = el.getAttribute('data-email') || '';
        const photo = el.getAttribute('data-photo') || '';
        const initials = getInitials(name);

        // Create avatar HTML with photo if available
        let avatarHtml = '';
        let avatarClass = 'selected-avatar';
        
        if (photo) {
            avatarClass += ' has-photo';
            avatarHtml = `<img src="${photo}" alt="${name}" loading="lazy">`;
        } else {
            avatarHtml = `<span>${initials}</span>`;
        }

        return $(`
            <div class="selected-user">
                <div class="${avatarClass}">
                    ${avatarHtml}
                </div>
                <div class="selected-info">
                    <span class="selected-name">${name}</span>
                    <span class="selected-email">${email}</span>
                </div>
            </div>
        `);
    }

    function customMatcher(params, data) {
        // Show nothing until typing
        if ($.trim(params.term) === '') {
            return null;
        }

        if (!data.element) {
            return null;
        }

        const term = params.term.toLowerCase();
        const el = data.element;

        const searchText = [
            el.getAttribute('data-id') || '',
            el.getAttribute('data-name') || '',
            el.getAttribute('data-email') || '',
            el.getAttribute('data-phone') || '',
            el.getAttribute('data-unique') || '',
            data.text || ''
        ].join(' ').toLowerCase();

        return searchText.indexOf(term) > -1 ? data : null;
    }

    function initSelect2() {
        const $select = $('#user_id');
        
        if ($select.hasClass('select2-hidden-accessible')) {
            $select.select2('destroy');
        }

        $select.select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Type to search users...',
            allowClear: true,
            dropdownParent: $('#createCoinTraderModal'),
            templateResult: formatUserResult,
            templateSelection: formatUserSelection,
            matcher: customMatcher,
            minimumInputLength: 0,
            language: {
                inputTooShort: function() {
                    return 'Type to search users...';
                },
                noResults: function() {
                    return `
                        <div style="text-align: center; padding: 20px;">
                            <i class="fas fa-search" style="font-size: 40px; color: #cbd5e0; margin-bottom: 10px;"></i>
                            <br>No users found
                        </div>
                    `;
                },
                searching: function() {
                    return `
                        <div style="text-align: center; padding: 20px;">
                            <div class="spinner-border text-primary" style="width: 40px; height: 40px;" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <br>Searching...
                        </div>
                    `;
                }
            },
            escapeMarkup: function(markup) {
                return markup;
            }
        });
    }

    // Initialize Select2
    initSelect2();

    // Reinitialize when modal opens
    $('#createCoinTraderModal').on('shown.bs.modal', function() {
        initSelect2();
    });

    // Auto-fill phone number when user selected
    $('#user_id').on('change', function() {
        const selectedOption = $(this).find(':selected');
        const phone = selectedOption.data('phone');
        $('#phone_number').val(phone || '');
    });

    // Edit button handler
    $('.edit-coin-trader').click(function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const email = $(this).data('email');
        const phone = $(this).data('phone');
        const coin = $(this).data('coin');

        $('#display_user_name').text(name);
        $('#display_user_email').text(`(${email})`);
        $('#edit_coin').val(coin);
        $('#edit_phone_number').val(phone);
        $('#editCoinTraderForm').attr('action', '{{ url('coin-traders') }}/' + id);
    });

    // Reset modals on close
    $('#createCoinTraderModal').on('hidden.bs.modal', function() {
        $('#createCoinTraderModal form')[0].reset();
        $('#user_id').val('').trigger('change');
    });

    $('#editCoinTraderModal').on('hidden.bs.modal', function() {
        $('#editCoinTraderForm')[0].reset();
    });

    // Toast messages
    @if(session('success'))
        showToast('success', @json(session('success')));
    @endif

    @if(session('error'))
        showToast('error', @json(session('error')));
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            showToast('error', @json($error));
        @endforeach
    @endif
});

function showToast(type, message) {
    const toastContainer = document.createElement('div');
    toastContainer.innerHTML = `
        <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0" 
             role="alert" 
             style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;

    const toastElement = toastContainer.firstElementChild;
    document.body.appendChild(toastElement);

    const toast = new bootstrap.Toast(toastElement, { delay: 4000 });
    toast.show();

    toastElement.addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}
</script>
@endsection