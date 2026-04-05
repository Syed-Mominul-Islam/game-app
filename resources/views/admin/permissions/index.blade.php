@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mt-4">
                <i class="fas fa-shield-alt me-2"></i>Permission Management
            </h2>
            <div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPermissionModal">
                    <i class="fas fa-plus me-1"></i> Create Permission
                </button>
                <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#bulkCreateModal">
                    <i class="fas fa-layer-group me-1"></i> Bulk Create
                </button>
            </div>
        </div>


        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-1"></i> Permissions List ({{ $permissions->count() }} total)
                </h5>
                <div class="d-flex">
                    <input type="text" id="permissionSearch" class="form-control form-control-sm" 
                           placeholder="Search permissions..." style="width: 200px;">
                </div>
            </div>
            <div class="card-body">
                @if($permissions->count() > 0)
                    <!-- Separate form for bulk actions -->
                    <form id="bulkActionForm" method="POST">
                        @csrf
                       <!--  <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="selectAll">
                                <label class="form-check-label" for="selectAll">
                                    Select All
                                </label>
                            </div>
                            <div class="d-flex gap-2">
                                <select class="form-select form-select-sm" id="bulkAction">
                                    <option value="">Bulk Actions</option>
                                    <option value="delete">Delete Selected</option>
                                    <option value="edit">Edit Selected</option>
                                </select>
                                <button type="button" class="btn btn-sm btn-primary" id="applyBulkAction">Apply</button>
                            </div>
                        </div> -->

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th width="30%">Permission Name</th>
                                        <th width="25%">Guard Name</th>
                                        <th width="25%">Created At</th>
                                        <th width="15%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($permissions as $permission)
                                        <tr data-permission-id="{{ $permission->id }}">
            
                                            <td>
                                                <span class="badge bg-primary bg-opacity-10 text-primary p-2">
                                                    <i class="fas fa-shield me-1"></i> {{ $permission->name }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $permission->guard_name }}</span>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $permission->created_at->format('M d, Y H:i') }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editPermissionModal{{ $permission->id }}"
                                                        title="Edit Permission">
                                                        <i class="fas fa-edit"></i>
                                                    </button>

                                                    <form action="{{ route('permissions.destroy', $permission->id) }}" 
                                                        method="POST" class="delete-form d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                            title="Delete Permission">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Edit Permission Modal -->
                                        <div class="modal fade" id="editPermissionModal{{ $permission->id }}" tabindex="-1" 
                                            aria-labelledby="editPermissionModalLabel{{ $permission->id }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-primary text-white">
                                                        <h5 class="modal-title" id="editPermissionModalLabel{{ $permission->id }}">
                                                            <i class="fas fa-edit me-1"></i> Edit Permission
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close-white" 
                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('permissions.update', $permission->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label for="permissionName{{ $permission->id }}" class="form-label">
                                                                    Permission Name <span class="text-danger">*</span>
                                                                </label>
                                                                <input type="text" name="name" class="form-control" 
                                                                    id="permissionName{{ $permission->id }}" 
                                                                    value="{{ old('name', $permission->name) }}" 
                                                                    required>
                                                                <div class="form-text">Use dot notation (e.g., user.create, post.edit)</div>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="permissionGuard{{ $permission->id }}" class="form-label">
                                                                    Guard Name <span class="text-danger">*</span>
                                                                </label>
                                                                <select name="guard_name" class="form-select" 
                                                                    id="permissionGuard{{ $permission->id }}" required>
                                                                    <option value="web" {{ $permission->guard_name == 'web' ? 'selected' : '' }}>Web</option>
                                                                    <option value="api" {{ $permission->guard_name == 'api' ? 'selected' : '' }}>API</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                <i class="fas fa-times me-1"></i> Cancel
                                                            </button>
                                                            <button type="submit" class="btn btn-primary">
                                                                <i class="fas fa-save me-1"></i> Save Changes
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </form>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-shield-alt fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No permissions found</h5>
                        <p class="text-muted">Create your first permission to get started.</p>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPermissionModal">
                            <i class="fas fa-plus me-1"></i> Create Permission
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Create Permission Modal -->
    <div class="modal fade" id="createPermissionModal" tabindex="-1" aria-labelledby="createPermissionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="createPermissionModalLabel">
                        <i class="fas fa-plus me-1"></i> Create New Permission
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('permissions.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="newPermissionName" class="form-label">
                                Permission Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                id="newPermissionName" value="{{ old('name') }}" required 
                                placeholder="e.g., user.create, lead.edit">
                            <div class="form-text">Use dot notation for better organization</div>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="newPermissionGuard" class="form-label">
                                Guard Name <span class="text-danger">*</span>
                            </label>
                            <select name="guard_name" class="form-select @error('guard_name') is-invalid @enderror" 
                                id="newPermissionGuard" required>
                                <option value="web" {{ old('guard_name', 'web') == 'web' ? 'selected' : '' }}>Web</option>
                                <option value="api" {{ old('guard_name') == 'api' ? 'selected' : '' }}>API</option>
                            </select>
                            @error('guard_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Create Permission
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Create Modal -->
    <div class="modal fade" id="bulkCreateModal" tabindex="-1" aria-labelledby="bulkCreateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="bulkCreateModalLabel">
                        <i class="fas fa-layer-group me-1"></i> Bulk Create Permissions
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('permissions.bulk-store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">
                                Permission Names <span class="text-danger">*</span>
                            </label>
                            <textarea name="permission_names" class="form-control @error('permission_names') is-invalid @enderror" 
                                rows="10" required
                                placeholder="Enter each permission name on a new line&#10;Example:&#10;user.create&#10;user.edit&#10;user.delete&#10;user.view&#10;post.create&#10;post.edit&#10;post.delete&#10;post.view">{{ old('permission_names') }}</textarea>
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Enter one permission name per line. Use dot notation for better organization.
                            </div>
                            @error('permission_names')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="bulkGuardName" class="form-label">
                                Guard Name <span class="text-danger">*</span>
                            </label>
                            <select name="guard_name" class="form-select @error('guard_name') is-invalid @enderror" 
                                id="bulkGuardName" required>
                                <option value="web" {{ old('guard_name', 'web') == 'web' ? 'selected' : '' }}>Web</option>
                                <option value="api" {{ old('guard_name') == 'api' ? 'selected' : '' }}>API</option>
                            </select>
                            @error('guard_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-save me-1"></i> Create Permissions
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Edit Modal -->
    <div class="modal fade" id="bulkEditModal" tabindex="-1" aria-labelledby="bulkEditModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="bulkEditModalLabel">
                        <i class="fas fa-edit me-1"></i> Bulk Edit Permissions
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="bulkEditForm" action="{{ route('permissions.bulk-update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <p class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                <span id="selectedCount">0</span> permission(s) selected for editing.
                            </p>
                        </div>
                        <div class="mb-3">
                            <label for="bulkEditGuard" class="form-label">
                                Guard Name <span class="text-danger">*</span>
                            </label>
                            <select name="guard_name" class="form-select" id="bulkEditGuard" required>
                                <option value="web">Web</option>
                                <option value="api">API</option>
                            </select>
                            <div class="form-text">This will update the guard name for all selected permissions.</div>
                        </div>
                        <input type="hidden" name="permission_ids" id="bulkEditPermissionIds">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-1"></i> Update Permissions
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        // Search functionality with debouncing
        let searchTimeout;
        $('#permissionSearch').on('keyup', function() {
            clearTimeout(searchTimeout);
            const value = $(this).val().toLowerCase();
            
            searchTimeout = setTimeout(() => {
                $('table tbody tr').each(function() {
                    const rowText = $(this).text().toLowerCase();
                    const visible = rowText.indexOf(value) > -1;
                    $(this).toggle(visible);
                });
                
                // Update checkbox states after search
                updateSelectAllState();
            }, 300);
        });

        // Confirm before delete with better styling
        $(document).on('submit', '.delete-form', function(e) {
            e.preventDefault();
            const form = this;
            
            Swal.fire({
                title: 'Delete Permission?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash"></i> Yes, delete it!',
                cancelButtonText: '<i class="fas fa-times"></i> Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // Select all checkboxes functionality
        $(document).on('change', '#selectAll, #selectAllHeader', function() {
            const isChecked = $(this).prop('checked');
            
            // Get visible checkboxes only
            const visibleRows = $('table tbody tr:visible');
            const visibleCheckboxes = visibleRows.find('.permission-checkbox');
            
            // Set all visible checkboxes to the same state
            visibleCheckboxes.prop('checked', isChecked);
            
            // Sync both select all checkboxes
            $('#selectAll, #selectAllHeader').prop('checked', isChecked);
            
            // Update the selection count display
            updateSelectionCount();
        });

        // Handle individual checkbox changes
        $(document).on('change', '.permission-checkbox', function() {
            updateSelectAllState();
            updateSelectionCount();
        });

       </script>



<script>
    $(document).ready(function() {
        // Search functionality with debouncing
        let searchTimeout;

        $('#permissionSearch').on('keyup', function() {
            clearTimeout(searchTimeout);
            const value = $(this).val().toLowerCase();  // Get the search query
            
            // Set a timeout to delay the actual search (debouncing)
            searchTimeout = setTimeout(() => {
                // Filter table rows based on the search query
                $('table tbody tr').each(function() {
                    const rowText = $(this).text().toLowerCase();  // Get all text in the row
                    const isMatch = rowText.indexOf(value) > -1;  // Check if the search query matches any text in the row
                    
                    $(this).toggle(isMatch);  // Show or hide the row based on the match
                });
            }, 300);  // Delay the search for 300ms after the user stops typing
        });
    });
</script>
@endsection


