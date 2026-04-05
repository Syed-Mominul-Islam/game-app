@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <h1 class="h3 fw-bold text-gradient-emotion mb-2">Reactions Collection</h1>
            <p class="text-muted mb-0">Express emotions with beautiful reaction icons</p>
        </div>

        <button class="btn btn-gradient-emotion px-4 py-2 shadow-lg rounded-pill fw-medium"
                data-bs-toggle="modal"
                data-bs-target="#createReactionModal">
            <i class="fas fa-face-smile me-2"></i> Add New Reaction
        </button>
    </div>

    {{-- Grid --}}
    <div class="row g-4">
        @forelse($reactions as $reaction)
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="card border-0 shadow-lg h-100 reaction-card" 
                     style="border-radius: 20px; overflow:hidden; transition: all 0.3s ease;">
                    
                    {{-- Image container with emotion background --}}
                    <div class="position-relative" style="height: 160px; overflow: hidden;">
                        <div class="emotion-background"></div>
                        @if(!empty($reaction->image))
                            <div class="reaction-image-container d-flex align-items-center justify-content-center h-100">
                                <img src="{{ asset($reaction->image) }}"
                                     alt="{{ $reaction->title }}"
                                     class="img-fluid"
                                     style="max-height: 120px; max-width: 120px; transition: transform 0.3s ease;">
                            </div>
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-gradient-emotion">
                                <i class="fas fa-face-grin text-white fs-1"></i>
                            </div>
                        @endif
                        
                        {{-- Emotion indicator --}}
                        <div class="position-absolute bottom-0 start-0 m-3">
                            <div class="emotion-indicator rounded-pill px-3 py-1">
                                <i class="fas fa-heart me-1"></i>
                                <small class="fw-medium">Emotion</small>
                            </div>
                        </div>
                    </div>

                    {{-- Body --}}
                    <div class="card-body p-4">
                        {{-- Title with emotion icon --}}
                        <div class="d-flex align-items-center mb-3">
                            <div class="emotion-icon-wrapper me-3">
                                <i class="fas fa-face-smile-beam text-warning"></i>
                            </div>
                            <h5 class="card-title fw-bold mb-0 text-dark">{{ $reaction->title }}</h5>
                        </div>
                        
                        {{-- Description --}}
                        <p class="text-muted small mb-4">
                            <i class="fas fa-comment-dots me-2"></i>
                            Visual reaction for expressing emotions
                        </p>
                        
                        {{-- Info grid --}}
                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <div class="info-box p-2 rounded-3 text-center">
                                    <div class="info-icon mb-1">
                                        <i class="fas fa-calendar-day text-primary"></i>
                                    </div>
                                    <small class="fw-medium">{{ $reaction->created_at->format('M d') }}</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="info-box p-2 rounded-3 text-center">
                                    <div class="info-icon mb-1">
                                        <i class="fas fa-clock text-success"></i>
                                    </div>
                                    <small class="fw-medium">{{ $reaction->created_at->format('h:i A') }}</small>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Action buttons --}}
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-flex align-items-center">
                                    <i class="fas fa-history me-2"></i>
                                    {{ $reaction->created_at->diffForHumans() }}
                                </small>
                            </div>
                            
                            <div class="d-flex gap-2">
                                {{-- Quick edit --}}
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary rounded-circle p-2 action-btn"
                                        title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editReactionModal"
                                        data-id="{{ $reaction->id }}"
                                        data-title="{{ $reaction->title }}"
                                        data-image="{{ $reaction->image }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                
                                {{-- Quick view --}}
                                <button type="button"
                                        class="btn btn-sm btn-outline-info rounded-circle p-2 action-btn view-reaction"
                                        title="View"
                                        data-image="{{ $reaction->image }}"
                                        data-title="{{ $reaction->title }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                
                                {{-- Quick delete --}}
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger rounded-circle p-2 action-btn"
                                        title="Delete"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteReactionModal"
                                        data-id="{{ $reaction->id }}"
                                        data-name="{{ $reaction->title }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-gradient-light">
                    <div class="card-body text-center py-6">
                        <div class="empty-state-icon mb-4">
                            <div class="emotion-container">
                                <i class="fas fa-face-sad-tear text-muted fs-1"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold text-muted mb-2">No reactions yet</h5>
                        <p class="text-muted mb-4">Add your first emotion reaction</p>
                        <button class="btn btn-gradient-emotion px-4 py-2 rounded-pill shadow-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#createReactionModal">
                            <i class="fas fa-plus-circle me-2"></i>Create First Reaction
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
<div class="modal fade" id="createReactionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; border: 2px solid #e9ecef;">
            <form method="POST" action="{{ route('reactions.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-emotion-light p-3 rounded-circle me-3">
                            <i class="fas fa-face-laugh-beam text-emotion fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-1">Create Reaction</h5>
                            <p class="text-muted small mb-0">Add a new emotional reaction</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-4">
                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-heading me-2 text-primary"></i>Reaction Title
                        </label>
                        <input type="text" 
                               name="title" 
                               class="form-control form-control-lg rounded-pill" 
                               value="{{ old('title') }}" 
                               required 
                               maxlength="255"
                               placeholder="e.g., Happy, Love, Wow">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-image me-2 text-emotion"></i>Reaction Image
                        </label>
                        <div class="file-upload-area border-dashed rounded-4 p-5 text-center" style="background: #f8f9fa;">
                            <div class="emotion-icons mb-3">
                                <i class="fas fa-face-smile text-warning fs-1 me-2"></i>
                                <i class="fas fa-face-laugh text-success fs-1 me-2"></i>
                                <i class="fas fa-face-grin-hearts text-danger fs-1 me-2"></i>
                                <i class="fas fa-face-surprise text-info fs-1"></i>
                            </div>
                            <input type="file" 
                                   name="image" 
                                   id="createReactionImageInput" 
                                   class="d-none" 
                                   accept="image/*" 
                                   required>
                            <button type="button" 
                                    class="btn btn-gradient-emotion rounded-pill px-4 mb-2 shadow-sm" 
                                    onclick="document.getElementById('createReactionImageInput').click()">
                                <i class="fas fa-cloud-upload-alt me-2"></i>Upload Reaction Image
                            </button>
                            <p class="text-muted small mb-0" id="createReactionFileName">No file selected</p>
                            <p class="text-muted small mt-2">Supports: PNG (transparent) • Max: 2MB</p>
                        </div>
                        <div class="preview-container mt-3 text-center" id="createReactionPreview" style="display: none;">
                            <p class="small text-muted mb-2">Preview:</p>
                            <div class="preview-wrapper d-inline-block p-3 rounded-3" style="background: linear-gradient(45deg, #f8f9fa, #e9ecef);">
                                <img src="" alt="Preview" class="img-fluid" style="max-height: 100px;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-gradient-emotion rounded-pill px-4 shadow-sm">
                        <i class="fas fa-check me-2"></i>Create Reaction
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================
    EDIT MODAL
========================= --}}
<div class="modal fade" id="editReactionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; border: 2px solid #dee2e6;">
            <form method="POST" id="editReactionForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-edit text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-1">Edit Reaction</h5>
                            <p class="text-muted small mb-0">Update reaction details</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-4">
                    <input type="hidden" id="edit_reaction_id">

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-heading me-2 text-primary"></i>Reaction Title
                        </label>
                        <input type="text" 
                               name="title" 
                               id="edit_reaction_title" 
                               class="form-control form-control-lg rounded-pill" 
                               required 
                               maxlength="255">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-image me-2 text-emotion"></i>Current Reaction
                        </label>
                        <div class="current-image-container border rounded-4 p-4 text-center" style="background: #f8f9fa;">
                            <div class="current-preview-wrapper d-inline-block p-3 rounded-3 mb-3" style="background: linear-gradient(45deg, #f8f9fa, #e9ecef);">
                                <img id="edit_reaction_preview" 
                                     src="" 
                                     alt="Current Reaction" 
                                     class="img-fluid"
                                     style="max-height: 100px; display: none;">
                            </div>
                            <p class="text-muted small mb-0" id="current_reaction_image_name">No reaction image</p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-sync-alt me-2 text-info"></i>Change Image (Optional)
                        </label>
                        <div class="file-upload-area border-dashed rounded-4 p-4 text-center" style="background: #f8f9fa;">
                            <input type="file" 
                                   name="image" 
                                   id="editReactionImageInput" 
                                   class="d-none" 
                                   accept="image/*">
                            <button type="button" 
                                    class="btn btn-outline-primary rounded-pill px-4 mb-2" 
                                    onclick="document.getElementById('editReactionImageInput').click()">
                                <i class="fas fa-upload me-2"></i>Upload New Reaction
                            </button>
                            <p class="text-muted small mb-0 mt-2" id="editReactionFileName">No file selected</p>
                        </div>
                        <div class="preview-container mt-3 text-center" id="editReactionPreview" style="display: none;">
                            <p class="small text-muted mb-2">New Reaction Preview:</p>
                            <div class="preview-wrapper d-inline-block p-3 rounded-3" style="background: linear-gradient(45deg, #f8f9fa, #e9ecef);">
                                <img src="" alt="Preview" class="img-fluid" style="max-height: 80px;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-save me-2"></i>Update Reaction
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================
    DELETE MODAL
========================= --}}
<div class="modal fade" id="deleteReactionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST" id="deleteReactionForm">
                @csrf
                @method('DELETE')

                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-danger bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-face-sad-cry text-danger fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-danger mb-1">Delete Reaction</h5>
                            <p class="text-muted small mb-0">This action cannot be undone</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body py-4">
                    <p class="mb-3">
                        Are you sure you want to delete 
                        <span class="fw-bold text-danger" id="deleteReactionName"></span>?
                    </p>
                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 p-3 rounded-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                            <small class="fw-medium">This emotional reaction will be permanently removed</small>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4">
                        <i class="fas fa-trash me-2"></i>Delete Reaction
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Quick View Modal --}}
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-bold">Reaction Preview</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="quick-view-image mb-3">
                    <img id="quickViewImage" src="" alt="Reaction" class="img-fluid" style="max-height: 150px;">
                </div>
                <h6 class="fw-bold" id="quickViewTitle"></h6>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom CSS for reactions design */
    .reaction-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        border-color: rgba(255, 193, 7, 0.2) !important;
    }
    
    .reaction-card:hover .reaction-image-container img {
        transform: scale(1.1);
    }
    
    .emotion-background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #fff3cd 0%, #d1ecf1 100%);
        opacity: 0.7;
        z-index: 0;
    }
    
    .bg-gradient-emotion {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
    }
    
    .bg-gradient-light {
        background: linear-gradient(135deg, #fff3cd 0%, #d1ecf1 100%);
    }
    
    .btn-gradient-emotion {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
        color: white;
        border: none;
    }
    
    .btn-gradient-emotion:hover {
        background: linear-gradient(135deg, #e0a800 0%, #e8590c 100%);
        color: white;
    }
    
    .text-gradient-emotion {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .text-emotion {
        color: #ffc107;
    }
    
    .bg-emotion-light {
        background-color: #fff3cd;
    }
    
    .emotion-indicator {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .emotion-icon-wrapper {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .emotion-icon-wrapper i {
        color: white;
        font-size: 1.2rem;
    }
    
    .action-btn {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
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
        border: 2px dashed #dee2e6;
        transition: all 0.3s ease;
    }
    
    .file-upload-area:hover {
        border-color: #ffc107;
        background: rgba(255, 193, 7, 0.05);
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
    
    .emotion-container {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #fff3cd 0%, #d1ecf1 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .form-control-lg {
        padding: 0.75rem 1.5rem;
    }
    
    .info-box {
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .info-box:hover {
        background: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    
    .info-icon {
        width: 30px;
        height: 30px;
        background: rgba(13, 110, 253, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.5rem;
    }
    
    .info-icon i {
        font-size: 0.9rem;
        color: #0d6efd;
    }
    
    .emotion-icons i {
        animation: float 3s ease-in-out infinite;
    }
    
    .emotion-icons i:nth-child(2) { animation-delay: 0.2s; }
    .emotion-icons i:nth-child(3) { animation-delay: 0.4s; }
    .emotion-icons i:nth-child(4) { animation-delay: 0.6s; }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .preview-wrapper, .current-preview-wrapper {
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // File upload preview for create modal
    const createReactionImageInput = document.getElementById('createReactionImageInput');
    const createReactionFileName = document.getElementById('createReactionFileName');
    const createReactionPreview = document.getElementById('createReactionPreview');
    
    if (createReactionImageInput) {
        createReactionImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                createReactionFileName.textContent = file.name;
                
                const reader = new FileReader();
                reader.onload = function(event) {
                    createReactionPreview.style.display = 'block';
                    createReactionPreview.querySelector('img').src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // File upload preview for edit modal
    const editReactionImageInput = document.getElementById('editReactionImageInput');
    const editReactionFileName = document.getElementById('editReactionFileName');
    const editReactionPreview = document.getElementById('editReactionPreview');
    
    if (editReactionImageInput) {
        editReactionImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                editReactionFileName.textContent = file.name;
                
                const reader = new FileReader();
                reader.onload = function(event) {
                    editReactionPreview.style.display = 'block';
                    editReactionPreview.querySelector('img').src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // EDIT modal fill
    const editModal = document.getElementById('editReactionModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        
        const id = button.getAttribute('data-id');
        const title = button.getAttribute('data-title');
        const image = button.getAttribute('data-image');
        
        // set form action
        const form = document.getElementById('editReactionForm');
        form.action = "{{ route('reactions.update', '') }}/" + id;
        
        // set fields
        document.getElementById('edit_reaction_id').value = id;
        document.getElementById('edit_reaction_title').value = title ?? '';
        
        // preview
        const preview = document.getElementById('edit_reaction_preview');
        const currentImageName = document.getElementById('current_reaction_image_name');
        if (image) {
            preview.src = "{{ asset('') }}" + image;
            preview.style.display = 'block';
            currentImageName.textContent = image.split('/').pop();
        } else {
            preview.style.display = 'none';
            currentImageName.textContent = 'No reaction image';
        }
        
        // Reset new image preview
        editReactionPreview.style.display = 'none';
        editReactionFileName.textContent = 'No file selected';
        if (editReactionImageInput) editReactionImageInput.value = '';
    });
    
    // DELETE modal fill
    const deleteModal = document.getElementById('deleteReactionModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        
        document.getElementById('deleteReactionName').textContent = name ?? '';
        
        const form = document.getElementById('deleteReactionForm');
        form.action = "{{ route('reactions.destroy', '') }}/" + id;
    });
    
    // Quick view functionality
    const quickViewModal = new bootstrap.Modal(document.getElementById('quickViewModal'));
    const viewButtons = document.querySelectorAll('.view-reaction');
    
    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const image = this.getAttribute('data-image');
            const title = this.getAttribute('data-title');
            
            document.getElementById('quickViewImage').src = "{{ asset('') }}" + image;
            document.getElementById('quickViewTitle').textContent = title;
            
            quickViewModal.show();
        });
    });
    
    // Add hover effects to cards
    const cards = document.querySelectorAll('.reaction-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            const emotionIndicator = this.querySelector('.emotion-indicator');
            if (emotionIndicator) {
                emotionIndicator.style.transform = 'scale(1.05)';
                emotionIndicator.style.boxShadow = '0 5px 20px rgba(0,0,0,0.15)';
            }
        });
        
        card.addEventListener('mouseleave', function() {
            const emotionIndicator = this.querySelector('.emotion-indicator');
            if (emotionIndicator) {
                emotionIndicator.style.transform = 'scale(1)';
                emotionIndicator.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
            }
        });
    });
});
</script>
@endsection