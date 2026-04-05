@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 bg-gradient-primary text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="display-6 fw-bold mb-1">
                                <i class="fas fa-edit me-3"></i>Edit VIP Tier
                            </h3>
                            <p class="mb-0 opacity-75">Update VIP information and manage exclusive benefits</p>
                        </div>
                        <div>
                            <span class="badge bg-white text-primary px-4 py-3 rounded-pill fs-6">
                                <i class="fas fa-crown me-2"></i>{{ $vip->name }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <form action="{{ route('special-users.update', $vip->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Basic Information Card -->
        <div class="card border-0 shadow-lg mb-4">
            <div class="card-header bg-white py-3 border-0">
                <div class="d-flex align-items-center">
                    <div class="icon-circle bg-primary-soft me-3">
                        <i class="fas fa-info-circle text-primary"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">Basic Information</h5>
                        <p class="text-muted small mb-0">Edit VIP tier details and settings</p>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <!-- VIP Name -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" 
                                   name="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="nameInput"
                                   placeholder="Enter VIP name"
                                   value="{{ old('name', $vip->name) }}" 
                                   required 
                                   maxlength="20">
                            <label for="nameInput">
                                <i class="fas fa-crown me-2 text-primary"></i>VIP Tier Name
                                <span class="text-danger">*</span>
                            </label>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Maximum 20 characters</div>
                        </div>
                    </div>

                    <!-- Coin Threshold -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number" 
                                   name="coin_threshold" 
                                   class="form-control @error('coin_threshold') is-invalid @enderror" 
                                   id="coinThresholdInput"
                                   placeholder="Enter coin threshold"
                                   value="{{ old('coin_threshold', $vip->coin_threshold) }}" 
                                   required 
                                   min="0">
                            <label for="coinThresholdInput">
                                <i class="fas fa-coins me-2 text-warning"></i>Coin Threshold
                                <span class="text-danger">*</span>
                            </label>
                            @error('coin_threshold')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Minimum coins required for this VIP tier</div>
                        </div>
                    </div>

                    <!-- Validity -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="validity" class="form-select @error('validity') is-invalid @enderror" id="validitySelect" required>
                                <option value="" disabled>Select validity period</option>
                                <option value="30" {{ old('validity', $vip->validity) == '30' ? 'selected' : '' }}>30 Days</option>
                                <option value="60" {{ old('validity', $vip->validity) == '60' ? 'selected' : '' }}>60 Days</option>
                                <option value="90" {{ old('validity', $vip->validity) == '90' ? 'selected' : '' }}>90 Days</option>
                                <option value="180" {{ old('validity', $vip->validity) == '180' ? 'selected' : '' }}>180 Days</option>
                                <option value="365" {{ old('validity', $vip->validity) == '365' ? 'selected' : '' }}>1 Year</option>
                                <option value="lifetime" {{ old('validity', $vip->validity) == 'lifetime' ? 'selected' : '' }}>Lifetime</option>
                            </select>
                            <label for="validitySelect">
                                <i class="fas fa-calendar-alt me-2 text-info"></i>Validity Period
                                <span class="text-danger">*</span>
                            </label>
                            @error('validity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- VIP Media Card -->
        <div class="card border-0 shadow-lg mb-4">
            <div class="card-header bg-white py-3 border-0">
                <div class="d-flex align-items-center">
                    <div class="icon-circle bg-primary-soft me-3">
                        <i class="fas fa-image text-primary"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">VIP Media</h5>
                        <p class="text-muted small mb-0">Upload or update VIP icons and banners (SVGA supported)</p>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <!-- VIP Icon -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-upload me-2 text-primary"></i>VIP Icon (SVGA Supported)
                        </label>
                        <div class="upload-area border rounded-3 p-4 text-center bg-light" onclick="document.getElementById('vipIcon').click()">
                            <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                            <p class="mb-2 text-muted">Click or drag & drop to upload new icon</p>
                            <small class="text-muted">Supported: JPG, PNG, GIF, SVGA • Max: 5MB</small>
                            <input type="file" name="vip_icon" id="vipIcon" class="d-none" accept="image/*,.svga">
                        </div>
                        @if($vip->vip_icon)
                            <div class="mt-3">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge bg-primary-soft text-primary px-3 py-2">Current Icon</span>
                                    @if(str_ends_with(strtolower($vip->vip_icon), '.svga'))
                                        <span class="badge svga-badge">
                                            <i class="fas fa-film me-1"></i>SVGA Animation
                                        </span>
                                    @endif
                                </div>
                                <div class="current-preview d-flex align-items-center gap-3">
                                    @if(str_ends_with(strtolower($vip->vip_icon), '.svga'))
                                        <div class="svga-preview" style="width: 80px; height: 80px;">
                                            <canvas id="icon-preview-{{ $vip->id }}" width="80" height="80" data-src="{{ asset($vip->vip_icon) }}"></canvas>
                                        </div>
                                    @else
                                        <div class="image-preview-wrapper">
                                            <img src="{{ asset($vip->vip_icon) }}" alt="VIP Icon" class="img-preview">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                        @error('vip_icon')
                            <small class="text-danger d-block mt-2">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- VIP Banner -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-upload me-2 text-primary"></i>VIP Banner (SVGA Supported)
                        </label>
                        <div class="upload-area border rounded-3 p-4 text-center bg-light" onclick="document.getElementById('vipImage').click()">
                            <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                            <p class="mb-2 text-muted">Click or drag & drop to upload new banner</p>
                            <small class="text-muted">Supported: JPG, PNG, GIF, SVGA • Max: 5MB</small>
                            <input type="file" name="vip_image" id="vipImage" class="d-none" accept="image/*,.svga">
                        </div>
                        @if($vip->vip_image)
                            <div class="mt-3">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge bg-primary-soft text-primary px-3 py-2">Current Banner</span>
                                    @if(str_ends_with(strtolower($vip->vip_image), '.svga'))
                                        <span class="badge svga-badge">
                                            <i class="fas fa-film me-1"></i>SVGA Banner
                                        </span>
                                    @endif
                                </div>
                                <div class="current-preview d-flex align-items-center gap-3">
                                    @if(str_ends_with(strtolower($vip->vip_image), '.svga'))
                                        <div class="svga-preview" style="width: 180px; height: 80px;">
                                            <canvas id="banner-preview-{{ $vip->id }}" width="180" height="80" data-src="{{ asset($vip->vip_image) }}"></canvas>
                                        </div>
                                    @else
                                        <div class="image-preview-wrapper banner">
                                            <img src="{{ asset($vip->vip_image) }}" alt="VIP Banner" class="img-preview banner">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                        @error('vip_image')
                            <small class="text-danger d-block mt-2">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Single Items Card - FIXED WITH PROPER SVGA SIZES -->
        <div class="card border-0 shadow-lg mb-4">
            <div class="card-header bg-white py-3 border-0">
                <div class="d-flex align-items-center">
                    <div class="icon-circle bg-primary-soft me-3">
                        <i class="fas fa-gift text-primary"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">Single Items (SGVA)</h5>
                        <p class="text-muted small mb-0">Update SVGA animations and static images - SVGA files play automatically</p>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <!-- Frame Image - 80x80 -->
                    <div class="col-md-6 col-lg-3">
                        <div class="single-item-card h-100">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-frame me-2 text-primary"></i>Frame
                            </label>
                            <div class="file-input-group">
                                <input type="file" name="frame_image" class="form-control" accept="image/*,.svga">
                                <small class="text-muted d-block mt-2">SVGA, PNG, GIF, JPG</small>
                            </div>
                            @if($vip->frame?->image)
                                <div class="mt-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge bg-success-soft text-success">Current</span>
                                        @if(str_ends_with(strtolower($vip->frame->image), '.svga'))
                                            <span class="badge svga-badge">
                                                <i class="fas fa-film me-1"></i>SVGA
                                            </span>
                                        @endif
                                    </div>
                                    <div class="current-preview">
                                        @if(str_ends_with(strtolower($vip->frame->image), '.svga'))
                                            <div class="svga-container" style="width: 80px; height: 80px; margin: 0 auto;">
                                                <canvas id="frame-preview-{{ $vip->id }}" width="80" height="80" data-src="{{ asset($vip->frame->image) }}"></canvas>
                                                <div class="svga-play-overlay">
                                                    <i class="fas fa-play-circle"></i>
                                                </div>
                                            </div>
                                        @else
                                            <div class="d-flex justify-content-center">
                                                <img src="{{ asset($vip->frame->image) }}" alt="Frame" class="img-thumbnail" style="max-width: 80px; max-height: 80px; object-fit: contain;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Entrance Effect - 80x80 -->
                    <div class="col-md-6 col-lg-3">
                        <div class="single-item-card h-100">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-star me-2 text-primary"></i>Entrance Effect
                            </label>
                            <div class="file-input-group">
                                <input type="file" name="entrance_effect_image" class="form-control" accept="image/*,.svga">
                                <small class="text-muted d-block mt-2">SVGA, GIF, PNG, JPG</small>
                            </div>
                            @if($vip->entranceEffect?->image)
                                <div class="mt-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge bg-success-soft text-success">Current</span>
                                        @if(str_ends_with(strtolower($vip->entranceEffect->image), '.svga'))
                                            <span class="badge svga-badge">
                                                <i class="fas fa-film me-1"></i>SVGA
                                            </span>
                                        @endif
                                    </div>
                                    <div class="current-preview">
                                        @if(str_ends_with(strtolower($vip->entranceEffect->image), '.svga'))
                                            <div class="svga-container" style="width: 80px; height: 80px; margin: 0 auto;">
                                                <canvas id="entrance-preview-{{ $vip->id }}" width="80" height="80" data-src="{{ asset($vip->entranceEffect->image) }}"></canvas>
                                                <div class="svga-play-overlay">
                                                    <i class="fas fa-play-circle"></i>
                                                </div>
                                            </div>
                                        @else
                                            <div class="d-flex justify-content-center">
                                                <img src="{{ asset($vip->entranceEffect->image) }}" alt="Entrance" class="img-thumbnail" style="max-width: 80px; max-height: 80px; object-fit: contain;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Car Image - 80x80 -->
                    <div class="col-md-6 col-lg-3">
                        <div class="single-item-card h-100">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-car me-2 text-primary"></i>Car 
                            </label>
                            <div class="file-input-group">
                                <input type="file" name="car_image" class="form-control" accept="image/*,.svga">
                                <small class="text-muted d-block mt-2">SVGA, PNG, GIF, JPG</small>
                            </div>
                            @if($vip->car?->image)
                                <div class="mt-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge bg-success-soft text-success">Current</span>
                                        @if(str_ends_with(strtolower($vip->car->image), '.svga'))
                                            <span class="badge svga-badge">
                                                <i class="fas fa-film me-1"></i>SVGA
                                            </span>
                                        @endif
                                    </div>
                                    <div class="current-preview">
                                        @if(str_ends_with(strtolower($vip->car->image), '.svga'))
                                            <div class="svga-container" style="width: 80px; height: 80px; margin: 0 auto;">
                                                <canvas id="car-preview-{{ $vip->id }}" width="80" height="80" data-src="{{ asset($vip->car->image) }}"></canvas>
                                                <div class="svga-play-overlay">
                                                    <i class="fas fa-play-circle"></i>
                                                </div>
                                            </div>
                                        @else
                                            <div class="d-flex justify-content-center">
                                                <img src="{{ asset($vip->car->image) }}" alt="Car" class="img-thumbnail" style="max-width: 80px; max-height: 80px; object-fit: contain;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Flying Message - 80x80 -->
                    <div class="col-md-6 col-lg-3">
                        <div class="single-item-card h-100">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-paper-plane me-2 text-primary"></i>Flying Message
                            </label>
                            <div class="file-input-group">
                                <input type="file" name="flying_message_image" class="form-control" accept="image/*,.svga">
                                <small class="text-muted d-block mt-2">SVGA, PNG, GIF, JPG</small>
                            </div>
                            @if($vip->flyingMessage?->image)
                                <div class="mt-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge bg-success-soft text-success">Current</span>
                                        @if(str_ends_with(strtolower($vip->flyingMessage->image), '.svga'))
                                            <span class="badge svga-badge">
                                                <i class="fas fa-film me-1"></i>SVGA
                                            </span>
                                        @endif
                                    </div>
                                    <div class="current-preview">
                                        @if(str_ends_with(strtolower($vip->flyingMessage->image), '.svga'))
                                            <div class="svga-container" style="width: 80px; height: 80px; margin: 0 auto;">
                                                <canvas id="flying-preview-{{ $vip->id }}" width="80" height="80" data-src="{{ asset($vip->flyingMessage->image) }}"></canvas>
                                                <div class="svga-play-overlay">
                                                    <i class="fas fa-play-circle"></i>
                                                </div>
                                            </div>
                                        @else
                                            <div class="d-flex justify-content-center">
                                                <img src="{{ asset($vip->flyingMessage->image) }}" alt="Flying Message" class="img-thumbnail" style="max-width: 80px; max-height: 80px; object-fit: contain;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Existing Gifts Card -->
        @if($vip->gifts->count() > 0)
        <div class="card border-0 shadow-lg mb-4">
            <div class="card-header bg-white py-3 border-0">
                <div class="d-flex align-items-center">
                    <div class="icon-circle bg-primary-soft me-3">
                        <i class="fas fa-gifts text-primary"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">Existing Gifts</h5>
                        <p class="text-muted small mb-0">Select gifts to delete from this VIP tier</p>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    @foreach($vip->gifts as $gift)
                        <div class="col-md-4 col-lg-3 col-xl-2">
                            <div class="gift-card">
                                <div class="gift-image-wrapper">
                                    @if(str_ends_with(strtolower($gift->image), '.svga'))
                                        <div class="svga-container" style="width: 120px; height: 120px;">
                                            <canvas id="gift-preview-{{ $gift->id }}" width="120" height="120" data-src="{{ asset($gift->image) }}"></canvas>
                                            <div class="svga-play-overlay">
                                                <i class="fas fa-play-circle"></i>
                                            </div>
                                        </div>
                                        <span class="badge svga-badge position-absolute top-0 end-0 m-2">
                                            <i class="fas fa-film me-1"></i>SVGA
                                        </span>
                                    @else
                                        <img src="{{ asset($gift->image) }}" alt="Gift" class="gift-image">
                                    @endif
                                </div>
                                <div class="gift-info p-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted d-block">Gift #{{ $gift->id }}</small>
                                    
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" 
                                                   type="checkbox" 
                                                   name="delete_gift_ids[]" 
                                                   value="{{ $gift->id }}" 
                                                   id="gift-{{ $gift->id }}">
                                            <label class="form-check-label text-danger small" for="gift-{{ $gift->id }}">
                                                Delete
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Add New Gifts Card -->
        <div class="card border-0 shadow-lg mb-4">
            <div class="card-header bg-white py-3 border-0">
                <div class="d-flex align-items-center">
                    <div class="icon-circle bg-primary-soft me-3">
                        <i class="fas fa-plus-circle text-primary"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">Add New Gifts</h5>
                        <p class="text-muted small mb-0">Upload multiple new gift images or SVGA animations</p>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="multiple-upload-area border rounded-3 p-5 text-center bg-light">
                    <i class="fas fa-cloud-upload-alt fa-4x text-primary mb-4"></i>
                    <h6 class="fw-bold mb-2">Drag & drop or click to upload</h6>
                    <p class="text-muted mb-3">Support for multiple files: JPG, PNG, GIF, SVGA</p>
                    <input type="file" name="gift_images[]" class="form-control w-50 mx-auto" multiple accept="image/*,.svga">
                </div>
                <div id="selectedFiles" class="mt-4 row g-3"></div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="d-flex gap-3 justify-content-end mb-5">
            <a href="{{ route('special-users.index') }}" class="btn btn-light px-5 py-3 shadow-sm">
                <i class="fas fa-times me-2"></i>Cancel
            </a>
            <button type="submit" class="btn btn-success px-5 py-3 shadow-sm">
                <i class="fas fa-save me-2"></i>Update VIP
            </button>
        </div>
    </form>
</div>

<!-- SVGA Library -->
<script src="https://cdn.jsdelivr.net/npm/svgaplayerweb@2.3.2/build/svga.min.js"></script>

<style>
    /* Professional Design System */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --primary-light: rgba(102, 126, 234, 0.1);
        --success-light: rgba(40, 167, 69, 0.1);
        --warning-light: rgba(255, 193, 7, 0.1);
        --info-light: rgba(23, 162, 184, 0.1);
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
    }

    /* Soft Backgrounds */
    .bg-primary-soft { background: var(--primary-light); }
    .bg-success-soft { background: var(--success-light); }
    .bg-warning-soft { background: var(--warning-light); }
    .bg-info-soft { background: var(--info-light); }

    /* Form Floating Labels */
    .form-floating {
        margin-bottom: 0;
    }
    .form-floating > label {
        color: #6c757d;
        font-weight: 500;
    }
    .form-control, .form-select {
        border: 1px solid rgba(0,0,0,0.08);
        padding: 1rem 0.75rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.1);
    }

    /* Upload Area */
    .upload-area {
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px dashed rgba(0,0,0,0.08) !important;
    }
    .upload-area:hover {
        border-color: #667eea !important;
        background: white !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.1);
    }

    /* Image Preview */
    .image-preview-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .image-preview-wrapper.banner {
        width: 100px;
        height: 60px;
    }
    .img-preview {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    .img-preview.banner {
        object-fit: cover;
    }

    /* Single Item Card */
    .single-item-card {
        background: white;
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 12px;
        padding: 1.25rem;
        transition: all 0.2s ease;
        height: 100%;
    }
    .single-item-card:hover {
        box-shadow: 0 8px 16px rgba(0,0,0,0.05);
        border-color: rgba(102, 126, 234, 0.2);
    }

    /* SVGA Badge */
    .svga-badge {
        background: var(--primary-light);
        color: #667eea;
        font-size: 0.7rem;
        padding: 0.3rem 0.6rem;
        border-radius: 4px;
        font-weight: 600;
    }

    /* SVGA Container - FIXED for proper animation display */
    .svga-container {
        position: relative;
        background: #1a1a1a;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid rgba(102, 126, 234, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .svga-container:hover {
        border-color: #667eea;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        transform: scale(1.02);
    }
    
    .svga-container canvas {
        width: 100% !important;
        height: 100% !important;
        object-fit: contain !important;
        display: block;
    }
    
    .svga-play-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-size: 24px;
        opacity: 0;
        transition: opacity 0.3s ease;
        text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        pointer-events: none;
    }
    
    .svga-container:hover .svga-play-overlay {
        opacity: 0.8;
    }

    .svga-preview {
        background: #1a1a1a;
        border-radius: 8px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(102, 126, 234, 0.3);
    }
    
    .svga-preview canvas {
        width: 100% !important;
        height: 100% !important;
        object-fit: contain !important;
        display: block;
    }

    /* Current Preview */
    .current-preview {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 0.75rem;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 100px;
    }

    /* Gift Card */
    .gift-card {
        background: white;
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.2s ease;
        height: 100%;
    }
    .gift-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 20px rgba(0,0,0,0.08);
        border-color: rgba(102, 126, 234, 0.3);
    }
    .gift-image-wrapper {
        position: relative;
        height: 140px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .gift-image {
        max-width: 100%;
        max-height: 120px;
        object-fit: contain;
    }
    .gift-info {
        border-top: 1px solid rgba(0,0,0,0.03);
        background: white;
    }

    /* Form Check */
    .form-check-input:checked {
        background-color: #dc3545;
        border-color: #dc3545;
    }

    /* Multiple Upload Area */
    .multiple-upload-area {
        border: 2px dashed #667eea !important;
        background: var(--primary-light) !important;
    }

    /* Buttons */
    .btn-light {
        background: white;
        border: 1px solid rgba(0,0,0,0.08);
    }
    .btn-light:hover {
        background: #f8f9fa;
        border-color: rgba(0,0,0,0.12);
    }
    .btn-success {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
    }
    .btn-success:hover {
        background: linear-gradient(135deg, #218838, #1e9c7a);
        transform: translateY(-2px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .multiple-upload-area input[type="file"] {
            width: 100% !important;
        }
    }
</style>

<script>
    // SVGA Player Manager - FIXED for proper animation loading
    (function() {
        'use strict';
        
        // Store all players for cleanup
        const svgaPlayers = {};
        
        function init() {
            console.log('🎬 Initializing SVGA Player in Edit Form...');
            
            if (typeof SVGA === 'undefined') {
                console.error('❌ SVGA library not loaded!');
                loadSVGALibrary();
                return;
            }
            
            console.log('✅ SVGA library loaded');
            
            // Load all SVGA previews
            setTimeout(() => {
                loadAllSVGAPreviews();
            }, 500);
            
            // Initialize file upload preview
            initFileUploadPreview();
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
        
        function loadAllSVGAPreviews() {
            console.log('🔍 Looking for SVGA previews...');
            
            // Load VIP Icon SVGA
            @if($vip->vip_icon && str_ends_with(strtolower($vip->vip_icon), '.svga'))
                loadSVGA('icon-preview-{{ $vip->id }}', '{{ asset($vip->vip_icon) }}');
            @endif
            
            // Load VIP Banner SVGA
            @if($vip->vip_image && str_ends_with(strtolower($vip->vip_image), '.svga'))
                loadSVGA('banner-preview-{{ $vip->id }}', '{{ asset($vip->vip_image) }}');
            @endif
            
            // Load single item previews
            @if($vip->frame?->image && str_ends_with(strtolower($vip->frame->image), '.svga'))
                loadSVGA('frame-preview-{{ $vip->id }}', '{{ asset($vip->frame->image) }}');
            @endif
            
            @if($vip->entranceEffect?->image && str_ends_with(strtolower($vip->entranceEffect->image), '.svga'))
                loadSVGA('entrance-preview-{{ $vip->id }}', '{{ asset($vip->entranceEffect->image) }}');
            @endif
            
            @if($vip->car?->image && str_ends_with(strtolower($vip->car->image), '.svga'))
                loadSVGA('car-preview-{{ $vip->id }}', '{{ asset($vip->car->image) }}');
            @endif
            
            @if($vip->flyingMessage?->image && str_ends_with(strtolower($vip->flyingMessage->image), '.svga'))
                loadSVGA('flying-preview-{{ $vip->id }}', '{{ asset($vip->flyingMessage->image) }}');
            @endif

            // Load gift previews
            @foreach($vip->gifts as $gift)
                @if(str_ends_with(strtolower($gift->image), '.svga'))
                    loadSVGA('gift-preview-{{ $gift->id }}', '{{ asset($gift->image) }}');
                @endif
            @endforeach
        }
        
        function loadSVGA(canvasId, url) {
            const canvas = document.getElementById(canvasId);
            if (!canvas) {
                console.warn(`⚠️ Canvas not found: ${canvasId}`);
                return;
            }
            
            console.log(`📦 Loading SVGA: ${canvasId}`, url);
            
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
                    canvas._svgaPlayer = player;
                    
                    canvas.addEventListener('click', function(e) {
                        e.stopPropagation();
                        if (player.isAnimating) {
                            player.pauseAnimation();
                        } else {
                            player.startAnimation();
                        }
                    });
                    
                }, function(error) {
                    console.error(`❌ Failed to load ${canvasId}:`, error);
                });
                
            } catch (error) {
                console.error(`❌ Error initializing ${canvasId}:`, error);
            }
        }
        
        function initFileUploadPreview() {
            const fileInput = document.querySelector('input[name="gift_images[]"]');
            if (!fileInput) return;
            
            fileInput.addEventListener('change', function(e) {
                const container = document.getElementById('selectedFiles');
                container.innerHTML = '';
                
                Array.from(e.target.files).forEach((file, index) => {
                    const col = document.createElement('div');
                    col.className = 'col-md-3 col-6';
                    
                    const isSVGA = file.name.toLowerCase().endsWith('.svga');
                    const fileSize = (file.size / 1024).toFixed(1);
                    
                    let previewContent = '';
                    if (isSVGA) {
                        previewContent = `
                            <div class="gift-image-wrapper">
                                <div class="svga-container" style="width: 120px; height: 120px; background: #1a1a1a;">
                                    <i class="fas fa-film fa-3x text-primary"></i>
                                </div>
                                <span class="badge svga-badge position-absolute top-0 end-0 m-2">SVGA</span>
                            </div>
                        `;
                    } else {
                        previewContent = `
                            <div class="gift-image-wrapper">
                                <i class="fas fa-file-image fa-3x text-primary"></i>
                            </div>
                        `;
                    }
                    
                    col.innerHTML = `
                        <div class="gift-card">
                            ${previewContent}
                            <div class="gift-info p-2">
                                <small class="d-block text-truncate fw-bold">${file.name}</small>
                                <small class="text-muted">${fileSize} KB</small>
                                ${isSVGA ? '<small class="d-block text-primary mt-1">SVGA Animation</small>' : ''}
                            </div>
                        </div>
                    `;
                    container.appendChild(col);
                });
            });
        }
        
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
        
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
@endsection