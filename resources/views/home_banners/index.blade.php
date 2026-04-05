@extends('layouts.admin')

@section('title', 'Home Banners')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">Home Banners</h1>
                    <p class="text-muted mb-0">Manage your home screen banners</p>
                </div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createBannerModal">
                    <i class="fas fa-plus-circle me-1"></i> Add New Banner
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start-primary h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Banners</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $banners->total() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-image fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start-success h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Active Banners</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                @php
                                    $activeCount = 0;
                                    foreach($banners->items() as $banner) {
                                        if($banner->status == 'active') $activeCount++;
                                    }
                                @endphp
                                {{ $activeCount }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start-warning h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Inactive Banners</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                @php
                                    $inactiveCount = 0;
                                    foreach($banners->items() as $banner) {
                                        if($banner->status == 'deactivated') $inactiveCount++;
                                    }
                                @endphp
                                {{ $inactiveCount }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-pause-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start-info h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Last Updated</div>
                            <div class="h6 mb-0 fw-bold text-gray-800">
                                @if($banners->count() > 0)
                                    {{ $banners->first()->updated_at->diffForHumans() }}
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

    <!-- Data Table Section -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Banners</h5>
                @if(!$banners->isEmpty())
                <span class="badge bg-primary">
                    <i class="fas fa-filter me-1"></i>
                    Showing {{ $banners->count() }} of {{ $banners->total() }}
                </span>
                @endif
            </div>
        </div>
        <div class="card-body">
            @if($banners->isEmpty())
            <div class="text-center py-5">
                <div class="empty-state mb-4">
                    <i class="fas fa-images text-muted fa-4x mb-3"></i>
                </div>
                <h4 class="text-muted mb-3">No Banners Found</h4>
                <p class="text-muted mb-4">Start by creating your first home screen banner</p>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createBannerModal">
                    <i class="fas fa-plus-circle me-1"></i> Create First Banner
                </button>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60" class="text-center">#</th>
                            <th width="200">Preview</th>
                            <th>Details</th>
                            <th width="150">Link URL</th>
                            <th width="120">Status</th>
                            <th width="150">Created</th>
                            <th width="100" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($banners as $banner)
                        <tr class="{{ $banner->status == 'deactivated' ? 'table-secondary' : '' }}">
                            <td class="text-center">
                                <span class="fw-bold text-muted">{{ $loop->iteration + ($banners->currentPage() - 1) * $banners->perPage() }}</span>
                            </td>
                            <td>
                                <div class="position-relative" style="width: 150px; height: 80px;">
                                    <img src="{{ asset($banner->image) }}" 
                                         alt="Banner" 
                                         class="img-fluid rounded border"
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                    @if($banner->link_url)
                                    <span class="position-absolute top-0 start-0 m-1">
                                        <i class="fas fa-link text-primary"></i>
                                    </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div>
                                    <small class="text-muted">Image:</small>
                                    <p class="mb-1 text-truncate" style="max-width: 200px;">
                                        {{ basename($banner->image) }}
                                    </p>
                                    @if($banner->status == 'deactivated')
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Deactivated on {{ $banner->updated_at->format('M d') }}
                                    </small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($banner->link_url)
                                <a href="{{ $banner->link_url }}" 
                                   target="_blank" 
                                   class="text-decoration-none text-primary d-flex align-items-center">
                                    <i class="fas fa-external-link-alt me-1"></i>
                                    <span class="text-truncate" style="max-width: 120px;">
                                        {{ parse_url($banner->link_url, PHP_URL_HOST) }}
                                    </span>
                                </a>
                                @else
                                <span class="text-muted d-flex align-items-center">
                                    <i class="fas fa-unlink me-1"></i>
                                    No Link
                                </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $banner->status == 'active' ? 'success' : 'secondary' }} rounded-pill px-3 py-1">
                                    <i class="fas fa-{{ $banner->status == 'active' ? 'check-circle' : 'pause-circle' }} me-1"></i>
                                    {{ ucfirst($banner->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <small class="text-muted">{{ $banner->created_at->format('M d, Y') }}</small>
                                    <small class="text-muted">{{ $banner->created_at->format('h:i A') }}</small>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-primary edit-banner"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editBannerModal"
                                            onclick="setEditModalData(
                                                '{{ $banner->id }}',
                                                '{{ $banner->link_url ?? '' }}',
                                                '{{ $banner->status }}',
                                                '{{ $banner->image }}'
                                            )"
                                            title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-danger delete-banner"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteBannerModal"
                                            onclick="setDeleteModalData('{{ $banner->id }}', 'Banner #{{ $banner->id }}')"
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            Showing {{ $banners->firstItem() }} to {{ $banners->lastItem() }} of {{ $banners->total() }} banners
                        </div>
                        <div>
                            {{ $banners->links() }}
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Create Banner Modal -->
<div class="modal fade" id="createBannerModal" tabindex="-1" aria-labelledby="createBannerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <form action="{{ route('home-banners.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-plus-circle text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-1">Add New Banner</h5>
                            <p class="text-muted small mb-0">Upload your home screen banner</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="link_url" class="form-label fw-medium mb-2">
                                <i class="fas fa-link me-2 text-primary"></i>Link URL (Optional)
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-globe text-muted"></i>
                                </span>
                                <input type="url" 
                                       class="form-control rounded-end" 
                                       id="link_url" 
                                       name="link_url" 
                                       placeholder="https://example.com" 
                                       value="{{ old('link_url') }}"
                                       maxlength="255">
                            </div>
                            <small class="text-muted mt-2 d-block">
                                <i class="fas fa-info-circle me-1"></i>
                                Users will be redirected to this URL when clicking the banner
                            </small>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <label for="status" class="form-label fw-medium mb-2">
                                <i class="fas fa-toggle-on me-2 text-success"></i>Status
                            </label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active (Visible)</option>
                                <option value="deactivated" {{ old('status') == 'deactivated' ? 'selected' : '' }}>Deactivated (Hidden)</option>
                            </select>
                        </div>
                        
                        <div class="col-12 mb-4">
                            <label for="image" class="form-label fw-medium mb-2">
                                <i class="fas fa-image me-2 text-purple"></i>Banner Image <span class="text-danger">*</span>
                            </label>
                            <div class="file-upload-area border-dashed rounded-4 p-4 text-center bg-light">
                                <i class="fas fa-cloud-upload-alt fs-1 text-muted mb-3"></i>
                                <input type="file" 
                                       class="form-control d-none" 
                                       id="image" 
                                       name="image" 
                                       accept="image/jpeg,image/png,image/webp,image/gif"
                                       required
                                       onchange="previewImage(this, 'create')">
                                <button type="button" 
                                        class="btn btn-outline-primary rounded-pill px-4 mb-2"
                                        onclick="document.getElementById('image').click()">
                                    <i class="fas fa-upload me-2"></i>Choose Image
                                </button>
                                <p class="text-muted small mb-0" id="fileName">No file selected</p>
                                <p class="text-muted small mt-2">Supports: JPG, PNG, WebP, GIF • Max: 5MB</p>
                            </div>
                            
                            <!-- Image Preview -->
                            <div class="preview-container mt-3 text-center" id="createImagePreview" style="display: none;">
                                <p class="text-muted small mb-2">Preview:</p>
                                <img src="#" alt="Preview" class="img-fluid rounded border shadow-sm" style="max-height: 150px;">
                            </div>
                            
                            <!-- Image Guidelines -->
                            <div class="alert alert-info mt-3 border-0 bg-info bg-opacity-10">
                                <div class="d-flex">
                                    <i class="fas fa-info-circle text-info mt-1 me-2"></i>
                                    <div>
                                        <p class="mb-1 fw-medium">Recommended Specifications:</p>
                                        <ul class="mb-0 small">
                                            <li>Optimal size: 1920×600 pixels (16:5 ratio)</li>
                                            <li>Maximum file size: 5MB</li>
                                            <li>Supported formats: JPG, PNG, WebP, GIF</li>
                                            <li>Keep text clear and centered</li>
                                            <li>Use high-quality images for best display</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-upload me-2"></i>Upload Banner
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Banner Modal -->
<div class="modal fade" id="editBannerModal" tabindex="-1" aria-labelledby="editBannerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <form id="editBannerForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-edit text-warning fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-1">Edit Banner</h5>
                            <p class="text-muted small mb-0">Update banner details</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    @if($errors->any() && old('_method') == 'PUT')
                    <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif
                    
                    <input type="hidden" id="edit_id" name="id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="edit_link_url" class="form-label fw-medium mb-2">
                                <i class="fas fa-link me-2 text-primary"></i>Link URL
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-globe text-muted"></i>
                                </span>
                                <input type="url" 
                                       class="form-control rounded-end" 
                                       id="edit_link_url" 
                                       name="link_url"
                                       maxlength="255">
                            </div>
                            <small class="text-muted mt-2 d-block">
                                <i class="fas fa-info-circle me-1"></i>
                                Leave empty to remove the link
                            </small>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <label for="edit_status" class="form-label fw-medium mb-2">
                                <i class="fas fa-toggle-on me-2 text-success"></i>Status
                            </label>
                            <select class="form-select" id="edit_status" name="status" required>
                                <option value="active">Active (Visible)</option>
                                <option value="deactivated">Deactivated (Hidden)</option>
                            </select>
                        </div>
                        
                        <div class="col-12 mb-4">
                            <label class="form-label fw-medium mb-2">
                                <i class="fas fa-image me-2 text-purple"></i>Current Banner
                            </label>
                            <div class="current-image-container border rounded-4 p-3 text-center bg-light">
                                <img id="edit_current_image"
                                     src="#"
                                     alt="Current Banner"
                                     class="img-fluid rounded shadow-sm mb-2"
                                     style="max-height: 150px;">
                                <p class="text-muted small mb-0" id="currentImageName"></p>
                            </div>
                        </div>
                        
                        <div class="col-12 mb-4">
                            <label for="edit_image" class="form-label fw-medium mb-2">
                                <i class="fas fa-sync-alt me-2 text-info"></i>Update Banner Image (Optional)
                            </label>
                            <div class="file-upload-area border-dashed rounded-4 p-3 text-center bg-light">
                                <input type="file" 
                                       class="form-control d-none" 
                                       id="edit_image" 
                                       name="image" 
                                       accept="image/jpeg,image/png,image/webp,image/gif"
                                       onchange="previewImage(this, 'edit')">
                                <button type="button" 
                                        class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                                        onclick="document.getElementById('edit_image').click()">
                                    <i class="fas fa-upload me-2"></i>Choose New Image
                                </button>
                                <p class="text-muted small mb-0 mt-2" id="editFileName">No file selected</p>
                            </div>
                            
                            <!-- New Image Preview -->
                            <div class="preview-container mt-3 text-center" id="editImagePreview" style="display: none;">
                                <p class="small text-muted mb-2">New Image Preview:</p>
                                <img src="#" alt="Preview" class="img-fluid rounded border shadow-sm" style="max-height: 150px;">
                            </div>
                            
                            <small class="text-muted mt-2 d-block">
                                <i class="fas fa-info-circle me-1"></i>
                                Leave empty to keep current image. Uploading new image will replace the existing one.
                            </small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-save me-2"></i>Update Banner
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Banner Modal -->
<div class="modal fade" id="deleteBannerModal" tabindex="-1" aria-labelledby="deleteBannerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg">
            <form id="deleteBannerForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-danger bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-trash-alt text-danger fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-danger mb-1">Delete Banner</h5>
                            <p class="text-muted small mb-0">This action cannot be undone</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="text-center mb-4">
                        <i class="fas fa-exclamation-triangle text-danger fs-1"></i>
                    </div>
                    <h6 class="text-center fw-semibold mb-3">
                        Are you sure you want to delete 
                        <span class="text-danger" id="deleteBannerName"></span>?
                    </h6>
                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 p-3 rounded-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                            <small class="fw-medium">The banner image will be permanently deleted from the server.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4">
                        <i class="fas fa-trash me-2"></i>Delete Banner
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Custom Styles */
    .modal-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .border-dashed {
        border-style: dashed !important;
    }
    
    .file-upload-area {
        border: 2px dashed #dee2e6;
        transition: all 0.3s ease;
    }
    
    .file-upload-area:hover {
        border-color: #0d6efd;
        background: #f8f9fa;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.04);
    }
    
    .btn-group .btn {
        padding: 0.375rem 0.75rem;
    }
    
    .empty-state {
        width: 100px;
        height: 100px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        border-radius: 50%;
    }
    
    .border-start-primary {
        border-left-color: #0d6efd !important;
    }
    
    .border-start-success {
        border-left-color: #198754 !important;
    }
    
    .border-start-warning {
        border-left-color: #ffc107 !important;
    }
    
    .border-start-info {
        border-left-color: #0dcaf0 !important;
    }
    
    .rounded-4 {
        border-radius: 1rem !important;
    }
</style>

<script>
// Simple inline JavaScript functions (minimal)
function setEditModalData(id, linkUrl, status, image) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_link_url').value = linkUrl;
    document.getElementById('edit_status').value = status;
    
    // Set current image preview
    const currentImage = document.getElementById('edit_current_image');
    const currentImageName = document.getElementById('currentImageName');
    const imageName = image.split('/').pop();
    
    currentImage.src = "{{ asset('') }}" + image;
    currentImage.style.display = 'block';
    currentImageName.textContent = imageName;
    
    // Set form action
    document.getElementById('editBannerForm').action = `/home-banners/${id}`;
    
    // Clear new image input
    const editImageInput = document.getElementById('edit_image');
    const editFileName = document.getElementById('editFileName');
    const editImagePreview = document.getElementById('editImagePreview');
    
    if (editImageInput) {
        editImageInput.value = '';
        editFileName.textContent = 'No file selected';
        editImagePreview.style.display = 'none';
    }
}

function setDeleteModalData(id, name) {
    document.getElementById('deleteBannerName').textContent = name;
    document.getElementById('deleteBannerForm').action = `/home-banners/${id}`;
}

function previewImage(input, type) {
    const file = input.files[0];
    if (!file) return;

    // Update file name
    const fileName = type === 'create' ? 'fileName' : 'editFileName';
    const previewDiv = type === 'create' ? 'createImagePreview' : 'editImagePreview';
    
    document.getElementById(fileName).textContent = file.name;
    
    // Show preview for image files
    if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const preview = document.getElementById(previewDiv);
            preview.style.display = 'block';
            preview.querySelector('img').src = event.target.result;
        };
        reader.readAsDataURL(file);
    } else {
        document.getElementById(previewDiv).style.display = 'none';
    }
}
</script>

<!-- Auto-show modals on validation errors -->
@if($errors->any() && !old('_method'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const createModal = new bootstrap.Modal(document.getElementById('createBannerModal'));
        createModal.show();
    });
</script>
@endif

@if($errors->any() && old('_method') == 'PUT')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editModal = new bootstrap.Modal(document.getElementById('editBannerModal'));
        editModal.show();
    });
</script>
@endif
@endsection