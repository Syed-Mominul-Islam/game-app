@extends('layouts.admin')

@section('title', 'Badges Management')

@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-semibold">
                            <i class="fas fa-award me-2 text-primary"></i>Badges List
                        </h5>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createBadgeModal">
                            <i class="fas fa-plus me-1"></i> Add New Badge
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    @if($badges->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-award fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No badges found</h5>
                            <p class="text-muted">Get started by creating your first badge</p>
                            <button type="button" class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#createBadgeModal">
                                <i class="fas fa-plus me-1"></i> Create Badge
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
                                    @foreach($badges as $badge)
                                        <tr>
                                            <td>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary">#{{ $badge->id }}</span>
                                            </td>

                                            <td>
                                                @if($badge->image && file_exists(public_path($badge->image)))
                                                    <div class="position-relative" style="width: 60px; height: 60px;">
                                                        <img src="{{ asset($badge->image) }}"
                                                             alt="{{ $badge->title }}"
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
                                                <span class="fw-medium">{{ $badge->title }}</span>
                                            </td>

                                            <td>
                                                <small class="text-muted">{{ $badge->created_at->format('M d, Y H:i') }}</small>
                                            </td>

                                            <td class="text-end">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <button type="button"
                                                            class="btn btn-outline-warning"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editBadgeModal{{ $badge->id }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>

                                                    {{-- ✅ DELETE: real route url in data-url --}}
                                                    <button type="button"
                                                            class="btn btn-outline-danger delete-badge-btn"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#deleteBadgeModal"
                                                            data-title="{{ $badge->title }}"
                                                            data-url="{{ route('badges.destroy', $badge->id) }}">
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

<!-- Create Badge Modal -->
<div class="modal fade" id="createBadgeModal" tabindex="-1" aria-labelledby="createBadgeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-semibold" id="createBadgeModalLabel">
                    <i class="fas fa-plus-circle text-primary me-2"></i>Create New Badge
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="createBadgeForm" action="{{ route('badges.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="create_title" class="form-label fw-medium">Title <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('title') is-invalid @enderror"
                               id="create_title"
                               name="title"
                               value="{{ old('title') }}"
                               placeholder="Enter badge title"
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
                        <div class="form-text">Allowed formats: JPG, JPEG, PNG. Maximum size: 2MB</div>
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
                        <i class="fas fa-save me-1"></i>Create Badge
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Badge Modals -->
@foreach($badges as $badge)
<div class="modal fade" id="editBadgeModal{{ $badge->id }}" tabindex="-1" aria-labelledby="editBadgeModalLabel{{ $badge->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-semibold" id="editBadgeModalLabel{{ $badge->id }}">
                    <i class="fas fa-edit text-warning me-2"></i>Edit Badge
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('badges.update', $badge->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_title{{ $badge->id }}" class="form-label fw-medium">Title <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('title') is-invalid @enderror"
                               id="edit_title{{ $badge->id }}"
                               name="title"
                               value="{{ old('title', $badge->title) }}"
                               placeholder="Enter badge title"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Current Image</label>
                        <div class="border rounded p-3 text-center mb-3">
                            @if($badge->image && file_exists(public_path($badge->image)))
                                <img src="{{ asset($badge->image) }}"
                                     alt="{{ $badge->title }}"
                                     class="img-fluid rounded" style="max-height: 150px;">
                            @else
                                <div class="py-3">
                                    <i class="fas fa-image fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-0">No image available</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_image{{ $badge->id }}" class="form-label fw-medium">Update Image (Optional)</label>
                        <input type="file"
                               class="form-control @error('image') is-invalid @enderror"
                               id="edit_image{{ $badge->id }}"
                               name="image"
                               accept=".jpg,.jpeg,.png">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Leave empty to keep current image. Allowed formats: JPG, JPEG, PNG. Max: 2MB</div>
                    </div>

                    <div class="mb-3 image-preview-container-{{ $badge->id }}" style="display: none;">
                        <label class="form-label fw-medium">New Image Preview</label>
                        <div class="border rounded p-3 text-center">
                            <img id="newImagePreview{{ $badge->id }}" src="" alt="New image preview"
                                 class="img-fluid rounded" style="max-height: 150px;">
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning text-white">
                        <i class="fas fa-save me-1"></i>Update Badge
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Delete Badge Modal -->
<div class="modal fade" id="deleteBadgeModal" tabindex="-1" aria-labelledby="deleteBadgeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-semibold text-danger" id="deleteBadgeModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="fas fa-trash-alt fa-3x text-danger opacity-75 mb-3"></i>
                    <h6 class="fw-semibold mb-2">Are you sure you want to delete this badge?</h6>
                    <p class="text-muted mb-0">Badge: <span id="deleteBadgeTitle" class="fw-medium text-dark"></span></p>
                    <div class="alert alert-danger mt-3">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        <strong>Warning:</strong> This action cannot be undone.
                    </div>
                </div>
            </div>

            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>

                <form id="deleteBadgeForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Delete Badge
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .card { border-radius: 0.75rem; }
    .modal-content { border-radius: 1rem; }
    .btn-group .btn { border-radius: 0.375rem !important; }
    .object-fit-cover { object-fit: cover; }
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #6c757d;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Image preview for create
    const createImageInput = document.getElementById('create_image');
    const imagePreview = document.getElementById('imagePreview');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');

    if (createImageInput) {
        createImageInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imagePreview.src = e.target.result;
                    imagePreviewContainer.style.display = 'block';
                };
                reader.readAsDataURL(this.files[0]);
            } else {
                imagePreviewContainer.style.display = 'none';
            }
        });
    }

    // Edit previews
    @foreach($badges as $badge)
        const editInput{{ $badge->id }} = document.getElementById('edit_image{{ $badge->id }}');
        const preview{{ $badge->id }} = document.getElementById('newImagePreview{{ $badge->id }}');
        const wrap{{ $badge->id }} = document.querySelector('.image-preview-container-{{ $badge->id }}');

        if (editInput{{ $badge->id }}) {
            editInput{{ $badge->id }}.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        preview{{ $badge->id }}.src = e.target.result;
                        wrap{{ $badge->id }}.style.display = 'block';
                    };
                    reader.readAsDataURL(this.files[0]);
                } else {
                    wrap{{ $badge->id }}.style.display = 'none';
                }
            });
        }
    @endforeach

    // ✅ DELETE: set correct action from real route URL
    const deleteForm = document.getElementById('deleteBadgeForm');
    const deleteTitle = document.getElementById('deleteBadgeTitle');

    document.querySelectorAll('.delete-badge-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            deleteTitle.textContent = this.dataset.title;
            deleteForm.action = this.dataset.url; // ✅ /badges/{id}
        });
    });
});
</script>
@endsection
