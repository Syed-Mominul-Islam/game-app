@extends('layouts.admin')

@section('title', 'Text Contents')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">Posts</h1>
                    <p>Manage users posts</p>
                </div>
                

            </div>
        </div>
    </div>

    <!-- Display Success/Error Messages -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Filters Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('contents.text') }}" method="GET">
                <div class="row g-3">
                    <!-- Search -->
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Search title, content or author..." value="{{ request('search') }}">
                    </div>
                    
                    <!-- Date Range -->
                    <div class="col-md-4">
                        <label class="form-label">Date Range</label>
                        <div class="row g-2">
                            <div class="col">
                                <input type="date" class="form-control" name="from_date" 
                                       value="{{ request('from_date') }}">
                            </div>
                            <div class="col">
                                <input type="date" class="form-control" name="to_date" 
                                       value="{{ request('to_date') }}">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="col-md-4">
                        <div class="d-flex align-items-end h-100 gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-funnel me-1"></i> Filter
                            </button>
                            <a href="{{ route('contents.text') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-clockwise me-1"></i> Reset
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Social Media Style Table -->
    <div class="card">
        <div class="card-body">
            @if($contents->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-file-text fs-1 text-muted mb-3"></i>
                <h4 class="text-muted">No Text Contents Found</h4>
                <p class="text-muted">Click "Add Text Content" to create your first text content.</p>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="50">#</th>
                            <th width="180">Author</th>
                            <th>Content</th>
                            <th width="150">Mentioned Users</th>
                            <th width="100">Reactions</th>
                            <th width="100">Comments</th>
                            <th width="150">Created Date</th>
                            <th width="180">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contents as $content)
                        <tr>
                            <td>{{ $loop->iteration + ($contents->currentPage() - 1) * $contents->perPage() }}</td>
                            
                            <!-- Author Column -->
                            <td>
                                <div class="d-flex align-items-center">
                                    <!-- Author Avatar -->
                                    <div class="flex-shrink-0 me-3">
                                        @if($content->user && $content->user->photo)
                                        <img src="{{ asset($content->user->photo) }}" 
                                             class="rounded-circle" 
                                             width="45" 
                                             height="45" 
                                             alt="{{ $content->user->name }}"
                                             style="object-fit: cover;">
                                        @else
                                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center" 
                                             style="width: 45px; height: 45px;">
                                            <span class="text-white fw-bold">
                                                {{ substr($content->user->name ?? 'A', 0, 1) }}
                                            </span>
                                        </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Author Info -->
                                    <div class="flex-grow-1">
                                        <strong class="d-block">{{ $content->user->name ?? 'Anonymous' }}</strong>
                                        <small class="text-muted">{{ $content->user->email ?? '' }}</small>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Content Column -->
                            <td>
                                <div class="content-wrapper">
                                    <!-- Content Title -->
                                    @if($content->title)
                                    <h6 class="mb-1">{{ Str::limit($content->title, 70) }}</h6>
                                    @endif
                                    
                                    <!-- Content Text -->
                                    <p class="mb-2 text-muted small">
                                        {{ Str::limit(strip_tags($content->content), 120) }}
                                    </p>
                                    
                                    <!-- Content Image -->
                                    @if($content->image)
                                    <div class="content-image mt-2">
                                        <img src="{{ $content->image }}" 
                                             alt="Content Image" 
                                             class="rounded"
                                             style="width: 100px; height: 75px; object-fit: cover;">
                                    </div>
                                    @endif
                                </div>
                            </td>
                            
                            <!-- Mentioned Users Column -->
                            <td>
                                @php
                                    $mentions = [];
                                    if(preg_match_all('/@(\w+)/', $content->content, $matches)) {
                                        $mentions = array_slice($matches[1], 0, 3);
                                    }
                                @endphp
                                
                                @if(count($mentions) > 0)
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($mentions as $mention)
                                    <span class="badge bg-info">
                                        @{{ $mention }}
                                    </span>
                                    @endforeach
                                    @if(count($matches[1] ?? []) > 3)
                                    <small class="text-muted">+{{ count($matches[1]) - 3 }} more</small>
                                    @endif
                                </div>
                                @else
                                <span class="text-muted small">-</span>
                                @endif
                            </td>
                            
                            <!-- Reactions Column -->
                            <td>
                                <button type="button" class="btn btn-sm btn-light view-reactions"
                                        data-bs-toggle="tooltip" title="View Reactions"
                                        data-bs-toggle="modal"
                                        data-bs-target="#reactionsModal"
                                        data-content-id="{{ $content->id }}"
                                        data-content-title="{{ Str::limit($content->title, 30) ?: 'Untitled' }}">
                                    <i class="bi bi-hand-thumbs-up text-success me-1"></i>
                                    <span class="fw-bold">{{ $content->reactions_count ?? 0 }}</span>
                                </button>
                            </td>
                            
                            <!-- Comments Column -->
                            <td>
                                <button type="button" class="btn btn-sm btn-light view-comments"
                                        data-bs-toggle="tooltip" title="View Comments"
                                        data-bs-toggle="modal"
                                        data-bs-target="#commentsModal"
                                        data-content-id="{{ $content->id }}"
                                        data-content-title="{{ Str::limit($content->title, 30) ?: 'Untitled' }}">
                                    <i class="bi bi-chat-left-text text-info me-1"></i>
                                    <span class="fw-bold">{{ $content->comments_count ?? 0 }}</span>
                                </button>
                            </td>
                            
                            <!-- Created Date Column -->
                            <td>
                                <div class="d-flex flex-column">
                                    <small class="text-muted">{{ $content->created_at->format('M d, Y') }}</small>
                                    <small class="text-muted">{{ $content->created_at->format('h:i A') }}</small>
                                </div>
                            </td>
                            
                            <!-- Actions Column -->
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- View Button -->
                                    <button type="button" class="btn btn-outline-primary view-post"
                                            data-bs-toggle="modal"
                                            data-bs-target="#viewPostModal{{ $content->id }}"
                                            data-bs-toggle="tooltip" title="View Post">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    
                                    <!-- Edit Button -->
                                    <button type="button" class="btn btn-outline-warning edit-content"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editContentModal"
                                            data-id="{{ $content->id }}"
                                            data-title="{{ $content->title }}"
                                            data-image="{{ $content->image }}"
                                            data-content="{{ $content->content }}"
                                            data-bs-toggle="tooltip" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>
                                    
                                    <!-- Delete Button -->
                                    <button type="button" class="btn btn-outline-danger delete-content"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteContentModal"
                                            data-content-id="{{ $content->id }}"
                                            data-content-title="{{ Str::limit($content->title, 30) ?: 'Untitled' }}"
                                            data-bs-toggle="tooltip" title="Delete">
                                        <i class="fas fa-trash"></i> 
                                    </button>
                                    
                                    <!-- Stats Button -->
                                    <button type="button" class="btn btn-outline-info"
                                            data-bs-toggle="modal"
                                            data-bs-target="#statsModal{{ $content->id }}"
                                            data-bs-toggle="tooltip" title="View Stats">
                                        <i class="bi bi-graph-up"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Social Media Style View Modal -->
                        <div class="modal fade" id="viewPostModal{{ $content->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <!-- Modal Header - Social Media Style -->
                                    <div class="modal-header border-bottom">
                                        <div class="d-flex align-items-center w-100">
                                            <!-- Author Avatar -->
                                            <div class="flex-shrink-0">
                                                @if($content->user && $content->user->photo)
                                                <img src="{{ asset($content->user->photo) }}" 
                                                     class="rounded-circle" 
                                                     width="50" 
                                                     height="50" 
                                                     alt="{{ $content->user->name }}"
                                                     style="object-fit: cover;">
                                                @else
                                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px;">
                                                    <span class="text-white fw-bold">
                                                        {{ substr($content->user->name ?? 'A', 0, 1) }}
                                                    </span>
                                                </div>
                                                @endif
                                            </div>
                                            
                                            <!-- Author Info -->
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-0">{{ $content->user->name ?? 'Anonymous' }}</h6>
                                                <small class="text-muted">
                                                    {{ $content->created_at->format('F d, Y') }} at 
                                                    {{ $content->created_at->format('h:i A') }}
                                                </small>
                                            </div>
                                            
                                            <!-- Close Button -->
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                    </div>
                                    
                                    <!-- Modal Body -->
                                    <div class="modal-body">
                                        <!-- Content Title -->
                                        @if($content->title)
                                        <h5 class="mb-3">{{ $content->title }}</h5>
                                        @endif
                                        
                                        <!-- Content Image -->
                                        @if($content->image)
                                        <div class="mb-4">
                                            <img src="{{ $content->image }}" 
                                                 alt="Content Image" 
                                                 class="img-fluid rounded"
                                                 style="max-height: 400px; width: 100%; object-fit: contain;">
                                        </div>
                                        @endif
                                        
                                        <!-- Content Text -->
                                        <div class="mb-4">
                                            {!! $content->content !!}
                                        </div>
                                        
                                        <!-- Stats -->
                                        <div class="border-top pt-3">
                                            <div class="row text-center">
                                                <div class="col-4">
                                                    <button type="button" class="btn btn-link text-decoration-none view-reactions"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#reactionsModal"
                                                            data-content-id="{{ $content->id }}"
                                                            data-content-title="{{ Str::limit($content->title, 30) ?: 'Untitled' }}">
                                                        <i class="bi bi-hand-thumbs-up text-success me-1"></i>
                                                        <span class="fw-bold">{{ $content->reactions_count ?? 0 }}</span>
                                                        <span>Reactions</span>
                                                    </button>
                                                </div>
                                                <div class="col-4">
                                                    <button type="button" class="btn btn-link text-decoration-none view-comments"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#commentsModal"
                                                            data-content-id="{{ $content->id }}"
                                                            data-content-title="{{ Str::limit($content->title, 30) ?: 'Untitled' }}">
                                                        <i class="bi bi-chat-left-text text-info me-1"></i>
                                                        <span class="fw-bold">{{ $content->comments_count ?? 0 }}</span>
                                                        <span>Comments</span>
                                                    </button>
                                                </div>
                                                <div class="col-4">
                                                    <span class="text-muted">
                                                        <i class="bi bi-eye me-1"></i>
                                                        <span class="fw-bold">--</span>
                                                        <span>Views</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Modal Footer -->
                                    <div class="modal-footer border-top">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-outline-warning edit-content-modal"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editContentModal"
                                                data-id="{{ $content->id }}"
                                                data-title="{{ $content->title }}"
                                                data-image="{{ $content->image }}"
                                                data-content="{{ $content->content }}">
                                            <i class="bi bi-pencil me-1"></i> Edit
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Stats Modal -->
                        <div class="modal fade" id="statsModal{{ $content->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Content Statistics</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-6 mb-3">
                                                <div class="card bg-success text-white text-center">
                                                    <div class="card-body">
                                                        <h2 class="mb-0">{{ $content->reactions_count ?? 0 }}</h2>
                                                        <p class="mb-0">Reactions</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <div class="card bg-info text-white text-center">
                                                    <div class="card-body">
                                                        <h2 class="mb-0">{{ $content->comments_count ?? 0 }}</h2>
                                                        <p class="mb-0">Comments</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="list-group">
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between">
                                                    <span>Created</span>
                                                    <span>{{ $content->created_at->format('M d, Y h:i A') }}</span>
                                                </div>
                                            </div>
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between">
                                                    <span>Updated</span>
                                                    <span>{{ $content->updated_at->format('M d, Y h:i A') }}</span>
                                                </div>
                                            </div>
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between">
                                                    <span>Content Type</span>
                                                    <span class="badge bg-primary">{{ ucfirst($content->type) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            Showing {{ $contents->firstItem() }} to {{ $contents->lastItem() }} of {{ $contents->total() }} posts
                        </div>
                        <div>
                            {{ $contents->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Create Content Modal -->
<div class="modal fade" id="createContentModal" tabindex="-1" aria-labelledby="createContentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('contents.store') }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="text">
                <div class="modal-header">
                    <h5 class="modal-title" id="createContentModalLabel">Add Text Content</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Title (Optional)</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               placeholder="Enter content title" value="{{ old('title') }}">
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Image URL (Optional)</label>
                        <input type="text" class="form-control" id="image" name="image" 
                               placeholder="https://example.com/image.jpg" value="{{ old('image') }}">
                        <small class="text-muted">Enter direct image URL</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea class="form-control" id="content" name="content" rows="10" 
                                  placeholder="Enter your content here...{{ "\n" }}Use @username to mention users">{{ old('content') }}</textarea>
                        <small class="text-muted">Use @username to mention other users</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Content</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Content Modal -->
<div class="modal fade" id="editContentModal" tabindex="-1" aria-labelledby="editContentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editContentForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="type" value="text">
                <div class="modal-header">
                    <h5 class="modal-title" id="editContentModalLabel">Edit Content</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($errors->any() && old('_method') == 'PUT')
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    
                    <input type="hidden" id="edit_content_id" name="id">
                    
                    <div class="mb-3">
                        <label for="edit_title" class="form-label">Title (Optional)</label>
                        <input type="text" class="form-control" id="edit_title" name="title">
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_image" class="form-label">Image URL (Optional)</label>
                        <input type="text" class="form-control" id="edit_image" name="image">
                        <small class="text-muted">Leave empty to remove image</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_content" class="form-label">Content</label>
                        <textarea class="form-control" id="edit_content" name="content" rows="10"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Content</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Comments Modal -->
<div class="modal fade" id="commentsModal" tabindex="-1" aria-labelledby="commentsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="commentsModalLabel">Comments for: <span id="contentTitleComments"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="commentsLoading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading comments...</p>
                </div>
                <div id="commentsList" class="d-none">
                    <!-- Comments will be loaded here -->
                </div>
                <div id="noComments" class="text-center py-5 d-none">
                    <i class="bi bi-chat-left-text fs-1 text-muted mb-3"></i>
                    <h5 class="text-muted">No Comments Yet</h5>
                    <p class="text-muted">This content hasn't received any comments yet.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Reactions Modal -->
<div class="modal fade" id="reactionsModal" tabindex="-1" aria-labelledby="reactionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reactionsModalLabel">Reactions for: <span id="contentTitleReactions"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="reactionsLoading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading reactions...</p>
                </div>
                <div id="reactionsList" class="d-none">
                    <!-- Reactions will be loaded here -->
                </div>
                <div id="noReactions" class="text-center py-5 d-none">
                    <i class="bi bi-hand-thumbs-up fs-1 text-muted mb-3"></i>
                    <h5 class="text-muted">No Reactions Yet</h5>
                    <p class="text-muted">This content hasn't received any reactions yet.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Content Modal -->
<div class="modal fade" id="deleteContentModal" tabindex="-1" aria-labelledby="deleteContentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteContentModalLabel">Delete Content</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-exclamation-triangle fs-1 text-danger"></i>
                </div>
                <h6 class="text-center">Are you sure you want to delete this post?</h6>
                <p class="text-center text-muted">This action cannot be undone. All associated comments and reactions will also be deleted.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteContentForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Post</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Delete modal
        $('.delete-content').click(function() {
            const contentId = $(this).data('content-id');
            const contentTitle = $(this).data('content-title');
            
            $('#deleteContentTitle').text(contentTitle);
            $('#deleteContentForm').attr('action', `/admin/contents/${contentId}`);
        });

        // Edit modal population
        $(document).on('click', '.edit-content, .edit-content-modal', function() {
            const contentId = $(this).data('id');
            const title = $(this).data('title') || '';
            const image = $(this).data('image') || '';
            const content = $(this).data('content') || '';
            
            $('#edit_content_id').val(contentId);
            $('#edit_title').val(title);
            $('#edit_image').val(image);
            $('#edit_content').val(content);
            
            // Set form action
            $('#editContentForm').attr('action', `/admin/contents/${contentId}`);
        });

        // Comments modal
        $('.view-comments').click(function() {
            const contentId = $(this).data('content-id');
            const contentTitle = $(this).data('content-title');
            
            $('#contentTitleComments').text(contentTitle);
            loadComments(contentId);
        });

        // Reactions modal
        $('.view-reactions').click(function() {
            const contentId = $(this).data('content-id');
            const contentTitle = $(this).data('content-title');
            
            $('#contentTitleReactions').text(contentTitle);
            loadReactions(contentId);
        });

        // Load comments via AJAX
        function loadComments(contentId) {
            $('#commentsLoading').removeClass('d-none');
            $('#commentsList').addClass('d-none');
            $('#noComments').addClass('d-none');
            
            $.ajax({
                url: `/admin/contents/${contentId}/comments`,
                method: 'GET',
                success: function(response) {
                    $('#commentsLoading').addClass('d-none');
                    
                    if (response.comments.length > 0) {
                        let html = '';
                        response.comments.forEach(function(comment) {
                            const userInitial = comment.user ? comment.user.name.charAt(0) : 'A';
                            const userName = comment.user ? comment.user.name : 'Anonymous';
                            const userAvatar = comment.user && comment.user.photo 
                                ? `<img src="${comment.user.photo}" class="rounded-circle" width="40" height="40" alt="${userName}" style="object-fit: cover;">`
                                : `<div class="rounded-circle bg-primary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <span class="text-white fw-bold">${userInitial}</span>
                                   </div>`;
                            
                            html += `
                            <div class="card mb-3 border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            ${userAvatar}
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-0">${userName}</h6>
                                                    <small class="text-muted">
                                                        ${new Date(comment.created_at).toLocaleDateString()} at 
                                                        ${new Date(comment.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}
                                                    </small>
                                                </div>
                                                <button class="btn btn-link text-danger p-0 delete-comment" 
                                                        data-comment-id="${comment.id}"
                                                        data-comment-author="${userName}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                            <p class="mt-2 mb-0">${comment.content}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            `;
                        });
                        $('#commentsList').html(html).removeClass('d-none');
                    } else {
                        $('#noComments').removeClass('d-none');
                    }
                },
                error: function() {
                    $('#commentsLoading').addClass('d-none');
                    $('#commentsList').html('<div class="alert alert-danger">Failed to load comments</div>').removeClass('d-none');
                }
            });
        }

        // Load reactions via AJAX
        function loadReactions(contentId) {
            $('#reactionsLoading').removeClass('d-none');
            $('#reactionsList').addClass('d-none');
            $('#noReactions').addClass('d-none');
            
            $.ajax({
                url: `/admin/contents/${contentId}/reactions`,
                method: 'GET',
                success: function(response) {
                    $('#reactionsLoading').addClass('d-none');
                    
                    if (response.reactions.length > 0) {
                        let likes = response.reactions.filter(r => r.type === 'like');
                        let dislikes = response.reactions.filter(r => r.type === 'dislike');
                        
                        let html = `
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="card border-success">
                                        <div class="card-body text-center">
                                            <h2 class="text-success mb-0">${likes.length}</h2>
                                            <i class="bi bi-hand-thumbs-up fs-3 text-success"></i>
                                            <p class="mb-0">Likes</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-danger">
                                        <div class="card-body text-center">
                                            <h2 class="text-danger mb-0">${dislikes.length}</h2>
                                            <i class="bi bi-hand-thumbs-down fs-3 text-danger"></i>
                                            <p class="mb-0">Dislikes</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                        `;
                        
                        response.reactions.forEach(function(reaction) {
                            const userInitial = reaction.user ? reaction.user.name.charAt(0) : 'A';
                            const userName = reaction.user ? reaction.user.name : 'Anonymous';
                            const userAvatar = reaction.user && reaction.user.photo 
                                ? `<img src="${reaction.user.photo}" class="rounded-circle" width="40" height="40" alt="${userName}" style="object-fit: cover;">`
                                : `<div class="rounded-circle ${reaction.type === 'like' ? 'bg-success' : 'bg-danger'} d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <span class="text-white fw-bold">${userInitial}</span>
                                   </div>`;
                            
                            html += `
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                ${userAvatar}
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-0">${userName}</h6>
                                                <div class="text-muted small">
                                                    <span class="badge bg-${reaction.type === 'like' ? 'success' : 'danger'}">
                                                        <i class="bi ${reaction.type === 'like' ? 'bi-hand-thumbs-up' : 'bi-hand-thumbs-down'}"></i>
                                                        ${reaction.type === 'like' ? 'Like' : 'Dislike'}
                                                    </span>
                                                    <span class="ms-2">${new Date(reaction.created_at).toLocaleDateString()}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            `;
                        });
                        html += '</div>';
                        $('#reactionsList').html(html).removeClass('d-none');
                    } else {
                        $('#noReactions').removeClass('d-none');
                    }
                },
                error: function() {
                    $('#reactionsLoading').addClass('d-none');
                    $('#reactionsList').html('<div class="alert alert-danger">Failed to load reactions</div>').removeClass('d-none');
                }
            });
        }

        // Clear modals when closed
        $('.modal').on('hidden.bs.modal', function() {
            $('#commentsList').addClass('d-none').html('');
            $('#reactionsList').addClass('d-none').html('');
            $('#noComments').addClass('d-none');
            $('#noReactions').addClass('d-none');
        });

        // Show create modal with validation errors
        @if($errors->any() && old('type') == 'text' && !old('_method'))
        $(document).ready(function() {
            $('#createContentModal').modal('show');
        });
        @endif

        // Show edit modal with validation errors
        @if($errors->any() && old('_method') == 'PUT')
        $(document).ready(function() {
            $('#editContentModal').modal('show');
        });
        @endif
    });
</script>
@endsection