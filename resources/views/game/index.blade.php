@extends('layouts.admin')

@section('title', 'Games Management')

@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-lg rounded-3 overflow-hidden">
                <div class="card-header bg-gradient-primary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0 fw-bold">
                                <i class="fas fa-gamepad me-2"></i>Games Management
                            </h5>
                            <p class="mb-0 opacity-75">Manage all games in your system</p>
                        </div>
                        <button type="button" class="btn btn-light btn-lg shadow-sm" data-bs-toggle="modal" data-bs-target="#createGameModal">
                            <i class="fas fa-plus-circle me-2"></i> Add New Game
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($games->isEmpty())
                    <div class="text-center py-5">
                        <div class="py-5">
                            <i class="fas fa-gamepad fa-4x text-muted opacity-50 mb-4"></i>
                            <h4 class="text-muted fw-normal">No games found</h4>
                            <p class="text-muted mb-4">Start by adding your first game to the platform</p>
                            <button type="button" class="btn btn-primary btn-lg px-4" data-bs-toggle="modal" data-bs-target="#createGameModal">
                                <i class="fas fa-plus me-2"></i> Create First Game
                            </button>
                        </div>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead >
                                <tr>
                                    <th class="text-center" width="80">Image</th>
                                    <th>Game Name</th>
                                    <th>Game Link</th>
                                    <th class="text-center" width="120">Min Win</th>
                                    <th class="text-center" width="120">Max Win</th>
                                    <th class="text-center" width="150">Created Date</th>
                                    <th class="text-center" width="150">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($games as $game)
                                <tr class="border-bottom">
                                    <!-- Image Column -->
                                    <td class="text-center">
                                        <div class="position-relative mx-auto" style="width: 60px; height: 60px;">
                                            @if($game->image && file_exists(public_path($game->image)))
                                            <img src="{{ asset($game->image) }}" 
                                                 alt="{{ $game->game_name }}" 
                                                 class="rounded-3 border shadow-sm object-fit-cover w-100 h-100">
                                            @else
                                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center w-100 h-100 border">
                                                <i class="fas fa-gamepad text-muted"></i>
                                            </div>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    <!-- Game Name Column -->
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold text-dark">{{ $game->game_name }}</span>
                                            <small class="text-muted">ID: #{{ $game->id }}</small>
                                        </div>
                                    </td>
                                    
                                    <!-- Game Link Column -->
                                    <td>
                                        <a href="{{ $game->game_link }}" target="_blank" class="text-decoration-none">
                                            <i class="fas fa-link text-primary me-2"></i>
                                            <span class="text-truncate d-inline-block" style="max-width: 200px;">{{ $game->game_link }}</span>
                                        </a>
                                    </td>
                                    
                                    <!-- Minimum Win Column -->
                                    <td class="text-center">
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2">
                                            {{ $game->minimum_win }}
                                        </span>
                                    </td>
                                    
                                    <!-- Maximum Win Column -->
                                    <td class="text-center">
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2">
                                            {{ $game->max_win }}
                                        </span>
                                    </td>
                                    
                                    <!-- Created Date Column -->
                                    <td class="text-center">
                                        <div class="d-flex flex-column">
                                            <small class="fw-medium">{{ $game->created_at->format('M d, Y') }}</small>
                                            <small class="text-muted">{{ $game->created_at->format('h:i A') }}</small>
                                        </div>
                                    </td>
                                    
                                    <!-- Actions Column -->
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center">
                                            <button type="button" 
                                                    class="btn btn-outline-primary btn-sm me-2 px-3 edit-game-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editGameModal{{ $game->id }}">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-outline-danger btn-sm px-3 delete-game-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteGameModal"
                                                    data-id="{{ $game->id }}"
                                                    data-title="{{ $game->game_name }}">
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

<!-- Create Game Modal -->
<div class="modal fade" id="createGameModal" tabindex="-1" aria-labelledby="createGameModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-gradient-primary text-white rounded-top-3 py-4">
                <h5 class="modal-title fw-bold" id="createGameModalLabel">
                    <i class="fas fa-plus-circle me-2"></i>Create New Game
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createGameForm" action="{{ route('games.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="form-group">
                                <label for="create_game_name" class="form-label fw-semibold">
                                    <i class="fas fa-gamepad text-primary me-2"></i>Game Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('game_name') is-invalid @enderror" 
                                       id="create_game_name" 
                                       name="game_name" 
                                       value="{{ old('game_name') }}" 
                                       placeholder="Enter game name" 
                                       required>
                                @error('game_name')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="form-group">
                                <label for="create_game_link" class="form-label fw-semibold">
                                    <i class="fas fa-link text-primary me-2"></i>Game Link <span class="text-danger">*</span>
                                </label>
                                <input type="url" 
                                       class="form-control form-control-lg @error('game_link') is-invalid @enderror" 
                                       id="create_game_link" 
                                       name="game_link" 
                                       value="{{ old('game_link') }}" 
                                       placeholder="https://example.com/game" 
                                       required>
                                @error('game_link')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="form-group">
                                <label for="create_minimum_win" class="form-label fw-semibold">
                                    <i class="fas fa-arrow-down text-warning me-2"></i>Minimum Win <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('minimum_win') is-invalid @enderror" 
                                       id="create_minimum_win" 
                                       name="minimum_win" 
                                       value="{{ old('minimum_win') }}" 
                                       placeholder="Minimum win amount" 
                                       required>
                                @error('minimum_win')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="form-group">
                                <label for="create_max_win" class="form-label fw-semibold">
                                    <i class="fas fa-arrow-up text-success me-2"></i>Maximum Win <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('max_win') is-invalid @enderror" 
                                       id="create_max_win" 
                                       name="max_win" 
                                       value="{{ old('max_win') }}" 
                                       placeholder="Maximum win amount" 
                                       required>
                                @error('max_win')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-12 mb-4">
                            <div class="form-group">
                                <label for="create_image" class="form-label fw-semibold">
                                    <i class="fas fa-image text-primary me-2"></i>Game Image <span class="text-danger">*</span>
                                </label>
                                <div class="border-dashed rounded-3 p-4 text-center bg-light @error('image') border-danger @enderror" 
                                     style="border: 2px dashed #dee2e6; cursor: pointer;" 
                                     onclick="document.getElementById('create_image').click()">
                                    <input type="file" 
                                           class="d-none" 
                                           id="create_image" 
                                           name="image" 
                                           accept=".jpg,.jpeg,.png"
                                           required
                                           onchange="previewCreateImage(event)">
                                    <div id="createImagePreviewArea">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                        <h6 class="text-muted">Click to upload image</h6>
                                        <p class="text-muted small mb-0">Supported formats: JPG, JPEG, PNG</p>
                                        <p class="text-muted small">Maximum size: 2MB</p>
                                    </div>
                                    <img id="createImagePreview" class="img-fluid rounded-3 d-none" style="max-height: 200px;">
                                </div>
                                @error('image')
                                    <div class="invalid-feedback d-block d-flex align-items-center mt-2">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light rounded-bottom-3 py-3 px-4">
                    <button type="button" class="btn btn-lg btn-light px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-lg btn-primary px-4">
                        <i class="fas fa-save me-2"></i>Create Game
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Game Modals -->
@foreach($games as $game)
<div class="modal fade" id="editGameModal{{ $game->id }}" tabindex="-1" aria-labelledby="editGameModalLabel{{ $game->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-gradient-warning text-white rounded-top-3 py-4">
                <h5 class="modal-title fw-bold" id="editGameModalLabel{{ $game->id }}">
                    <i class="fas fa-edit me-2"></i>Edit Game
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('games.update', $game->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="form-group">
                                <label for="edit_game_name{{ $game->id }}" class="form-label fw-semibold">
                                    <i class="fas fa-gamepad text-primary me-2"></i>Game Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('game_name') is-invalid @enderror" 
                                       id="edit_game_name{{ $game->id }}" 
                                       name="game_name" 
                                       value="{{ old('game_name', $game->game_name) }}" 
                                       placeholder="Enter game name" 
                                       required>
                                @error('game_name')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="form-group">
                                <label for="edit_game_link{{ $game->id }}" class="form-label fw-semibold">
                                    <i class="fas fa-link text-primary me-2"></i>Game Link <span class="text-danger">*</span>
                                </label>
                                <input type="url" 
                                       class="form-control form-control-lg @error('game_link') is-invalid @enderror" 
                                       id="edit_game_link{{ $game->id }}" 
                                       name="game_link" 
                                       value="{{ old('game_link', $game->game_link) }}" 
                                       placeholder="https://example.com/game" 
                                       required>
                                @error('game_link')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="form-group">
                                <label for="edit_minimum_win{{ $game->id }}" class="form-label fw-semibold">
                                    <i class="fas fa-arrow-down text-warning me-2"></i>Minimum Win <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('minimum_win') is-invalid @enderror" 
                                       id="edit_minimum_win{{ $game->id }}" 
                                       name="minimum_win" 
                                       value="{{ old('minimum_win', $game->minimum_win) }}" 
                                       placeholder="Minimum win amount" 
                                       required>
                                @error('minimum_win')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="form-group">
                                <label for="edit_max_win{{ $game->id }}" class="form-label fw-semibold">
                                    <i class="fas fa-arrow-up text-success me-2"></i>Maximum Win <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('max_win') is-invalid @enderror" 
                                       id="edit_max_win{{ $game->id }}" 
                                       name="max_win" 
                                       value="{{ old('max_win', $game->max_win) }}" 
                                       placeholder="Maximum win amount" 
                                       required>
                                @error('max_win')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-12 mb-4">
                            <div class="form-group">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-image text-primary me-2"></i>Current Image
                                </label>
                                <div class="border rounded-3 p-3 text-center bg-light">
                                    @if($game->image && file_exists(public_path($game->image)))
                                        <img src="{{ asset($game->image) }}" 
                                             alt="{{ $game->game_name }}" 
                                             class="img-fluid rounded-3 mb-2" style="max-height: 150px;">
                                        <div class="mt-2">
                                            <small class="text-muted">Current game image</small>
                                        </div>
                                    @else
                                        <div class="py-4">
                                            <i class="fas fa-image fa-3x text-muted mb-3"></i>
                                            <p class="text-muted mb-0">No image available</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 mb-4">
                            <div class="form-group">
                                <label for="edit_image{{ $game->id }}" class="form-label fw-semibold">
                                    <i class="fas fa-sync-alt text-warning me-2"></i>Update Image (Optional)
                                </label>
                                <div class="border-dashed rounded-3 p-4 text-center bg-light @error('image') border-danger @enderror" 
                                     style="border: 2px dashed #dee2e6; cursor: pointer;" 
                                     onclick="document.getElementById('edit_image{{ $game->id }}').click()">
                                    <input type="file" 
                                           class="d-none" 
                                           id="edit_image{{ $game->id }}" 
                                           name="image" 
                                           accept=".jpg,.jpeg,.png"
                                           onchange="previewEditImage(event, {{ $game->id }})">
                                    <div id="editImagePreviewArea{{ $game->id }}">
                                        <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                        <h6 class="text-muted">Click to update image</h6>
                                        <p class="text-muted small mb-0">Leave empty to keep current image</p>
                                        <p class="text-muted small">Supported formats: JPG, JPEG, PNG (Max: 2MB)</p>
                                    </div>
                                    <img id="editImagePreview{{ $game->id }}" class="img-fluid rounded-3 d-none" style="max-height: 150px;">
                                </div>
                                @error('image')
                                    <div class="invalid-feedback d-block d-flex align-items-center mt-2">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light rounded-bottom-3 py-3 px-4">
                    <button type="button" class="btn btn-lg btn-light px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-lg btn-warning text-white px-4">
                        <i class="fas fa-save me-2"></i>Update Game
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Delete Game Modal -->
<div class="modal fade" id="deleteGameModal" tabindex="-1" aria-labelledby="deleteGameModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-gradient-danger text-white rounded-top-3 py-4">
                <h5 class="modal-title fw-bold" id="deleteGameModalLabel">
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
                        <h5 class="fw-bold mb-2">Delete Game?</h5>
                        <p class="text-muted mb-3">Are you sure you want to delete the game:</p>
                        <div class="alert alert-danger border-danger bg-danger bg-opacity-10 mb-4">
                            <h6 class="fw-bold mb-0" id="deleteGameTitle"></h6>
                        </div>
                        <div class="alert alert-warning border-warning bg-warning bg-opacity-10">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>Warning:</strong> This action will permanently delete the game and its image. This cannot be undone.
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-light rounded-bottom-3 py-3 px-4">
                <button type="button" class="btn btn-lg btn-light px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <form id="deleteGameForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-lg btn-danger px-4">
                        <i class="fas fa-trash me-2"></i>Delete Game
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 1rem !important;
        overflow: hidden;
    }
    .modal-content {
        border-radius: 1rem !important;
    }
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    }
    .bg-gradient-warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
    }
    .bg-gradient-danger {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
    }
    .object-fit-cover {
        object-fit: cover;
    }
    .border-dashed {
        border-style: dashed !important;
    }
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #212529;
    }
    .btn-outline-primary:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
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

<script>
    function previewCreateImage(event) {
        const input = event.target;
        const previewArea = document.getElementById('createImagePreviewArea');
        const previewImage = document.getElementById('createImagePreview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewArea.classList.add('d-none');
                previewImage.src = e.target.result;
                previewImage.classList.remove('d-none');
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            previewArea.classList.remove('d-none');
            previewImage.classList.add('d-none');
        }
    }

    function previewEditImage(event, gameId) {
        const input = event.target;
        const previewArea = document.getElementById('editImagePreviewArea' + gameId);
        const previewImage = document.getElementById('editImagePreview' + gameId);
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewArea.classList.add('d-none');
                previewImage.src = e.target.result;
                previewImage.classList.remove('d-none');
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            previewArea.classList.remove('d-none');
            previewImage.classList.add('d-none');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Delete game button click handler
        document.querySelectorAll('.delete-game-btn').forEach(button => {
            button.addEventListener('click', function() {
                const gameId = this.dataset.id;
                const gameTitle = this.dataset.title;
                
                document.getElementById('deleteGameTitle').textContent = gameTitle;
                
                const form = document.getElementById('deleteGameForm');
                form.action = `/games/${gameId}`;
            });
        });

        // Reset create modal when closed
        const createModal = document.getElementById('createGameModal');
        if (createModal) {
            createModal.addEventListener('hidden.bs.modal', function() {
                document.getElementById('createGameForm').reset();
                
                // Reset image preview
                const previewArea = document.getElementById('createImagePreviewArea');
                const previewImage = document.getElementById('createImagePreview');
                previewArea.classList.remove('d-none');
                previewImage.classList.add('d-none');
                
                // Clear validation errors
                const invalidElements = this.querySelectorAll('.is-invalid');
                invalidElements.forEach(el => {
                    el.classList.remove('is-invalid');
                });
            });
        }

        // Reset edit modals when closed
        @foreach($games as $game)
        const editModalElement{{ $game->id }} = document.getElementById('editGameModal{{ $game->id }}');
        if (editModalElement{{ $game->id }}) {
            editModalElement{{ $game->id }}.addEventListener('hidden.bs.modal', function() {
                // Reset image preview
                const previewArea = this.querySelector('#editImagePreviewArea{{ $game->id }}');
                const previewImage = this.querySelector('#editImagePreview{{ $game->id }}');
                if (previewArea && previewImage) {
                    previewArea.classList.remove('d-none');
                    previewImage.classList.add('d-none');
                }
                
                // Reset file input
                const fileInput = this.querySelector('#edit_image{{ $game->id }}');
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