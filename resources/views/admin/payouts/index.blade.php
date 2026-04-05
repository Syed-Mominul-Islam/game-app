@extends('layouts.admin')

@section('title', 'Payout Management')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.
<div class="container-fluid px-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Payout Requests</h1>

        </div>
        <div>
            <span class="badge bg-primary-soft px-3 py-2 rounded-pill">
                <i class="fas fa-clock me-2"></i>Total Pending: {{ $pendingCount ?? $payouts->where('status', 'pending')->count() }}
            </span>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-warning bg-opacity-15 p-3">
                                <i class="fas fa-clock text-warning fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Pending Payouts</h6>
                            <h3 class="mb-0">{{ $stats['pending'] ?? $payouts->where('status', 'pending')->count() }}</h3>
                            <small class="text-muted">Awaiting approval</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-success bg-opacity-15 p-3">
                                <i class="fas fa-check-circle text-success fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Approved Today</h6>
                            <h3 class="mb-0">{{ $stats['approved_today'] ?? 0 }}</h3>
                            <small class="text-success">
                                <i class="fas fa-arrow-up me-1"></i>+{{ $stats['approved_increase'] ?? 0 }}%
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-info bg-opacity-15 p-3">
                                <i class="fas fa-dollar-sign text-info fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Total Amount</h6>
                            <h3 class="mb-0">{{ number_format($stats['total_amount'] ?? $payouts->sum('amount'), 2) }}</h3>
                            <small class="text-muted">All time</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-danger bg-opacity-15 p-3">
                                <i class="fas fa-times-circle text-danger fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Cancelled</h6>
                            <h3 class="mb-0">{{ $stats['cancelled'] ?? $payouts->where('status', 'cancel')->count() }}</h3>
                            <small class="text-muted">This month</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-list me-2 text-primary"></i>Payout Requests
                    </h5>
                </div>
                <div class="col-md-6">
                    <form action="{{ route('admin.payouts.index') }}" method="GET" class="d-flex gap-2 justify-content-end">
                        <div class="dropdown">
                            <select name="status" class="form-select form-select-sm bg-light border-0" style="width: auto;" onchange="this.form.submit()">
                                <option value="">All Status</option>
                                <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                <option value="approved" {{ $status == 'approved' ? 'selected' : '' }}>✅ Approved</option>
                                <option value="cancel" {{ $status == 'cancel' ? 'selected' : '' }}>❌ Cancelled</option>
                            </select>
                        </div>
                        
                        <div class="input-group input-group-sm" style="width: 280px;">
                            <input type="text" 
                                   name="search" 
                                   class="form-control bg-light border-0" 
                                   placeholder="Search by ID, user, amount..."
                                   value="{{ $search }}">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            @if($search)
                            <a href="{{ route('admin.payouts.index') }}" class="btn btn-light">
                                <i class="fas fa-times"></i>
                            </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            @if($payouts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>User</th>
                                <th>Amount</th>
                                <th>Payment Method</th>
                                <th>Details</th>
                                <th>Status</th>
                                <th>Requested</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payouts as $payout)
                                <tr>
                                    <td class="ps-4">
                                        <span class="fw-semibold">#{{ $payout->user->id }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle bg-primary bg-opacity-10 me-2">
                                                <span class="initials">{{ substr($payout->user->name, 0, 1) }}</span>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $payout->user->name }}</div>
                                                <small class="text-muted">{{ $payout->user->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark">{{ number_format($payout->amount, 2) }}</span>
                                        <small class="text-muted">{{ $payout->currency ?? '' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info-soft text-info px-3 py-2">
                                            <i class="fas fa-{{ strtolower($payout->paymentMethod->icon ?? 'credit-card') }} me-1"></i>
                                            {{ $payout->paymentMethod->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($payout->fields && is_array($payout->fields))
                                            <button type="button" 
                                                    class="btn btn-sm btn-link p-0" 
                                                    data-bs-toggle="tooltip" 
                                                    data-bs-html="true"
                                                    title="@foreach($payout->fields as $key => $value)<div><strong>{{ ucfirst($key) }}:</strong> {{ $value }}</div>@endforeach">
                                                <i class="fas fa-info-circle text-primary"></i>
                                            </button>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @switch($payout->status)
                                            @case('pending')
                                                <span class="badge bg-warning-soft text-warning px-3 py-2 rounded-pill">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </span>
                                                @break
                                            @case('approved')
                                                <span class="badge bg-success-soft text-success px-3 py-2 rounded-pill">
                                                    <i class="fas fa-check-circle me-1"></i>Approved
                                                </span>
                                                @break
                                            @case('cancel')
                                                <span class="badge bg-danger-soft text-danger px-3 py-2 rounded-pill">
                                                    <i class="fas fa-times-circle me-1"></i>Cancelled
                                                </span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <small class="fw-semibold">{{ $payout->created_at->format('M d, Y') }}</small>
                                            <small class="text-muted">{{ $payout->created_at->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex gap-2 justify-content-end">
                                            @if($payout->status == 'pending')
                                                <button type="button" 
                                                        class="btn btn-sm btn-success-soft" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#approveModal{{ $payout->id }}"
                                                        data-bs-toggle="tooltip"
                                                        title="Approve payout">
                                                    <i class="fas fa-check me-1"></i>Approve
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger-soft" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#cancelModal{{ $payout->id }}"
                                                        data-bs-toggle="tooltip"
                                                        title="Cancel payout">
                                                    <i class="fas fa-times me-1"></i>Cancel
                                                </button>
                                            @else
                                                <button type="button" 
                                                        class="btn btn-sm btn-info-soft" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#viewModal{{ $payout->id }}"
                                                        data-bs-toggle="tooltip"
                                                        title="View details">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="fas fa-receipt fa-4x text-muted opacity-50"></i>
                    </div>
                    <h5 class="text-muted">No payout requests found</h5>
                    @if($search || $status)
                        <p class="text-muted mb-3">Try adjusting your search or filter criteria</p>
                        <a href="{{ route('admin.payouts.index') }}" class="btn btn-primary">
                            <i class="fas fa-times me-2"></i>Clear Filters
                        </a>
                    @else
                        <p class="text-muted">There are no payout requests to display at this moment.</p>
                    @endif
                </div>
            @endif
        </div>
        
        @if($payouts->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">
                            Showing {{ $payouts->firstItem() }} to {{ $payouts->lastItem() }} of {{ $payouts->total() }} entries
                        </small>
                    </div>
                    <div>
                        {{ $payouts->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

{{-- Modals --}}
@foreach($payouts as $payout)
    @if($payout->status == 'pending')
    {{-- Approve Modal --}}
    <div class="modal fade" id="approveModal{{ $payout->id }}" tabindex="-1" aria-labelledby="approveModalLabel{{ $payout->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0">
                <form action="{{ route('admin.payouts.approve', $payout) }}" method="POST">
                    @csrf
                    <div class="modal-header bg-success-soft border-0">
                        <h5 class="modal-title text-success" id="approveModalLabel{{ $payout->id }}">
                            <i class="fas fa-check-circle me-2"></i>Approve Payout
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="payout-summary bg-light p-3 rounded-3 mb-4">
                            <div class="row g-3">
                                <div class="col-6">
                                    <small class="text-muted d-block">User</small>
                                    <span class="fw-semibold">{{ $payout->user->name }}</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Amount</small>
                                    <span class="fw-bold text-success">{{ number_format($payout->amount, 2) }} {{ $payout->currency ?? '' }}</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Payment Method</small>
                                    <span>{{ $payout->paymentMethod->name ?? 'N/A' }}</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Request Date</small>
                                    <span>{{ $payout->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>
                        {{--
                        <div class="form-group mb-3">
                            <label class="form-label fw-semibold">Approval Note <span class="text-danger">*</span></label>
                            <textarea class="form-control" 
                                      name="admin_note" 
                                      rows="3" 
                                      required 
                                      placeholder="Enter transaction reference or approval note..."></textarea>
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>This note will be visible to the user
                            </small>
                        </div>
                        --}}
                        
                        @if($payout->fields && is_array($payout->fields))
                        <div class="payment-details">
                            <label class="form-label fw-semibold">Payment Details</label>
                            <div class="bg-light p-3 rounded-3">
                                @foreach($payout->fields as $key => $value)
                                    <div class="mb-2">
                                        <small class="text-muted d-block">{{ ucfirst($key) }}</small>
                                        <span class="fw-semibold">{{ $value }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check me-2"></i>Confirm Approval
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    {{-- Cancel Modal --}}
    <div class="modal fade" id="cancelModal{{ $payout->id }}" tabindex="-1" aria-labelledby="cancelModalLabel{{ $payout->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0">
                <form action="{{ route('admin.payouts.cancel', $payout) }}" method="POST">
                    @csrf
                    <div class="modal-header bg-danger-soft border-0">
                        <h5 class="modal-title text-danger" id="cancelModalLabel{{ $payout->id }}">
                            <i class="fas fa-exclamation-triangle me-2"></i>Cancel Payout
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-warning d-flex align-items-center mb-4">
                            <i class="fas fa-exclamation-circle fs-4 me-3"></i>
                            <div>
                                <strong>Warning:</strong> Cancelling this payout will refund the amount to the user's wallet.
                            </div>
                        </div>
                        {{--
                        <div class="form-group mb-3">
                            <label class="form-label fw-semibold">Cancellation Reason <span class="text-danger">*</span></label>
                            <textarea class="form-control" 
                                      name="admin_note" 
                                      rows="3" 
                                      required 
                                      placeholder="Explain why this payout is being cancelled..."></textarea>
                            <small class="text-muted">This reason will be visible to the user.</small>
                        </div>
                        --}}
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Keep Payout</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times me-2"></i>Yes, Cancel Payout
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
    
    {{-- View Modal --}}
    <div class="modal fade" id="viewModal{{ $payout->id }}" tabindex="-1" aria-labelledby="viewModalLabel{{ $payout->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0">
                <div class="modal-header bg-light border-0">
                    <h5 class="modal-title" id="viewModalLabel{{ $payout->id }}">
                        <i class="fas fa-receipt me-2 text-primary"></i>Payout Details #{{ str_pad($payout->id, 5, '0', STR_PAD_LEFT) }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="status-badge mb-4 text-center">
                        @if($payout->status == 'approved')
                            <div class="bg-success-soft text-success p-3 rounded-3">
                                <i class="fas fa-check-circle fa-3x mb-2"></i>
                                <h5 class="mb-0">Approved</h5>
                                <small>{{ \Carbon\Carbon::parse($payout->processed_at)->format('M d, Y H:i') }}</small>
                            </div>
                        @else
                            <div class="bg-danger-soft text-danger p-3 rounded-3">
                                <i class="fas fa-times-circle fa-3x mb-2"></i>
                                <h5 class="mb-0">Cancelled</h5>
                                <small>{{ \Carbon\Carbon::parse($payout->processed_at)->format('M d, Y H:i') }}</small>
                            </div>
                        @endif
                    </div>
                    
                    <div class="details-list">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="detail-item">
                                    <small class="text-muted d-block">User Information</small>
                                    <span class="fw-semibold">{{ $payout->user->name }}</span><br>
                                    <small class="text-muted">{{ $payout->user->email }}</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="detail-item">
                                    <small class="text-muted d-block">Amount</small>
                                    <span class="fw-bold fs-5">{{ number_format($payout->amount, 2) }} {{ $payout->currency ?? '' }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="detail-item">
                                    <small class="text-muted d-block">Payment Method</small>
                                    <span>{{ $payout->paymentMethod->name ?? 'N/A' }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="detail-item">
                                    <small class="text-muted d-block">Requested</small>
                                    <span>{{ $payout->created_at->format('M d, Y H:i') }}</span>
                                </div>
                            </div>
                            
                            @if($payout->fields && is_array($payout->fields))
                                <div class="col-12">
                                    <hr>
                                    <small class="text-muted d-block mb-2">Payment Details</small>
                                    @foreach($payout->fields as $key => $value)
                                        <div class="mb-2">
                                            <small class="text-muted">{{ ucfirst($key) }}:</small>
                                            <span class="fw-semibold d-block">{{ $value }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            
                            @if($payout->admin_note)
                                <div class="col-12">
                                    <hr>
                                    <small class="text-muted d-block mb-2">Admin Note</small>
                                    <div class="bg-light p-3 rounded-3">
                                        <p class="mb-0">{{ $payout->admin_note }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endforeach


<style>
    /* Custom Styles */
    .bg-primary-soft { background-color: rgba(13, 110, 253, 0.1); }
    .bg-success-soft { background-color: rgba(25, 135, 84, 0.1); }
    .bg-danger-soft { background-color: rgba(220, 53, 69, 0.1); }
    .bg-warning-soft { background-color: rgba(255, 193, 7, 0.1); }
    .bg-info-soft { background-color: rgba(13, 202, 240, 0.1); }
    
    .btn-success-soft {
        color: #198754;
        background-color: rgba(25, 135, 84, 0.1);
        border: 1px solid transparent;
    }
    .btn-success-soft:hover {
        background-color: #198754;
        color: white;
    }
    
    .btn-danger-soft {
        color: #dc3545;
        background-color: rgba(220, 53, 69, 0.1);
        border: 1px solid transparent;
    }
    .btn-danger-soft:hover {
        background-color: #dc3545;
        color: white;
    }
    
    .btn-info-soft {
        color: #0dcaf0;
        background-color: rgba(13, 202, 240, 0.1);
        border: 1px solid transparent;
    }
    .btn-info-soft:hover {
        background-color: #0dcaf0;
        color: white;
    }
    
    .avatar-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .initials {
        font-size: 14px;
        font-weight: 600;
        color: #0d6efd;
    }
    
    .badge.rounded-pill {
        font-weight: 500;
        padding: 0.5rem 1rem;
    }
    
    .form-select-sm {
        padding: 0.4rem 2rem 0.4rem 1rem;
    }
    
    .table > :not(caption) > * > * {
        padding: 1rem 0.75rem;
    }
    
    .payout-summary {
        border-left: 4px solid #198754;
    }
    
    .detail-item {
        padding: 0.75rem;
        background: #f8f9fa;
        border-radius: 0.5rem;
    }
    
    /* Bootstrap 5 Icons compatibility */
    .bi {
        display: inline-block;
        vertical-align: -0.125em;
    }
</style>



<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
        
        // Auto-submit form when status changes
        document.querySelector('select[name="status"]').addEventListener('change', function() {
            this.closest('form').submit();
        });
        
        // Clear search button
        document.querySelector('.btn-light .fa-times')?.addEventListener('click', function() {
            window.location.href = '{{ route('admin.payouts.index') }}';
        });
    });
</script>


@endsection