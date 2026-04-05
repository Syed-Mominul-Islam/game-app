@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <h1 class="h3 fw-bold text-gradient-pink mb-2">Beauty Effects</h1>
            <p class="text-muted mb-0">Enhance user experience with beautiful effects</p>
        </div>

        <button class="btn btn-gradient-pink px-4 py-2 shadow-lg rounded-pill fw-medium"
                data-bs-toggle="modal"
                data-bs-target="#createBeautyEffectModal">
            <i class="fas fa-magic me-2"></i> Add New Effect
        </button>
    </div>

    {{-- Grid --}}
    <div class="row g-4">
        @forelse($beautyEffects as $effect)
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="card border-0 shadow-lg h-100 beauty-effect-card" 
                     style="border-radius: 20px; overflow:hidden; transition: all 0.3s ease;">
                    
                    {{-- Image header with shimmer effect --}}
                    <div class="position-relative" style="height: 180px; overflow: hidden;">
                        <div class="image-shimmer-overlay"></div>
                        @if(!empty($effect->image))
                            <img src="{{ asset($effect->image) }}"
                                 alt="{{ $effect->title }}"
                                 class="w-100 h-100"
                                 style="object-fit: cover; transition: transform 0.6s ease;">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-gradient-sparkle">
                                <i class="fas fa-sparkles text-white fs-1"></i>
                            </div>
                        @endif
                        
                        {{-- Floating action buttons --}}
                        <div class="position-absolute top-0 end-0 m-3 d-flex flex-column gap-2">
                            <button type="button"
                                    class="btn btn-sm btn-light rounded-circle p-2 action-btn"
                                    title="Edit"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editBeautyEffectModal"
                                    data-id="{{ $effect->id }}"
                                    data-title="{{ $effect->title }}"
                                    data-image="{{ $effect->image }}">
                                <i class="fas fa-pen text-primary"></i>
                            </button>
                            
                            <button type="button"
                                    class="btn btn-sm btn-light rounded-circle p-2 action-btn"
                                    title="Delete"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteBeautyEffectModal"
                                    data-id="{{ $effect->id }}"
                                    data-name="{{ $effect->title }}">
                                <i class="fas fa-trash text-danger"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Body --}}
                    <div class="card-body p-4">
                        {{-- Title with badge --}}
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <h5 class="card-title fw-bold mb-0 text-dark">{{ $effect->title }}</h5>
                            <span class="badge bg-pink-light text-pink px-3 py-1" style="border-radius: 12px;">
                                <i class="fas fa-star me-1"></i>Effect
                            </span>
                        </div>
                        
                        {{-- Description placeholder --}}
                        <p class="text-muted small mb-4">
                            <i class="fas fa-info-circle me-2"></i>
                            Beauty enhancement effect for better user experience
                        </p>
                        
                        {{-- Stats --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="text-center">
                                <div class="stat-icon mb-2">
                                    <i class="fas fa-image text-primary"></i>
                                </div>
                                <div class="fw-bold text-dark">Image</div>
                                <small class="text-muted">Type</small>
                            </div>
                            
                            <div class="text-center">
                                <div class="stat-icon mb-2">
                                    <i class="fas fa-calendar text-success"></i>
                                </div>
                                <div class="fw-bold text-dark">{{ $effect->created_at->format('M d') }}</div>
                                <small class="text-muted">Added</small>
                            </div>
                            
                            <div class="text-center">
                                <div class="stat-icon mb-2">
                                    <i class="fas fa-clock text-warning"></i>
                                </div>
                                <div class="fw-bold text-dark">{{ $effect->created_at->format('h:i A') }}</div>
                                <small class="text-muted">Time</small>
                            </div>
                        </div>
                        
                        {{-- Action buttons --}}
                        <div class="d-grid gap-2">
                            <button type="button"
                                    class="btn btn-outline-primary btn-sm rounded-pill"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editBeautyEffectModal"
                                    data-id="{{ $effect->id }}"
                                    data-title="{{ $effect->title }}"
                                    data-image="{{ $effect->image }}">
                                <i class="fas fa-edit me-2"></i>Edit Effect
                            </button>
                            <button type="button"
                                    class="btn btn-outline-danger btn-sm rounded-pill"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteBeautyEffectModal"
                                    data-id="{{ $effect->id }}"
                                    data-name="{{ $effect->title }}">
                                <i class="fas fa-trash me-2"></i>Remove
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-gradient-light">
                    <div class="card-body text-center py-6">
                        <div class="empty-state-icon mb-4">
                            <div class="sparkle-container">
                                <i class="fas fa-sparkles text-pink fs-1"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold text-muted mb-2">No beauty effects yet</h5>
                        <p class="text-muted mb-4">Create your first beautiful effect</p>
                        <button class="btn btn-gradient-pink px-4 py-2 rounded-pill shadow-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#createBeautyEffectModal">
                            <i class="fas fa-magic me-2"></i>Create First Effect
                        </button>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

</div>

{{-- =========================
    CREATE MODAL
========================= --}}
<div class="modal fade" id="createBeautyEffectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; border: 1px solid rgba(236, 72, 153, 0.2);">
            <form method="POST" action="{{ route('beauty_effects.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-pink-light p-3 rounded-circle me-3">
                            <i class="fas fa-magic text-pink fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-1">Create Beauty Effect</h5>
                            <p class="text-muted small mb-0">Add a stunning visual effect</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-4">
                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-heading me-2 text-primary"></i>Effect Title
                        </label>
                        <input type="text" 
                               name="title" 
                               class="form-control form-control-lg rounded-pill" 
                               value="{{ old('title') }}" 
                               required 
                               maxlength="255"
                               placeholder="Enter effect title">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-image me-2 text-pink"></i>Effect Image
                        </label>
                        <div class="file-upload-area border-dashed rounded-4 p-5 text-center" style="background: linear-gradient(135deg, #fdf2f8 0%, #fce7f3 100%);">
                            <i class="fas fa-cloud-arrow-up fs-1 text-pink mb-3"></i>
                            <input type="file" 
                                   name="image" 
                                   id="createBeautyEffectImageInput" 
                                   class="d-none" 
                                   accept="image/*" 
                                   required>
                            <button type="button" 
                                    class="btn btn-gradient-pink rounded-pill px-4 mb-2 shadow-sm" 
                                    onclick="document.getElementById('createBeautyEffectImageInput').click()">
                                <i class="fas fa-upload me-2"></i>Upload Image
                            </button>
                            <p class="text-muted small mb-0" id="createBeautyEffectFileName">No file selected</p>
                            <p class="text-muted small mt-2">Supports: JPG, PNG, GIF • Max: 5MB</p>
                        </div>
                        <div class="preview-container mt-3 text-center" id="createBeautyEffectPreview" style="display: none;">
                            <p class="small text-muted mb-2">Preview:</p>
                            <img src="" alt="Preview" class="img-fluid rounded-3 shadow" style="max-height: 120px; border: 3px solid #fce7f3;">
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-gradient-pink rounded-pill px-4 shadow-sm">
                        <i class="fas fa-sparkles me-2"></i>Create Effect
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================
    EDIT MODAL
========================= --}}
<div class="modal fade" id="editBeautyEffectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; border: 1px solid rgba(59, 130, 246, 0.2);">
            <form method="POST" id="editBeautyEffectForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-edit text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-1">Edit Beauty Effect</h5>
                            <p class="text-muted small mb-0">Update effect details</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-4">
                    <input type="hidden" id="edit_beauty_effect_id">

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-heading me-2 text-primary"></i>Effect Title
                        </label>
                        <input type="text" 
                               name="title" 
                               id="edit_beauty_effect_title" 
                               class="form-control form-control-lg rounded-pill" 
                               required 
                               maxlength="255">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-image me-2 text-pink"></i>Current Image
                        </label>
                        <div class="current-image-container border rounded-4 p-4 text-center" style="background: #f8f9fa;">
                            <img id="edit_beauty_effect_preview" 
                                 src="" 
                                 alt="Current Image" 
                                 class="img-fluid rounded-3 shadow-sm mb-3"
                                 style="max-height: 100px; display: none; border: 2px solid #e9ecef;">
                            <p class="text-muted small mb-0" id="current_beauty_effect_image_name">No image available</p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-sync-alt me-2 text-info"></i>Change Image (Optional)
                        </label>
                        <div class="file-upload-area border-dashed rounded-4 p-4 text-center" style="background: #f8f9fa;">
                            <input type="file" 
                                   name="image" 
                                   id="editBeautyEffectImageInput" 
                                   class="d-none" 
                                   accept="image/*">
                            <button type="button" 
                                    class="btn btn-outline-primary rounded-pill px-4 mb-2" 
                                    onclick="document.getElementById('editBeautyEffectImageInput').click()">
                                <i class="fas fa-upload me-2"></i>Upload New Image
                            </button>
                            <p class="text-muted small mb-0 mt-2" id="editBeautyEffectFileName">No file selected</p>
                        </div>
                        <div class="preview-container mt-3 text-center" id="editBeautyEffectPreview" style="display: none;">
                            <p class="small text-muted mb-2">New Image Preview:</p>
                            <img src="" alt="Preview" class="img-fluid rounded-3 shadow-sm" style="max-height: 80px;">
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-check me-2"></i>Update Effect
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================
    DELETE MODAL
========================= --}}
<div class="modal fade" id="deleteBeautyEffectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST" id="deleteBeautyEffectForm">
                @csrf
                @method('DELETE')

                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-danger bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-exclamation-circle text-danger fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-danger mb-1">Delete Beauty Effect</h5>
                            <p class="text-muted small mb-0">This action cannot be undone</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body py-4">
                    <p class="mb-3">
                        Are you sure you want to delete 
                        <span class="fw-bold text-danger" id="deleteBeautyEffectName"></span>?
                    </p>
                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 p-3 rounded-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                            <small class="fw-medium">This beauty effect will be permanently removed</small>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4">
                        <i class="fas fa-trash me-2"></i>Delete Effect
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Custom CSS for beauty effects design */
    .beauty-effect-card:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 15px 35px rgba(236, 72, 153, 0.1) !important;
        border-color: rgba(236, 72, 153, 0.1) !important;
    }
    
    .beauty-effect-card:hover .card-img-container img {
        transform: scale(1.1);
    }
    
    .image-shimmer-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.3) 50%, transparent 70%);
        background-size: 200% 100%;
        animation: shimmer 2s infinite;
        z-index: 1;
        pointer-events: none;
    }
    
    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }
    
    .bg-gradient-sparkle {
        background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%);
    }
    
    .bg-gradient-light {
        background: linear-gradient(135deg, #fdf2f8 0%, #f0f9ff 100%);
    }
    
    .bg-gradient-pink {
        background: linear-gradient(135deg, #ec4899 0%, #d946ef 100%);
        color: white;
        border: none;
    }
    
    .bg-gradient-pink:hover {
        background: linear-gradient(135deg, #db2777 0%, #c026d3 100%);
        color: white;
    }
    
    .bg-pink-light {
        background-color: #fce7f3;
    }
    
    .text-pink {
        color: #ec4899;
    }
    
    .text-gradient-pink {
        background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .action-btn {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.9);
    }
    
    .action-btn:hover {
        transform: translateY(-2px) scale(1.1);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .modal-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .file-upload-area {
        border: 2px dashed #d1d5db;
        transition: all 0.3s ease;
    }
    
    .file-upload-area:hover {
        border-color: #ec4899;
        background: rgba(236, 72, 153, 0.05);
    }
    
    .border-dashed {
        border-style: dashed !important;
    }
    
    .rounded-4 {
        border-radius: 1rem !important;
    }
    
    .empty-state-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 1.5rem;
    }
    
    .sparkle-container {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #fce7f3 0%, #f0f9ff 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .form-control-lg {
        padding: 0.75rem 1.5rem;
    }
    
    .stat-icon {
        width: 40px;
        height: 40px;
        background: rgba(59, 130, 246, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.5rem;
    }
    
    .stat-icon i {
        font-size: 1rem;
    }
    
    .btn-outline-primary, .btn-outline-danger {
        border-width: 1.5px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // File upload preview for create modal
    const createBeautyEffectImageInput = document.getElementById('createBeautyEffectImageInput');
    const createBeautyEffectFileName = document.getElementById('createBeautyEffectFileName');
    const createBeautyEffectPreview = document.getElementById('createBeautyEffectPreview');
    
    if (createBeautyEffectImageInput) {
        createBeautyEffectImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                createBeautyEffectFileName.textContent = file.name;
                
                const reader = new FileReader();
                reader.onload = function(event) {
                    createBeautyEffectPreview.style.display = 'block';
                    createBeautyEffectPreview.querySelector('img').src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // File upload preview for edit modal
    const editBeautyEffectImageInput = document.getElementById('editBeautyEffectImageInput');
    const editBeautyEffectFileName = document.getElementById('editBeautyEffectFileName');
    const editBeautyEffectPreview = document.getElementById('editBeautyEffectPreview');
    
    if (editBeautyEffectImageInput) {
        editBeautyEffectImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                editBeautyEffectFileName.textContent = file.name;
                
                const reader = new FileReader();
                reader.onload = function(event) {
                    editBeautyEffectPreview.style.display = 'block';
                    editBeautyEffectPreview.querySelector('img').src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // EDIT modal fill
    const editModal = document.getElementById('editBeautyEffectModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        
        const id = button.getAttribute('data-id');
        const title = button.getAttribute('data-title');
        const image = button.getAttribute('data-image');
        
        // set form action
        const form = document.getElementById('editBeautyEffectForm');
        form.action = "{{ route('beauty_effects.update', '') }}/" + id;
        
        // set fields
        document.getElementById('edit_beauty_effect_id').value = id;
        document.getElementById('edit_beauty_effect_title').value = title ?? '';
        
        // preview
        const preview = document.getElementById('edit_beauty_effect_preview');
        const currentImageName = document.getElementById('current_beauty_effect_image_name');
        if (image) {
            preview.src = "{{ asset('') }}" + image;
            preview.style.display = 'block';
            currentImageName.textContent = image.split('/').pop();
        } else {
            preview.style.display = 'none';
            currentImageName.textContent = 'No image available';
        }
        
        // Reset new image preview
        editBeautyEffectPreview.style.display = 'none';
        editBeautyEffectFileName.textContent = 'No file selected';
        if (editBeautyEffectImageInput) editBeautyEffectImageInput.value = '';
    });
    
    // DELETE modal fill
    const deleteModal = document.getElementById('deleteBeautyEffectModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        
        document.getElementById('deleteBeautyEffectName').textContent = name ?? '';
        
        const form = document.getElementById('deleteBeautyEffectForm');
        form.action = "{{ route('beauty_effects.destroy', '') }}/" + id;
    });
    
    // Add hover effects to all cards
    const cards = document.querySelectorAll('.beauty-effect-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            const shimmer = this.querySelector('.image-shimmer-overlay');
            if (shimmer) {
                shimmer.style.animation = 'shimmer 1s infinite';
            }
        });
        
        card.addEventListener('mouseleave', function() {
            const shimmer = this.querySelector('.image-shimmer-overlay');
            if (shimmer) {
                shimmer.style.animation = 'shimmer 2s infinite';
            }
        });
    });
});
</script>
@endsection