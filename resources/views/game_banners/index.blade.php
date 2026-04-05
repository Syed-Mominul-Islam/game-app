@extends('layouts.admin')

@section('title', 'Game Banners')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                   <h1 class="h3 mb-0">Game Announcement Banner</h1> 

                    <p>Manage your gift announcement banner</p>
                </div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createBannerModal">
                    <i class="bi bi-plus-circle me-1"></i> Add New Banner
                </button>
            </div>
        </div>
    </div>

   
    <!-- Data Table Section -->
    <div class="card">
        <div class="card-body">
            @if($banners->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-controller fs-1 text-muted mb-3"></i>
                <h4 class="text-muted">No Game Banners Found</h4>
                <p class="text-muted">Click the "Add New Banner" button to create your first game banner.</p>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="">
                        <tr>
                            <th width="50">#</th>
                            <th width="150">Preview</th>
                            <th>Link URL</th>
                            <th width="120">Status</th>
                            <th width="150">Created By</th>
                            <th width="150">Created At</th>
                            <th width="100">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($banners as $banner)
                        <tr>
                            <td>{{ $loop->iteration + ($banners->currentPage() - 1) * $banners->perPage() }}</td>
                            <td>
                                <a href="{{ asset($banner->image) }}" target="_blank">
                                    <img src="{{ asset($banner->image) }}" alt="Game Banner" 
                                         class="img-thumbnail" 
                                         style="width: 120px; height: 60px; object-fit: cover;">
                                </a>
                            </td>
                            <td>
                                @if($banner->link_url)
                                <a href="{{ $banner->link_url }}" target="_blank" class="text-decoration-none">
                                    {{ Str::limit($banner->link_url, 50) }}
                                    <i class="bi bi-box-arrow-up-right ms-1"></i>
                                </a>
                                @else
                                <span class="text-muted">No Link</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $banner->status == 'active' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($banner->status) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-info">Admin</span>
                            </td>
                            <td>{{ $banner->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('game-banners.show', $banner->id) }}" class="btn btn-outline-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-primary edit-banner"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editBannerModal"
                                            data-id="{{ $banner->id }}"
                                            data-link-url="{{ $banner->link_url ?? '' }}"
                                            data-status="{{ $banner->status }}">
                                         <i class="fas fa-pencil-alt"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger delete-banner"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteBannerModal"
                                            data-id="{{ $banner->id }}">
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
            <div class="row mt-3">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            Showing {{ $banners->firstItem() }} to {{ $banners->lastItem() }} of {{ $banners->total() }} entries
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
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('game-banners.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="createBannerModalLabel">Add New Game Banner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($errors->any() && old('_token') && !old('_method'))
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    
                    <div class="mb-3">
                        <label for="link_url" class="form-label">Link URL (Optional)</label>
                        <input type="url" class="form-control" id="link_url" name="link_url" 
                               placeholder="https://example.com" value="{{ old('link_url') }}">
                        <small class="text-muted">Maximum 100 characters</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="deactivated" {{ old('status') == 'deactivated' ? 'selected' : '' }}>Deactivated</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Banner Image <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="image" name="image" 
                               accept="image/jpeg,image/png,image/webp" required>
                        <small class="text-muted">Max size: 2MB, Formats: JPG, JPEG, PNG, WebP</small>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <small>Game banners are promotional images for featured games.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload Banner</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Banner Modal -->
<div class="modal fade" id="editBannerModal" tabindex="-1" aria-labelledby="editBannerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editBannerForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editBannerModalLabel">Edit Game Banner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($errors->any() && old('_method') == 'PUT')
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    
                    <input type="hidden" id="edit_id" name="id" value="{{ old('id') }}">
                    
                    <div class="mb-3">
                        <label for="edit_link_url" class="form-label">Link URL (Optional)</label>
                        <input type="url" class="form-control" id="edit_link_url" name="link_url" 
                               value="{{ old('link_url') }}">
                        <small class="text-muted">Maximum 100 characters</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_status" name="status" required>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="deactivated" {{ old('status') == 'deactivated' ? 'selected' : '' }}>Deactivated</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_image" class="form-label">Update Banner Image</label>
                        <input type="file" class="form-control" id="edit_image" name="image" 
                               accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <small>Note: Uploading a new image will replace the existing one.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Banner</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Banner Modal -->
<div class="modal fade" id="deleteBannerModal" tabindex="-1" aria-labelledby="deleteBannerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteBannerModalLabel">Delete Game Banner</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-exclamation-triangle fs-1 text-danger"></i>
                </div>
                <h6 class="text-center">Are you sure you want to delete this game banner?</h6>
                <p class="text-center text-muted">This action cannot be undone. The banner image will be permanently deleted from the server.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteBannerForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Banner</button>
                </form>
            </div>
        </div>
    </div>
</div>



<script>
    $(document).ready(function() {
        // Edit modal - populate data
        $('.edit-banner').click(function() {
            const id = $(this).data('id');
            const linkUrl = $(this).data('link-url');
            const status = $(this).data('status');
            
            $('#edit_id').val(id);
            $('#edit_link_url').val(linkUrl);
            $('#edit_status').val(status);
            
            // Set form action
            $('#editBannerForm').attr('action', `/game-banners/${id}`);
        });

        // Delete modal
        $('.delete-banner').click(function() {
            const id = $(this).data('id');
            $('#deleteBannerForm').attr('action', `/game-banners/${id}`);
        });

        // Clear form errors when modal is closed
        $('.modal').on('hidden.bs.modal', function() {
            $('.alert-danger', this).remove();
        });

        // Show create modal with validation errors
        @if($errors->any() && old('_token') && !old('_method'))
        $(document).ready(function() {
            $('#createBannerModal').modal('show');
        });
        @endif

        // Show edit modal with validation errors (if edit form was submitted)
        @if($errors->any() && old('_method') == 'PUT')
        $(document).ready(function() {
            $('#editBannerModal').modal('show');
            
            // Populate edit form with old data
            $('#edit_id').val('{{ old("id") }}');
            $('#edit_link_url').val('{{ old("link_url") }}');
            $('#edit_status').val('{{ old("status") }}');
        });
        @endif
    });
</script>
@endsection