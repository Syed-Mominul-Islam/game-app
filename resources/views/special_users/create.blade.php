@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <div class="d-flex align-items-center justify-content-between">
                <h4 class="mb-0 fw-bold text-primary">
                    <i class="fas fa-crown me-2"></i>Create New VIP Tier
                </h4>
                <span class="badge bg-info-soft text-dark px-3 py-2 rounded-pill">
                    <i class="fas fa-info-circle me-1"></i>Max 20 characters
                </span>
            </div>
        </div>

        <div class="card-body">


            <form action="{{ route('special-users.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                @csrf

                <!-- Basic Information Section -->
                <div class="row g-4 mb-4">
                    <div class="col-12">
                        <h5 class="fw-bold text-secondary pb-2 border-bottom">
                            <i class="fas fa-info-circle me-2"></i>Basic Information
                        </h5>
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="text" 
                                   name="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="nameInput"
                                   placeholder="Enter VIP name"
                                   value="{{ old('name') }}" 
                                   required 
                                   maxlength="20">
                            <label for="nameInput">VIP Tier Name <span class="text-danger">*</span></label>
                            <div class="invalid-feedback">
                                @error('name') {{ $message }} @else Please enter a VIP name. @enderror
                            </div>
                            <small class="text-muted">Maximum 20 characters</small>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="number" 
                                   name="coin_threshold" 
                                   class="form-control @error('coin_threshold') is-invalid @enderror" 
                                   id="coinThresholdInput"
                                   placeholder="Enter coin threshold"
                                   value="{{ old('coin_threshold') }}" 
                                   required 
                                   min="0">
                            <label for="coinThresholdInput">Coin Threshold <span class="text-danger">*</span></label>
                            <div class="invalid-feedback">
                                @error('coin_threshold') {{ $message }} @else Please enter a valid coin amount. @enderror
                            </div>
                            <small class="text-muted">Minimum coins required</small>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating">
                            <select name="validity" class="form-select @error('validity') is-invalid @enderror" id="validitySelect" required>
                                <option value="" disabled {{ old('validity') ? '' : 'selected' }}>Select validity period</option>
                                <option value="30" {{ old('validity') == '30' ? 'selected' : '' }}>30 Days</option>
                                <option value="60" {{ old('validity') == '60' ? 'selected' : '' }}>60 Days</option>
                                <option value="90" {{ old('validity') == '90' ? 'selected' : '' }}>90 Days</option>
                                <option value="180" {{ old('validity') == '180' ? 'selected' : '' }}>180 Days</option>
                                <option value="365" {{ old('validity') == '365' ? 'selected' : '' }}>1 Year</option>
                                <option value="lifetime" {{ old('validity') == 'lifetime' ? 'selected' : '' }}>Lifetime</option>
                            </select>
                            <label for="validitySelect">Validity Period <span class="text-danger">*</span></label>
                            <div class="invalid-feedback">
                                @error('validity') {{ $message }} @else Please select validity period. @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- VIP Media Section -->
                <div class="row g-4 mb-4">
                    <div class="col-12">
                        <h5 class="fw-bold text-secondary pb-2 border-bottom">
                            <i class="fas fa-image me-2"></i>VIP Media
                        </h5>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-upload me-1"></i>VIP Icon
                                </label>
                                <div class="upload-area border rounded-3 p-4 text-center bg-white" 
                                     onclick="document.getElementById('vipIcon').click()">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                                    <p class="mb-2 text-muted">Drag & drop or click to upload</p>
                                    <small class="text-muted">Recommended: 128x128px, PNG or SVG</small>
                                </div>
                                <input type="file" 
                                       name="vip_icon" 
                                       id="vipIcon"
                                       class="d-none" 
                                       accept="*">
                                @error('vip_icon') 
                                    <small class="text-danger d-block mt-2">{{ $message }}</small> 
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-upload me-1"></i>VIP Image
                                </label>
                                <div class="upload-area border rounded-3 p-4 text-center bg-white"
                                     onclick="document.getElementById('vipImage').click()">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                                    <p class="mb-2 text-muted">Drag & drop or click to upload</p>
                                    <small class="text-muted">Recommended: 1920x480px, JPG or PNG</small>
                                </div>
                                <input type="file" 
                                       name="vip_image" 
                                       id="vipImage"
                                       class="d-none" 
                                       accept="*">
                                @error('vip_image') 
                                    <small class="text-danger d-block mt-2">{{ $message }}</small> 
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Single Items Section -->
                <div class="row g-4 mb-4">
                    <div class="col-12">
                        <h5 class="fw-bold text-secondary pb-2 border-bottom">
                            <i class="fas fa-gift me-2"></i>Single Items
                        </h5>
                    </div>

                    @php
                        $items = [
                            'frame_image' => ['label' => 'Frame', 'icon' => 'fa-frame', 'desc' => 'PNG with transparency, 200x200px'],
                            'entrance_effect_image' => ['label' => 'Entrance Effect', 'icon' => 'fa-star', 'desc' => 'GIF or PNG, 500x500px'],
                            'car_image' => ['label' => 'Car', 'icon' => 'fa-car', 'desc' => 'PNG with transparency, 300x150px'],
                            'flying_message_image' => ['label' => 'Flying Message', 'icon' => 'fa-paper-plane', 'desc' => 'PNG with transparency, 400x100px']
                        ];
                    @endphp

                    @foreach($items as $field => $data)
                        <div class="col-md-3">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body">
                                    <label class="form-label fw-semibold w-100">
                                        <i class="fas {{ $data['icon'] }} me-1"></i>{{ $data['label'] }}
                                    </label>
                                    <div class="file-input-wrapper">
                                        <input type="file" 
                                               name="{{ $field }}" 
                                               class="form-control form-control-sm" 
                                               accept="*"
                                               id="{{ $field }}">
                                        <small class="text-muted d-block mt-2">{{ $data['desc'] }}</small>
                                    </div>
                                    @error($field) 
                                        <small class="text-danger d-block mt-2">{{ $message }}</small> 
                                    @enderror
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Special Gifts Section -->
                <div class="row g-4 mb-4">
                    <div class="col-12">
                        <h5 class="fw-bold text-secondary pb-2 border-bottom">
                            <i class="fas fa-gifts me-2"></i>Special Gifts (Multiple)
                        </h5>
                    </div>

                    <div class="col-12">
                        <div class="card border-0 bg-gradient-light">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <label class="form-label fw-semibold mb-2">
                                            <i class="fas fa-images me-1"></i>Upload Gift 
                                        </label>
                                        <div class="multiple-upload-area border rounded-3 p-4 text-center bg-white">
                                            <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                                            <p class="mb-1">Drag & drop multiple images or click to browse</p>
                                            <small class="text-muted">You can select multiple files. Supported formats: JPG, PNG, GIF</small>
                                            <input type="file" 
                                                   name="gift_images[]" 
                                                   class="form-control mt-3" 
                                                   multiple 
                                                   accept="*">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="preview-info text-center p-3">
                                            <i class="fas fa-info-circle text-info fa-2x mb-2"></i>
                                            <p class="mb-0 small">Selected files will appear here after upload</p>
                                        </div>
                                    </div>
                                </div>
                                @error('gift_images.*') 
                                    <small class="text-danger d-block mt-2">{{ $message }}</small> 
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="row mt-4 pt-3">
                    <div class="col-12">
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('special-users.index') }}" class="btn btn-light px-4 py-2">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary px-5 py-2">
                                <i class="fas fa-crown me-2"></i>Create VIP Tier
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    .upload-area {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .upload-area:hover {
        border-color: var(--bs-primary) !important;
        background-color: rgba(var(--bs-primary-rgb), 0.02) !important;
    }
    .multiple-upload-area {
        background-color: rgba(var(--bs-primary-rgb), 0.02);
        border: 2px dashed var(--bs-primary) !important;
    }
    .bg-gradient-light {
        background: linear-gradient(45deg, #f8f9fa, #ffffff);
    }
    .card {
        transition: transform 0.2s ease;
    }
    .card:hover {
        transform: translateY(-2px);
    }
    .bg-info-soft {
        background-color: rgba(var(--bs-info-rgb), 0.1);
    }
    .form-floating > label {
        color: #6c757d;
    }
    .btn-primary {
        background: linear-gradient(45deg, var(--bs-primary), var(--bs-primary-shade));
    }
</style>
@endpush

@push('scripts')
<script>
    // File input preview enhancement
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            if (this.id === 'vipIcon' || this.id === 'vipImage') {
                const wrapper = this.closest('.card-body')?.querySelector('.upload-area');
                if (wrapper && this.files.length > 0) {
                    const fileName = this.files[0].name;
                    wrapper.querySelector('.text-muted').innerHTML = 
                        `<span class="text-success">✓ ${fileName}</span>`;
                }
            }
        });
    });

    // Form validation
    (function() {
        'use strict';
        var forms = document.querySelectorAll('.needs-validation');
        Array.prototype.slice.call(forms).forEach(function(form) {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    })();
</script>
@endpush
@endsection