@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-1">
                <i class="fas fa-crown me-2"></i>Special Users (VIP)
            </h3>
            <p class="text-muted mb-0">Manage VIP tiers and their exclusive benefits</p>
        </div>
        <a href="{{ route('special-users.create') }}" class="btn btn-primary px-4 py-2">
            <i class="fas fa-plus-circle me-2"></i>Create New VIP
        </a>
    </div>



    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <div class="d-flex align-items-center">
                <i class="fas fa-table me-2 text-primary"></i>
                <h6 class="fw-bold mb-0">VIP Tiers Overview</h6>
                <span class="badge bg-light text-dark ms-3 px-3 py-2 rounded-pill">
                    <i class="fas fa-crown me-1"></i>Total: {{ $vips->total() }}
                </span>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-3">#</th>
                            <th class="px-3">VIP Tier</th>
                            <th class="px-3">Coin Threshold</th>
                            <th class="px-3">Validity</th>
                            <th class="px-3">VIP Icon</th>
                            <th class="px-3">VIP Image</th>
                            <th class="px-3 text-center">Gifts</th>
                            <th class="px-3 text-center">Actions</th>
                        </tr>

                    </thead>
                    <tbody>
                        @forelse($vips as $vip)
                            @php
                                // Decode single_items JSON
                                $singleItems = is_string($vip->single_items) 
                                    ? json_decode($vip->single_items, true) 
                                    : ($vip->single_items ?? []);
                                
                                // Get individual item paths
                                $frameImage = $singleItems['frame_image'] ?? null;
                                $entranceEffect = $singleItems['entrance_effect_image'] ?? null;
                                $carImage = $singleItems['car_image'] ?? null;
                                $flyingMessage = $singleItems['flying_message_image'] ?? null;
                                
                                // VIP Icon & Banner SVGA check
                                $isVipIconSvga = $vip->vip_icon && str_ends_with(strtolower($vip->vip_icon), '.svga');
                                $isVipBannerSvga = $vip->vip_image && str_ends_with(strtolower($vip->vip_image), '.svga');
                                
                                // Check if files are SVGA format
                                $isFrameSvga = $frameImage && str_ends_with(strtolower($frameImage), '.svga');
                                $isEntranceSvga = $entranceEffect && str_ends_with(strtolower($entranceEffect), '.svga');
                                $isCarSvga = $carImage && str_ends_with(strtolower($carImage), '.svga');
                                $isFlyingSvga = $flyingMessage && str_ends_with(strtolower($flyingMessage), '.svga');
                            @endphp
                            <tr>
                                <td class="px-3 fw-medium">{{ $loop->iteration }}</td>
                                
                                <!-- VIP Name -->
                                <td class="px-3">
                                    <span class="fw-semibold">{{ $vip->name }}</span>
                                    @if($vip->is_active ?? true)
                                        <span class="badge bg-success-soft text-success ms-2">Active</span>
                                    @endif
                                </td>
                                
                                <!-- Coin Threshold -->
                                <td class="px-3">
                                    <span class="badge bg-warning-soft text-dark px-3 py-2">
                                        <i class="fas fa-coins me-1"></i>
                                        {{ number_format($vip->coin_threshold) }}
                                    </span>
                                </td>
                                
                                <!-- Validity -->
                                <td class="px-3">
                                    @php
                                        $validityClass = $vip->validity == 'lifetime' ? 'info' : 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $validityClass }}-soft text-dark px-3 py-2">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        {{ $vip->validity }} {{ $vip->validity != 'lifetime' ? 'days' : '' }}
                                    </span>
                                </td>
                                
                                <!-- VIP Icon -->
                                <td class="px-3">
                                    @if($vip->vip_icon)
                                        @if($isVipIconSvga)
                                            <div class="svga-container-sm" data-src="{{ asset($vip->vip_icon) }}" style="width: 70px; height: 70px;"></div>
                                            <span class="badge svga-badge mt-1">SVGA</span>
                                        @else
                                            <div class="bg-light rounded-3 p-2 text-center" style="width: 70px;">
                                                <img src="{{ asset($vip->vip_icon) }}" 
                                                     alt="{{ $vip->name }} icon"
                                                     class="img-fluid"
                                                     style="max-height: 40px; width: auto;"
                                                     loading="lazy">
                                            </div>
                                        @endif
                                    @else
                                        <span class="badge bg-light text-muted px-3 py-2">
                                            <i class="fas fa-times-circle me-1"></i>No icon
                                        </span>
                                    @endif
                                </td>
                                
                                <!-- VIP Banner -->
                                <td class="px-3">
                                    @if($vip->vip_image)
                                        @if($isVipBannerSvga)
                                            <div class="svga-container-sm" data-src="{{ asset($vip->vip_image) }}" style="width: 80px; height: 45px;"></div>
                                            <span class="badge svga-badge mt-1">SVGA</span>
                                        @else
                                            <div class="position-relative" style="width: 80px;">
                                                <img src="{{ asset($vip->vip_image) }}" 
                                                     alt="{{ $vip->name }} banner"
                                                     class="img-fluid rounded-2 border"
                                                     style="height: 45px; width: 80px; object-fit: cover;"
                                                     loading="lazy">
                                            </div>
                                        @endif
                                    @else
                                        <span class="badge bg-light text-muted px-3 py-2">
                                            <i class="fas fa-times-circle me-1"></i>No banner
                                        </span>
                                    @endif
                                </td>

                                
                                
                                <!-- Gifts Count -->
                                <td class="px-3 text-center">
                                    @php
                                        $giftCount = 0;
                                        if ($vip->gifts) {
                                            $giftCount = $vip->gifts->count();
                                        } elseif ($vip->gift_images) {
                                            $giftImages = is_string($vip->gift_images) 
                                                ? json_decode($vip->gift_images, true) 
                                                : ($vip->gift_images ?? []);
                                            $giftCount = count($giftImages);
                                        }
                                    @endphp
                                    @if($giftCount > 0)
                                        <span class="badge bg-primary-soft text-primary px-3 py-2 rounded-pill">
                                            <i class="fas fa-gift me-1"></i>
                                            {{ $giftCount }}
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted px-3 py-2 rounded-pill">
                                            <i class="fas fa-gift me-1"></i>0
                                        </span>
                                    @endif
                                </td>
                                
                                <!-- Actions -->
                                <td class="px-3 text-center">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('special-users.show', $vip->id) }}" 
                                           class="btn btn-sm btn-info-soft text-dark"
                                           data-bs-toggle="tooltip" 
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('special-users.edit', $vip->id) }}" 
                                           class="btn btn-sm btn-warning-soft text-dark"
                                           data-bs-toggle="tooltip" 
                                           title="Edit VIP">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('special-users.destroy', $vip->id) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('⚠️ Are you sure you want to delete this VIP tier? This action cannot be undone and will remove all associated gifts.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-danger-soft"
                                                    data-bs-toggle="tooltip" 
                                                    title="Delete VIP">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-crown fa-3x text-muted mb-3"></i>
                                        <h5 class="fw-normal text-muted mb-3">No VIP tiers found</h5>
                                        <a href="{{ route('special-users.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus-circle me-2"></i>Create Your First VIP Tier
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($vips->hasPages())
                <div class="mt-4 d-flex justify-content-center">
                    {{ $vips->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .bg-success-soft { background-color: rgba(25, 135, 84, 0.1); }
    .bg-warning-soft { background-color: rgba(255, 193, 7, 0.1); }
    .bg-info-soft { background-color: rgba(13, 202, 240, 0.1); }
    .bg-primary-soft { background-color: rgba(13, 110, 253, 0.1); }
    
    .btn-info-soft {
        background-color: rgba(13, 202, 240, 0.1);
        border: 1px solid rgba(13, 202, 240, 0.2);
        color: #0b5e6b;
    }
    .btn-info-soft:hover {
        background-color: rgba(13, 202, 240, 0.2);
        color: #055160;
    }
    
    .btn-warning-soft {
        background-color: rgba(255, 193, 7, 0.1);
        border: 1px solid rgba(255, 193, 7, 0.2);
        color: #856404;
    }
    .btn-warning-soft:hover {
        background-color: rgba(255, 193, 7, 0.2);
        color: #664d03;
    }
    
    .btn-danger-soft {
        background-color: rgba(220, 53, 69, 0.1);
        border: 1px solid rgba(220, 53, 69, 0.2);
        color: #842029;
    }
    .btn-danger-soft:hover {
        background-color: rgba(220, 53, 69, 0.2);
        color: #58151c;
    }
    
    .empty-state {
        padding: 3rem;
        text-align: center;
    }
    
    /* SVGA Container Styles - FIXED */
    .svga-container {
        width: 60px;
        height: 60px;
        background: #1a1a1a;
        border-radius: 8px;
        margin: 0 auto;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(102, 126, 234, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .svga-container-sm {
        background: #1a1a1a;
        border-radius: 6px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(102, 126, 234, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .svga-container:hover, .svga-container-sm:hover {
        border-color: #667eea;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        transform: scale(1.05);
    }
    
    .svga-container canvas, .svga-container-sm canvas {
        width: 100% !important;
        height: 100% !important;
        object-fit: contain !important;
        display: block;
    }
    
    .svga-badge {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        font-size: 0.65rem;
        padding: 0.2rem 0.4rem;
        border-radius: 4px;
        font-weight: 600;
    }
    
    /* Play overlay */
    .svga-play-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-size: 20px;
        opacity: 0;
        transition: opacity 0.3s ease;
        text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        pointer-events: none;
    }
    
    .svga-container:hover .svga-play-overlay,
    .svga-container-sm:hover .svga-play-overlay {
        opacity: 0.8;
    }
    
    /* Loading indicator */
    .svga-loading {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-size: 10px;
        text-align: center;
    }
</style>

<!-- SVGA Library -->
<script src="https://cdn.jsdelivr.net/npm/svgaplayerweb@2.3.2/build/svga.min.js"></script>

<script>
    // SVGA Player Manager for VIP Index
    (function() {
        'use strict';
        
        // Store players for cleanup
        const svgaPlayers = {};
        
        function init() {
            console.log('🎬 Initializing SVGA Player in VIP Index...');
            
            if (typeof SVGA === 'undefined') {
                console.error('❌ SVGA library not loaded!');
                loadSVGALibrary();
                return;
            }
            
            console.log('✅ SVGA library loaded');
            
            // Initialize tooltips
            initTooltips();
            
            // Load all SVGA animations
            setTimeout(loadAllSVGAPreviews, 500);
        }
        
        function loadSVGALibrary() {
            const script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/svgaplayerweb@2.3.2/build/svga.min.js';
            script.onload = function() {
                console.log('✅ SVGA library loaded via fallback');
                loadAllSVGAPreviews();
            };
            document.head.appendChild(script);
        }
        
        function initTooltips() {
            if (typeof bootstrap !== 'undefined') {
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }
        }
        
        function loadAllSVGAPreviews() {
            // Load SVGA containers
            const containers = document.querySelectorAll('.svga-container[data-src], .svga-container-sm[data-src]');
            console.log(`🔍 Found ${containers.length} SVGA containers`);
            
            containers.forEach((container, index) => {
                const src = container.dataset.src;
                const id = container.id || `svga-${index}-${Date.now()}`;
                container.id = id;
                
                console.log(`📦 Loading SVGA ${index + 1}:`, src);
                
                // Create canvas
                const canvas = document.createElement('canvas');
                canvas.style.width = '100%';
                canvas.style.height = '100%';
                canvas.style.objectFit = 'contain';
                
                // Set canvas dimensions based on container
                const width = container.style.width ? parseInt(container.style.width) : 60;
                const height = container.style.height ? parseInt(container.style.height) : 60;
                canvas.width = width;
                canvas.height = height;
                
                // Clear container and add canvas
                container.innerHTML = '';
                container.appendChild(canvas);
                
                // Add play overlay
                const overlay = document.createElement('div');
                overlay.className = 'svga-play-overlay';
                overlay.innerHTML = '<i class="fas fa-play-circle"></i>';
                container.appendChild(overlay);
                
                // Add loading indicator
                const loading = document.createElement('div');
                loading.className = 'svga-loading';
                loading.innerHTML = 'Loading...';
                container.appendChild(loading);
                
                try {
                    const player = new SVGA.Player(canvas);
                    const parser = new SVGA.Parser();
                    
                    parser.load(src, function(videoItem) {
                        loading.remove();
                        console.log(`✅ Loaded SVGA: ${src.split('/').pop()}`);
                        
                        player.setVideoItem(videoItem);
                        player.setContentMode('AspectFit');
                        player.startAnimation();
                        player.loops = 0; // Infinite loop
                        
                        // Store player reference
                        svgaPlayers[id] = player;
                        container._svgaPlayer = player;
                        
                        // Click to play/pause
                        container.addEventListener('click', function(e) {
                            e.stopPropagation();
                            if (player.isAnimating) {
                                player.pauseAnimation();
                                overlay.innerHTML = '<i class="fas fa-play-circle"></i>';
                            } else {
                                player.startAnimation();
                                overlay.innerHTML = '<i class="fas fa-pause-circle"></i>';
                            }
                        });
                        
                    }, function(error) {
                        console.error(`❌ Failed to load SVGA:`, error);
                        loading.innerHTML = 'Error';
                        loading.style.color = '#ff6b6b';
                    });
                    
                } catch (error) {
                    console.error(`❌ Error initializing SVGA:`, error);
                    loading.innerHTML = 'Error';
                    loading.style.color = '#ff6b6b';
                }
            });
        }
        
        // Initialize when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
        
        // Cleanup on page unload
        window.addEventListener('beforeunload', function() {
            Object.values(svgaPlayers).forEach(player => {
                try {
                    player.stopAnimation();
                    player.clear();
                } catch(e) {}
            });
        });
        
    })();
</script>

<!-- Bootstrap JS for tooltips -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@endsection