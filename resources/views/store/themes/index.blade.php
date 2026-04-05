@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <h1 class="h3 fw-bold text-gradient-primary mb-2">Themes Collection</h1>
            <p class="text-muted mb-0">Manage and organize your theme collection with ease</p>
        </div>

        <button class="btn btn-primary px-4 py-2 shadow-lg rounded-pill fw-medium"
                data-bs-toggle="modal"
                data-bs-target="#createThemeModal">
            <i class="fas fa-circle-plus me-2"></i> Create New Theme
        </button>
    </div>

    {{-- Grid --}}
    <div class="row g-4">
        @forelse($themes as $theme)
            @php
                $file = $theme->image ?? '';
                $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                $isSvga = in_array($ext, ['svga','sgva']);
                $isImage = in_array($ext, ['jpg','jpeg','png','webp','bmp']);
                $isGif = $ext === 'gif';
            @endphp

            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="card border-0 shadow-lg h-100 theme-card"
                     style="border-radius: 16px; overflow:hidden; transition: transform 0.3s ease, box-shadow 0.3s ease;">

                    {{-- Preview header --}}
                    <div class="position-relative" style="height: 160px; overflow: hidden;">
                        <div class="card-image-gradient"></div>

                        @if(!empty($file))
                            {{-- SVGA --}}
                            @if($isSvga)
                                @php
                                    $canvasId = 'theme_svga_canvas_' . $theme->id;
                                    $svgaUrl = asset($file);
                                @endphp
                                <div class="svga-container w-100 h-100">
                                    <canvas id="{{ $canvasId }}"
                                            class="svga-canvas"
                                            data-src="{{ $svgaUrl }}"
                                            data-loaded="false"></canvas>

                                    <div class="svga-loading text-center" style="display:none;">
                                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <small class="text-muted d-block mt-1">Loading animation...</small>
                                    </div>
                                </div>

                            {{-- GIF --}}
                            @elseif($isGif)
                                <img src="{{ asset($file) }}"
                                     alt="{{ $theme->theme_name }}"
                                     class="w-100 h-100"
                                     style="object-fit: cover; transition: transform 0.5s ease;">
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <span class="badge bg-info px-3 py-2 rounded-pill">
                                        <i class="fas fa-play me-1"></i>GIF
                                    </span>
                                </div>

                            {{-- IMAGE --}}
                            @elseif($isImage)
                                <img src="{{ asset($file) }}"
                                     alt="{{ $theme->theme_name }}"
                                     class="w-100 h-100"
                                     style="object-fit: cover; transition: transform 0.5s ease;">

                            {{-- OTHER FILE --}}
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-gradient-secondary">
                                    <i class="fas fa-file text-white fs-1"></i>
                                </div>
                            @endif
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-gradient-secondary">
                                <i class="fas fa-palette text-white fs-1"></i>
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
                            @else
                                <span class="badge bg-dark bg-opacity-75 text-white px-3 py-1" style="border-radius: 12px;">
                                    <i class="fas fa-file me-1"></i>FILE
                                </span>
                            @endif
                        </div>

                        {{-- Status Badge --}}
                        <div class="position-absolute bottom-0 end-0 m-3">
                            @php $status = $theme->status ?? 'active'; @endphp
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
                        <h5 class="card-title fw-bold mb-3 text-dark">{{ $theme->theme_name }}</h5>

                        {{-- Price & Validity --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="text-center">
                                <div class="d-flex align-items-center justify-content-center mb-2">
                                    <div class="icon-wrapper bg-primary bg-opacity-10 p-2 rounded-circle me-2">
                                        <i class="fas fa-coins text-primary"></i>
                                    </div>
                                </div>
                                <div class="fw-bold text-dark fs-5">{{ $theme->coins }}</div>
                                <small class="text-muted">Coins</small>
                            </div>

                            <div class="vertical-divider"></div>

                            <div class="text-center">
                                <div class="d-flex align-items-center justify-content-center mb-2">
                                    <div class="icon-wrapper bg-success bg-opacity-10 p-2 rounded-circle me-2">
                                        <i class="far fa-calendar text-success"></i>
                                    </div>
                                </div>
                                <div class="fw-bold text-dark fs-5">{{ $theme->validity }}</div>
                                <small class="text-muted">{{ $theme->validity_type }}</small>
                            </div>
                        </div>

                        <div class="divider mb-4"></div>

                        {{-- Footer with actions --}}
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-flex align-items-center">
                                    <i class="fas fa-calendar-plus me-2"></i>
                                    Added {{ $theme->created_at->format('M d, Y') }}
                                </small>
                            </div>

                            <div class="d-flex gap-3">
                                {{-- Edit --}}
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary rounded-circle p-2 action-btn"
                                        title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editThemeModal"
                                        data-id="{{ $theme->id }}"
                                        data-theme_name="{{ $theme->theme_name }}"
                                        data-coins="{{ $theme->coins }}"
                                        data-validity_type="{{ $theme->validity_type }}"
                                        data-validity="{{ $theme->validity }}"
                                        data-image="{{ $theme->image }}"
                                        data-status="{{ $theme->status ?? 'active' }}">
                                    <i class="fas fa-pen-to-square"></i>
                                </button>

                                {{-- Delete --}}
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger rounded-circle p-2 action-btn"
                                        title="Delete"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteThemeModal"
                                        data-id="{{ $theme->id }}"
                                        data-name="{{ $theme->theme_name }}">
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
                            <i class="fas fa-palette text-muted fs-1"></i>
                        </div>
                        <h5 class="fw-bold text-muted mb-2">No themes available</h5>
                        <p class="text-muted mb-4">Start by creating your first theme</p>
                        <button class="btn btn-primary px-4 py-2 rounded-pill"
                                data-bs-toggle="modal"
                                data-bs-target="#createThemeModal">
                            <i class="fas fa-circle-plus me-2"></i>Create First Theme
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
<div class="modal fade" id="createThemeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST" action="{{ route('themes.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-circle-plus text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-1">Create New Theme</h5>
                            <p class="text-muted small mb-0">Add details for your new theme</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-4">
                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-tag me-2 text-primary"></i>Theme Name
                        </label>
                        <input type="text"
                               name="theme_name"
                               class="form-control form-control-lg rounded-pill"
                               value="{{ old('theme_name') }}"
                               required
                               maxlength="30"
                               placeholder="Enter theme name">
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
                            <i class="far fa-image me-2 text-purple"></i>Theme File (Image/GIF/SVGA)
                        </label>
                        <div class="file-upload-area border-dashed rounded-4 p-4 text-center">
                            <i class="fas fa-cloud-arrow-up fs-1 text-muted mb-3"></i>
                            <input type="file"
                                   name="image"
                                   id="createThemeImageInput"
                                   class="d-none"
                                   accept=".jpg,.jpeg,.png,.gif,.webp,.svga,.sgva"
                                   required>
                            <button type="button"
                                    class="btn btn-outline-primary rounded-pill px-4 mb-2"
                                    onclick="document.getElementById('createThemeImageInput').click()">
                                <i class="fas fa-upload me-2"></i>Upload File
                            </button>
                            <p class="text-muted small mb-0" id="createThemeFileName">No file selected</p>
                            <p class="text-muted small mt-2">Supports: JPG, PNG, GIF, SVGA</p>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="far fa-circle-xmark me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="far fa-circle-check me-2"></i>Create Theme
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================
    EDIT MODAL (includes STATUS)
========================= --}}
<div class="modal fade" id="editThemeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST" id="editThemeForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-pen-to-square text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-1">Edit Theme</h5>
                            <p class="text-muted small mb-0">Update theme details</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-4">
                    <input type="hidden" id="edit_theme_id">

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-tag me-2 text-primary"></i>Theme Name
                        </label>
                        <input type="text"
                               name="theme_name"
                               id="edit_theme_name"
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
                                       id="edit_theme_coins"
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
                                   id="edit_theme_validity"
                                   class="form-control rounded-pill"
                                   required
                                   min="1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium mb-2">
                                <i class="far fa-clock me-2 text-secondary"></i>Validity Type
                            </label>
                            <select name="validity_type" id="edit_theme_validity_type" class="form-select rounded-pill" required>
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
                        <select name="status" id="edit_theme_status" class="form-select rounded-pill" required>
                            <option value="active">Active</option>
                            <option value="deactivated">Deactivated</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="far fa-image me-2 text-purple"></i>Current File
                        </label>
                        <div class="current-image-container border rounded-4 p-3 text-center bg-light" style="min-height: 140px;">
                            <div id="editCurrentPreview"></div>
                            <p class="text-muted small mb-0 mt-2" id="current_theme_image_name"></p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-sync-alt me-2 text-info"></i>Change File (Optional)
                        </label>
                        <div class="file-upload-area border-dashed rounded-4 p-3 text-center">
                            <input type="file"
                                   name="image"
                                   id="editThemeImageInput"
                                   class="d-none"
                                   accept=".jpg,.jpeg,.png,.gif,.webp,.svga,.sgva">
                            <button type="button"
                                    class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                                    onclick="document.getElementById('editThemeImageInput').click()">
                                <i class="fas fa-upload me-2"></i>Upload New File
                            </button>
                            <p class="text-muted small mb-0 mt-2" id="editThemeFileName">No file selected</p>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="far fa-circle-xmark me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="far fa-circle-check me-2"></i>Update Theme
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================
    DELETE MODAL
========================= --}}
<div class="modal fade" id="deleteThemeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST" id="deleteThemeForm">
                @csrf
                @method('DELETE')

                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-danger bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-triangle-exclamation text-danger fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-danger mb-1">Delete Theme</h5>
                            <p class="text-muted small mb-0">This action cannot be undone</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body py-4">
                    <p class="mb-3">
                        Are you sure you want to delete
                        <span class="fw-bold text-danger" id="deleteThemeName"></span>?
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
                        <i class="fas fa-trash me-2"></i>Delete Theme
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .theme-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
    }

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

    .text-purple { color: #6f42c1; }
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

    /* SVGA */
    .svga-container {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 0;
    }

    .svga-canvas {
        width: 100% !important;
        height: 100% !important;
        background: transparent !important;
        z-index: 0;
    }

    .svga-loading {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 5;
        background: rgba(255,255,255,0.9);
        padding: 10px 12px;
        border-radius: 10px;
    }
</style>

{{-- SVGA Library --}}
<script src="https://cdn.jsdelivr.net/npm/svgaplayerweb@2.3.1/build/svga.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const svgaPlayers = new Map();

    function loadSvgaVideo(parser, url) {
        return new Promise((resolve, reject) => {
            try {
                parser.load(
                    url,
                    (videoItem) => {
                        if (!videoItem) return reject(new Error('SVGA: empty videoItem'));
                        resolve(videoItem);
                    },
                    (error) => reject(error || new Error('SVGA: parser.load error'))
                );
            } catch (e) {
                reject(e);
            }
        });
    }

    async function renderSvga(canvas) {
        if (!canvas) return;

        const src = canvas.dataset.src;
        if (!src) return;

        const loadingEl = canvas.parentElement?.querySelector('.svga-loading');
        if (loadingEl) loadingEl.style.display = 'block';

        try {
            if (svgaPlayers.has(canvas.id)) {
                const old = svgaPlayers.get(canvas.id);
                if (old && old.clear) old.clear();
                svgaPlayers.delete(canvas.id);
            }

            // IMPORTANT: size canvas to container
            const container = canvas.parentElement;
            const w = container.clientWidth || 300;
            const h = container.clientHeight || 160;
            canvas.width = w;
            canvas.height = h;

            const player = new SVGA.Player(canvas);
            const parser = new SVGA.Parser(); // safer in many builds

            const videoItem = await loadSvgaVideo(parser, src);

            player.setVideoItem(videoItem);
            player.loops = 0; // infinite
            player.startAnimation();

            svgaPlayers.set(canvas.id, player);
            canvas.dataset.loaded = 'true';

        } catch (e) {
            console.error('SVGA load failed:', src, e);

            canvas.dataset.loaded = 'error';
            const ctx = canvas.getContext('2d');
            if (ctx) {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.fillStyle = '#f8f9fa';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.fillStyle = '#6c757d';
                ctx.font = '12px Arial';
                ctx.textAlign = 'center';
                ctx.fillText('SVGA failed to load', canvas.width / 2, canvas.height / 2);
            }
        } finally {
            if (loadingEl) loadingEl.style.display = 'none';
        }
    }

    async function renderAllSvga() {
        const canvases = document.querySelectorAll('.svga-canvas[data-src]');
        for (const c of canvases) {
            if (c.dataset.loaded !== 'true') {
                await renderSvga(c);
            }
        }
    }

    // Initial render
    setTimeout(renderAllSvga, 150);

    // Re-render on resize (optional)
    let t;
    window.addEventListener('resize', () => {
        clearTimeout(t);
        t = setTimeout(() => {
            document.querySelectorAll('.svga-canvas[data-src]').forEach(c => c.dataset.loaded = 'false');
            renderAllSvga();
        }, 300);
    });

    // CREATE modal filename
    const createThemeImageInput = document.getElementById('createThemeImageInput');
    const createThemeFileName = document.getElementById('createThemeFileName');
    if (createThemeImageInput) {
        createThemeImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file && createThemeFileName) createThemeFileName.textContent = file.name;
        });
    }

    // EDIT modal filename
    const editThemeImageInput = document.getElementById('editThemeImageInput');
    const editThemeFileName = document.getElementById('editThemeFileName');
    if (editThemeImageInput) {
        editThemeImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file && editThemeFileName) editThemeFileName.textContent = file.name;
        });
    }

    // EDIT modal fill (includes status)
    const editModal = document.getElementById('editThemeModal');
    editModal?.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const id = button.getAttribute('data-id');
        const theme_name = button.getAttribute('data-theme_name');
        const coins = button.getAttribute('data-coins');
        const validity = button.getAttribute('data-validity');
        const validity_type = button.getAttribute('data-validity_type');
        const image = button.getAttribute('data-image');
        const status = button.getAttribute('data-status');

        const form = document.getElementById('editThemeForm');
        form.action = "{{ url('themes') }}/" + id;

        document.getElementById('edit_theme_id').value = id;
        document.getElementById('edit_theme_name').value = theme_name ?? '';
        document.getElementById('edit_theme_coins').value = coins ?? '';
        document.getElementById('edit_theme_validity').value = validity ?? '';
        document.getElementById('edit_theme_validity_type').value = validity_type ?? 'Days';
        document.getElementById('edit_theme_status').value = status ?? 'active';

        // Current preview in edit modal
        const currentWrap = document.getElementById('editCurrentPreview');
        const currentNameEl = document.getElementById('current_theme_image_name');
        currentWrap.innerHTML = '';

        if (!image) {
            currentNameEl.textContent = 'No file available';
            currentWrap.innerHTML = `
                <div class="text-muted py-4">
                    <i class="fas fa-file fs-1"></i>
                </div>`;
        } else {
            const url = "{{ asset('') }}" + image;
            const fileName = (image.split('/').pop() || '');
            currentNameEl.textContent = fileName;

            const ext = fileName.split('.').pop().toLowerCase();
            const isSvga = ['svga','sgva'].includes(ext);

            if (isSvga) {
                currentWrap.innerHTML = `
                    <div class="border rounded-3 overflow-hidden" style="height:120px;">
                        <div class="svga-container w-100 h-100">
                            <canvas id="edit_theme_svga_canvas" class="svga-canvas" data-src="${url}" data-loaded="false"></canvas>
                            <div class="svga-loading text-center" style="display:none;">
                                <div class="spinner-border spinner-border-sm text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <small class="text-muted d-block mt-1">Loading animation...</small>
                            </div>
                        </div>
                    </div>
                `;
                setTimeout(() => {
                    const c = document.getElementById('edit_theme_svga_canvas');
                    if (c) renderSvga(c);
                }, 50);
            } else if (['jpg','jpeg','png','gif','webp','bmp'].includes(ext)) {
                currentWrap.innerHTML = `<img src="${url}" class="img-fluid rounded-3 shadow-sm" style="max-height:120px;">`;
            } else {
                currentWrap.innerHTML = `
                    <div class="text-muted py-4">
                        <i class="fas fa-file fs-1"></i>
                        <div class="small mt-2">Unsupported preview</div>
                    </div>`;
            }
        }

        // reset new file input
        if (editThemeFileName) editThemeFileName.textContent = 'No file selected';
        if (editThemeImageInput) editThemeImageInput.value = '';
    });

    // DELETE modal fill
    const deleteModal = document.getElementById('deleteThemeModal');
    deleteModal?.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');

        document.getElementById('deleteThemeName').textContent = name ?? '';
        document.getElementById('deleteThemeForm').action = "{{ url('themes') }}/" + id;
    });

    // cleanup
    window.addEventListener('beforeunload', () => {
        svgaPlayers.forEach(p => { if (p && p.clear) p.clear(); });
        svgaPlayers.clear();
    });
});
</script>

@endsection
