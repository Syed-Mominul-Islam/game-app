@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-user-cog me-2"></i>Profile Settings</h4>
                        <a href="{{ route('home') }}" class="btn btn-sm btn-light">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>

                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Please fix the following errors:</strong>
                            </div>
                            <ul class="mb-0 ps-3 mt-2">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <h5 class="text-primary mb-3"><i class="fas fa-user me-2"></i>Basic Information</h5>
                            
                            {{-- Profile Picture --}}
                            <div class="text-center mb-4">
                                <div class="position-relative d-inline-block">
                                    @if($user->photo)
                                        <img src="{{ asset($user->photo) }}" 
                                             class="rounded-circle shadow" 
                                             width="120" 
                                             height="120"
                                             style="object-fit: cover; border: 4px solid #e3f2fd;">
                                    @else
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center shadow" 
                                             style="width: 120px; height: 120px; border: 4px solid #e3f2fd;">
                                            <i class="fas fa-user text-muted" style="font-size: 3rem;"></i>
                                        </div>
                                    @endif
                                    <label for="image-upload" class="btn btn-sm btn-primary rounded-circle position-absolute" 
                                           style="bottom: 0; right: 0; cursor: pointer;">
                                        <i class="fas fa-camera"></i>
                                    </label>
                                    <input type="file" name="image" id="image-upload" class="d-none" accept="image/*">
                                </div>
                                <p class="text-muted small mt-2">Click the camera icon to change photo</p>
                            </div>

                            {{-- Name --}}
                            <div class="form-group mb-3">
                                <label class="form-label fw-bold"><i class="fas fa-signature me-1"></i>Full Name</label>
                                <input type="text" 
                                       name="name"
                                       value="{{ old('name', $user->name) }}"
                                       class="form-control form-control-lg @error('name') is-invalid @enderror"
                                       placeholder="Enter your full name">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="form-group mb-4">
                                <label class="form-label fw-bold"><i class="fas fa-envelope me-1"></i>Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-at text-muted"></i></span>
                                    <input type="email" 
                                           name="email"
                                           value="{{ old('email', $user->email) }}"
                                           class="form-control form-control-lg @error('email') is-invalid @enderror"
                                           placeholder="your.email@example.com">
                                </div>
                                <small class="form-text text-muted">Your email address for notifications and login</small>
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Password Section --}}
                        <div class="mb-4">
                            <h5 class="text-primary mb-3"><i class="fas fa-key me-2"></i>Change Password</h5>
                            <p class="text-muted mb-3">Leave these fields empty if you don't want to change your password</p>

                            {{-- Current Password --}}
                            <div class="form-group mb-3">
                                <label class="form-label fw-bold">Current Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" 
                                           name="current_password" 
                                           class="form-control @error('current_password') is-invalid @enderror"
                                           placeholder="Enter current password">
                                    <button class="btn btn-outline-secondary toggle-password" type="button">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('current_password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- New Password --}}
                            <div class="form-group mb-3">
                                <label class="form-label fw-bold">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-key text-muted"></i></span>
                                    <input type="password" 
                                           name="password" 
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Enter new password">
                                    <button class="btn btn-outline-secondary toggle-password" type="button">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <small class="form-text text-muted">Minimum 8 characters</small>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Confirm Password --}}
                            <div class="form-group mb-4">
                                <label class="form-label fw-bold">Confirm New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-key text-muted"></i></span>
                                    <input type="password" 
                                           name="password_confirmation" 
                                           class="form-control"
                                           placeholder="Confirm new password">
                                    <button class="btn btn-outline-secondary toggle-password" type="button">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <button type="reset" class="btn btn-outline-secondary me-2 px-4">
                                <i class="fas fa-redo me-1"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i> Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Additional Info --}}
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-body">
                    <h6 class="text-muted mb-3"><i class="fas fa-info-circle me-2"></i>Account Information</h6>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <small class="text-muted">Member Since</small>
                            <p class="mb-0">{{ $user->created_at->format('M d, Y') }}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <small class="text-muted">Last Updated</small>
                            <p class="mb-0">{{ $user->updated_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Preview image before upload
    const imageUpload = document.getElementById('image-upload');
    if (imageUpload) {
        imageUpload.addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.querySelector('.rounded-circle[style*="object-fit"]');
                    if (img) {
                        img.src = e.target.result;
                    } else {
                        const placeholder = document.querySelector('.rounded-circle.bg-light');
                        if (placeholder) {
                            placeholder.innerHTML = `<img src="${e.target.result}" class="rounded-circle" width="120" height="120" style="object-fit: cover;">`;
                        }
                    }
                }
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    }

    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentNode.querySelector('input');
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });

    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const password = form.querySelector('input[name="password"]');
        const confirmPassword = form.querySelector('input[name="password_confirmation"]');
        
        if (password.value !== confirmPassword.value && password.value !== '') {
            e.preventDefault();
            alert('New password and confirmation do not match.');
            confirmPassword.focus();
        }
    });
});
</script>
<style>
    .card {
        border-radius: 15px;
    }
    .card-header {
        border-radius: 15px 15px 0 0 !important;
    }
    .form-control, .input-group-text {
        border-radius: 8px;
    }
    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    .toggle-password:hover {
        background-color: #f8f9fa;
    }
</style>
@endpush
@endsection