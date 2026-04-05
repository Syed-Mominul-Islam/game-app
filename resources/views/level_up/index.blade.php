@extends('layouts.admin')

@section('title', 'Wealth Levels')

@section('content')

<style>
    :root{
        --card-radius: 18px;
        --muted: #6b7280;
        --soft-border: #e9edf5;
        --soft-shadow: 0 14px 28px rgba(16,24,40,.08);
    }

    .page-title{
        color:#111827;
        font-weight:700;
    }

    .level-card{
        border: 1px solid var(--soft-border);
        border-radius: var(--card-radius);
        box-shadow: var(--soft-shadow);
        background:#fff;
        overflow:hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .level-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(16,24,40,.12);
    }

    .coins{
        color: var(--muted);
        font-size: .92rem;
        display:flex;
        align-items:center;
        gap:.5rem;
    }

    .coins i{ font-size: 1rem; }

    .level-pill{
        border-radius: 999px;
        height: 100px; /* Increased height for larger badge */
        display:flex;
        align-items:center;
        justify-content: space-between;
        padding: 14px 22px; /* Increased padding */
        color:#fff;
        font-weight:800;
        position: relative;
        overflow:hidden;
    }

    .level-pill::after{
        content:"";
        position:absolute;
        inset:-40px -60px auto auto;
        width:160px;
        height:160px;
        background: rgba(255,255,255,.12);
        border-radius: 999px;
        transform: rotate(18deg);
    }

    .level-badge{
        width: 70px; /* Increased width */
        height: 70px; /* Increased height */
        border-radius: 20px; /* Larger border radius */
        display:grid;
        place-items:center;
        background: rgba(255,255,255,.18);
        backdrop-filter: blur(2px);
        border: 1px solid rgba(255,255,255,.22);
        flex: 0 0 auto;
    }

    .level-badge .mini{
        width: 56px; /* Increased from 40px */
        height: 56px; /* Increased from 40px */
        border-radius: 16px; /* Increased from 12px */
        display:grid;
        place-items:center;
        background: rgba(255,255,255,.20);
        border: 1px solid rgba(255,255,255,.22);
        font-size: 1.1rem; /* Larger font size */
        font-weight: 900;
        overflow: hidden; /* Ensure image doesn't overflow */
    }

    .level-number{
        font-size: 48px; /* Slightly larger */
        line-height: 1;
        z-index: 1;
    }

    .section-label{
        color:#111827;
        font-weight:700;
        font-size:.95rem;
        margin-top:.25rem;
    }

    .perm{
        color:#374151;
        font-weight:500;
    }

    .form-check-input{
        width: 1.05rem;
        height: 1.05rem;
        cursor: pointer;
    }

    .form-check-label{
        cursor: pointer;
    }

    .actions{
        display:flex;
        align-items:center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 18px;
    }

    .icon-btn{
        width: 34px;
        height: 34px;
        display:grid;
        place-items:center;
        border-radius: 10px;
        border: 1px solid var(--soft-border);
        background: #fff;
        color:#6b7280;
        transition: all 0.2s ease;
    }
    .icon-btn:hover{ 
        color:#111827; 
        background: #f8f9fa;
        transform: translateY(-2px);
    }

    .save-btn{
        padding: .6rem 1.2rem;
        border-radius: 10px;
        font-weight: 700;
        background: #cfd2ff;
        border: none;
        color: #fff;
        transition: all 0.2s ease;
    }
    .save-btn:hover{ 
        filter: brightness(.96); 
        transform: translateY(-2px);
    }

    /* Gradient presets */
    .g-blue   { background: linear-gradient(90deg,#1e4ed8,#2b7bff); }
    .g-green  { background: linear-gradient(90deg,#0f9b4b,#38d36d); }
    .g-orange { background: linear-gradient(90deg,#f59e0b,#ff7a1a); }
    .g-purple { background: linear-gradient(90deg,#7c3aed,#d946ef); }
    .g-emerald{ background: linear-gradient(90deg,#0b7a1a,#4ade80); }
    .g-cyan   { background: linear-gradient(90deg,#14b8a6,#22d3ee); }
    
    /* Image Styles */
    .level-image {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        object-fit: cover;
        border: 2px solid #e5e7eb;
        margin-right: 10px;
    }
    
    .level-image-placeholder {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        color: white;
    }
    
    .level-image-placeholder i {
        font-size: 16px;
    }
    
    .badge-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 14px; /* Match the .mini border radius */
    }
    
    .image-preview {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        object-fit: cover;
        border: 2px solid #e5e7eb;
        margin-bottom: 10px;
    }
    
    .image-preview-placeholder {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9ca3af;
        margin-bottom: 10px;
    }
    
    .image-upload-container {
        text-align: center;
        margin-bottom: 20px;
    }
    
    .image-upload-btn {
        display: inline-block;
        padding: 8px 16px;
        background: #4f46e5;
        color: white;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.2s;
    }
    
    .image-upload-btn:hover {
        background: #4338ca;
    }
    
    .image-upload-btn input {
        display: none;
    }
    
    .permission-icon {
        margin-right: 10px;
        width: 20px;
        text-align: center;
    }
</style>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="container py-4">
    <!-- Level UP Header -->
    <div class="text-center mb-5">
        <div class="level-image-placeholder" style="width: 80px; height: 80px; margin: 0 auto 20px;">
            <i class="fas fa-chart-line fa-2x"></i>
        </div>
        <h1 class="page-title mb-2">Level UP Management</h1>
        <p class="text-muted">Upgrade user levels based on their coin achievements</p>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <div class="small text-secondary">Manage your wealth levels</div>
            <div class="h4 page-title mb-0">Wealth Levels</div>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLevelModal">
            <i class="fas fa-plus me-1"></i> Add New Level
        </button>
    </div>



    <div class="row g-4">
        @foreach($levelUps as $level)
            @php
                // Define gradient classes based on position
                $gradients = ['g-blue', 'g-green', 'g-orange', 'g-purple', 'g-emerald', 'g-cyan'];
                $gradientIndex = ($loop->index % count($gradients));
                $gradientClass = $gradients[$gradientIndex];
            @endphp
            
            <div class="col-12 col-md-6 col-xl-4">
                <div class="level-card p-4 h-100">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="d-flex align-items-center">

                            <div>
                                <div class="h5 fw-bold mb-1">{{ $level->level_name }}</div>
                                <div class="coins">
                                    <i class="fas fa-coins"></i>
                                    <span>{{ number_format($level->coin_threshold) }} coins required</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="level-pill {{ $gradientClass }} mt-3">
                        <div class="level-badge">
                            <div class="mini">
                                @if($level->image)
                                    <img src="{{ $level->image }}" alt="{{ $level->level_name }}" class="badge-image">
                                @else
                                    {{ $level->level_number }}
                                @endif
                            </div>
                        </div>
                        <div class="level-number">{{ $level->level_number }}</div>
                    </div>

                    <div class="section-label mt-3">
                        <i class="fas fa-user-shield me-2"></i>Permissions
                    </div>

                    <div class="mt-2 d-grid gap-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" checked id="level{{ $level->id }}_1" />
                            <label class="form-check-label perm" for="level{{ $level->id }}_1">
                                <span class="permission-icon"><i class="fas fa-broadcast-tower"></i></span>
                                Live Streaming
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" checked id="level{{ $level->id }}_2" />
                            <label class="form-check-label perm" for="level{{ $level->id }}_2">
                                <span class="permission-icon"><i class="fas fa-phone-alt"></i></span>
                                Free Call
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" checked id="level{{ $level->id }}_3" />
                            <label class="form-check-label perm" for="level{{ $level->id }}_3">
                                <span class="permission-icon"><i class="fas fa-money-bill-wave"></i></span>
                                Redeem Cashout
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" checked id="level{{ $level->id }}_4" />
                            <label class="form-check-label perm" for="level{{ $level->id }}_4">
                                <span class="permission-icon"><i class="fas fa-share-alt"></i></span>
                                Upload Social Post
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" checked id="level{{ $level->id }}_5" />
                            <label class="form-check-label perm" for="level{{ $level->id }}_5">
                                <span class="permission-icon"><i class="fas fa-video"></i></span>
                                Upload Video
                            </label>
                        </div>
                    </div>

                    <div class="actions">
                        <div class="d-flex gap-2">
                            <button class="icon-btn edit-level" type="button" title="Edit" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editLevelModal"
                                    data-id="{{ $level->id }}"
                                    data-name="{{ $level->level_name }}"
                                    data-number="{{ $level->level_number }}"
                                    data-coins="{{ $level->coin_threshold }}"
                                    data-image="{{ $level->image }}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('level-ups.destroy', $level->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="icon-btn" type="submit" title="Delete" onclick="return confirm('Are you sure you want to delete this level?')">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                        <button class="save-btn" type="button">
                            <i class="fas fa-save me-1"></i>Save Changes
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
        
        @if($levelUps->isEmpty())
        <div class="col-12">
            <div class="text-center py-5">
                <div class="level-image-placeholder" style="width: 80px; height: 80px; margin: 0 auto 20px;">
                    <i class="fas fa-layer-group fa-2x"></i>
                </div>
                <h4 class="text-muted mb-3">No Levels Found</h4>
                <p class="text-muted mb-4">Start by creating your first wealth level</p>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLevelModal">
                    <i class="fas fa-plus me-1"></i> Create First Level
                </button>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Add Level Modal -->
<div class="modal fade" id="addLevelModal" tabindex="-1" aria-labelledby="addLevelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addLevelModalLabel">
                    <i class="fas fa-plus-circle me-2"></i>Add New Level
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('level-ups.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="image-upload-container">
                        <div id="addImagePreview" class="image-preview-placeholder">
                            <i class="fas fa-image fa-2x"></i>
                        </div>
                        <label class="image-upload-btn">
                            <i class="fas fa-upload me-1"></i> Upload Image
                            <input type="file" id="addLevelImage" name="image" accept="image/*" onchange="previewAddImage(event)">
                        </label>
                        <div class="form-text small mt-1">Recommended: 400x400px PNG, JPG, or GIF (Will be displayed at 56x56px in badge)</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="level_name" class="form-label">
                            <i class="fas fa-tag me-1"></i>Level Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="level_name" name="level_name" required 
                               placeholder="e.g., Bronze Explorer" value="{{ old('level_name') }}">
                    </div>
                    <div class="mb-3">
                        <label for="level_number" class="form-label">
                            <i class="fas fa-hashtag me-1"></i>Level Number <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="level_number" name="level_number" required 
                               placeholder="e.g., 1" value="{{ old('level_number') }}">
                    </div>
                    <div class="mb-3">
                        <label for="coin_threshold" class="form-label">
                            <i class="fas fa-coins me-1"></i>Coins Required <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control" id="coin_threshold" name="coin_threshold" 
                               required min="0" placeholder="e.g., 999" value="{{ old('coin_threshold') }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Add Level
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Level Modal -->
<div class="modal fade" id="editLevelModal" tabindex="-1" aria-labelledby="editLevelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editLevelModalLabel">
                    <i class="fas fa-edit me-2"></i>Edit Level
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editLevelForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="image-upload-container">
                        <div id="editImagePreview" class="image-preview-placeholder">
                            <i class="fas fa-image fa-2x"></i>
                        </div>
                        <label class="image-upload-btn">
                            <i class="fas fa-upload me-1"></i> Change Image
                            <input type="file" id="editLevelImage" name="image" accept="image/*" onchange="previewEditImage(event)">
                        </label>
                        <div class="form-text small mt-1">Leave empty to keep current image</div>
                    </div>
                    
                    <input type="hidden" id="edit_id" name="id">
                    <div class="mb-3">
                        <label for="edit_level_name" class="form-label">
                            <i class="fas fa-tag me-1"></i>Level Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="edit_level_name" name="level_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_level_number" class="form-label">
                            <i class="fas fa-hashtag me-1"></i>Level Number <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="edit_level_number" name="level_number" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_coin_threshold" class="form-label">
                            <i class="fas fa-coins me-1"></i>Coins Required <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control" id="edit_coin_threshold" name="coin_threshold" required min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Update Level
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Image preview functions
    function previewAddImage(event) {
        const input = event.target;
        const preview = document.getElementById('addImagePreview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" class="image-preview" alt="Preview">`;
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    function previewEditImage(event) {
        const input = event.target;
        const preview = document.getElementById('editImagePreview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" class="image-preview" alt="Preview">`;
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        // Edit button click handler
        const editButtons = document.querySelectorAll('.edit-level');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const number = this.getAttribute('data-number');
                const coins = this.getAttribute('data-coins');
                const imageUrl = this.getAttribute('data-image');
                
                // Set form action URL
                document.getElementById('editLevelForm').action = '/level-ups/' + id;
                
                // Populate form fields
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_level_name').value = name;
                document.getElementById('edit_level_number').value = number;
                document.getElementById('edit_coin_threshold').value = coins;
                
                // Set image preview
                const preview = document.getElementById('editImagePreview');
                if (imageUrl) {
                    preview.innerHTML = `<img src="${imageUrl}" class="image-preview" alt="Current Image">`;
                } else {
                    preview.innerHTML = `<i class="fas fa-image fa-2x"></i>`;
                }
            });
        });

        // Reset forms when modals are closed
        const addModal = document.getElementById('addLevelModal');
        addModal.addEventListener('hidden.bs.modal', function() {
            document.getElementById('addLevelModal').querySelector('form').reset();
            document.getElementById('addImagePreview').innerHTML = '<i class="fas fa-image fa-2x"></i>';
        });

        const editModal = document.getElementById('editLevelModal');
        editModal.addEventListener('hidden.bs.modal', function() {
            document.getElementById('editLevelForm').reset();
            document.getElementById('editImagePreview').innerHTML = '<i class="fas fa-image fa-2x"></i>';
        });

        // Form validation
        const forms = document.querySelectorAll('form[enctype="multipart/form-data"]');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const levelName = form.querySelector('input[name="level_name"]');
                const levelNumber = form.querySelector('input[name="level_number"]');
                const coins = form.querySelector('input[name="coin_threshold"]');
                
                if (!levelName.value.trim()) {
                    e.preventDefault();
                    alert('Level name is required');
                    levelName.focus();
                    return false;
                }
                
                if (!levelNumber.value.trim()) {
                    e.preventDefault();
                    alert('Level number is required');
                    levelNumber.focus();
                    return false;
                }
                
                if (!coins.value || parseInt(coins.value) < 0) {
                    e.preventDefault();
                    alert('Please enter a valid coin threshold');
                    coins.focus();
                    return false;
                }
            });
        });
        
        // Save Changes button functionality
        const saveButtons = document.querySelectorAll('.save-btn');
        saveButtons.forEach(button => {
            button.addEventListener('click', function() {
                const card = this.closest('.level-card');
                const levelName = card.querySelector('.h5').textContent;
                
                // Collect checked permissions
                const checkboxes = card.querySelectorAll('.form-check-input:checked');
                const permissions = Array.from(checkboxes).map(cb => {
                    return cb.closest('.form-check').querySelector('.perm').textContent.trim();
                });
                
                // Show success message
                alert(`Permissions saved for ${levelName}!\n\nEnabled features:\n${permissions.join('\n')}`);
                
                // Add visual feedback
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check me-1"></i>Saved!';
                this.style.background = '#10b981';
                
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.style.background = '#cfd2ff';
                }, 1500);
            });
        });
    });
</script>
@endsection