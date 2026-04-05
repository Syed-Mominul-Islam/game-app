@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    <!-- Header -->
    <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
            <h4 class="fw-semibold mb-1">Host Management</h4>
            <p class="text-muted mb-0">Manage and monitor host accounts</p>
        </div>


    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-3">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Total hosts</div>
                        <div class="fs-4 fw-semibold">0</div>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center stat-icon stat-green">
                        <i class="bi bi-person-check fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Males</div>
                        <div class="fs-4 fw-semibold">0</div>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center stat-icon stat-purple">
                        <i class="bi bi-gender-male fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Females</div>
                        <div class="fs-4 fw-semibold">0</div>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center stat-icon stat-red">
                        <i class="bi bi-gender-female fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">VIP hosts</div>
                        <div class="fs-4 fw-semibold">0</div>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center stat-icon stat-orange">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">

            <!-- Filters row (customized) -->
            <div class="px-4 py-3 border-bottom">
                <div class="row g-2 align-items-center">

                    <!-- Left filters -->
                    <div class="col-12 col-md">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <select class="form-select form-select-sm w-auto">
                                <option selected>10</option>
                                <option>25</option>
                                <option>50</option>
                                <option>100</option>
                            </select>

                            <select class="form-select form-select-sm" style="min-width: 160px;">
                                <option selected>All</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>VIP</option>
                                <option>Blocked</option>
                            </select>

                            <button type="button" class="btn btn-sm btn-outline-secondary">
                                Reset
                            </button>
                        </div>
                    </div>

                    <!-- Right search -->
                    <div class="col-12 col-md-auto">
                        <div class="d-flex align-items-center gap-2">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-transparent">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" class="form-control" placeholder="Search Host">
                            </div>

                            <button type="button" class="btn btn-sm btn-primary">
                                Search
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Empty Table -->
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th class="ps-4">Agency</th>
                            <th>Host</th>
                            <th>Unique ID</th>
                            <th>Gender</th>
                            <th>Age</th>
                            <th>Coin</th>
                            <th>Country</th>
                            <th>Followers</th>
                            <th>Followings</th>
                            <th>Friends</th>
                            <th>Posts</th>
                            <th>Videos</th>
                            <th class="pe-4">Block</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td colspan="13" class="text-center py-5">
                                <div class="text-muted mb-2">
                                    <i class="bi bi-inbox fs-3"></i>
                                </div>
                                <div class="fw-semibold">No hosts found</div>
                                <div class="text-muted small">Try adjusting filters or search keywords.</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<style>
    /* stats icons */
    .stat-icon{ width:44px; height:44px; }
    .stat-green{ background: rgba(25,135,84,.12); color: var(--bs-success); }
    .stat-purple{ background: rgba(111,94,249,.12); color: #6f5ef9; }
    .stat-red{ background: rgba(220,53,69,.12); color: var(--bs-danger); }
    .stat-orange{ background: rgba(253,126,20,.12); color: var(--bs-orange); }
</style>
@endsection
