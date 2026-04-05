@extends('layouts.admin')

@section('title', 'Payment Methods')

@section('content')
<div class="container-fluid px-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Payment Methods</h1>
            <p class="text-muted mb-0">Manage payment methods for your platform</p>
        </div>
        <button class="btn btn-primary btn-lg d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#createModal">
            <i class="fas fa-plus-circle"></i>
            <span>Add Payment Method</span>
        </button>
    </div>

    {{-- Stats Cards --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-3 py-3 shadow-sm h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                Total Methods
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $paymentMethods->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-credit-card fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-3 py-3 shadow-sm h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                Active Methods
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $paymentMethods->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-3 py-3 shadow-sm h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">
                                With Images
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $paymentMethods->whereNotNull('image')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-image fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-3 py-3 shadow-sm h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                Last Updated
                            </div>
                            <div class="h6 mb-0 fw-bold text-gray-800">
                                @if($paymentMethods->count() > 0)
                                    {{ $paymentMethods->sortByDesc('updated_at')->first()->updated_at->diffForHumans() }}
                                @else
                                    Never
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Table Card --}}
    <div class="card shadow border-0">
        <div class="card-header bg-white py-3 border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-primary">Payment Methods List</h6>
                <div class="d-flex align-items-center gap-2">
                    <div class="input-group input-group-sm" style="width: 250px;">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" id="searchInput" placeholder="Search methods...">
                    </div>
                    <button class="btn btn-sm btn-outline-secondary" id="refreshBtn">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="paymentMethodsTable">
                    <thead class="bg-light">
                        <tr>
                            <th width="60" class="ps-4">#</th>
                            <th width="100" class="text-center">Logo</th>
                            <th>Name</th>
                            <th>Fields</th>
                            <th>Last Updated</th>
                            <th width="200" class="text-center pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($paymentMethods as $index => $pm)
                        <tr class="hover-row">
                            <td class="ps-4 fw-bold text-muted">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                            <td class="text-center">
                                <div class="position-relative d-inline-block">
                                    @if($pm->image)
                                        <img src="{{ asset($pm->image) }}" 
                                             class="rounded shadow-sm" 
                                             style="width: 70px; height: 50px; object-fit: contain; background: #f8f9fa; padding: 5px;">
                                    @else
                                        <div class="rounded bg-light d-flex align-items-center justify-content-center shadow-sm" 
                                             style="width: 70px; height: 50px;">
                                            <i class="fas fa-credit-card text-muted"></i>
                                        </div>
                                    @endif
                                    @if($pm->image)
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
                                            <i class="fas fa-check fa-xs"></i>
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark">{{ $pm->name }}</span>
                                  
                                </div>
                            </td>
                            <td>
                                @if($pm->details && count((array)$pm->details) > 0)
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($pm->details as $key => $value)
                                            <span class="badge bg-light text-dark border">
                                                <i class="fas fa-tag me-1"></i>{{ $value }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted">No custom fields</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-muted" data-bs-toggle="tooltip" title="{{ $pm->updated_at->format('M d, Y h:i A') }}">
                                    {{ $pm->updated_at->diffForHumans() }}
                                </span>
                            </td>
                            <td class="text-center pe-4">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="btn btn-outline-primary btn-edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal"
                                            data-id="{{ $pm->id }}"
                                            data-name="{{ $pm->name }}"
                                            data-image="{{ $pm->image ? asset($pm->image) : '' }}"
                                            data-details='@json($pm->details ?? [])'
                                            data-bs-tooltip="tooltip" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-outline-info btn-view"
                                            data-bs-toggle="modal"
                                            data-bs-target="#viewModal"
                                            data-name="{{ $pm->name }}"
                                            data-image="{{ $pm->image ? asset($pm->image) : '' }}"
                                            data-details='@json($pm->details ?? [])'
                                            data-bs-tooltip="tooltip" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-delete"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-id="{{ $pm->id }}"
                                            data-name="{{ $pm->name }}"
                                            data-bs-tooltip="tooltip" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-credit-card fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No payment methods found</h5>
                                    <p class="text-muted mb-4">Add your first payment method to get started</p>
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                                        <i class="fas fa-plus me-2"></i>Add Payment Method
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($paymentMethods->hasPages())
        <div class="card-footer bg-white border-top py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Showing {{ $paymentMethods->firstItem() }} to {{ $paymentMethods->lastItem() }} of {{ $paymentMethods->total() }} entries
                </div>
                {{ $paymentMethods->links() }}
            </div>
        </div>
        @endif
    </div>

</div>

{{-- CREATE MODAL --}}
<div class="modal fade" id="createModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i>Add New Payment Method
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('payment_methods.store') }}" method="POST" enctype="multipart/form-data" id="createForm">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Payment Method Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control form-control-lg" required 
                                       placeholder="e.g., PayPal, Bank Transfer, Stripe">
                                <div class="form-text">Enter a descriptive name for this payment method</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Logo</label>
                                <div class="file-upload-wrapper">
                                    <input type="file" name="image" class="form-control" id="createImageInput" accept="image/*">
                                </div>
                                <div class="form-text">Optional. Recommended: 200x100px PNG</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Configuration Fields</label>
                        <div class="card border">
                            <div class="card-header bg-light py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">Required Fields</span>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addFieldRow('createFields')">
                                        <i class="fas fa-plus me-1"></i>Add Field
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="createFields" class="field-rows">
                                    <div class="row g-3 mb-3 align-items-center">
                                        <div class="col-md-5">
                                            <label class="form-label small text-muted mb-1">Field Key</label>
                                            <input type="text" name="keys[]" class="form-control" 
                                                   placeholder="e.g., account_number, swift_code, email">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small text-muted mb-1">Description / Label</label>
                                            <input type="text" name="values[]" class="form-control" 
                                                   placeholder="e.g., Enter your account number">
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeFieldRow(this)" disabled>
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-muted small">
                                    <i class="fas fa-info-circle me-1"></i>
                                    These fields will be shown when users select this payment method
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top py-3">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-2"></i>Create Payment Method
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT MODAL --}}
<div class="modal fade" id="editModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>Edit Payment Method
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data" id="editForm">
                @csrf
                <!-- @method('PUT') -->
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Payment Method Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="editName" class="form-control form-control-lg" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Logo</label>
                                <div class="text-center mb-2">
                                    <img id="editPreview" src="" 
                                         class="rounded shadow-sm border" 
                                         style="width: 100px; height: 70px; object-fit: contain; background: #f8f9fa; padding: 5px; display: none;">
                                </div>
                                <input type="file" name="image" class="form-control" id="editImageInput" accept="image/*">
                                <div class="form-text">Leave empty to keep current logo</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Configuration Fields</label>
                        <div class="card border">
                            <div class="card-header bg-light py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">Required Fields</span>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addFieldRow('editFields')">
                                        <i class="fas fa-plus me-1"></i>Add Field
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="editFields" class="field-rows">
                                    <!-- Dynamic rows will be inserted here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top py-3">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning text-white px-4">
                        <i class="fas fa-save me-2"></i>Update Payment Method
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- VIEW MODAL --}}
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-eye me-2"></i>Payment Method Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <img id="viewImage" src="" 
                         class="rounded shadow-sm mb-3" 
                         style="width: 120px; height: 80px; object-fit: contain; background: #f8f9fa; padding: 10px;">
                    <h4 id="viewName" class="fw-bold mb-2"></h4>
                </div>
                
                <div class="card border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-bold">Configuration Fields</h6>
                    </div>
                    <div class="card-body">
                        <div id="viewFields" class="row g-2">
                            <!-- Fields will be populated here -->
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h6 class="fw-bold mb-2">JSON Configuration</h6>
                    <pre class="bg-dark text-light p-3 rounded" style="font-size: 0.8rem;"><code id="viewJson"></code></pre>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- DELETE MODAL --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="deleteForm">
                @csrf
                @method('DELETE')
                <div class="modal-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-trash fa-3x text-danger mb-3"></i>
                        <h5 class="fw-bold">Are you sure?</h5>
                        <p class="text-muted">You are about to delete:</p>
                        <h6 id="deleteName" class="fw-bold text-danger mb-0"></h6>
                        <p class="text-muted small mt-2">This action cannot be undone.</p>
                    </div>
                </div>
                <div class="modal-footer border-top justify-content-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="fas fa-trash me-2"></i>Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<style>
    .hover-row:hover {
        background-color: #f8f9fa;
        transform: translateY(-1px);
        transition: all 0.2s ease;
    }
    
    .field-rows .row {
        border-bottom: 1px solid #eee;
        padding-bottom: 15px;
        margin-bottom: 15px;
    }
    
    .field-rows .row:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }
    
    .card {
        border-radius: 10px;
        overflow: hidden;
    }
    
    .modal-content {
        border-radius: 12px;
        overflow: hidden;
    }
    
    .badge {
        font-size: 0.7em;
        padding: 4px 8px;
    }
    
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #6c757d;
        border-bottom: 2px solid #dee2e6 !important;
    }
    
    .btn-group .btn {
        border-radius: 6px !important;
        margin: 0 2px;
    }
    
    .border-start {
        border-left-width: 4px !important;
    }
    
    .file-upload-wrapper {
        position: relative;
    }
    
    .file-upload-wrapper input[type="file"] {
        padding: 10px;
        border: 2px dashed #dee2e6;
        border-radius: 8px;
    }
    
    .file-upload-wrapper input[type="file"]:hover {
        border-color: #0d6efd;
    }
</style>

<script>
// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-tooltip="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Add initial field row for create form
    addFieldRow('createFields');
});

// Field management
function addFieldRow(containerId, key = '', value = '') {
    const container = document.getElementById(containerId);
    const rowCount = container.querySelectorAll('.row').length;
    
    const row = document.createElement('div');
    row.className = 'row g-3 mb-3 align-items-center';
    row.innerHTML = `
        <div class="col-md-5">
            <label class="form-label small text-muted mb-1">Field Key</label>
            <input type="text" name="keys[]" class="form-control" 
                   placeholder="e.g., account_number" value="${escapeHtml(key)}">
        </div>
        <div class="col-md-6">
            <label class="form-label small text-muted mb-1">Description / Label</label>
            <input type="text" name="values[]" class="form-control" 
                   placeholder="e.g., Enter your account number" value="${escapeHtml(value)}">
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeFieldRow(this)" ${rowCount === 0 ? 'disabled' : ''}>
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    container.appendChild(row);
    
    // Enable remove buttons if this is not the first row
    if (container.querySelectorAll('.row').length > 1) {
        container.querySelectorAll('.btn-outline-danger').forEach(btn => {
            btn.disabled = false;
        });
    }
}

function removeFieldRow(button) {
    const row = button.closest('.row');
    row.remove();
    
    // Disable remove button if only one row left
    const container = row.parentElement;
    if (container.querySelectorAll('.row').length === 1) {
        container.querySelector('.btn-outline-danger').disabled = true;
    }
}

// Edit modal handler
const editModalEl = document.getElementById('editModal');
editModalEl.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    
    const id = button.getAttribute('data-id');
    const name = button.getAttribute('data-name');
    const image = button.getAttribute('data-image');
    const details = JSON.parse(button.getAttribute('data-details') || '{}');
    
    // Set form action
    document.getElementById('editForm').action = "{{ route('payment_methods.index') }}/" + id;
    
    // Populate fields
    document.getElementById('editName').value = name;
    
    const preview = document.getElementById('editPreview');
    if (image && image !== '') {
        preview.src = image;
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
    
    // Clear and populate field rows
    const container = document.getElementById('editFields');
    container.innerHTML = '';
    
    const keys = Object.keys(details);
    if (keys.length === 0) {
        addFieldRow('editFields');
    } else {
        keys.forEach(key => {
            addFieldRow('editFields', key, details[key]);
        });
    }
});

// View modal handler
const viewModalEl = document.getElementById('viewModal');
viewModalEl.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    
    const name = button.getAttribute('data-name');
    const image = button.getAttribute('data-image');
    const details = JSON.parse(button.getAttribute('data-details') || '{}');
    
    // Populate view data
    document.getElementById('viewName').textContent = name;
    
    const viewImage = document.getElementById('viewImage');
    if (image && image !== '') {
        viewImage.src = image;
    } else {
        viewImage.src = "{{ asset('images/default-payment.png') }}";
    }
    
    // Populate fields
    const fieldsContainer = document.getElementById('viewFields');
    fieldsContainer.innerHTML = '';
    
    const keys = Object.keys(details);
    if (keys.length > 0) {
        keys.forEach(key => {
            const fieldDiv = document.createElement('div');
            fieldDiv.className = 'col-12 mb-2';
            fieldDiv.innerHTML = `
                <div class="d-flex justify-content-between">
                    <span class="fw-bold text-muted">${escapeHtml(key)}:</span>
                    <span>${escapeHtml(details[key])}</span>
                </div>
            `;
            fieldsContainer.appendChild(fieldDiv);
        });
    } else {
        fieldsContainer.innerHTML = '<div class="col-12 text-center text-muted py-3">No configuration fields</div>';
    }
    
    // Populate JSON
    document.getElementById('viewJson').textContent = JSON.stringify(details, null, 2);
});

// Delete modal handler
const deleteModalEl = document.getElementById('deleteModal');
deleteModalEl.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    
    const id = button.getAttribute('data-id');
    const name = button.getAttribute('data-name');
    
    document.getElementById('deleteName').textContent = name;
    document.getElementById('deleteForm').action = "{{ route('payment_methods.index') }}/" + id;
});

// Image preview for create form
document.getElementById('createImageInput')?.addEventListener('change', function(e) {
    if (e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // You can add preview for create modal here if needed
            console.log('Image selected for create:', e.target.result);
        };
        reader.readAsDataURL(e.target.files[0]);
    }
});

// Image preview for edit form
document.getElementById('editImageInput')?.addEventListener('change', function(e) {
    if (e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        const preview = document.getElementById('editPreview');
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(e.target.files[0]);
    }
});

// Table search functionality
document.getElementById('searchInput')?.addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#paymentMethodsTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

// Refresh button
document.getElementById('refreshBtn')?.addEventListener('click', function() {
    this.classList.add('fa-spin');
    setTimeout(() => {
        window.location.reload();
    }, 300);
});

// Utility function
function escapeHtml(text) {
    return text
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}
</script>

@endsection