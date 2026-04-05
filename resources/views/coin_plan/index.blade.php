@extends('layouts.admin')

@section('title', 'Coin Plans Management')

@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-lg rounded-3 overflow-hidden">
                <div class="card-header bg-gradient-info text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0 fw-bold">
                                <i class="fas fa-coins me-2"></i>Coin Plans Management
                            </h5>
                            <p class="mb-0 opacity-75">Manage coin purchase plans</p>
                        </div>
                        <button type="button" class="btn btn-light btn-lg shadow-sm" data-bs-toggle="modal" data-bs-target="#createCoinPlanModal">
                            <i class="fas fa-plus-circle me-2"></i> Add New Plan
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($coinPlans->isEmpty())
                    <div class="text-center py-5">
                        <div class="py-5">
                            <i class="fas fa-coins fa-4x text-muted opacity-50 mb-4"></i>
                            <h4 class="text-muted fw-normal">No coin plans found</h4>
                            <p class="text-muted mb-4">Start by adding your first coin plan</p>
                            <button type="button" class="btn btn-info btn-lg px-4 text-white" data-bs-toggle="modal" data-bs-target="#createCoinPlanModal">
                                <i class="fas fa-plus me-2"></i> Create First Plan
                            </button>
                        </div>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead >
                                <tr>
                                    <th width="80" class="text-center">ID</th>
                                    <th>Coins</th>
                                    <th class="text-center">Amount</th>
                                    <th>Product Key</th>
                                    <th class="text-center">Created At</th>
                                    <th width="150" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($coinPlans as $plan)
                                <tr class="border-bottom">
                                    <!-- ID Column -->
                                    <td class="text-center">
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-2">
                                            #{{ $plan->id }}
                                        </span>
                                    </td>
                                    
                                    <!-- Coins Column -->
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-warning bg-opacity-10 rounded-2 p-2 me-3">
                                                <i class="fas fa-coins text-warning"></i>
                                            </div>
                                            <div>
                                                <span class="fw-bold text-dark fs-5">{{ $plan->coins }}</span>
                                                <div class="text-muted small">Coins</div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Amount Column -->
                                    <td class="text-center">
                                        <div class="d-flex flex-column align-items-center">
                                            <span class="fw-bold text-success fs-5">${{ number_format($plan->amount, 2) }}</span>
                                            <div class="text-muted small">USD</div>
                                        </div>
                                    </td>
                                    
                                    <!-- Product Key Column -->
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 rounded-2 p-2 me-3">
                                                <i class="fas fa-key text-primary"></i>
                                            </div>
                                            <div>
                                                <span class="fw-medium text-dark">{{ $plan->product_key }}</span>
                                                <div class="text-muted small">Product Key</div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Created At Column -->
                                    <td class="text-center">
                                        <div class="d-flex flex-column">
                                            <small class="fw-medium">{{ $plan->created_at->format('M d, Y') }}</small>
                                            <small class="text-muted">{{ $plan->created_at->format('h:i A') }}</small>
                                        </div>
                                    </td>
                                    
                                    <!-- Actions Column -->
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center">
                                            <button type="button" 
                                                    class="btn btn-outline-warning btn-sm me-2 px-3 edit-coin-plan-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editCoinPlanModal{{ $plan->id }}">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-outline-danger btn-sm px-3 delete-coin-plan-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteCoinPlanModal"
                                                    data-id="{{ $plan->id }}"
                                                    data-coins="{{ $plan->coins }}">
                                                <i class="fas fa-trash me-1"></i> Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create Coin Plan Modal -->
<div class="modal fade" id="createCoinPlanModal" tabindex="-1" aria-labelledby="createCoinPlanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-gradient-info text-white rounded-top-3 py-4">
                <h5 class="modal-title fw-bold" id="createCoinPlanModalLabel">
                    <i class="fas fa-plus-circle me-2"></i>Create New Coin Plan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createCoinPlanForm" action="{{ route('coin-plans.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-12 mb-4">
                            <div class="form-group">
                                <label for="create_coins" class="form-label fw-semibold">
                                    <i class="fas fa-coins text-warning me-2"></i>Coins <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('coins') is-invalid @enderror" 
                                       id="create_coins" 
                                       name="coins" 
                                       value="{{ old('coins') }}" 
                                       placeholder="e.g., 1000 Coins, 5000 Coins, etc." 
                                       required>
                                @error('coins')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-12 mb-4">
                            <div class="form-group">
                                <label for="create_amount" class="form-label fw-semibold">
                                    <i class="fas fa-dollar-sign text-success me-2"></i>Amount (USD) <span class="text-danger">*</span>
                                </label>
                                <input type="number" 
                                       step="0.01" 
                                       min="0"
                                       class="form-control form-control-lg @error('amount') is-invalid @enderror" 
                                       id="create_amount" 
                                       name="amount" 
                                       value="{{ old('amount') }}" 
                                       placeholder="e.g., 9.99, 19.99, etc." 
                                       required>
                                @error('amount')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-12 mb-4">
                            <div class="form-group">
                                <label for="create_product_key" class="form-label fw-semibold">
                                    <i class="fas fa-key text-primary me-2"></i>Product Key <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('product_key') is-invalid @enderror" 
                                       id="create_product_key" 
                                       name="product_key" 
                                       value="{{ old('product_key') }}" 
                                       placeholder="e.g., coin_plan_1000, premium_pack, etc." 
                                       required>
                                @error('product_key')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text">Unique identifier for this coin plan</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light rounded-bottom-3 py-3 px-4">
                    <button type="button" class="btn btn-lg btn-light px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-lg btn-info text-white px-4">
                        <i class="fas fa-save me-2"></i>Create Plan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Coin Plan Modals -->
@foreach($coinPlans as $plan)
<div class="modal fade" id="editCoinPlanModal{{ $plan->id }}" tabindex="-1" aria-labelledby="editCoinPlanModalLabel{{ $plan->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-gradient-warning text-white rounded-top-3 py-4">
                <h5 class="modal-title fw-bold" id="editCoinPlanModalLabel{{ $plan->id }}">
                    <i class="fas fa-edit me-2"></i>Edit Coin Plan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('coin-plans.update', $plan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-12 mb-4">
                            <div class="form-group">
                                <label for="edit_coins{{ $plan->id }}" class="form-label fw-semibold">
                                    <i class="fas fa-coins text-warning me-2"></i>Coins <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('coins') is-invalid @enderror" 
                                       id="edit_coins{{ $plan->id }}" 
                                       name="coins" 
                                       value="{{ old('coins', $plan->coins) }}" 
                                       placeholder="e.g., 1000 Coins, 5000 Coins, etc." 
                                       required>
                                @error('coins')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-12 mb-4">
                            <div class="form-group">
                                <label for="edit_amount{{ $plan->id }}" class="form-label fw-semibold">
                                    <i class="fas fa-dollar-sign text-success me-2"></i>Amount (USD) <span class="text-danger">*</span>
                                </label>
                                <input type="number" 
                                       step="0.01" 
                                       min="0"
                                       class="form-control form-control-lg @error('amount') is-invalid @enderror" 
                                       id="edit_amount{{ $plan->id }}" 
                                       name="amount" 
                                       value="{{ old('amount', $plan->amount) }}" 
                                       placeholder="e.g., 9.99, 19.99, etc." 
                                       required>
                                @error('amount')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-12 mb-4">
                            <div class="form-group">
                                <label for="edit_product_key{{ $plan->id }}" class="form-label fw-semibold">
                                    <i class="fas fa-key text-primary me-2"></i>Product Key <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('product_key') is-invalid @enderror" 
                                       id="edit_product_key{{ $plan->id }}" 
                                       name="product_key" 
                                       value="{{ old('product_key', $plan->product_key) }}" 
                                       placeholder="e.g., coin_plan_1000, premium_pack, etc." 
                                       required>
                                @error('product_key')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text">Unique identifier for this coin plan</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light rounded-bottom-3 py-3 px-4">
                    <button type="button" class="btn btn-lg btn-light px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-lg btn-warning text-white px-4">
                        <i class="fas fa-save me-2"></i>Update Plan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Delete Coin Plan Modal -->
<div class="modal fade" id="deleteCoinPlanModal" tabindex="-1" aria-labelledby="deleteCoinPlanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-gradient-danger text-white rounded-top-3 py-4">
                <h5 class="modal-title fw-bold" id="deleteCoinPlanModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center">
                    <div class="mb-4">
                        <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex p-4 mb-3">
                            <i class="fas fa-trash-alt fa-3x text-danger"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Delete Coin Plan?</h5>
                        <p class="text-muted mb-3">Are you sure you want to delete this coin plan:</p>
                        <div class="alert alert-danger border-danger bg-danger bg-opacity-10 mb-4">
                            <h6 class="fw-bold mb-0" id="deleteCoinPlanTitle"></h6>
                        </div>
                        <div class="alert alert-warning border-warning bg-warning bg-opacity-10">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>Warning:</strong> This action cannot be undone.
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-light rounded-bottom-3 py-3 px-4">
                <button type="button" class="btn btn-lg btn-light px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <form id="deleteCoinPlanForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-lg btn-danger px-4">
                        <i class="fas fa-trash me-2"></i>Delete Plan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .card {
        border-radius: 1rem !important;
        overflow: hidden;
    }
    .modal-content {
        border-radius: 1rem !important;
    }
    .bg-gradient-info {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%) !important;
    }
    .bg-gradient-warning {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%) !important;
    }
    .bg-gradient-danger {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
    }
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #fff;
    }
    .btn-outline-warning:hover {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%) !important;
        color: white !important;
        border-color: transparent !important;
    }
    .btn-outline-danger:hover {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
        color: white !important;
        border-color: transparent !important;
    }
    .form-control-lg {
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
    }
    .btn-lg {
        border-radius: 0.75rem;
        padding: 0.75rem 1.5rem;
    }
    .table-dark {
        background: linear-gradient(135deg, #343a40 0%, #212529 100%) !important;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(0,0,0,0.03) !important;
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Format amount input on create form
        const createAmountInput = document.getElementById('create_amount');
        if (createAmountInput) {
            createAmountInput.addEventListener('blur', function() {
                if (this.value) {
                    this.value = parseFloat(this.value).toFixed(2);
                }
            });
        }

        // Format amount inputs on edit forms
        @foreach($coinPlans as $plan)
        const editAmountInput{{ $plan->id }} = document.getElementById('edit_amount{{ $plan->id }}');
        if (editAmountInput{{ $plan->id }}) {
            editAmountInput{{ $plan->id }}.addEventListener('blur', function() {
                if (this.value) {
                    this.value = parseFloat(this.value).toFixed(2);
                }
            });
        }
        @endforeach

        // Delete coin plan button click handler
        document.querySelectorAll('.delete-coin-plan-btn').forEach(button => {
            button.addEventListener('click', function() {
                const planId = this.dataset.id;
                const planCoins = this.dataset.coins;
                
                document.getElementById('deleteCoinPlanTitle').textContent = planCoins;
                
                const form = document.getElementById('deleteCoinPlanForm');
                form.action = `/coin-plans/${planId}`;
            });
        });

        // Reset create modal when closed
        const createModal = document.getElementById('createCoinPlanModal');
        if (createModal) {
            createModal.addEventListener('hidden.bs.modal', function() {
                document.getElementById('createCoinPlanForm').reset();
                
                // Clear validation errors
                const invalidElements = this.querySelectorAll('.is-invalid');
                invalidElements.forEach(el => {
                    el.classList.remove('is-invalid');
                });
            });
        }

        // Reset edit modals when closed
        @foreach($coinPlans as $plan)
        const editModalElement{{ $plan->id }} = document.getElementById('editCoinPlanModal{{ $plan->id }}');
        if (editModalElement{{ $plan->id }}) {
            editModalElement{{ $plan->id }}.addEventListener('hidden.bs.modal', function() {
                // Clear validation errors
                const invalidElements = this.querySelectorAll('.is-invalid');
                invalidElements.forEach(el => {
                    el.classList.remove('is-invalid');
                });
            });
        }
        @endforeach

        // Toast notifications
        @if(session('success'))
            showToast('success', '{{ session('success') }}');
        @endif

        @if($errors->any())
            showToast('error', '{{ $errors->first() }}');
        @endif

        function showToast(type, message) {
            const toastEl = document.createElement('div');
            toastEl.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0`;
            toastEl.setAttribute('role', 'alert');
            toastEl.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;
            
            const toastContainer = document.createElement('div');
            toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
            toastContainer.style.zIndex = '1060';
            toastContainer.appendChild(toastEl);
            document.body.appendChild(toastContainer);
            
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
            
            toastEl.addEventListener('hidden.bs.toast', function() {
                document.body.removeChild(toastContainer);
            });
        }
    });
</script>
@endsection