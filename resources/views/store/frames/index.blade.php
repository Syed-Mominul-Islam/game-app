@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <h1 class="h3 fw-bold text-gradient-primary mb-2">Frames Collection</h1>
            <p class="text-muted mb-0">Manage and organize your frame collection with ease</p>
        </div>

        <button class="btn btn-primary px-4 py-2 shadow-lg rounded-pill fw-medium"
                data-bs-toggle="modal"
                data-bs-target="#createFrameModal">
            <i class="fas fa-circle-plus me-2"></i> Create New Frame
        </button>
    </div>

    {{-- Grid --}}
    <div class="row g-4">
        @forelse($frames as $frame)
            @php
                $file = $frame->image ?? '';
                $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));

                $isImage = in_array($ext, ['jpg','jpeg','png','webp','bmp']);
                $isGif   = $ext === 'gif';
                $isSvga  = in_array($ext, ['svga','sgva']);
                $isVideo = in_array($ext, ['mp4','webm','ogg','mov','m4v']);
                $isAudio = in_array($ext, ['mp3','wav','ogg','m4a','aac']);
                $isPdf   = $ext === 'pdf';

                $status = $frame->status ?? 'active'; // enum('active','deactivated')
            @endphp

            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="card border-0 shadow-lg h-100 frame-card"
                     style="border-radius: 16px; overflow:hidden; transition: transform 0.3s ease, box-shadow 0.3s ease;">

                    {{-- Preview header --}}
                    <div class="position-relative" style="height: 160px; overflow: hidden;">
                        <div class="card-image-gradient"></div>

                        @if(!empty($file))
                            {{-- SVGA --}}
                            @if($isSvga)
                                <div id="frame-preview-{{ $frame->id }}"
                                     class="w-100 h-100 svga-preview-container"
                                     data-svga-url="{{ asset($file) }}"
                                     style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <div class="d-flex flex-column align-items-center justify-content-center h-100">
                                        <i class="fas fa-play-circle text-white fs-1 mb-2"></i>
                                        <span class="text-white small fw-medium">SVGA Animation</span>
                                    </div>
                                </div>

                            {{-- GIF --}}
                            @elseif($isGif)
                                <img src="{{ asset($file) }}"
                                     alt="{{ $frame->frame_name }}"
                                     class="w-100 h-100"
                                     style="object-fit: cover;">
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <span class="badge bg-info px-3 py-2 rounded-pill">
                                        <i class="fas fa-play me-1"></i>GIF
                                    </span>
                                </div>

                            {{-- IMAGE --}}
                            @elseif($isImage)
                                <img src="{{ asset($file) }}"
                                     alt="{{ $frame->frame_name }}"
                                     class="w-100 h-100"
                                     style="object-fit: cover;">

                            {{-- VIDEO --}}
                            @elseif($isVideo)
                                <video class="w-100 h-100"
                                       style="object-fit: cover;"
                                       muted
                                       loop
                                       playsinline
                                       preload="metadata">
                                    <source src="{{ asset($file) }}">
                                </video>
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <span class="badge bg-dark bg-opacity-75 px-3 py-2 rounded-pill">
                                        <i class="fas fa-film me-1"></i>VIDEO
                                    </span>
                                </div>

                            {{-- AUDIO --}}
                            @elseif($isAudio)
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light">
                                    <div class="text-center px-3">
                                        <i class="fas fa-music fs-1 text-secondary mb-2"></i>
                                        <div class="small text-muted text-truncate">{{ basename($file) }}</div>
                                    </div>
                                </div>

                            {{-- PDF --}}
                            @elseif($isPdf)
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light">
                                    <div class="text-center px-3">
                                        <i class="fas fa-file-pdf fs-1 text-danger mb-2"></i>
                                        <div class="small text-muted text-truncate">{{ basename($file) }}</div>
                                    </div>
                                </div>

                            {{-- OTHER --}}
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light">
                                    <div class="text-center px-3">
                                        <i class="fas fa-file fs-1 text-muted mb-2"></i>
                                        <div class="small text-muted">{{ strtoupper($ext ?: 'FILE') }}</div>
                                        <div class="small text-muted text-truncate">{{ basename($file) }}</div>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-gradient-secondary">
                                <i class="fas fa-square text-white fs-1"></i>
                            </div>
                        @endif

                        {{-- Premium Badge --}}
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-white text-primary px-3 py-2 fw-medium shadow-sm" style="border-radius: 20px;">
                                <i class="fas fa-crown me-1"></i>Premium
                            </span>
                        </div>

                        {{-- File Type Badge --}}
                        <div class="position-absolute bottom-0 start-0 m-3">
                            @if($isSvga)
                                <span class="badge bg-warning text-dark px-3 py-1" style="border-radius: 12px;">
                                    <i class="fas fa-play-circle me-1"></i>SVGA
                                </span>
                            @elseif($isGif)
                                <span class="badge bg-info text-white px-3 py-1" style="border-radius: 12px;">
                                    <i class="fas fa-play me-1"></i>GIF
                                </span>
                            @elseif($isImage)
                                <span class="badge bg-success text-white px-3 py-1" style="border-radius: 12px;">
                                    <i class="fas fa-image me-1"></i>IMAGE
                                </span>
                            @elseif($isVideo)
                                <span class="badge bg-dark bg-opacity-75 text-white px-3 py-1" style="border-radius: 12px;">
                                    <i class="fas fa-film me-1"></i>VIDEO
                                </span>
                            @elseif($isAudio)
                                <span class="badge bg-secondary text-white px-3 py-1" style="border-radius: 12px;">
                                    <i class="fas fa-music me-1"></i>AUDIO
                                </span>
                            @elseif($isPdf)
                                <span class="badge bg-danger text-white px-3 py-1" style="border-radius: 12px;">
                                    <i class="fas fa-file-pdf me-1"></i>PDF
                                </span>
                            @else
                                <span class="badge bg-dark bg-opacity-75 text-white px-3 py-1" style="border-radius: 12px;">
                                    <i class="fas fa-file me-1"></i>FILE
                                </span>
                            @endif
                        </div>

                        {{-- Status Badge --}}
                        <div class="position-absolute bottom-0 end-0 m-3">
                            @if($status === 'active')
                                <span class="badge bg-success text-white px-3 py-1" style="border-radius: 12px;">
                                    <i class="fas fa-check-circle me-1"></i>Active
                                </span>
                            @else
                                <span class="badge bg-secondary text-white px-3 py-1" style="border-radius: 12px;">
                                    <i class="fas fa-ban me-1"></i>Deactivated
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Body --}}
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3 text-dark">{{ $frame->frame_name }}</h5>

                        {{-- Price & Validity --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="text-center">
                                <div class="d-flex align-items-center justify-content-center mb-2">
                                    <div class="icon-wrapper bg-primary bg-opacity-10 p-2 rounded-circle me-2">
                                        <i class="fas fa-coins text-primary"></i>
                                    </div>
                                </div>
                                <div class="fw-bold text-dark fs-5">{{ $frame->coins }}</div>
                                <small class="text-muted">Coins</small>
                            </div>

                            <div class="vertical-divider"></div>

                            <div class="text-center">
                                <div class="d-flex align-items-center justify-content-center mb-2">
                                    <div class="icon-wrapper bg-success bg-opacity-10 p-2 rounded-circle me-2">
                                        <i class="far fa-calendar text-success"></i>
                                    </div>
                                </div>
                                <div class="fw-bold text-dark fs-5">{{ $frame->validity }}</div>
                                <small class="text-muted">{{ $frame->validity_type }}</small>
                            </div>
                        </div>

                        <div class="divider mb-4"></div>

                        {{-- Footer Actions --}}
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-flex align-items-center">
                                    <i class="fas fa-calendar-plus me-2"></i>
                                    Added {{ $frame->created_at->format('M d, Y') }}
                                </small>
                            </div>

                            <div class="d-flex gap-3">
                                {{-- Edit --}}
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary rounded-circle p-2 action-btn"
                                        title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editFrameModal"
                                        data-id="{{ $frame->id }}"
                                        data-frame_name="{{ $frame->frame_name }}"
                                        data-coins="{{ $frame->coins }}"
                                        data-validity_type="{{ $frame->validity_type }}"
                                        data-validity="{{ $frame->validity }}"
                                        data-image="{{ $frame->image }}"
                                        data-status="{{ $status }}">
                                    <i class="fas fa-pen-to-square"></i>
                                </button>

                                {{-- Delete --}}
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger rounded-circle p-2 action-btn"
                                        title="Delete"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteFrameModal"
                                        data-id="{{ $frame->id }}"
                                        data-name="{{ $frame->frame_name }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-6">
                        <div class="empty-state-icon mb-4">
                            <i class="fas fa-square text-muted fs-1"></i>
                        </div>
                        <h5 class="fw-bold text-muted mb-2">No frames available</h5>
                        <p class="text-muted mb-4">Start by creating your first frame</p>
                        <button class="btn btn-primary px-4 py-2 rounded-pill"
                                data-bs-toggle="modal"
                                data-bs-target="#createFrameModal">
                            <i class="fas fa-circle-plus me-2"></i>Create First Frame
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
<div class="modal fade" id="createFrameModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST" action="{{ route('frames.store') }}" enctype="multipart/form-data" id="createFrameForm">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-circle-plus text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-1">Create New Frame</h5>
                            <p class="text-muted small mb-0">Add details for your new frame</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-4">
                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-tag me-2 text-primary"></i>Frame Name
                        </label>
                        <input type="text"
                               name="frame_name"
                               class="form-control form-control-lg rounded-pill"
                               value="{{ old('frame_name') }}"
                               required
                               maxlength="30"
                               placeholder="Enter frame name">
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium mb-2">
                                <i class="fas fa-coins me-2 text-warning"></i>Coins
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-pill">
                                    <i class="fas fa-coins text-warning"></i>
                                </span>
                                <input type="number"
                                       name="coins"
                                       class="form-control rounded-pill border-start-0"
                                       value="{{ old('coins') }}"
                                       required
                                       min="0"
                                       placeholder="0">
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium mb-2">
                                <i class="far fa-calendar me-2 text-success"></i>Validity
                            </label>
                            <input type="number"
                                   name="validity"
                                   class="form-control rounded-pill"
                                   value="{{ old('validity') }}"
                                   required
                                   min="1"
                                   placeholder="30">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium mb-2">
                                <i class="far fa-clock me-2 text-secondary"></i>Validity Type
                            </label>
                            <select name="validity_type" class="form-select rounded-pill" required>
                                <option value="">Select Type</option>
                                <option value="Days"  {{ old('validity_type')=='Days' ? 'selected' : '' }}>Days</option>
                                <option value="Weeks" {{ old('validity_type')=='Weeks' ? 'selected' : '' }}>Weeks</option>
                                <option value="Months"{{ old('validity_type')=='Months' ? 'selected' : '' }}>Months</option>
                                <option value="Years" {{ old('validity_type')=='Years' ? 'selected' : '' }}>Years</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="far fa-image me-2 text-purple"></i>Frame File
                        </label>
                        <div class="file-upload-area border-dashed rounded-4 p-4 text-center">
                            <i class="fas fa-cloud-arrow-up fs-1 text-muted mb-3"></i>
                            <input type="file"
                                   name="image"
                                   id="createFrameImageInput"
                                   class="d-none"
                                   accept=".jpg,.jpeg,.png,.gif,.webp,.bmp,.svga,.sgva,.mp4,.webm,.ogg,.mov,.m4v,.mp3,.wav,.m4a,.aac,.pdf"
                                   required>
                            <button type="button"
                                    class="btn btn-outline-primary rounded-pill px-4 mb-2"
                                    onclick="document.getElementById('createFrameImageInput').click()">
                                <i class="fas fa-upload me-2"></i>Upload
                            </button>
                            <p class="text-muted small mb-0" id="createFrameFileName">No file selected</p>
                            <p class="text-muted small mt-2">Supports: Image/GIF/SVGA/Video/Audio/PDF</p>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="far fa-circle-xmark me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="far fa-circle-check me-2"></i>Create Frame
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================
    EDIT MODAL (STATUS added)
========================= --}}
<div class="modal fade" id="editFrameModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST" id="editFrameForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-pen-to-square text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-1">Edit Frame</h5>
                            <p class="text-muted small mb-0">Update frame details</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-4">
                    <input type="hidden" id="edit_frame_id">

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-tag me-2 text-primary"></i>Frame Name
                        </label>
                        <input type="text"
                               name="frame_name"
                               id="edit_frame_name"
                               class="form-control form-control-lg rounded-pill"
                               required
                               maxlength="30">
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium mb-2">
                                <i class="fas fa-coins me-2 text-warning"></i>Coins
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-pill">
                                    <i class="fas fa-coins text-warning"></i>
                                </span>
                                <input type="number"
                                       name="coins"
                                       id="edit_frame_coins"
                                       class="form-control rounded-pill border-start-0"
                                       required
                                       min="0">
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium mb-2">
                                <i class="far fa-calendar me-2 text-success"></i>Validity
                            </label>
                            <input type="number"
                                   name="validity"
                                   id="edit_frame_validity"
                                   class="form-control rounded-pill"
                                   required
                                   min="1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium mb-2">
                                <i class="far fa-clock me-2 text-secondary"></i>Validity Type
                            </label>
                            <select name="validity_type" id="edit_frame_validity_type" class="form-select rounded-pill" required>
                                <option value="Days">Days</option>
                                <option value="Weeks">Weeks</option>
                                <option value="Months">Months</option>
                                <option value="Years">Years</option>
                            </select>
                        </div>
                    </div>

                    {{-- STATUS (enum: active, deactivated) --}}
                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-toggle-on me-2 text-success"></i>Status
                        </label>
                        <select name="status" id="edit_frame_status" class="form-select rounded-pill" required>
                            <option value="active">Active</option>
                            <option value="deactivated">Deactivated</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-sync-alt me-2 text-info"></i>Change File (Optional)
                        </label>
                        <div class="file-upload-area border-dashed rounded-4 p-3 text-center">
                            <input type="file"
                                   name="image"
                                   id="editFrameImageInput"
                                   class="d-none"
                                   accept=".jpg,.jpeg,.png,.gif,.webp,.bmp,.svga,.sgva,.mp4,.webm,.ogg,.mov,.m4v,.mp3,.wav,.m4a,.aac,.pdf">
                            <button type="button"
                                    class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                                    onclick="document.getElementById('editFrameImageInput').click()">
                                <i class="fas fa-upload me-2"></i>Upload New
                            </button>
                            <p class="text-muted small mb-0 mt-2" id="editFrameFileName">No file selected</p>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="far fa-circle-xmark me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="far fa-circle-check me-2"></i>Update Frame
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================
    DELETE MODAL
========================= --}}
<div class="modal fade" id="deleteFrameModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST" id="deleteFrameForm">
                @csrf
                @method('DELETE')

                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-danger bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-triangle-exclamation text-danger fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-danger mb-1">Delete Frame</h5>
                            <p class="text-muted small mb-0">This action cannot be undone</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body py-4">
                    <p class="mb-3">
                        Are you sure you want to delete
                        <span class="fw-bold text-danger" id="deleteFrameName"></span>?
                    </p>
                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 p-3 rounded-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                            <small class="fw-medium">All associated data will be permanently removed</small>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="far fa-circle-xmark me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4">
                        <i class="fas fa-trash me-2"></i>Delete Frame
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .frame-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
    }
    .frame-card:hover img { transform: scale(1.05); }

    .card-image-gradient {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.3));
        z-index: 1;
        pointer-events: none;
    }

    .bg-gradient-secondary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .vertical-divider {
        width: 1px;
        height: 40px;
        background: linear-gradient(to bottom, transparent, #dee2e6, transparent);
    }

    .divider {
        height: 1px;
        background: linear-gradient(to right, transparent, #dee2e6, transparent);
    }

    .icon-wrapper {
        width: 40px; height: 40px;
        display: flex; align-items: center; justify-content: center;
    }

    .action-btn {
        width: 40px; height: 40px;
        display: flex; align-items: center; justify-content: center;
        transition: all 0.3s ease;
    }
    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .modal-icon {
        width: 60px; height: 60px;
        display: flex; align-items: center; justify-content: center;
    }

    .file-upload-area {
        border: 2px dashed #dee2e6;
        background: #f8f9fa;
        transition: all 0.3s ease;
    }
    .file-upload-area:hover {
        border-color: #0d6efd;
        background: #e9ecef;
    }
    .border-dashed { border-style: dashed !important; }

    .text-gradient-primary {
        background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .rounded-4 { border-radius: 1rem !important; }

    .empty-state-icon {
        width: 80px; height: 80px;
        background: #f8f9fa;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto;
    }

    .form-control-lg { padding: 0.75rem 1.5rem; }
    .input-group-text { padding: 0.75rem 1rem; }

    .svga-preview-container {
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: default;
        transition: all 0.3s ease;
    }
    .svga-preview-container:hover { opacity: 0.95; transform: scale(1.01); }
</style>

{{-- SVGA Library --}}
<script src="https://unpkg.com/svga/dist/index.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Autoplay SVGA on hover inside cards
    document.querySelectorAll('.svga-preview-container').forEach(container => {

        container.addEventListener('mouseenter', async function() {
            const url = this.getAttribute('data-svga-url');
            if (!url) return;

            try {
                this.innerHTML = '';
                const canvas = document.createElement('canvas');
                canvas.width = this.offsetWidth;
                canvas.height = this.offsetHeight;
                canvas.style.width = '100%';
                canvas.style.height = '100%';
                this.appendChild(canvas);

                const { Parser, Player } = SVGA;
                const parser = new Parser();
                const svga = await parser.load(url);

                const player = new Player(canvas);
                await player.mount(svga);
                player.start();

                this._svgaPlayer = player;
            } catch (e) {
                this.innerHTML = `
                    <div class="d-flex flex-column align-items-center justify-content-center h-100">
                        <i class="fas fa-exclamation-triangle text-white fs-1 mb-2"></i>
                        <span class="text-white small fw-medium">Load Error</span>
                    </div>
                `;
            }
        });

        container.addEventListener('mouseleave', function() {
            if (this._svgaPlayer) {
                this._svgaPlayer.clear();
                this._svgaPlayer = null;
            }
            this.innerHTML = `
                <div class="d-flex flex-column align-items-center justify-content-center h-100">
                    <i class="fas fa-play-circle text-white fs-1 mb-2"></i>
                    <span class="text-white small fw-medium">SVGA Animation</span>
                </div>
            `;
        });
    });

    // Try autoplay videos in cards
    document.querySelectorAll('video').forEach(v => {
        v.play().catch(()=>{});
    });

    // Delete modal fill
    const deleteModal = document.getElementById('deleteFrameModal');
    deleteModal?.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');

        document.getElementById('deleteFrameName').textContent = name ?? '';
        document.getElementById('deleteFrameForm').action = "{{ url('frames') }}/" + id;
    });

    // Edit modal fill (STATUS included)
    const editModal = document.getElementById('editFrameModal');
    editModal?.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;

        const id = btn.getAttribute('data-id');
        const frame_name = btn.getAttribute('data-frame_name');
        const coins = btn.getAttribute('data-coins');
        const validity = btn.getAttribute('data-validity');
        const validity_type = btn.getAttribute('data-validity_type');
        const status = btn.getAttribute('data-status');

        document.getElementById('editFrameForm').action = "{{ url('frames') }}/" + id;

        document.getElementById('edit_frame_id').value = id;
        document.getElementById('edit_frame_name').value = frame_name ?? '';
        document.getElementById('edit_frame_coins').value = coins ?? '';
        document.getElementById('edit_frame_validity').value = validity ?? '';
        document.getElementById('edit_frame_validity_type').value = validity_type ?? 'Days';
        document.getElementById('edit_frame_status').value = status ?? 'active';

        const editFileName = document.getElementById('editFrameFileName');
        const editInput = document.getElementById('editFrameImageInput');
        if (editFileName) editFileName.textContent = 'No file selected';
        if (editInput) editInput.value = '';
    });

    // Create modal file name
    const createInput = document.getElementById('createFrameImageInput');
    const createName = document.getElementById('createFrameFileName');
    if (createInput) {
        createInput.addEventListener('change', function(e){
            const f = e.target.files[0];
            if (createName) createName.textContent = f ? f.name : 'No file selected';
        });
    }

    // Edit modal file name
    const editInput = document.getElementById('editFrameImageInput');
    const editName = document.getElementById('editFrameFileName');
    if (editInput) {
        editInput.addEventListener('change', function(e){
            const f = e.target.files[0];
            if (editName) editName.textContent = f ? f.name : 'No file selected';
        });
    }
});
</script>
@endsection
