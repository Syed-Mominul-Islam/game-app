@extends('layouts.admin')

@section('title', 'Gift Categories')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">Gift Categories</h1>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
                    <i class="bi bi-plus-circle me-1"></i> Add Category
                </button>
            </div>
        </div>
    </div>

   
    <!-- Data Table Section -->
    <div class="card">
        <div class="card-body">
            @if($categories->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-tags fs-1 text-muted mb-3"></i>
                <h4 class="text-muted">No Gift Categories Found</h4>
                <p class="text-muted">Click "Add Category" to create your first gift category.</p>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="">
                        <tr>
                            <th width="50">#</th>
                            <th width="150">Category Name</th>
                            <th width="150">Created Date</th>
                            <th width="150">Updated Date</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}</td>
                            <td>

                                <h6 class="mb-0">{{ $category->category_name }}</h6>

                            </td>

                            <td>
                                <div class="d-flex flex-column">
                                    <small class="text-muted">{{ $category->created_at->format('M d, Y') }}</small>
                                    <small class="text-muted">{{ $category->created_at->format('h:i A') }}</small>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <small class="text-muted">{{ $category->updated_at->format('M d, Y') }}</small>
                                    <small class="text-muted">{{ $category->updated_at->format('h:i A') }}</small>
                                </div>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- Edit Button -->
                                    <button type="button" class="btn btn-outline-warning edit-category"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editCategoryModal"
                                            data-id="{{ $category->id }}"
                                            data-name="{{ $category->category_name }}"
                                            data-bs-toggle="tooltip" title="Edit Category">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>
                                    
                                    <!-- View Details Button -->
                                    {{--
                                    <button type="button" class="btn btn-outline-info"
                                            data-bs-toggle="modal"
                                            data-bs-target="#viewCategoryModal{{ $category->id }}"
                                            data-bs-toggle="tooltip" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    --}}
                                    <!-- Delete Button -->
                                    <button type="button" class="btn btn-outline-danger delete-category"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteCategoryModal"
                                            data-id="{{ $category->id }}"
                                            data-name="{{ $category->category_name }}"
                                            data-bs-toggle="tooltip" title="Delete Category">
                                        <i class="fas fa-trash"></i>  
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- View Category Modal -->
                        <div class="modal fade" id="viewCategoryModal{{ $category->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Category Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="text-center mb-4">
                                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                                 style="width: 80px; height: 80px;">
                                                <i class="bi bi-gift text-white fs-2"></i>
                                            </div>
                                        </div>
                                        
                                        <div class="list-group">
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between">
                                                    <span>Category Name</span>
                                                    <span class="fw-bold">{{ $category->category_name }}</span>
                                                </div>
                                            </div>
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between">
                                                    <span>Category ID</span>
                                                    <span class="badge bg-primary">{{ $category->id }}</span>
                                                </div>
                                            </div>
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between">
                                                    <span>Created Date</span>
                                                    <span>{{ $category->created_at->format('F d, Y h:i A') }}</span>
                                                </div>
                                            </div>
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between">
                                                    <span>Updated Date</span>
                                                    <span>{{ $category->updated_at->format('F d, Y h:i A') }}</span>
                                                </div>
                                            </div>
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between">
                                                    <span>Total Gifts</span>
                                                    <span class="badge bg-info">{{ $category->gifts_count ?? 0 }} gifts</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-outline-warning edit-category-modal"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editCategoryModal"
                                                data-id="{{ $category->id }}"
                                                data-name="{{ $category->category_name }}">
                                            <i class="bi bi-pencil me-1"></i> Edit
                                        </button>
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
                            Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }} categories
                        </div>
                        <div>
                            {{ $categories->links() }}
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Create Category Modal -->
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('gift-categories.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="createCategoryModalLabel">Add New Gift Category</h5>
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
                        <label for="category_name" class="form-label">
                            Category Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="category_name" name="category_name" 
                               placeholder="Enter category name" value="{{ old('category_name') }}" required>
                        <small class="text-muted">e.g., Electronics, Fashion, Home Decor, etc.</small>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <small>Categories help organize gifts into groups for better management.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editCategoryForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editCategoryModalLabel">Edit Gift Category</h5>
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
                    
                    <input type="hidden" id="edit_category_id" name="id">
                    
                    <div class="mb-3">
                        <label for="edit_category_name" class="form-label">
                            Category Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="edit_category_name" name="category_name" required>
                        <small class="text-muted">Update the category name as needed.</small>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <small>Editing will update this category name for all associated gifts.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Category Modal -->
<div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteCategoryModalLabel">Delete Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-exclamation-triangle fs-1 text-danger"></i>
                </div>
                <h6 class="text-center">Are you sure you want to delete "<span id="deleteCategoryName"></span>"?</h6>
                <p class="text-center text-muted">
                    This action cannot be undone. 
                    @if($categories->first() && $categories->first()->gifts_count > 0)
                    <span class="text-danger">All gifts in this category will also be affected.</span>
                    @endif
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteCategoryForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Category</button>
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
        $('.delete-category').click(function() {
            const categoryId = $(this).data('id');
            const categoryName = $(this).data('name');
            
            $('#deleteCategoryName').text(categoryName);
            $('#deleteCategoryForm').attr('action', `/gift-categories/${categoryId}`);
        });

        // Edit modal
        $(document).on('click', '.edit-category, .edit-category-modal', function() {
            const categoryId = $(this).data('id');
            const categoryName = $(this).data('name');
            
            $('#edit_category_id').val(categoryId);
            $('#edit_category_name').val(categoryName);
            
            // Set form action
            $('#editCategoryForm').attr('action', `/gift-categories/${categoryId}`);
        });

        // Clear modals when closed
        $('.modal').on('hidden.bs.modal', function() {
            // Reset edit form
            $('#edit_category_id').val('');
            $('#edit_category_name').val('');
        });

        // Show create modal with validation errors
        @if($errors->any() && !old('_method'))
        $(document).ready(function() {
            $('#createCategoryModal').modal('show');
        });
        @endif

        // Show edit modal with validation errors
        @if($errors->any() && old('_method') == 'PUT')
        $(document).ready(function() {
            $('#editCategoryModal').modal('show');
            
            // Populate edit form with old data
            $('#edit_category_id').val('{{ old("id") }}');
            $('#edit_category_name').val('{{ old("category_name") }}');
        });
        @endif
    });
</script>
@endsection