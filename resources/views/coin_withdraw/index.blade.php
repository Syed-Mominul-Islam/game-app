@extends('layouts.admin')

@section('title', 'Coin Withdraw Management')

@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-lg rounded-3 overflow-hidden">
                <div class="card-header bg-gradient-info text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0 fw-bold">
                                <i class="fas fa-hand-holding-dollar me-2"></i>Coin Withdraw Management
                            </h5>
                            <p class="mb-0 opacity-75">Manage coin withdraw amounts</p>
                        </div>
                        <button type="button" class="btn btn-light btn-lg shadow-sm" data-bs-toggle="modal" data-bs-target="#createCoinWithdrawModal">
                            <i class="fas fa-plus-circle me-2"></i> Add New Withdraw
                        </button>
                    </div>
                </div>

                <div class="card-body p-0">
                    @if($coinWithdraws->isEmpty())
                        <div class="text-center py-5">
                            <div class="py-5">
                                <i class="fas fa-hand-holding-dollar fa-4x text-muted opacity-50 mb-4"></i>
                                <h4 class="text-muted fw-normal">No coin withdraw records found</h4>
                                <p class="text-muted mb-4">Start by adding your first withdraw setting</p>
                                <button type="button" class="btn btn-info btn-lg px-4 text-white" data-bs-toggle="modal" data-bs-target="#createCoinWithdrawModal">
                                    <i class="fas fa-plus me-2"></i> Create First Withdraw
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th width="80" class="text-center">ID</th>
                                        <th>Coins</th>
                                        <th class="text-center">Amount</th>
                                        <th class="text-center">Created At</th>
                                        <th width="150" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($coinWithdraws as $withdraw)
                                        <tr class="border-bottom">
                                            {{-- ID --}}
                                            <td class="text-center">
                                                <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-2">
                                                    #{{ $withdraw->id }}
                                                </span>
                                            </td>

                                            {{-- Coins --}}
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-warning bg-opacity-10 rounded-2 p-2 me-3">
                                                        <i class="fas fa-coins text-warning"></i>
                                                    </div>
                                                    <div>
                                                        <span class="fw-bold text-dark fs-5">{{ $withdraw->coins }}</span>
                                                        <div class="text-muted small">Coins</div>
                                                    </div>
                                                </div>
                                            </td>

                                            {{-- Amount --}}
                                            <td class="text-center">
                                                <div class="d-flex flex-column align-items-center">
                                                    <span class="fw-bold text-success fs-5">${{ number_format($withdraw->amount, 2) }}</span>
                                                    <div class="text-muted small">USD</div>
                                                </div>
                                            </td>

                                            {{-- Created At --}}
                                            <td class="text-center">
                                                <div class="d-flex flex-column">
                                                    <small class="fw-medium">{{ $withdraw->created_at->format('M d, Y') }}</small>
                                                    <small class="text-muted">{{ $withdraw->created_at->format('h:i A') }}</small>
                                                </div>
                                            </td>

                                            {{-- Actions --}}
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center">
                                                    <button type="button"
                                                            class="btn btn-outline-warning btn-sm me-2 px-3"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editCoinWithdrawModal{{ $withdraw->id }}">
                                                        <i class="fas fa-edit me-1"></i> Edit
                                                    </button>

                                                    <button type="button"
                                                            class="btn btn-outline-danger btn-sm px-3 delete-coin-withdraw-btn"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#deleteCoinWithdrawModal"
                                                            data-id="{{ $withdraw->id }}"
                                                            data-coins="{{ $withdraw->coins }}">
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

{{-- CREATE MODAL --}}
<div class="modal fade" id="createCoinWithdrawModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-gradient-info text-white rounded-top-3 py-4">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-plus-circle me-2"></i>Create New Withdraw
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="createCoinWithdrawForm" action="{{ route('coin-withdraws.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row">

                        <div class="col-12 mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-coins text-warning me-2"></i>Coins <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control form-control-lg @error('coins') is-invalid @enderror"
                                   name="coins"
                                   value="{{ old('coins') }}"
                                   placeholder="e.g., 1000 Coins"
                                   required>
                            @error('coins')
                            <div class="invalid-feedback d-flex align-items-center">
                                <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="col-12 mb-2">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-dollar-sign text-success me-2"></i>Amount (USD) <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   id="create_withdraw_amount"
                                   step="0.01" min="0"
                                   class="form-control form-control-lg @error('amount') is-invalid @enderror"
                                   name="amount"
                                   value="{{ old('amount') }}"
                                   placeholder="e.g., 9.99"
                                   required>
                            @error('amount')
                            <div class="invalid-feedback d-flex align-items-center">
                                <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                            </div>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="modal-footer border-top bg-light rounded-bottom-3 py-3 px-4">
                    <button type="button" class="btn btn-lg btn-light px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-lg btn-info text-white px-4">
                        <i class="fas fa-save me-2"></i>Create
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT MODALS --}}
@foreach($coinWithdraws as $withdraw)
<div class="modal fade" id="editCoinWithdrawModal{{ $withdraw->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-gradient-warning text-white rounded-top-3 py-4">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-edit me-2"></i>Edit Withdraw
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('coin-withdraws.update', $withdraw->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row">

                        <div class="col-12 mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-coins text-warning me-2"></i>Coins <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control form-control-lg @error('coins') is-invalid @enderror"
                                   name="coins"
                                   value="{{ old('coins', $withdraw->coins) }}"
                                   required>
                            @error('coins')
                            <div class="invalid-feedback d-flex align-items-center">
                                <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="col-12 mb-2">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-dollar-sign text-success me-2"></i>Amount (USD) <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   id="edit_withdraw_amount{{ $withdraw->id }}"
                                   step="0.01" min="0"
                                   class="form-control form-control-lg @error('amount') is-invalid @enderror"
                                   name="amount"
                                   value="{{ old('amount', $withdraw->amount) }}"
                                   required>
                            @error('amount')
                            <div class="invalid-feedback d-flex align-items-center">
                                <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                            </div>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="modal-footer border-top bg-light rounded-bottom-3 py-3 px-4">
                    <button type="button" class="btn btn-lg btn-light px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-lg btn-warning text-white px-4">
                        <i class="fas fa-save me-2"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

{{-- DELETE MODAL --}}
<div class="modal fade" id="deleteCoinWithdrawModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-gradient-danger text-white rounded-top-3 py-4">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">
                <div class="text-center">
                    <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex p-4 mb-3">
                        <i class="fas fa-trash-alt fa-3x text-danger"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Delete Withdraw?</h5>
                    <p class="text-muted mb-3">Are you sure you want to delete this withdraw setting:</p>
                    <div class="alert alert-danger border-danger bg-danger bg-opacity-10 mb-3">
                        <h6 class="fw-bold mb-0" id="deleteCoinWithdrawTitle"></h6>
                    </div>
                    <div class="alert alert-warning border-warning bg-warning bg-opacity-10 mb-0">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Warning:</strong> This action cannot be undone.
                    </div>
                </div>
            </div>

            <div class="modal-footer border-top bg-light rounded-bottom-3 py-3 px-4">
                <button type="button" class="btn btn-lg btn-light px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <form id="deleteCoinWithdrawForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-lg btn-danger px-4">
                        <i class="fas fa-trash me-2"></i>Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .card { border-radius: 1rem !important; overflow: hidden; }
    .modal-content { border-radius: 1rem !important; }
    .bg-gradient-info { background: linear-gradient(135deg, #17a2b8 0%, #138496 100%) !important; }
    .bg-gradient-warning { background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%) !important; }
    .bg-gradient-danger { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important; }
    .table th { font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; color: #fff; }
    .btn-outline-warning:hover { background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%) !important; color: white !important; border-color: transparent !important; }
    .btn-outline-danger:hover { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important; color: white !important; border-color: transparent !important; }
    .form-control-lg { border-radius: 0.75rem; padding: 0.75rem 1rem; }
    .btn-lg { border-radius: 0.75rem; padding: 0.75rem 1.5rem; }
    .table-hover tbody tr:hover { background-color: rgba(0,0,0,0.03) !important; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // Format amount input on create
    const createAmountInput = document.getElementById('create_withdraw_amount');
    if (createAmountInput) {
        createAmountInput.addEventListener('blur', function() {
            if (this.value) this.value = parseFloat(this.value).toFixed(2);
        });
    }

    // Format amount inputs on edit
    @foreach($coinWithdraws as $withdraw)
        const editAmountInput{{ $withdraw->id }} = document.getElementById('edit_withdraw_amount{{ $withdraw->id }}');
        if (editAmountInput{{ $withdraw->id }}) {
            editAmountInput{{ $withdraw->id }}.addEventListener('blur', function() {
                if (this.value) this.value = parseFloat(this.value).toFixed(2);
            });
        }
    @endforeach

    // Delete handler
    document.querySelectorAll('.delete-coin-withdraw-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const coins = this.dataset.coins;

            document.getElementById('deleteCoinWithdrawTitle').textContent = coins;

            const form = document.getElementById('deleteCoinWithdrawForm');
            form.action = `{{ url('coin-withdraws') }}/${id}`;
        });
    });

    // Reset create modal
    const createModal = document.getElementById('createCoinWithdrawModal');
    if (createModal) {
        createModal.addEventListener('hidden.bs.modal', function() {
            document.getElementById('createCoinWithdrawForm').reset();
            const invalid = this.querySelectorAll('.is-invalid');
            invalid.forEach(el => el.classList.remove('is-invalid'));
        });
    }

    // Reset edit modals invalid
    @foreach($coinWithdraws as $withdraw)
        const editModalEl{{ $withdraw->id }} = document.getElementById('editCoinWithdrawModal{{ $withdraw->id }}');
        if (editModalEl{{ $withdraw->id }}) {
            editModalEl{{ $withdraw->id }}.addEventListener('hidden.bs.modal', function() {
                const invalid = this.querySelectorAll('.is-invalid');
                invalid.forEach(el => el.classList.remove('is-invalid'));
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
