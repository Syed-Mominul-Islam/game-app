@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
<div class="container-fluid px-4">
    <!-- Statistics Row -->
    <div class="row mb-4">
        <!-- Total Users -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalUsers }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people fs-2 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Male Users -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Males</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $maleUsers }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-gender-male fs-2 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Female Users -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Females</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $femaleUsers }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-gender-female fs-2 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Custom Gender Users -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-secondary h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Custom Gender</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $customGenderUsers }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-gender-ambiguous fs-2 text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- VIP Statistics Row -->
    <div class="row mb-4">
        <!-- VIP Users -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                VIP Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $vipUsers }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-star-fill fs-2 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- VVIP Users -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                VVIP Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $vvipUsers }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-award-fill fs-2 text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Active Users -->
        @php
            use App\Models\User;
        @endphp
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Active Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ User::where('status', 'active')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-check-circle-fill fs-2 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Total Coins -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Coins</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format(User::sum('coin')) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-coin fs-2 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Controls Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Filters</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('role_user.index') }}" id="filterForm">
                <div class="row g-3">
                    <!-- Search Bar -->
                    <div class="col-md-3">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Search by name, email, phone, username, or ID..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>
                    
                    <!-- Status Filter -->
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="deactivated" {{ request('status') == 'deactivated' ? 'selected' : '' }}>Deactivated</option>
                            <option value="terminated" {{ request('status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="cancel" {{ request('status') == 'cancel' ? 'selected' : '' }}>Cancel</option>
                        </select>
                    </div>
                    
                    <!-- Gender Filter -->
                    <div class="col-md-2">
                        <select name="gender" class="form-select">
                            <option value="all" {{ request('gender') == 'all' ? 'selected' : '' }}>All Gender</option>
                            <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Custom" {{ request('gender') == 'Custom' ? 'selected' : '' }}>Custom</option>
                        </select>
                    </div>
                    
                    <!-- User Type Filter -->
                    <div class="col-md-2">
                        <select name="user_type" class="form-select">
                            <option value="all" {{ request('user_type') == 'all' ? 'selected' : '' }}>All Types</option>
                            <option value="Normal" {{ request('user_type') == 'Normal' ? 'selected' : '' }}>Normal</option>
                            <option value="VIP" {{ request('user_type') == 'VIP' ? 'selected' : '' }}>VIP</option>
                            <option value="VVIP" {{ request('user_type') == 'VVIP' ? 'selected' : '' }}>VVIP</option>
                        </select>
                    </div>
                    
                    <!-- Role Filter -->
                    <div class="col-md-3">
                        <select name="role" class="form-select">
                            <option value="all" {{ request('role') == 'all' ? 'selected' : '' }}>All Roles</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Date Range Filter -->
                    <div class="col-md-4">
                        <div class="row g-2">
                            <div class="col">
                                <input type="date" name="start_date" class="form-control" 
                                       placeholder="Start Date" value="{{ request('start_date') }}">
                            </div>
                            <div class="col">
                                <input type="date" name="end_date" class="form-control" 
                                       placeholder="End Date" value="{{ request('end_date') }}">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Apply Filters Button -->
                    <div class="col-md-2">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-outline-primary w-100">
                                <i class="bi bi-funnel me-1"></i> Apply Filters
                            </button>
                        </div>
                    </div>
                    
                    <!-- Clear Filters Button -->
                    <div class="col-md-2">
                        <a href="{{ route('role_user.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-x-circle me-1"></i> Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table Section -->
    <div class="card">
        <div class="card-body">
            <!-- Records Per Page Selector -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <form method="GET" action="{{ route('role_user.index') }}" class="d-flex align-items-center">
                        <span class="me-2">Show:</span>
                        <select name="per_page" class="form-select w-auto" onchange="this.form.submit()">
                            <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="20" {{ request('per_page', 10) == 20 ? 'selected' : '' }}>20</option>
                            <option value="50" {{ request('per_page', 10) == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('per_page', 10) == 100 ? 'selected' : '' }}>100</option>
                            <option value="500" {{ request('per_page', 10) == 500 ? 'selected' : '' }}>500</option>
                            <option value="0" {{ request('per_page', 10) == 0 ? 'selected' : '' }}>All</option>
                        </select>
                        <span class="ms-2">entries</span>
                    </form>
                </div>
                <div class="col-md-6 text-end">
                    <div class="btn-group" role="group" id="quickFilters">
                        <a href="{{ route('role_user.index', array_merge(request()->except('start_date', 'end_date'), ['start_date' => \Carbon\Carbon::now()->subDays(7)->format('Y-m-d'), 'end_date' => \Carbon\Carbon::now()->format('Y-m-d')])) }}" 
                           class="btn btn-outline-secondary">Last 7 Days</a>
                        <a href="{{ route('role_user.index', array_merge(request()->except('start_date', 'end_date'), ['start_date' => \Carbon\Carbon::now()->subDays(30)->format('Y-m-d'), 'end_date' => \Carbon\Carbon::now()->format('Y-m-d')])) }}" 
                           class="btn btn-outline-secondary">Last 30 Days</a>
                        <a href="{{ route('role_user.index', array_merge(request()->except('start_date', 'end_date'), ['start_date' => \Carbon\Carbon::now()->subDays(90)->format('Y-m-d'), 'end_date' => \Carbon\Carbon::now()->format('Y-m-d')])) }}" 
                           class="btn btn-outline-secondary">Last 90 Days</a>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="">
                        <tr>
                            <th>ID</th>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Username</th>
                            <th>Gender</th>
                            <th>Type</th>
                            <th>Role</th>
                            <th>Coins</th>
                            <th>Followers</th>
                            <th>Followering</th>
                            <th>Friends</th>
                            <th>Posts</th>
                            <th>Videos</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>
                                @if($user->photo)
                                    <img src="{{ asset($user->photo) }}" alt="Photo" class="rounded-circle" width="40" height="40">
                                @else
                                    <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="bi bi-person text-white"></i>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email ?? 'N/A' }}</td>
                            <td>{{ $user->phone_number ?? 'N/A' }}</td>
                            <td>{{ $user->user_name ?? 'N/A' }}</td>
                            <td>
                                @php
                                    $genderColors = [
                                        'Male' => 'primary',
                                        'Female' => 'danger',
                                        'Custom' => 'secondary'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $genderColors[$user->gender] ?? 'secondary' }}">
                                    {{ $user->gender }}
                                </span>
                            </td>
                            <td>
                                @if($user->user_type)
                                    @php
                                        $typeColors = [
                                            'Normal' => 'secondary',
                                            'VIP' => 'success',
                                            'VVIP' => 'danger'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $typeColors[$user->user_type] ?? 'secondary' }}">
                                        {{ $user->user_type }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">Normal</span>
                                @endif
                            </td>
                            <td>
                                @if($user->roles->isNotEmpty())
                                    @foreach($user->roles as $role)
                                        <span class="badge bg-info">{{ $role->name }}</span>
                                    @endforeach
                                @else
                                    <span class="badge bg-secondary">No Role</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">{{ number_format($user->coin) }}</span>
                            </td>
                            <td>{{ number_format($user->follower) }}</td>
                            <td>0</td>
                            <td>0</td>
                            <td>0</td>
                            <td>0</td>
                            <td>
                                @php
                                    $statusColors = [
                                        'active' => 'success',
                                        'inactive' => 'secondary',
                                        'deactivated' => 'danger',
                                        'terminated' => 'dark',
                                        'approved' => 'primary',
                                        'pending' => 'warning',
                                        'cancel' => 'danger'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$user->status] ?? 'secondary' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-outline-primary edit-user" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editUserModal"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}"
                                            data-email="{{ $user->email ?? '' }}"
                                            data-phone="{{ $user->phone_number ?? '' }}"
                                            data-username="{{ $user->user_name ?? '' }}"
                                            data-gender="{{ $user->gender }}"
                                            data-user_type="{{ $user->user_type ?? 'Normal' }}"
                                            data-status="{{ $user->status }}"
                                            data-coin="{{ $user->coin ?? 0 }}"
                                            data-description="{{ $user->description ?? '' }}"
                                            data-country="{{ $user->country ?? '' }}"
                                            data-role="{{ $user->roles->first()->id ?? '' }}">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger delete-user"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteUserModal"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="18" class="text-center">No users found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} entries
                        </div>
                        <div>
                            {{ $users->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editUserForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Name -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        
                        <!-- Email -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email">
                        </div>
                        
                        <!-- Phone Number -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="edit_phone" name="phone_number">
                        </div>
                        
                        <!-- Username -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="edit_username" name="user_name">
                        </div>
                        
                        <!-- Gender -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_gender" class="form-label">Gender</label>
                            <select class="form-select" id="edit_gender" name="gender">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Custom">Custom</option>
                            </select>
                        </div>
                        
                        <!-- User Type -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_user_type" class="form-label">User Type</label>
                            <select class="form-select" id="edit_user_type" name="user_type">
                                <option value="Normal">Normal</option>
                                <option value="VIP">VIP</option>
                                <option value="VVIP">VVIP</option>
                            </select>
                        </div>
                        
                        <!-- Coins -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_coin" class="form-label">Coins</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="edit_coin" name="coin" min="0">
                                <span class="input-group-text">Coins</span>
                            </div>
                        </div>
                        
                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_status" class="form-label">Status</label>
                            <select class="form-select" id="edit_status" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="deactivated">Deactivated</option>
                                <option value="terminated">Terminated</option>
                                <option value="approved">Approved</option>
                                <option value="pending">Pending</option>
                                <option value="cancel">Cancel</option>
                            </select>
                        </div>
                        
                        <!-- Role -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_role" class="form-label">Role</label>
                            <select class="form-select" id="edit_role" name="role">
                                <option value="">No Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Country -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_country" class="form-label">Country</label>
                            <input type="text" class="form-control" id="edit_country" name="country">
                        </div>
                        
                        <!-- Photo -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_photo" class="form-label">Photo</label>
                            <input type="file" class="form-control" id="edit_photo" name="photo" accept="image/*">
                            <small class="text-muted">Max size: 2MB, Formats: JPG, JPEG, PNG, WebP</small>
                            <div class="mt-2">
                                <p class="mb-1">Current Photo:</p>
                                <img id="current_photo_preview" src="" alt="Current Photo" class="img-thumbnail" style="max-width: 150px;" onerror="this.style.display='none'">
                            </div>
                        </div>
                        
                        <!-- Description -->
                        <div class="col-12 mb-3">
                            <label for="edit_description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete User Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteUserModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to deactivate user "<span id="deleteUserName"></span>"?</p>
                <p class="text-danger"><small>The user will be marked as deactivated and can be restored later.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteUserForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Deactivate User</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
    $(document).ready(function() {
        // Edit User Modal
        $('.edit-user').click(function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const email = $(this).data('email');
            const phone = $(this).data('phone');
            const username = $(this).data('username');
            const gender = $(this).data('gender');
            const user_type = $(this).data('user_type');
            const status = $(this).data('status');
            const coin = $(this).data('coin');
            const description = $(this).data('description');
            const country = $(this).data('country');
            const role = $(this).data('role');

            // Set form values
            $('#edit_name').val(name);
            $('#edit_email').val(email);
            $('#edit_phone').val(phone);
            $('#edit_username').val(username);
            $('#edit_gender').val(gender);
            $('#edit_user_type').val(user_type);
            $('#edit_status').val(status);
            $('#edit_coin').val(coin);
            $('#edit_description').val(description);
            $('#edit_country').val(country);
            $('#edit_role').val(role);
            
            // Get current photo preview
            const photoUrl = $(this).closest('tr').find('img[src]').attr('src');
            if (photoUrl) {
                $('#current_photo_preview').attr('src', photoUrl).show();
            } else {
                $('#current_photo_preview').hide();
            }
            
            // Set form action
            $('#editUserForm').attr('action', '/role_user/' + id);
        });

        // Delete User Modal
        $('.delete-user').click(function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            
            $('#deleteUserName').text(name);
            $('#deleteUserForm').attr('action', '/role_user/' + id);
        });

        // Reset edit modal when closed
        $('#editUserModal').on('hidden.bs.modal', function() {
            $('#editUserForm')[0].reset();
            $('#current_photo_preview').hide();
        });

        // Show success/error messages
        @if(session('success'))
            showToast('success', '{{ session('success') }}');
        @endif
        
        @if(session('error'))
            showToast('error', '{{ session('error') }}');
        @endif
        
        @if($errors->any())
            @foreach($errors->all() as $error)
                showToast('error', '{{ $error }}');
            @endforeach
        @endif
    });
    
    function showToast(type, message) {
        const toastContainer = document.createElement('div');
        toastContainer.innerHTML = `
            <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
                <div class="d-flex">
                    <div class="toast-body">
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;
        
        document.body.appendChild(toastContainer.firstChild);
        
        const toastElement = toastContainer.querySelector('.toast');
        const toast = new bootstrap.Toast(toastElement);
        toast.show();
        
        toastElement.addEventListener('hidden.bs.toast', function() {
            this.remove();
        });
    }
</script>
@endsection