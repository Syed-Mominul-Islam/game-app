@php
    // Define variables outside the if block to use in modal
    $ext = null;
    $isSVGA = false;
    $isVideo = false;
    $isGIF = false;
    $isImage = false;
    $imageUrl = null;
    
    if($gift->image) {
        $ext = strtolower(pathinfo($gift->image, PATHINFO_EXTENSION));
        $isVideo = in_array($ext, ['mp4', 'webm', 'ogg', 'mov', 'avi']);
        $isSVGA = in_array($ext, ['svga']);
        $isGIF = $ext === 'gif';
        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'bmp', 'svg']);
        $imageUrl = asset($gift->image);
    }
@endphp

<div class="gift-card-wrapper position-relative">
    <div class="card h-100 border shadow-sm gift-card overflow-hidden">
        <!-- Header Section -->
        <div class="card-header bg-white border-bottom-0 pb-0 px-4 pt-4">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <!-- Gift Name -->
                <div class="d-flex align-items-center">
                    <div class="gift-name-container flex-grow-1">
                        <h5 class="card-title fw-semibold mb-0 text-truncate" 
                            title="{{ $gift->gift_name }}">
                            {{ $gift->gift_name }}
                        </h5>
                    </div>
                </div>
                
                <!-- Coin Value -->
                <div class="coin-badge ms-2">
                    <span class="badge bg-success bg-gradient fs-6 fw-semibold px-3 py-2 rounded-pill shadow-sm">
                        <i class="fas fa-coins me-1"></i>
                        <span class="coin-value">{{ number_format($gift->coin) }}</span>
                    </span>
                </div>
            </div>
            
            <!-- Category Badge -->
            <div class="category-badge mb-3">
                <span class="badge bg-light text-dark border">
                    <i class="fas fa-tag me-1"></i>
                    {{ $gift->category->category_name ?? 'Uncategorized' }}
                </span>
            </div>
        </div>
        
        <!-- Divider -->
        <hr class="mx-4 my-0">
        
        <!-- Body Section (Image/Video/SVGA) -->
        <div class="card-body p-0 position-relative" style="height: 200px;">
            @if($gift->image)
                @if($isSVGA)
                    <!-- SVGA Animation (Lazy Loaded) -->
                    <div class="gift-media-container bg-dark h-100 w-100 position-relative svga-container" 
                         id="svga_container_{{ $gift->id }}"
                         data-svga-url="{{ $imageUrl }}"
                         data-svga-loaded="false"
                         data-gift-id="{{ $gift->id }}"
                         onclick="handleSvgaClick('{{ $gift->id }}', '{{ $gift->gift_name }}', '{{ $imageUrl }}')">
                        
                        <!-- Canvas for SVGA (hidden by default) -->
                        <canvas id="svga_canvas_{{ $gift->id }}"
                                class="svga-canvas w-100 h-100"
                                style="display: none;"></canvas>
                        
                        <!-- Preview overlay (shown by default) -->
                        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center" 
                             id="svga_overlay_{{ $gift->id }}">
                            <i class="fas fa-play-circle text-white fs-1 mb-2"></i>
                            <span class="text-white small fw-medium">SVGA Animation</span>
                            <span class="text-white-50 mt-1 small">Click to preview</span>
                        </div>
                        
                        <!-- Loading indicator -->
                        <div class="position-absolute top-0 start-0 w-100 h-100 d-none align-items-center justify-content-center bg-dark bg-opacity-75" 
                             id="svga_loading_{{ $gift->id }}">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <span class="text-white ms-2 small">Loading animation...</span>
                        </div>
                        
                        <!-- Error overlay -->
                        <div class="position-absolute top-0 start-0 w-100 h-100 d-none align-items-center justify-content-center bg-danger bg-opacity-25" 
                             id="svga_error_{{ $gift->id }}">
                            <div class="text-center">
                                <i class="fas fa-exclamation-triangle text-white fs-1 mb-2"></i>
                                <span class="text-white small d-block">Failed to load</span>
                                <span class="text-white-50 small d-block mt-1">Click to retry</span>
                            </div>
                        </div>
                        
                        <!-- Type Badge -->
                        <div class="position-absolute bottom-0 end-0 m-3">
                            <span class="badge bg-danger fw-semibold px-3 py-1">
                                <i class="fas fa-play-circle me-1"></i> SVGA
                            </span>
                        </div>
                    </div>
                    
                @elseif($isVideo)
                    <!-- Video Player (Lazy Loading) -->
                    <div class="gift-media-container bg-dark h-100 w-100 position-relative">
                        <video class="w-100 h-100 lazy-video" 
                               style="object-fit: cover;"
                               preload="none"
                               data-src="{{ $imageUrl }}"
                               poster="{{ asset('placeholder/video-thumbnail.jpg') }}">
                            Your browser does not support the video tag.
                        </video>
                        <!-- Type Badge -->
                        <div class="position-absolute bottom-0 end-0 m-3">
                            <span class="badge bg-primary fw-semibold px-3 py-1">
                                <i class="fas fa-video me-1"></i> {{ strtoupper($ext) }}
                            </span>
                        </div>
                    </div>
                    
                @elseif($isGIF)
                    <!-- GIF Image (Lazy Loading) -->
                    <div class="gift-media-container h-100 w-100 position-relative">
                        <img data-src="{{ $imageUrl }}" 
                             alt="{{ $gift->gift_name }}" 
                             class="h-100 w-100 lazy-image"
                             style="object-fit: cover;"
                             src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 200'%3E%3Crect fill='%23f0f0f0' width='400' height='200'/%3E%3C/svg%3E">
                        <!-- Type Badge -->
                        <div class="position-absolute bottom-0 end-0 m-3">
                            <span class="badge bg-warning text-dark fw-semibold px-3 py-1">
                                <i class="fas fa-play-circle me-1"></i> GIF
                            </span>
                        </div>
                    </div>
                    
                @elseif($isImage)
                    <!-- Regular Image (Lazy Loading) -->
                    <div class="gift-media-container h-100 w-100 position-relative">
                        <img data-src="{{ $imageUrl }}" 
                             alt="{{ $gift->gift_name }}" 
                             class="h-100 w-100 lazy-image"
                             style="object-fit: cover;"
                             src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 200'%3E%3Crect fill='%23f0f0f0' width='400' height='200'/%3E%3C/svg%3E">
                        <!-- Type Badge -->
                        <div class="position-absolute bottom-0 end-0 m-3">
                            <span class="badge bg-info fw-semibold px-3 py-1">
                                <i class="fas fa-image me-1"></i> IMAGE
                            </span>
                        </div>
                    </div>
                    
                @else
                    <!-- Unknown Format -->
                    <div class="gift-media-container bg-light bg-gradient h-100 w-100 d-flex flex-column align-items-center justify-content-center">
                        <i class="fas fa-file-alt text-muted fs-1 mb-2"></i>
                        <span class="text-muted small">{{ strtoupper($ext) }} File</span>
                        <!-- Type Badge -->
                        <div class="position-absolute bottom-0 end-0 m-3">
                            <span class="badge bg-secondary fw-semibold px-3 py-1">
                                <i class="fas fa-file me-1"></i> {{ strtoupper($ext) }}
                            </span>
                        </div>
                    </div>
                @endif
                
            @else
                <!-- No Image -->
                <div class="gift-media-container bg-light bg-gradient h-100 w-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="fas fa-gift text-muted fs-1 mb-2"></i>
                    <span class="text-muted small">No Image</span>
                </div>
            @endif
            
            <!-- Hover Overlay with Actions -->
            <div class="hover-action-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                <div class="action-buttons d-flex gap-2">
                    <!-- Preview Button -->
                    @if($gift->image)
                        <button type="button" class="btn btn-light btn-action rounded-circle shadow-lg"
                                onclick="previewGift('{{ $gift->id }}', '{{ $gift->gift_name }}', '{{ $imageUrl }}', '{{ $ext }}')"
                                title="Preview Gift">
                            <i class="fas fa-eye text-primary"></i>
                        </button>
                    @endif
                    
                    <!-- Edit Button -->
                    <button type="button" class="btn btn-light btn-action rounded-circle shadow-lg"
                            data-bs-toggle="modal"
                            data-bs-target="#editGiftModal"
                            onclick="setEditGiftData(
                                '{{ $gift->id }}',
                                '{{ $gift->gift_name }}',
                                '{{ $gift->coin }}',
                                '{{ $gift->type }}',
                                '{{ $gift->gift_category_id }}',
                                '{{ $gift->image }}',
                                '{{ $ext ?? '' }}'
                            )"
                            title="Edit Gift">
                        <i class="fas fa-edit text-warning"></i>
                    </button>
                    
                    <!-- Delete Button -->
                    <button type="button" class="btn btn-light btn-action rounded-circle shadow-lg"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteGiftModal"
                            onclick="setDeleteGiftData('{{ $gift->id }}', '{{ $gift->gift_name }}')"
                            title="Delete Gift">
                        <i class="fas fa-trash-alt text-danger"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Footer Section -->
        <div class="card-footer bg-white border-top-0 px-4 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted small">
                    <i class="fas fa-calendar-alt me-1"></i>
                    {{ $gift->created_at->format('M d, Y') }}
                </span>
                
                @if($gift->updated_at->gt($gift->created_at))
                <span class="badge bg-light text-muted border small">
                    <i class="fas fa-sync-alt me-1"></i> Updated
                </span>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .gift-card-wrapper {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .gift-card-wrapper:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    }
    
    .gift-card {
        border-radius: 12px;
        border: 1px solid #e9ecef;
    }
    
    .gift-media-container {
        overflow: hidden;
        cursor: pointer;
    }
    
    .gift-card-wrapper:hover .gift-media-container img {
        transform: scale(1.05);
    }
    
    .gift-media-container img {
        transition: transform 0.5s ease;
    }
    
    /* Lazy loading placeholder */
    .lazy-image, .lazy-video {
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .lazy-image.loaded, .lazy-video.loaded {
        opacity: 1;
    }
    
    /* SVGA Styles */
    .svga-container {
        position: relative;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .svga-container:hover {
        opacity: 0.9;
    }
    
    .svga-canvas {
        width: 100% !important;
        height: 100% !important;
        object-fit: contain !important;
    }
    
    /* Hover Overlay */
    .hover-action-overlay {
        background: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.7) 100%);
        opacity: 0;
        transition: all 0.3s ease;
        pointer-events: none;
    }
    
    .gift-card-wrapper:hover .hover-action-overlay {
        opacity: 1;
        pointer-events: all;
    }
    
    .btn-action {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid rgba(255,255,255,0.9);
        background: rgba(255,255,255,0.95) !important;
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.3s ease;
    }
    
    .gift-card-wrapper:hover .btn-action {
        opacity: 1;
        transform: translateY(0);
    }
    
    .btn-action:nth-child(1) { transition-delay: 0.05s; }
    .btn-action:nth-child(2) { transition-delay: 0.1s; }
    .btn-action:nth-child(3) { transition-delay: 0.15s; }
    
    .btn-action:hover {
        transform: scale(1.1);
    }
</style>

<!-- View Gift Modal -->
<div class="modal fade" id="viewGiftModal{{ $gift->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-gift me-2"></i> Gift Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    @if($gift->image)
                        @if($isSVGA)
                        <div class="bg-dark rounded p-3 mb-3">
                            <canvas id="svga_modal_{{ $gift->id }}"
                                    style="width: 100%; height: 200px;"></canvas>
                        </div>
                        @elseif($isVideo)
                        <div class="bg-dark rounded p-3 mb-3">
                            <video class="w-100" controls style="height: 200px;">
                                <source src="{{ $imageUrl }}" type="video/{{ $ext }}">
                            </video>
                        </div>
                        @else
                        <img src="{{ $imageUrl }}" 
                             alt="{{ $gift->gift_name }}" 
                             class="img-fluid rounded mb-3"
                             style="max-height: 200px;">
                        @endif
                    @endif
                </div>
                
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between">
                        <span class="fw-medium">Name:</span>
                        <span>{{ $gift->gift_name }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span class="fw-medium">Coins:</span>
                        <span class="badge bg-success">{{ $gift->coin }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span class="fw-medium">Type:</span>
                        <span class="badge bg-{{ $isVideo ? 'primary' : ($isSVGA ? 'danger' : ($isGIF ? 'warning' : ($isImage ? 'info' : 'secondary'))) }}">
                            @if($isVideo)
                                VIDEO
                            @elseif($isSVGA)
                                SVGA
                            @elseif($isGIF)
                                GIF
                            @elseif($isImage)
                                IMAGE
                            @elseif($ext)
                                {{ strtoupper($ext) }}
                            @else
                                FILE
                            @endif
                        </span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span class="fw-medium">Category:</span>
                        <span>{{ $gift->category->category_name ?? 'Uncategorized' }}</span>
                    </div>
                    @if($gift->image)
                    <div class="list-group-item d-flex justify-content-between">
                        <span class="fw-medium">File:</span>
                        <span class="text-truncate" style="max-width: 200px;">{{ basename($gift->image) }}</span>
                    </div>
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- IMPORTANT: Move this to your main layout file, load it only ONCE -->
<script src="https://unpkg.com/svga/dist/index.min.js"></script>

<script>
// Global SVGA player registry for cleanup
if (!window.svgaPlayers) {
    window.svgaPlayers = new Map();
}

// Cleanup function to prevent memory leaks
function cleanupSvgaPlayer(playerId) {
    if (window.svgaPlayers.has(playerId)) {
        const player = window.svgaPlayers.get(playerId);
        try {
            if (player && player.clear) {
                player.clear();
            }
        } catch (e) {
            console.warn('Error clearing SVGA player:', e);
        }
        window.svgaPlayers.delete(playerId);
    }
}

// Handle SVGA click - load on demand
async function handleSvgaClick(giftId, giftName, svgaUrl) {
    const container = document.getElementById('svga_container_' + giftId);
    const isLoaded = container?.getAttribute('data-svga-loaded') === 'true';
    
    // If already loaded, show preview modal
    if (isLoaded) {
        showSvgaPreviewModal(giftId, giftName, svgaUrl);
        return;
    }
    
    // Otherwise load it first in the card, then show modal
    try {
        await loadSvgaInCard(giftId, svgaUrl);
        setTimeout(() => {
            showSvgaPreviewModal(giftId, giftName, svgaUrl);
        }, 300);
    } catch (error) {
        console.error('Failed to load SVGA:', error);
        showSvgaPreviewModal(giftId, giftName, svgaUrl);
    }
}

// Load SVGA in card (on-demand)
async function loadSvgaInCard(cardId, svgaUrl) {
    const container = document.getElementById('svga_container_' + cardId);
    const canvas = document.getElementById('svga_canvas_' + cardId);
    const overlay = document.getElementById('svga_overlay_' + cardId);
    const loading = document.getElementById('svga_loading_' + cardId);
    const error = document.getElementById('svga_error_' + cardId);
    
    if (!canvas || !container) {
        throw new Error('Canvas or container not found');
    }
    
    // Check if already loaded
    if (container.getAttribute('data-svga-loaded') === 'true') {
        return;
    }
    
    try {
        // Show loading
        if (overlay) overlay.style.display = 'none';
        if (loading) {
            loading.classList.remove('d-none');
            loading.classList.add('d-flex');
        }
        if (error) error.classList.add('d-none');
        
        // Cleanup previous player if exists
        cleanupSvgaPlayer('card_' + cardId);
        
        // Load SVGA
        const { Parser, Player } = SVGA;
        const parser = new Parser();
        const svgaData = await parser.load(svgaUrl);
        
        // Create player
        const player = new Player(canvas);
        await player.mount(svgaData);
        
        // Store player reference
        window.svgaPlayers.set('card_' + cardId, player);
        
        // Show canvas, hide loading
        canvas.style.display = 'block';
        if (loading) loading.classList.add('d-none');
        
        // Mark as loaded
        container.setAttribute('data-svga-loaded', 'true');
        
        // Start animation
        player.startAnimation();
        
        console.log('SVGA loaded successfully for card:', cardId);
        
    } catch (err) {
        console.error('Error loading SVGA for card ' + cardId + ':', err);
        
        // Show error
        if (loading) loading.classList.add('d-none');
        if (error) {
            error.classList.remove('d-none');
            error.classList.add('d-flex');
        }
        if (canvas) canvas.style.display = 'none';
        
        // Reset loaded state for retry
        container.setAttribute('data-svga-loaded', 'false');
        
        throw err;
    }
}

// Show SVGA preview modal
async function showSvgaPreviewModal(giftId, giftName, svgaUrl) {
    try {
        const previewModal = new bootstrap.Modal(document.getElementById('previewGiftModal'));
        const title = document.getElementById('previewGiftTitle');
        const subtitle = document.getElementById('previewGiftSubtitle');
        const content = document.getElementById('giftPreviewContent');
        const controls = document.getElementById('giftPreviewControls');
        const loading = document.getElementById('modalLoading');
        const error = document.getElementById('modalError');
        
        // Set modal info
        if (title) title.textContent = giftName;
        if (subtitle) subtitle.textContent = 'SVGA Animation';
        
        // Reset states
        if (content) content.innerHTML = '';
        if (controls) controls.classList.add('d-none');
        if (loading) loading.classList.remove('d-none');
        if (error) error.classList.add('d-none');
        
        // Cleanup previous modal player
        cleanupSvgaPlayer('modal_preview');
        
        // Create canvas
        const canvas = document.createElement('canvas');
        canvas.id = 'svga_preview_canvas';
        canvas.width = 800;
        canvas.height = 400;
        canvas.style.width = '100%';
        canvas.style.height = '400px';
        canvas.style.backgroundColor = '#000';
        canvas.style.borderRadius = '8px';
        
        if (content) content.appendChild(canvas);
        
        // Show modal
        previewModal.show();
        
        // Load SVGA
        const { Parser, Player } = SVGA;
        const parser = new Parser();
        const svgaData = await parser.load(svgaUrl);
        
        const player = new Player(canvas);
        await player.mount(svgaData);
        
        // Store player reference
        window.svgaPlayers.set('modal_preview', player);
        
        // Start animation
        player.startAnimation();
        
        // Hide loading, show controls
        if (loading) loading.classList.add('d-none');
        if (controls) controls.classList.remove('d-none');
        
        // Cleanup when modal is closed
        document.getElementById('previewGiftModal')?.addEventListener('hidden.bs.modal', function() {
            cleanupSvgaPlayer('modal_preview');
        }, { once: true });
        
    } catch (error) {
        console.error('SVGA preview error:', error);
        showModalError('Failed to load SVGA animation: ' + error.message);
    }
}

// Show modal error
function showModalError(message) {
    const loading = document.getElementById('modalLoading');
    const error = document.getElementById('modalError');
    const errorText = document.getElementById('modalErrorText');
    
    if (loading) loading.classList.add('d-none');
    if (error) error.classList.remove('d-none');
    if (errorText) errorText.textContent = message;
}

// Load SVGA in view modal
async function loadSvgaInModal(giftId, svgaUrl) {
    try {
        const canvas = document.getElementById('svga_modal_' + giftId);
        if (!canvas) return;
        
        // Cleanup previous player
        cleanupSvgaPlayer('modal_' + giftId);
        
        // Load new SVGA
        const { Parser, Player } = SVGA;
        const parser = new Parser();
        const svgaData = await parser.load(svgaUrl);
        
        const player = new Player(canvas);
        await player.mount(svgaData);
        
        // Store player reference
        window.svgaPlayers.set('modal_' + giftId, player);
        
        // Start animation
        player.startAnimation();
        
    } catch (error) {
        console.error('Modal SVGA error:', error);
    }
}

// Preview gift (unified function for all types)
function previewGift(giftId, giftName, fileUrl, fileExt = null) {
    if (!fileExt && fileUrl) {
        fileExt = fileUrl.split('.').pop().toLowerCase();
    }
    
    const isSvga = fileExt === 'svga';
    
    if (isSvga) {
        handleSvgaClick(giftId, giftName, fileUrl);
    } else {
        const modalElement = document.getElementById('viewGiftModal' + giftId);
        if (modalElement) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    }
}

// Set edit gift modal data
function setEditGiftData(id, name, coin, type, category, image, extension) {
    document.getElementById('edit_gift_id').value = id;
    document.getElementById('edit_gift_name').value = name;
    document.getElementById('edit_coin').value = coin;
    document.getElementById('edit_type').value = type;
    document.getElementById('edit_gift_category_id').value = category;
    document.getElementById('editGiftForm').action = `/gifts/${id}`;
    
    const currentImage = document.getElementById('edit_current_image');
    if (currentImage && image) {
        currentImage.src = "{{ asset('') }}" + image;
        currentImage.style.display = 'block';
    }
}

// Set delete gift modal data
function setDeleteGiftData(id, name) {
    document.getElementById('deleteGiftName').textContent = name;
    document.getElementById('deleteGiftForm').action = `/gifts/${id}`;
}

// Lazy loading for images and videos using Intersection Observer
document.addEventListener('DOMContentLoaded', function() {
    // Intersection Observer for lazy loading
    const lazyLoadObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                
                if (element.classList.contains('lazy-image')) {
                    element.src = element.dataset.src;
                    element.onload = () => element.classList.add('loaded');
                    observer.unobserve(element);
                } else if (element.classList.contains('lazy-video')) {
                    const source = document.createElement('source');
                    source.src = element.dataset.src;
                    source.type = 'video/' + element.dataset.src.split('.').pop();
                    element.appendChild(source);
                    element.load();
                    element.classList.add('loaded');
                    observer.unobserve(element);
                }
            }
        });
    }, {
        rootMargin: '50px', // Start loading 50px before entering viewport
        threshold: 0.01
    });
    
    // Observe all lazy images and videos
    document.querySelectorAll('.lazy-image, .lazy-video').forEach(el => {
        lazyLoadObserver.observe(el);
    });
    
    // Check if SVGA library is loaded
    if (typeof SVGA !== 'undefined') {
        console.log('SVGA library loaded successfully');
    } else {
        console.error('SVGA library not loaded');
    }
    
    // Cleanup players when page unloads
    window.addEventListener('beforeunload', function() {
        window.svgaPlayers.forEach((player, key) => {
            cleanupSvgaPlayer(key);
        });
    });
});
</script>