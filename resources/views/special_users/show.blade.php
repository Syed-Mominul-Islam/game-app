@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header Section with Gradient -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 bg-gradient-primary text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-white text-primary px-3 py-2 rounded-pill me-3">
                                    <i class="fas fa-crown me-2"></i>VIP 
                                </span>
       
                            </div>
                            <h2 class="display-5 fw-bold mb-2">{{ $vip->name }}</h2>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-coins me-2"></i>{{ number_format($vip->coin_threshold) }} coins required • 
                                <i class="fas fa-calendar-alt me-2 ms-2"></i>{{ $vip->validity }} {{ $vip->validity != 'lifetime' ? 'days' : '' }}
                            </p>
                        </div>
                        <a href="{{ route('special-users.edit', $vip->id) }}" class="btn btn-light px-5 py-3 shadow-lg">
                            <i class="fas fa-edit me-2"></i>Edit VIP
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- VIP Assets Grid -->
    <div class="row g-4 mb-4">
        <!-- VIP Icon -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle bg-primary-soft me-3">
                            <i class="fas fa-image text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-0">VIP Icon</h6>
                    </div>
                    @if($vip->vip_icon)
                        <div class="asset-preview-wrapper text-center">
                            @if(str_ends_with(strtolower($vip->vip_icon), '.svga'))
                                <div class="svga-wrapper icon-svga">
                                    <canvas id="icon-canvas-{{ $vip->id }}" 
                                            class="svga-canvas" 
                                            width="120" 
                                            height="120"
                                            data-src="{{ asset($vip->vip_icon) }}"></canvas>
                                </div>
                                <span class="badge svga-badge mt-2">
                                    <i class="fas fa-film me-1"></i>SVGA Animation
                                </span>
                            @else
                                <div class="asset-preview">
                                    <img src="{{ asset($vip->vip_icon) }}" alt="VIP Icon" class="img-fluid">
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="no-asset text-center py-4">
                            <div class="no-asset-icon mb-3">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                            <p class="text-muted mb-0 small">No icon uploaded</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- VIP Banner -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle bg-primary-soft me-3">
                            <i class="fas fa-panorama text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-0">VIP Banner</h6>
                    </div>
                    @if($vip->vip_image)
                        <div class="asset-preview-wrapper text-center">
                            @if(str_ends_with(strtolower($vip->vip_image), '.svga'))
                                <div class="svga-wrapper banner-svga">
                                    <canvas id="banner-canvas-{{ $vip->id }}" 
                                            class="svga-canvas" 
                                            width="180" 
                                            height="80"
                                            data-src="{{ asset($vip->vip_image) }}"></canvas>
                                </div>
                                <span class="badge svga-badge mt-2">
                                    <i class="fas fa-film me-1"></i>SVGA Banner
                                </span>
                            @else
                                <div class="asset-preview banner">
                                    <img src="{{ asset($vip->vip_image) }}" alt="VIP Banner" class="img-fluid">
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="no-asset text-center py-4">
                            <div class="no-asset-icon mb-3">
                                <i class="fas fa-panorama fa-3x text-muted"></i>
                            </div>
                            <p class="text-muted mb-0 small">No banner uploaded</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Frame Image -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle bg-primary-soft me-3">
                            <i class="fas fa-frame text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-0">Frame</h6>
                    </div>
                    @if($vip->frame?->image)
                        <div class="asset-preview-wrapper text-center">
                            @if(str_ends_with(strtolower($vip->frame->image), '.svga'))
                                <div class="svga-wrapper">
                                    <canvas id="frame-canvas-{{ $vip->id }}" 
                                            class="svga-canvas" 
                                            width="120" 
                                            height="120"
                                            data-src="{{ asset($vip->frame->image) }}"></canvas>
                                </div>
                                <span class="badge svga-badge mt-2">
                                    <i class="fas fa-film me-1"></i>SVGA Animation
                                </span>
                            @else
                                <div class="asset-preview">
                                    <img src="{{ asset($vip->frame->image) }}" alt="Frame" class="img-fluid">
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="no-asset text-center py-4">
                            <div class="no-asset-icon mb-3">
                                <i class="fas fa-frame fa-3x text-muted"></i>
                            </div>
                            <p class="text-muted mb-0 small">No frame uploaded</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Entrance Effect -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle bg-primary-soft me-3">
                            <i class="fas fa-star text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-0">Entrance Effect</h6>
                    </div>
                    @if($vip->entranceEffect?->image)
                        <div class="asset-preview-wrapper text-center">
                            @if(str_ends_with(strtolower($vip->entranceEffect->image), '.svga'))
                                <div class="svga-wrapper">
                                    <canvas id="entrance-canvas-{{ $vip->id }}" 
                                            class="svga-canvas" 
                                            width="120" 
                                            height="120"
                                            data-src="{{ asset($vip->entranceEffect->image) }}"></canvas>
                                </div>
                                <span class="badge svga-badge mt-2">
                                    <i class="fas fa-film me-1"></i>SVGA Animation
                                </span>
                            @else
                                <div class="asset-preview">
                                    <img src="{{ asset($vip->entranceEffect->image) }}" alt="Entrance Effect" class="img-fluid">
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="no-asset text-center py-4">
                            <div class="no-asset-icon mb-3">
                                <i class="fas fa-star fa-3x text-muted"></i>
                            </div>
                            <p class="text-muted mb-0 small">No entrance effect uploaded</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Car Image -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle bg-primary-soft me-3">
                            <i class="fas fa-car text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-0">Car</h6>
                    </div>
                    @if($vip->car?->image)
                        <div class="asset-preview-wrapper text-center">
                            @if(str_ends_with(strtolower($vip->car->image), '.svga'))
                                <div class="svga-wrapper">
                                    <canvas id="car-canvas-{{ $vip->id }}" 
                                            class="svga-canvas" 
                                            width="120" 
                                            height="120"
                                            data-src="{{ asset($vip->car->image) }}"></canvas>
                                </div>
                                <span class="badge svga-badge mt-2">
                                    <i class="fas fa-film me-1"></i>SVGA Animation
                                </span>
                            @else
                                <div class="asset-preview">
                                    <img src="{{ asset($vip->car->image) }}" alt="Car" class="img-fluid">
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="no-asset text-center py-4">
                            <div class="no-asset-icon mb-3">
                                <i class="fas fa-car fa-3x text-muted"></i>
                            </div>
                            <p class="text-muted mb-0 small">No car image uploaded</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Flying Message -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle bg-primary-soft me-3">
                            <i class="fas fa-paper-plane text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-0">Flying Message</h6>
                    </div>
                    @if($vip->flyingMessage?->image)
                        <div class="asset-preview-wrapper text-center">
                            @if(str_ends_with(strtolower($vip->flyingMessage->image), '.svga'))
                                <div class="svga-wrapper">
                                    <canvas id="flying-canvas-{{ $vip->id }}" 
                                            class="svga-canvas" 
                                            width="120" 
                                            height="120"
                                            data-src="{{ asset($vip->flyingMessage->image) }}"></canvas>
                                </div>
                                <span class="badge svga-badge mt-2">
                                    <i class="fas fa-film me-1"></i>SVGA Animation
                                </span>
                            @else
                                <div class="asset-preview">
                                    <img src="{{ asset($vip->flyingMessage->image) }}" alt="Flying Message" class="img-fluid">
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="no-asset text-center py-4">
                            <div class="no-asset-icon mb-3">
                                <i class="fas fa-paper-plane fa-3x text-muted"></i>
                            </div>
                            <p class="text-muted mb-0 small">No flying message uploaded</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Special Gifts Section -->
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-white py-4 border-0">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="icon-circle bg-primary-soft me-3">
                        <i class="fas fa-gifts text-primary"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Special Gifts Collection</h5>
                        <p class="text-muted small mb-0">
                            <i class="fas fa-gift me-1"></i>
                            {{ $vip->gifts->count() }} {{ Str::plural('gift', $vip->gifts->count()) }} available for this VIP tier
                        </p>
                    </div>
                </div>
                @if($vip->gifts->count() > 0)
                    <span class="badge bg-primary-soft text-primary px-4 py-3 rounded-pill">
                        <i class="fas fa-database me-2"></i>Total: {{ $vip->gifts->count() }} items
                    </span>
                @endif
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                @forelse($vip->gifts as $gift)
                    <div class="col-md-4 col-lg-3 col-xl-2">
                        <div class="gift-card">
                            <div class="gift-image-wrapper">
                                @if(str_ends_with(strtolower($gift->image), '.svga'))
                                    <div class="svga-wrapper gift-svga">
                                        <canvas id="gift-canvas-{{ $gift->id }}" 
                                                class="gift-svga-canvas" 
                                                width="150" 
                                                height="150"
                                                data-src="{{ asset($gift->image) }}"></canvas>
                                    </div>
                                    <span class="badge svga-badge position-absolute top-0 end-0 m-2">
                                        <i class="fas fa-film me-1"></i>SVGA
                                    </span>
                                @else
                                    <img src="{{ asset($gift->image) }}" alt="Gift" class="gift-image">
                                @endif
                            </div>
                            <div class="gift-info">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-semibold">Gift #{{ $gift->id }}</span>
                                    <span class="badge bg-success-soft text-success px-2 py-1 rounded-pill">
                                        <i class="fas fa-circle fa-2xs me-1"></i>{{ $gift->status ?? 'active' }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $gift->created_at ? $gift->created_at->format('M d, Y') : 'N/A' }}
                                    </small>
                                    @if(str_ends_with(strtolower($gift->image), '.svga'))
                                        <button class="btn btn-sm btn-light play-pause-btn" 
                                                onclick="toggleAnimation('gift-canvas-{{ $gift->id }}')"
                                                data-bs-toggle="tooltip" 
                                                title="Play/Pause">
                                            <i class="fas fa-pause"></i>
                                        </button>
                                    @else
                                        <a href="{{ asset($gift->image) }}" target="_blank" class="btn btn-sm btn-light" data-bs-toggle="tooltip" title="View Full Size">
                                            <i class="fas fa-expand"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state text-center py-5">
                            <div class="empty-state-icon mb-4">
                                <i class="fas fa-gift fa-4x text-muted"></i>
                            </div>
                            <h5 class="fw-normal text-muted mb-3">No Special Gifts Yet</h5>
                            <p class="text-muted mb-4">This VIP tier doesn't have any special gifts assigned yet.</p>
                            <a href="{{ route('special-users.edit', $vip->id) }}" class="btn btn-primary px-5 py-3">
                                <i class="fas fa-plus-circle me-2"></i>Add Gifts
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- SVGA Library -->
<script src="https://cdn.jsdelivr.net/npm/svgaplayerweb@2.3.2/build/svga.min.js"></script>

<style>
    /* Professional Design System */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --primary-light: rgba(102, 126, 234, 0.1);
        --success-light: rgba(40, 167, 69, 0.1);
        --shadow-sm: 0 2px 4px rgba(0,0,0,0.02);
        --shadow-md: 0 4px 6px rgba(0,0,0,0.04);
        --shadow-lg: 0 10px 15px rgba(0,0,0,0.05);
        --shadow-hover: 0 20px 25px rgba(0,0,0,0.08);
    }

    /* Gradient Background */
    .bg-gradient-primary {
        background: var(--primary-gradient);
    }

    /* Icon Circle */
    .icon-circle {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--primary-light);
        transition: all 0.2s ease;
    }
    .card:hover .icon-circle {
        transform: scale(1.1);
        background: rgba(102, 126, 234, 0.15);
    }

    /* Soft Backgrounds */
    .bg-primary-soft { background: var(--primary-light); }
    .bg-success-soft { background: var(--success-light); }

    /* Cards */
    .card {
        transition: all 0.3s ease;
        border: none !important;
    }
    .card:hover {
        box-shadow: var(--shadow-hover) !important;
        transform: translateY(-2px);
    }

    /* Asset Preview */
    .asset-preview-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 140px;
    }
    .asset-preview {
        max-width: 100%;
        max-height: 120px;
        border-radius: 8px;
        overflow: hidden;
        background: #f8f9fa;
        padding: 0.5rem;
    }
    .asset-preview.banner {
        max-height: 80px;
    }
    .asset-preview img {
        max-width: 100%;
        max-height: 100px;
        object-fit: contain;
    }
    .asset-preview.banner img {
        max-height: 60px;
        object-fit: cover;
    }

    /* No Asset */
    .no-asset {
        background: #f8f9fa;
        border-radius: 8px;
    }
    .no-asset-icon {
        opacity: 0.5;
    }

    /* SVGA Styles - FIXED */
    .svga-wrapper {
        width: 120px;
        height: 120px;
        margin: 0 auto;
        background: #1a1a1a;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid rgba(102, 126, 234, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }
    
    .icon-svga {
        width: 100px;
        height: 100px;
    }
    
    .banner-svga {
        width: 180px;
        height: 80px;
    }
    
    .svga-canvas {
        width: 100% !important;
        height: 100% !important;
        object-fit: contain !important;
        display: block;
        cursor: pointer;
    }
    
    .gift-svga {
        width: 150px;
        height: 150px;
        background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
    }
    
    .gift-svga-canvas {
        width: 100% !important;
        height: 100% !important;
        object-fit: contain !important;
        display: block;
        cursor: pointer;
    }

    /* SVGA Badge */
    .svga-badge {
        background: var(--primary-light);
        color: #667eea;
        font-size: 0.7rem;
        padding: 0.35rem 0.6rem;
        border-radius: 4px;
        font-weight: 600;
    }

    /* Gift Card Grid */
    .gift-card {
        background: white;
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
    }
    .gift-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 20px rgba(0,0,0,0.08);
        border-color: rgba(102, 126, 234, 0.3);
    }
    .gift-image-wrapper {
        position: relative;
        height: 160px;
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
    }
    .gift-image {
        max-width: 100%;
        max-height: 130px;
        object-fit: contain;
        transition: transform 0.3s ease;
    }
    .gift-card:hover .gift-image {
        transform: scale(1.05);
    }
    .gift-info {
        padding: 1rem;
        border-top: 1px solid rgba(0,0,0,0.03);
        background: white;
    }

    /* Play/Pause Button */
    .play-pause-btn {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border-radius: 6px;
        transition: all 0.2s ease;
    }
    .play-pause-btn:hover {
        background: var(--primary-light);
        color: #667eea;
        transform: scale(1.1);
    }

    /* Empty State */
    .empty-state {
        padding: 3rem 1rem;
    }
    .empty-state-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        border-radius: 50%;
    }

    /* Badge Enhancements */
    .badge {
        font-weight: 500;
        letter-spacing: 0.3px;
    }

    /* Buttons */
    .btn-light {
        background: white;
        border: 1px solid rgba(0,0,0,0.08);
        transition: all 0.2s ease;
    }
    .btn-light:hover {
        background: #f8f9fa;
        border-color: rgba(0,0,0,0.12);
        transform: translateY(-1px);
    }
    .btn-primary {
        background: var(--primary-gradient);
        border: none;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3);
    }

    /* Responsive Grid */
    @media (min-width: 1400px) {
        .col-xl-2 {
            flex: 0 0 auto;
            width: 16.66666667%;
        }
    }

    /* Tooltip */
    .tooltip {
        font-size: 0.75rem;
    }
</style>

<script>
    // SVGA Player Manager
    const svgaPlayers = {};

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        initTooltips();
        
        // Initialize SVGA players
        initSVGAPlayers();
    });

    function initTooltips() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    function initSVGAPlayers() {
        // Check if SVGA library is loaded
        if (typeof SVGA === 'undefined') {
            console.error('SVGA library not loaded');
            return;
        }

        console.log('🎬 Initializing SVGA players...');

        // Load VIP Icon SVGA
        @if($vip->vip_icon && str_ends_with(strtolower($vip->vip_icon), '.svga'))
            loadSVGA('icon-canvas-{{ $vip->id }}', '{{ asset($vip->vip_icon) }}');
        @endif
        
        // Load VIP Banner SVGA
        @if($vip->vip_image && str_ends_with(strtolower($vip->vip_image), '.svga'))
            loadSVGA('banner-canvas-{{ $vip->id }}', '{{ asset($vip->vip_image) }}');
        @endif

        // Load frame SVGA
        @if($vip->frame?->image && str_ends_with(strtolower($vip->frame->image), '.svga'))
            loadSVGA('frame-canvas-{{ $vip->id }}', '{{ asset($vip->frame->image) }}');
        @endif
        
        // Load entrance SVGA
        @if($vip->entranceEffect?->image && str_ends_with(strtolower($vip->entranceEffect->image), '.svga'))
            loadSVGA('entrance-canvas-{{ $vip->id }}', '{{ asset($vip->entranceEffect->image) }}');
        @endif
        
        // Load car SVGA
        @if($vip->car?->image && str_ends_with(strtolower($vip->car->image), '.svga'))
            loadSVGA('car-canvas-{{ $vip->id }}', '{{ asset($vip->car->image) }}');
        @endif
        
        // Load flying SVGA
        @if($vip->flyingMessage?->image && str_ends_with(strtolower($vip->flyingMessage->image), '.svga'))
            loadSVGA('flying-canvas-{{ $vip->id }}', '{{ asset($vip->flyingMessage->image) }}');
        @endif

        // Load gift SVGAs
        @foreach($vip->gifts as $gift)
            @if(str_ends_with(strtolower($gift->image), '.svga'))
                loadSVGA('gift-canvas-{{ $gift->id }}', '{{ asset($gift->image) }}');
            @endif
        @endforeach
    }

    function loadSVGA(canvasId, url) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) {
            console.warn(`Canvas not found: ${canvasId}`);
            return;
        }

        console.log(`Loading SVGA: ${canvasId}`, url);

        try {
            const player = new SVGA.Player(canvas);
            const parser = new SVGA.Parser();
            
            parser.load(url, function(videoItem) {
                console.log(`✅ Loaded: ${canvasId}`);
                
                player.setVideoItem(videoItem);
                player.setContentMode('AspectFit');
                player.startAnimation();
                player.loops = 0; // Infinite loop
                
                // Store player reference
                svgaPlayers[canvasId] = player;
                
                // Update play/pause button if exists
                const parent = canvas.closest('.gift-card');
                if (parent) {
                    const btn = parent.querySelector('.play-pause-btn i');
                    if (btn) {
                        btn.className = 'fas fa-pause';
                    }
                }
                
            }, function(error) {
                console.error(`❌ Failed to load ${canvasId}:`, error);
                canvas.parentElement.innerHTML = '<span class="text-danger small">Failed to load animation</span>';
            });
            
        } catch (error) {
            console.error(`❌ Error initializing ${canvasId}:`, error);
            canvas.parentElement.innerHTML = '<span class="text-danger small">Init error</span>';
        }
    }

    function toggleAnimation(canvasId) {
        const player = svgaPlayers[canvasId];
        if (!player) {
            console.warn(`Player not found: ${canvasId}`);
            return;
        }
        
        const btn = document.querySelector(`[onclick="toggleAnimation('${canvasId}')"] i`);
        
        if (player.isAnimating) {
            player.pauseAnimation();
            if (btn) btn.className = 'fas fa-play';
        } else {
            player.startAnimation();
            if (btn) btn.className = 'fas fa-pause';
        }
    }

    // Clean up on page unload
    window.addEventListener('beforeunload', function() {
        Object.values(svgaPlayers).forEach(player => {
            try {
                player.stopAnimation();
                player.clear();
            } catch(e) {}
        });
    });
</script>
@endsection