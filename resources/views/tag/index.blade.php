@extends('layouts.admin')

@section('title', 'Tags Management')

@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-semibold">
                            <i class="fas fa-tags me-2 text-primary"></i>Tags List
                        </h5>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTagModal">
                            <i class="fas fa-plus me-1"></i> Add New Tag
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($tags->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No tags found</h5>
                        <p class="text-muted">Get started by creating your first tag</p>
                        <button type="button" class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#createTagModal">
                            <i class="fas fa-plus me-1"></i> Create Tag
                        </button>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="60">ID</th>
                                    <th width="80">Image</th>
                                    <th>Title</th>
                                    <th>Created At</th>
                                    <th width="120" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tags as $tag)
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">#{{ $tag->id }}</span>
                                    </td>
                                    <td>
                                        @if($tag->image && file_exists(public_path($tag->image)))
                                        <div class="position-relative" style="width: 60px; height: 60px;">
                                            <img src="{{ asset($tag->image) }}" 
                                                 alt="{{ $tag->title }}" 
                                                 class="rounded border object-fit-cover w-100 h-100">
                                        </div>
                                        @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                             style="width: 60px; height: 60px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ $tag->title }}</span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $tag->created_at->format('M d, Y H:i') }}</small>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button type="button" 
                                                    class="btn btn-outline-warning edit-tag-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editTagModal"
                                                    data-id="{{ $tag->id }}"
                                                    data-title="{{ $tag->title }}"
                                                    data-image="{{ $tag->image && file_exists(public_path($tag->image)) ? asset($tag->image) : '' }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-outline-danger delete-tag-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteTagModal"
                                                    data-id="{{ $tag->id }}"
                                                    data-title="{{ $tag->title }}">
                                                <i class="fas fa-trash"></i>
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

<!-- Create Tag Modal -->
<div class="modal fade" id="createTagModal" tabindex="-1" aria-labelledby="createTagModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-semibold" id="createTagModalLabel">
                    <i class="fas fa-plus-circle text-primary me-2"></i>Create New Tag
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createTagForm" action="{{ route('tags.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="create_title" class="form-label fw-medium">Title <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('title') is-invalid @enderror" 
                               id="create_title" 
                               name="title" 
                               value="{{ old('title') }}" 
                               placeholder="Enter tag title" 
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="create_image" class="form-label fw-medium">Image <span class="text-danger">*</span></label>
                        <input type="file" 
                               class="form-control @error('image') is-invalid @enderror" 
                               id="create_image" 
                               name="image" 
                               accept=".jpg,.jpeg,.png"
                               required>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Allowed formats: JPG, JPEG, PNG</div>
                    </div>
                    
                    <div class="mb-3" id="imagePreviewContainer" style="display: none;">
                        <label class="form-label fw-medium">Preview</label>
                        <div class="border rounded p-3 text-center">
                            <img id="imagePreview" src="" alt="Image preview" 
                                 class="img-fluid rounded" style="max-height: 150px;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Create Tag
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Tag Modal -->
@foreach($tags as $tag)
<div class="modal fade" id="editTagModal{{ $tag->id }}" tabindex="-1" aria-labelledby="editTagModalLabel{{ $tag->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-semibold" id="editTagModalLabel{{ $tag->id }}">
                    <i class="fas fa-edit text-warning me-2"></i>Edit Tag
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tags.update', $tag->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_title{{ $tag->id }}" class="form-label fw-medium">Title <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('title') is-invalid @enderror" 
                               id="edit_title{{ $tag->id }}" 
                               name="title" 
                               value="{{ old('title', $tag->title) }}" 
                               placeholder="Enter tag title" 
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Current Image</label>
                        <div class="border rounded p-3 text-center mb-3">
                            @if($tag->image && file_exists(public_path($tag->image)))
                                <img src="{{ asset($tag->image) }}" 
                                     alt="{{ $tag->title }}" 
                                     class="img-fluid rounded" style="max-height: 150px;">
                                <div class="mt-2">
                                    <small class="text-muted">Current image</small>
                                </div>
                            @else
                                <div class="py-3">
                                    <i class="fas fa-image fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-0">No image available</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_image{{ $tag->id }}" class="form-label fw-medium">Update Image (Optional)</label>
                        <input type="file" 
                               class="form-control @error('image') is-invalid @enderror" 
                               id="edit_image{{ $tag->id }}" 
                               name="image" 
                               accept=".jpg,.jpeg,.png">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Leave empty to keep current image. Allowed formats: JPG, JPEG, PNG</div>
                    </div>
                    
                    <div class="mb-3 image-preview-container-{{ $tag->id }}" style="display: none;">
                        <label class="form-label fw-medium">New Image Preview</label>
                        <div class="border rounded p-3 text-center">
                            <img id="newImagePreview{{ $tag->id }}" src="" alt="New image preview" 
                                 class="img-fluid rounded" style="max-height: 150px;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning text-white">
                        <i class="fas fa-save me-1"></i>Update Tag
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Delete Tag Modal -->
<div class="modal fade" id="deleteTagModal" tabindex="-1" aria-labelledby="deleteTagModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-semibold text-danger" id="deleteTagModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="fas fa-trash-alt fa-3x text-danger opacity-75 mb-3"></i>
                    <h6 class="fw-semibold mb-2">Are you sure you want to delete this tag?</h6>
                    <p class="text-muted mb-0">Tag: <span id="deleteTagTitle" class="fw-medium text-dark"></span></p>
                    <div class="alert alert-danger mt-3">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        <strong>Warning:</strong> This action cannot be undone.
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteTagForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Delete Tag
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 0.75rem;
    }
    .modal-content {
        border-radius: 1rem;
    }
    .btn-group .btn {
        border-radius: 0.375rem !important;
    }
    .object-fit-cover {
        object-fit: cover;
    }
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #6c757d;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Bootstrap modals
        const createModal = new bootstrap.Modal(document.getElementById('createTagModal'));
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteTagModal'));

        // Image preview for create form
        const createImageInput = document.getElementById('create_image');
        const imagePreview = document.getElementById('imagePreview');
        const imagePreviewContainer = document.getElementById('imagePreviewContainer');
        
        if (createImageInput) {
            createImageInput.addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                        imagePreviewContainer.style.display = 'block';
                    }
                    reader.readAsDataURL(this.files[0]);
                } else {
                    imagePreviewContainer.style.display = 'none';
                }
            });
        }

        // Setup image preview for each edit modal
        @foreach($tags as $tag)
        const editImageInput{{ $tag->id }} = document.getElementById('edit_image{{ $tag->id }}');
        const newImagePreview{{ $tag->id }} = document.getElementById('newImagePreview{{ $tag->id }}');
        const imagePreviewContainer{{ $tag->id }} = document.querySelector('.image-preview-container-{{ $tag->id }}');
        
        if (editImageInput{{ $tag->id }}) {
            editImageInput{{ $tag->id }}.addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        newImagePreview{{ $tag->id }}.src = e.target.result;
                        imagePreviewContainer{{ $tag->id }}.style.display = 'block';
                    }
                    reader.readAsDataURL(this.files[0]);
                } else {
                    imagePreviewContainer{{ $tag->id }}.style.display = 'none';
                }
            });
        }
        @endforeach

        // Edit tag button click handler - update to open specific modal
        document.querySelectorAll('.edit-tag-btn').forEach(button => {
            button.addEventListener('click', function() {
                const tagId = this.dataset.id;
                
                // Get the specific modal for this tag
                const editModal = new bootstrap.Modal(document.getElementById('editTagModal' + tagId));
                editModal.show();
            });
        });

        // Delete tag button click handler
        document.querySelectorAll('.delete-tag-btn').forEach(button => {
            button.addEventListener('click', function() {
                const tagId = this.dataset.id;
                const tagTitle = this.dataset.title;
                
                document.getElementById('deleteTagTitle').textContent = tagTitle;
                
                const form = document.getElementById('deleteTagForm');
                form.action = `/tags/${tagId}`;
            });
        });

        // Reset create modal when closed
        if (createModal._element) {
            createModal._element.addEventListener('hidden.bs.modal', function() {
                document.getElementById('createTagForm').reset();
                imagePreviewContainer.style.display = 'none';
                
                // Clear validation errors
                const invalidElements = this.querySelectorAll('.is-invalid');
                invalidElements.forEach(el => {
                    el.classList.remove('is-invalid');
                });
            });
        }

        // Reset edit modals when closed
        @foreach($tags as $tag)
        const editModalElement{{ $tag->id }} = document.getElementById('editTagModal{{ $tag->id }}');
        if (editModalElement{{ $tag->id }}) {
            editModalElement{{ $tag->id }}.addEventListener('hidden.bs.modal', function() {
                const imagePreviewContainer = this.querySelector('.image-preview-container-{{ $tag->id }}');
                if (imagePreviewContainer) {
                    imagePreviewContainer.style.display = 'none';
                }
                
                const fileInput = this.querySelector('#edit_image{{ $tag->id }}');
                if (fileInput) {
                    fileInput.value = '';
                }
                
                // Clear validation errors
                const invalidElements = this.querySelectorAll('.is-invalid');
                invalidElements.forEach(el => {
                    el.classList.remove('is-invalid');
                });
            });
        }
        @endforeach

        // Toast notifications (using Bootstrap Toasts)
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