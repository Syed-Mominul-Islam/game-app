@extends('layouts.admin')

@section('title', 'Gifts Management')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <h1 class="h3 fw-bold text-gradient-primary mb-2">Gifts Collection</h1>
            <p class="text-muted mb-0">Manage and organize your gift collection with ease</p>
        </div>

        <button class="btn btn-primary px-4 py-2 shadow-lg rounded-pill fw-medium"
                data-bs-toggle="modal"
                data-bs-target="#createGiftModal">
            <i class="fas fa-circle-plus me-2"></i> Create New Gift
        </button>
    </div>

    {{-- Status Filter Tabs --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Filter by Status</h5>
            <div class="d-flex flex-wrap gap-2">
                <!-- All Status Tab -->
                <a href="{{ route('gifts.index', array_merge(request()->except('status'), ['status' => 'all'])) }}" 
                   class="btn {{ !request('status') || request('status') == 'all' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">
                    <i class="fas fa-grid me-2"></i> All Gifts
                    <span class="badge bg-light text-dark ms-1">{{ $totalGifts ?? 0 }}</span>
                </a>
                
                <!-- Active Status Tab -->
                <a href="{{ route('gifts.index', array_merge(request()->except('status'), ['status' => 'active'])) }}" 
                   class="btn {{ request('status') == 'active' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">
                    <i class="fas fa-check-circle me-2"></i> Active
                    <span class="badge bg-light text-dark ms-1">{{ $activeGiftsCount ?? 0 }}</span>
                </a>
                
                <!-- Deactivated Status Tab -->
                <a href="{{ route('gifts.index', array_merge(request()->except('status'), ['status' => 'deactivated'])) }}" 
                   class="btn {{ request('status') == 'deactivated' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">
                    <i class="fas fa-ban me-2"></i> Deactivated
                    <span class="badge bg-light text-dark ms-1">{{ $deactivatedGiftsCount ?? 0 }}</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Category Tabs --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Filter by Category</h5>
            <div class="d-flex flex-wrap gap-2">
                <!-- All Categories Tab -->
                <a href="{{ route('gifts.index', array_merge(request()->except('category_id'))) }}" 
                   class="btn {{ !request('category_id') ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">
                    <i class="fas fa-grid me-2"></i> All Categories
                </a>
                
                <!-- Individual Category Tabs -->
                @foreach($gift_categories as $category)
                <a href="{{ route('gifts.index', array_merge(request()->except('category_id'), ['category_id' => $category->id])) }}" 
                   class="btn {{ request('category_id') == $category->id ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">
                    <i class="fas fa-tag me-2"></i> {{ $category->category_name }}
                    <span class="badge bg-light text-dark ms-1">{{ $category->gifts_count ?? 0 }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Selected Filters Info --}}
    @php
        $filters = [];
        if(request('status') && request('status') != 'all') {
            $filters[] = 'Status: ' . ucfirst(request('status'));
        }
        if(request('category_id') && $selectedCategory = $gift_categories->where('id', request('category_id'))->first()) {
            $filters[] = 'Category: ' . $selectedCategory->category_name;
        }
    @endphp

    @if(count($filters) > 0)
    <div class="alert alert-info border-0 shadow-sm mb-4" style="border-radius: 16px;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-filter me-2"></i>
                Showing gifts with: 
                @foreach($filters as $filter)
                    <span class="badge bg-info text-dark ms-1">{{ $filter }}</span>
                @endforeach
            </div>
            <a href="{{ route('gifts.index') }}" class="btn btn-sm btn-outline-info rounded-pill px-3">
                <i class="fas fa-times-circle me-1"></i> Clear All Filters
            </a>
        </div>
    </div>
    @endif

    {{-- Gifts Grid --}}
    <div class="row g-4">
        @forelse($gifts as $gift)
            @php
                $file = $gift->image ?? '';
                $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                $isSvga = in_array($ext, ['svga','sgva']);
                $isImage = in_array($ext, ['jpg','jpeg','png','webp','bmp']);
                $isGif = $ext === 'gif';
                $status = $gift->status ?? 'active';
            @endphp

            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="card border-0 shadow-lg h-100 gift-card"
                     style="border-radius: 16px; overflow:hidden; transition: transform 0.3s ease, box-shadow 0.3s ease;">

                    {{-- Preview header --}}
                    <div class="position-relative" style="height: 160px; overflow: hidden;">
                        <div class="card-image-gradient"></div>

                        @if(!empty($file))
                            {{-- SVGA --}}
                            @if($isSvga)
                                @php
                                    $canvasId = 'gift_svga_canvas_' . $gift->id;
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
                                     alt="{{ $gift->gift_name }}"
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
                                     alt="{{ $gift->gift_name }}"
                                     class="w-100 h-100"
                                     style="object-fit: cover; transition: transform 0.5s ease;">

                            {{-- OTHER FILE --}}
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-gradient-secondary">
                                    <i class="fas fa-gift text-white fs-1"></i>
                                </div>
                            @endif
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-gradient-secondary">
                                <i class="fas fa-gift text-white fs-1"></i>
                            </div>
                        @endif

                        {{-- Category Badge --}}
                        <div class="position-absolute top-0 end-0 m-3">
                            @if($gift->category)
                                <span class="badge bg-white text-primary px-3 py-2 fw-medium shadow-sm" style="border-radius: 20px;">
                                    <i class="fas fa-tag me-1"></i>{{ $gift->category->category_name }}
                                </span>
                            @else
                                <span class="badge bg-white text-secondary px-3 py-2 fw-medium shadow-sm" style="border-radius: 20px;">
                                    <i class="fas fa-tag me-1"></i>Uncategorized
                                </span>
                            @endif
                        </div>

                        {{-- Status Badge --}}
                        <div class="position-absolute top-0 start-0 m-3">
                            @if($status === 'active')
                                <span class="badge bg-success text-white px-3 py-2 fw-medium shadow-sm" style="border-radius: 20px;">
                                    <i class="fas fa-check-circle me-1"></i>Active
                                </span>
                            @else
                                <span class="badge bg-secondary text-white px-3 py-2 fw-medium shadow-sm" style="border-radius: 20px;">
                                    <i class="fas fa-ban me-1"></i>Deactivated
                                </span>
                            @endif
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
                    </div>

                    {{-- Body --}}
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3 text-dark">{{ $gift->gift_name }}</h5>

                        {{-- Gift Details --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="text-center">
                                <div class="d-flex align-items-center justify-content-center mb-2">
                                    <div class="icon-wrapper bg-primary bg-opacity-10 p-2 rounded-circle me-2">
                                        <i class="fas fa-coins text-primary"></i>
                                    </div>
                                </div>
                                <div class="fw-bold text-dark fs-5">{{ $gift->coin }}</div>
                                <small class="text-muted">Coins</small>
                            </div>

                            <div class="vertical-divider"></div>

                            <div class="text-center">
                                <div class="d-flex align-items-center justify-content-center mb-2">
                                    <div class="icon-wrapper bg-success bg-opacity-10 p-2 rounded-circle me-2">
                                        <i class="fas fa-tag text-success"></i>
                                    </div>
                                </div>
                                <div class="fw-bold text-dark fs-5">{{ $gift->type }}</div>
                                <small class="text-muted">Type</small>
                            </div>
                        </div>

                        <div class="divider mb-4"></div>

                        {{-- Footer with actions --}}
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-flex align-items-center">
                                    <i class="fas fa-calendar-plus me-2"></i>
                                    Added {{ $gift->created_at->format('M d, Y') }}
                                </small>
                            </div>

                            <div class="d-flex gap-3">
                                {{-- Edit --}}
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary rounded-circle p-2 action-btn edit-gift"
                                        title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editGiftModal"
                                        data-id="{{ $gift->id }}"
                                        data-gift_name="{{ $gift->gift_name }}"
                                        data-coin="{{ $gift->coin }}"
                                        data-type="{{ $gift->type }}"
                                        data-gift_category_id="{{ $gift->gift_category_id }}"
                                        data-image="{{ $gift->image }}"
                                        data-status="{{ $status }}">
                                    <i class="fas fa-pen-to-square"></i>
                                </button>

                                {{-- Delete --}}
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger rounded-circle p-2 action-btn delete-gift"
                                        title="Delete"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteGiftModal"
                                        data-id="{{ $gift->id }}"
                                        data-name="{{ $gift->gift_name }}">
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
                            <i class="fas fa-gift text-muted fs-1"></i>
                        </div>
                        <h5 class="fw-bold text-muted mb-2">No gifts available</h5>
                        <p class="text-muted mb-4">Start by creating your first gift</p>
                        <button class="btn btn-primary px-4 py-2 rounded-pill"
                                data-bs-toggle="modal"
                                data-bs-target="#createGiftModal">
                            <i class="fas fa-circle-plus me-2"></i>Create First Gift
                        </button>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($gifts->hasPages())
    <div class="row mt-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Showing {{ $gifts->firstItem() }} to {{ $gifts->lastItem() }} of {{ $gifts->total() }} gifts
                </div>
                <div>
                    {{ $gifts->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
    @endif

</div>

{{-- =========================
    CREATE MODAL
========================= --}}
<div class="modal fade" id="createGiftModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST" action="{{ route('gifts.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-circle-plus text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-1">Create New Gift</h5>
                            <p class="text-muted small mb-0">Add details for your new gift</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-4">
                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-tag me-2 text-primary"></i>Gift Name
                        </label>
                        <input type="text"
                               name="gift_name"
                               class="form-control form-control-lg rounded-pill"
                               value="{{ old('gift_name') }}"
                               required
                               maxlength="30"
                               placeholder="Enter gift name">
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
                                       name="coin"
                                       class="form-control rounded-pill border-start-0"
                                       value="{{ old('coin') }}"
                                       required
                                       min="0"
                                       placeholder="0">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium mb-2">
                                <i class="fas fa-tag me-2 text-purple"></i>Gift Type
                            </label>
                            <select name="type" class="form-select rounded-pill" required>
                                <option value="">Select Type</option>
                                <option value="Image" {{ old('type') == 'Image' ? 'selected' : '' }}>Image</option>
                                <option value="GIF" {{ old('type') == 'GIF' ? 'selected' : '' }}>GIF</option>
                                <option value="SVGA" {{ old('type') == 'SVGA' ? 'selected' : '' }}>SVGA</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium mb-2">
                                <i class="fas fa-layer-group me-2 text-info"></i>Category
                            </label>
                            <select name="gift_category_id" class="form-select rounded-pill" required>
                                <option value="">Select Category</option>
                                @foreach($gift_categories as $category)
                                <option value="{{ $category->id }}" {{ old('gift_category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium mb-2">
                                <i class="fas fa-toggle-on me-2 text-success"></i>Status
                            </label>
                            <select name="status" class="form-select rounded-pill" required>
                                <option value="">Select Status</option>
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="deactivated" {{ old('status') == 'deactivated' ? 'selected' : '' }}>Deactivated</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="far fa-image me-2 text-purple"></i>Gift File (Image/GIF/SVGA)
                        </label>
                        <div class="file-upload-area border-dashed rounded-4 p-4 text-center">
                            <i class="fas fa-cloud-arrow-up fs-1 text-muted mb-3"></i>
                            <input type="file"
                                   name="image"
                                   id="createGiftImageInput"
                                   class="d-none"
                                   accept=".jpg,.jpeg,.png,.gif,.webp,.svga,.sgva"
                                   required>
                            <button type="button"
                                    class="btn btn-outline-primary rounded-pill px-4 mb-2"
                                    onclick="document.getElementById('createGiftImageInput').click()">
                                <i class="fas fa-upload me-2"></i>Upload File
                            </button>
                            <p class="text-muted small mb-0" id="createGiftFileName">No file selected</p>
                            <p class="text-muted small mt-2">Supports: JPG, PNG, GIF, SVGA • Max: 5MB</p>
                        </div>
                        
                        <!-- Preview Container -->
                        <div id="createPreviewContainer" class="mt-3 text-center" style="display: none;">
                            <p class="small text-muted mb-2">Preview:</p>
                            <div id="createPreviewContent"></div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="far fa-circle-xmark me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="far fa-circle-check me-2"></i>Create Gift
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================
    EDIT MODAL (includes STATUS)
========================= --}}
<div class="modal fade" id="editGiftModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST" id="editGiftForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-pen-to-square text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-1">Edit Gift</h5>
                            <p class="text-muted small mb-0">Update gift details</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-4">
                    <input type="hidden" id="edit_gift_id">

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-tag me-2 text-primary"></i>Gift Name
                        </label>
                        <input type="text"
                               name="gift_name"
                               id="edit_gift_name"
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
                                       name="coin"
                                       id="edit_coin"
                                       class="form-control rounded-pill border-start-0"
                                       required
                                       min="0">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium mb-2">
                                <i class="fas fa-tag me-2 text-purple"></i>Gift Type
                            </label>
                            <select name="type" id="edit_type" class="form-select rounded-pill" required>
                                <option value="Image">Image</option>
                                <option value="GIF">GIF</option>
                                <option value="SVGA">SVGA</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium mb-2">
                                <i class="fas fa-layer-group me-2 text-info"></i>Category
                            </label>
                            <select name="gift_category_id" id="edit_gift_category_id" class="form-select rounded-pill" required>
                                @foreach($gift_categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium mb-2">
                                <i class="fas fa-toggle-on me-2 text-success"></i>Status
                            </label>
                            <select name="status" id="edit_status" class="form-select rounded-pill" required>
                                <option value="active">Active</option>
                                <option value="deactivated">Deactivated</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="far fa-image me-2 text-purple"></i>Current File
                        </label>
                        <div class="current-image-container border rounded-4 p-3 text-center bg-light" style="min-height: 140px;">
                            <div id="editCurrentPreview"></div>
                            <p class="text-muted small mb-0 mt-2" id="current_gift_image_name"></p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2">
                            <i class="fas fa-sync-alt me-2 text-info"></i>Change File (Optional)
                        </label>
                        <div class="file-upload-area border-dashed rounded-4 p-3 text-center">
                            <input type="file"
                                   name="image"
                                   id="editGiftImageInput"
                                   class="d-none"
                                   accept=".jpg,.jpeg,.png,.gif,.webp,.svga,.sgva">
                            <button type="button"
                                    class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                                    onclick="document.getElementById('editGiftImageInput').click()">
                                <i class="fas fa-upload me-2"></i>Upload New File
                            </button>
                            <p class="text-muted small mb-0 mt-2" id="editGiftFileName">No file selected</p>
                        </div>
                        
                        <!-- New Preview Container -->
                        <div id="editNewPreviewContainer" class="mt-3 text-center" style="display: none;">
                            <p class="small text-muted mb-2">New File Preview:</p>
                            <div id="editNewPreviewContent"></div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="far fa-circle-xmark me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="far fa-circle-check me-2"></i>Update Gift
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================
    DELETE MODAL
========================= --}}
<div class="modal fade" id="deleteGiftModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST" id="deleteGiftForm">
                @csrf
                @method('DELETE')

                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="modal-icon bg-danger bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-triangle-exclamation text-danger fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-danger mb-1">Delete Gift</h5>
                            <p class="text-muted small mb-0">This action cannot be undone</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body py-4">
                    <p class="mb-3">
                        Are you sure you want to delete
                        <span class="fw-bold text-danger" id="deleteGiftName"></span>?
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
                        <i class="fas fa-trash me-2"></i>Delete Gift
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .gift-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
    }

    .gift-card:hover img {
        transform: scale(1.05);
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

            // Size canvas to container
            const container = canvas.parentElement;
            const w = container.clientWidth || 300;
            const h = container.clientHeight || 160;
            canvas.width = w;
            canvas.height = h;

            const player = new SVGA.Player(canvas);
            const parser = new SVGA.Parser();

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

    // Re-render on resize
    let t;
    window.addEventListener('resize', () => {
        clearTimeout(t);
        t = setTimeout(() => {
            document.querySelectorAll('.svga-canvas[data-src]').forEach(c => c.dataset.loaded = 'false');
            renderAllSvga();
        }, 300);
    });

    // CREATE modal file input
    const createGiftImageInput = document.getElementById('createGiftImageInput');
    const createGiftFileName = document.getElementById('createGiftFileName');
    const createPreviewContainer = document.getElementById('createPreviewContainer');
    const createPreviewContent = document.getElementById('createPreviewContent');

    if (createGiftImageInput) {
        createGiftImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                createGiftFileName.textContent = file.name;
                
                const ext = file.name.split('.').pop().toLowerCase();
                const isSvga = ['svga','sgva'].includes(ext);
                const isGif = ext === 'gif';
                const isImage = ['jpg','jpeg','png','webp','bmp'].includes(ext);
                
                createPreviewContainer.style.display = 'block';
                
                if (isSvga) {
                    createPreviewContent.innerHTML = `
                        <div class="bg-gradient-secondary rounded-3 p-3">
                            <i class="fas fa-play-circle text-white fs-2 mb-2"></i>
                            <p class="text-white small mb-0">SVGA Animation Selected</p>
                        </div>
                    `;
                } else if (isGif || isImage) {
                    const reader = new FileReader();
                    reader.onload = function(readerEvent) {
                        createPreviewContent.innerHTML = `
                            <img src="${readerEvent.target.result}" class="img-fluid rounded-3 shadow-sm" style="max-height: 150px;">
                        `;
                    };
                    reader.readAsDataURL(file);
                } else {
                    createPreviewContent.innerHTML = `
                        <div class="bg-light rounded-3 p-3">
                            <i class="fas fa-file fs-2 text-muted mb-2"></i>
                            <p class="text-muted small mb-0">File Selected</p>
                        </div>
                    `;
                }
            } else {
                createGiftFileName.textContent = 'No file selected';
                createPreviewContainer.style.display = 'none';
            }
        });
    }

    // EDIT modal file input
    const editGiftImageInput = document.getElementById('editGiftImageInput');
    const editGiftFileName = document.getElementById('editGiftFileName');
    const editNewPreviewContainer = document.getElementById('editNewPreviewContainer');
    const editNewPreviewContent = document.getElementById('editNewPreviewContent');

    if (editGiftImageInput) {
        editGiftImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                editGiftFileName.textContent = file.name;
                
                const ext = file.name.split('.').pop().toLowerCase();
                const isSvga = ['svga','sgva'].includes(ext);
                const isGif = ext === 'gif';
                const isImage = ['jpg','jpeg','png','webp','bmp'].includes(ext);
                
                editNewPreviewContainer.style.display = 'block';
                
                if (isSvga) {
                    editNewPreviewContent.innerHTML = `
                        <div class="bg-gradient-secondary rounded-3 p-3">
                            <i class="fas fa-play-circle text-white fs-2 mb-2"></i>
                            <p class="text-white small mb-0">SVGA Animation Selected</p>
                        </div>
                    `;
                } else if (isGif || isImage) {
                    const reader = new FileReader();
                    reader.onload = function(readerEvent) {
                        editNewPreviewContent.innerHTML = `
                            <img src="${readerEvent.target.result}" class="img-fluid rounded-3 shadow-sm" style="max-height: 150px;">
                        `;
                    };
                    reader.readAsDataURL(file);
                } else {
                    editNewPreviewContent.innerHTML = `
                        <div class="bg-light rounded-3 p-3">
                            <i class="fas fa-file fs-2 text-muted mb-2"></i>
                            <p class="text-muted small mb-0">File Selected</p>
                        </div>
                    `;
                }
            } else {
                editGiftFileName.textContent = 'No file selected';
                editNewPreviewContainer.style.display = 'none';
            }
        });
    }

    // EDIT modal fill
    const editModal = document.getElementById('editGiftModal');
    editModal?.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const id = button.getAttribute('data-id');
        const gift_name = button.getAttribute('data-gift_name');
        const coin = button.getAttribute('data-coin');
        const type = button.getAttribute('data-type');
        const category_id = button.getAttribute('data-gift_category_id');
        const image = button.getAttribute('data-image');
        const status = button.getAttribute('data-status');

        const form = document.getElementById('editGiftForm');
        form.action = "{{ url('gifts') }}/" + id;

        document.getElementById('edit_gift_id').value = id;
        document.getElementById('edit_gift_name').value = gift_name ?? '';
        document.getElementById('edit_coin').value = coin ?? '';
        document.getElementById('edit_type').value = type ?? 'Image';
        document.getElementById('edit_gift_category_id').value = category_id ?? '';
        document.getElementById('edit_status').value = status ?? 'active';

        // Current preview in edit modal
        const currentWrap = document.getElementById('editCurrentPreview');
        const currentNameEl = document.getElementById('current_gift_image_name');
        currentWrap.innerHTML = '';

        if (!image) {
            currentNameEl.textContent = 'No file available';
            currentWrap.innerHTML = `
                <div class="text-muted py-4">
                    <i class="fas fa-gift fs-1"></i>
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
                            <canvas id="edit_gift_svga_canvas" class="svga-canvas" data-src="${url}" data-loaded="false"></canvas>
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
                    const c = document.getElementById('edit_gift_svga_canvas');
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
        if (editGiftFileName) editGiftFileName.textContent = 'No file selected';
        if (editGiftImageInput) editGiftImageInput.value = '';
        editNewPreviewContainer.style.display = 'none';
    });

    // DELETE modal fill
    const deleteModal = document.getElementById('deleteGiftModal');
    deleteModal?.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');

        document.getElementById('deleteGiftName').textContent = name ?? '';
        document.getElementById('deleteGiftForm').action = "{{ url('gifts') }}/" + id;
    });

    // cleanup
    window.addEventListener('beforeunload', () => {
        svgaPlayers.forEach(p => { if (p && p.clear) p.clear(); });
        svgaPlayers.clear();
    });
});
</script>
@endsection