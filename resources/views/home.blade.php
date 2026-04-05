@extends('layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')
<div class="container-fluid px-4">
    <!-- Page Header -->
    <div class="d-flex align-items-center justify-content-between mb-4 pt-3">
        <div>
            <h1 class="h3 mb-0 text-gray-900 fw-bold">Dashboard Overview</h1>
            <p class="text-muted mb-0">Welcome back! Here's what's happening with your platform today.</p>
        </div>
        <div class="d-flex gap-2">
            <div class="input-group input-group-sm" style="width: 200px;">
                <span class="input-group-text bg-transparent border-end-0">
                    <i class="fas fa-calendar-alt text-primary"></i>
                </span>
                <input type="text" class="form-control border-start-0" value="{{ now()->format('F d, Y') }}" readonly>
            </div>
            <button class="btn btn-outline-primary btn-sm">
                <i class="fas fa-download me-1"></i> Export
            </button>
        </div>
    </div>

    <!-- Main Statistics Cards -->
    <div class="row mb-4">
        <!-- Total Users -->
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-shape icon-lg bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                                <i class="fas fa-users text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Total Users</h6>
                                <h2 class="mb-0 fw-bold">39</h2>
                            </div>
                        </div>
                        <span class="badge bg-primary-subtle text-primary">Active</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-success small">
                            <i class="fas fa-arrow-up me-1"></i> 12.5% growth
                        </span>
                        <a href="#" class="text-primary small text-decoration-none">
                            View details <i class="fas fa-chevron-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- VIP Users -->
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-shape icon-lg bg-gradient-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                                <i class="fas fa-crown text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">VIP Users</h6>
                                <h2 class="mb-0 fw-bold">0</h2>
                            </div>
                        </div>
                        <span class="badge bg-warning-subtle text-warning">Exclusive</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">
                            <i class="fas fa-info-circle me-1"></i> No VIP members yet
                        </span>
                        <a href="#" class="text-warning small text-decoration-none">
                            Setup VIP <i class="fas fa-chevron-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reported Users -->
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-shape icon-lg bg-gradient-danger rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                                <i class="fas fa-flag text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Reported Users</h6>
                                <h2 class="mb-0 fw-bold">0</h2>
                            </div>
                        </div>
                        <span class="badge bg-success-subtle text-success">Clean</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-success small">
                            <i class="fas fa-check-circle me-1"></i> No reports
                        </span>
                        <a href="#" class="text-danger small text-decoration-none">
                            Monitor <i class="fas fa-chevron-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blocked Users -->
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-shape icon-lg bg-gradient-secondary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                                <i class="fas fa-ban text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Blocked Users</h6>
                                <h2 class="mb-0 fw-bold">0</h2>
                            </div>
                        </div>
                        <span class="badge bg-success-subtle text-success">Good</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-success small">
                            <i class="fas fa-shield-alt me-1"></i> Platform secure
                        </span>
                        <a href="#" class="text-secondary small text-decoration-none">
                            Security <i class="fas fa-chevron-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row Statistics -->
    <div class="row mb-4">
        <!-- Content Statistics -->
        <div class="col-xl-6 col-lg-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Content Overview</h5>
                    <p class="text-muted mb-0 small">Manage and monitor your platform content</p>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- Posts -->
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 rounded-3 bg-light">
                                <div class="icon-shape icon-md bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">
                                    <i class="fas fa-newspaper"></i>
                                </div>
                                <h3 class="mb-1 fw-bold">13</h3>
                                <p class="text-muted small mb-0">Total Posts</p>
                                <span class="badge bg-primary-subtle text-primary small mt-1">Active</span>
                            </div>
                        </div>
                        
                        <!-- Videos -->
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 rounded-3 bg-light">
                                <div class="icon-shape icon-md bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">
                                    <i class="fas fa-video"></i>
                                </div>
                                <h3 class="mb-1 fw-bold">18</h3>
                                <p class="text-muted small mb-0">Total Videos</p>
                                <span class="badge bg-success-subtle text-success small mt-1">Growing</span>
                            </div>
                        </div>
                        
                        <!-- Hosts -->
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 rounded-3 bg-light">
                                <div class="icon-shape icon-md bg-info bg-opacity-10 text-info rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">
                                    <i class="fas fa-server"></i>
                                </div>
                                <h3 class="mb-1 fw-bold">1</h3>
                                <p class="text-muted small mb-0">Total Hosts</p>
                                <span class="badge bg-info-subtle text-info small mt-1">Live</span>
                            </div>
                        </div>
                        
                        <!-- Agencies -->
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 rounded-3 bg-light">
                                <div class="icon-shape icon-md bg-purple bg-opacity-10 text-purple rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">
                                    <i class="fas fa-building"></i>
                                </div>
                                <h3 class="mb-1 fw-bold">2</h3>
                                <p class="text-muted small mb-0">Total Agencies</p>
                                <span class="badge bg-purple-subtle text-purple small mt-1">Partner</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Content Performance -->
                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0 fw-bold">Content Performance</h6>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-secondary active">7D</button>
                                <button type="button" class="btn btn-outline-secondary">30D</button>
                                <button type="button" class="btn btn-outline-secondary">90D</button>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1" style="height: 6px;">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 65%"></div>
                                    </div>
                                    <span class="ms-2 text-muted small">65% Posts Engagement</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1" style="height: 6px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 82%"></div>
                                    </div>
                                    <span class="ms-2 text-muted small">82% Videos Views</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Contributors -->
        <div class="col-xl-6 col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 fw-bold">Top Contributors</h5>
                        <p class="text-muted mb-0 small">Most active platform members</p>
                    </div>
                    <span class="badge bg-warning text-dark">
                        <i class="fas fa-trophy me-1"></i> Ranking
                    </span>
                </div>
                <div class="card-body p-4">
                    <!-- Contributor 1 -->
                    <div class="contributor-card d-flex align-items-center mb-4 p-3 rounded-3 bg-light">
                        <div class="position-relative">
                            <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 48px; height: 48px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                JS
                            </div>
                            <div class="rank-badge bg-warning text-white rounded-circle d-flex align-items-center justify-content-center position-absolute" style="width: 24px; height: 24px; top: -5px; right: -5px;">
                                1
                            </div>
                        </div>
                        <div class="ms-3 flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1 fw-bold">Mr John Smith <span class="text-warning">🧡</span></h6>
                                    <p class="mb-0 text-muted small">
                                        <span class="badge bg-warning bg-opacity-10 text-warning">
                                            <i class="fas fa-coins me-1"></i> 24,460 coins
                                        </span>
                                        <span class="ms-2">@john</span>
                                    </p>
                                </div>
                                <span class="flag-icon flag-icon-in" title="India" style="width: 24px; height: 18px;"></span>
                            </div>
                            <div class="mt-2">
                                <span class="badge bg-primary-subtle text-primary small">Top Creator</span>
                                <span class="badge bg-success-subtle text-success small ms-2">Verified</span>
                            </div>
                        </div>
                    </div>

                    <!-- Contributor 2 -->
                    <div class="contributor-card d-flex align-items-center mb-4 p-3 rounded-3 bg-light">
                        <div class="position-relative">
                            <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 48px; height: 48px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                SJ
                            </div>
                            <div class="rank-badge bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center position-absolute" style="width: 24px; height: 24px; top: -5px; right: -5px;">
                                2
                            </div>
                        </div>
                        <div class="ms-3 flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1 fw-bold">Mr Smith John <span class="text-primary">💙</span></h6>
                                    <p class="mb-0 text-muted small">
                                        <span class="badge bg-warning bg-opacity-10 text-warning">
                                            <i class="fas fa-coins me-1"></i> 2,190 coins
                                        </span>
                                        <span class="ms-2">@smith</span>
                                    </p>
                                </div>
                                <span class="flag-icon flag-icon-in" title="India" style="width: 24px; height: 18px;"></span>
                            </div>
                            <div class="mt-2">
                                <span class="badge bg-info-subtle text-info small">Active Weekly</span>
                            </div>
                        </div>
                    </div>

                    <!-- Contributor 3 -->
                    <div class="contributor-card d-flex align-items-center p-3 rounded-3 bg-light">
                        <div class="position-relative">
                            <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 48px; height: 48px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                                م
                            </div>
                            <div class="rank-badge bg-dark text-white rounded-circle d-flex align-items-center justify-content-center position-absolute" style="width: 24px; height: 24px; top: -5px; right: -5px;">
                                3
                            </div>
                        </div>
                        <div class="ms-3 flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1 fw-bold">محمد عيد الاجنبي</h6>
                                    <p class="mb-0 text-muted small">
                                        <span class="badge bg-warning bg-opacity-10 text-warning">
                                            <i class="fas fa-coins me-1"></i> 703 coins
                                        </span>
                                        <span class="ms-2">@محمدعيدالاجنبي</span>
                                    </p>
                                </div>
                                <span class="flag-icon flag-icon-sa" title="Saudi Arabia" style="width: 24px; height: 18px;"></span>
                            </div>
                            <div class="mt-2">
                                <span class="badge bg-purple-subtle text-purple small">New Contributor</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-3 text-center">
                    <a href="#" class="text-primary text-decoration-none small">
                        <i class="fas fa-list me-1"></i> View all contributors
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity & Recent Users -->
    <div class="row mb-4">
        <!-- Activity Chart -->
        <div class="col-xl-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0 fw-bold">Platform Activity</h5>
                            <p class="text-muted mb-0 small">Combined view of users, posts, videos, and reports</p>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-filter me-1"></i> Last 30 days
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-calendar-week me-2"></i> Last 7 days</a></li>
                                <li><a class="dropdown-item active" href="#"><i class="fas fa-calendar-alt me-2"></i> Last 30 days</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-calendar me-2"></i> Last 90 days</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-chart-line me-2"></i> Custom range</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="chart-container" style="height: 300px;">
                        <canvas id="activityChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Users -->
        <div class="col-xl-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 fw-bold">Recent Users</h5>
                        <p class="text-muted mb-0 small">New platform members</p>
                    </div>
                    <a href="{{ route('role_user.index') }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-external-link-alt me-1"></i> All users
                    </a>
                </div>
                <div class="card-body p-4">
                    <!-- User 1 -->
                    <div class="d-flex align-items-center mb-3 p-3 rounded-3 bg-light-hover">
                        <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center text-white fw-bold me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            HB
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold">Humaira Bushra</h6>
                            <div class="d-flex align-items-center">
                                <span class="text-muted small me-3">
                                    <i class="far fa-calendar me-1"></i> 1/12/2026
                                </span>
                                <span class="text-muted small">
                                    <i class="far fa-user me-1"></i> @humairabushra
                                </span>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="flag-icon flag-icon-bd me-1" title="Bangladesh" style="width: 20px; height: 15px;"></span>
                            <span class="badge bg-secondary">Offline</span>
                        </div>
                    </div>

                    <!-- User 2 -->
                    <div class="d-flex align-items-center mb-3 p-3 rounded-3 bg-light-hover">
                        <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center text-white fw-bold me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            AS
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold">Al Soad M</h6>
                            <div class="d-flex align-items-center">
                                <span class="text-muted small me-3">
                                    <i class="far fa-calendar me-1"></i> 1/12/2026
                                </span>
                                <span class="text-muted small">
                                    <i class="far fa-user me-1"></i> @alsoadm
                                </span>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="flag-icon flag-icon-sa me-1" title="Saudi Arabia" style="width: 20px; height: 15px;"></span>
                            <span class="badge bg-secondary">Offline</span>
                        </div>
                    </div>

                    <!-- User 3 -->
                    <div class="d-flex align-items-center mb-3 p-3 rounded-3 bg-light-hover">
                        <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center text-white fw-bold me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                            LR
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold">Layla Ramirez</h6>
                            <div class="d-flex align-items-center">
                                <span class="text-muted small me-3">
                                    <i class="far fa-calendar me-1"></i> 1/12/2026
                                </span>
                                <span class="text-muted small">
                                    <i class="far fa-user me-1"></i> @laylaramirez_7413
                                </span>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-secondary">Offline</span>
                        </div>
                    </div>

                    <!-- User 4 -->
                    <div class="d-flex align-items-center p-3 rounded-3 bg-light-hover">
                        <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center text-white fw-bold me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                            RR
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold">Rahmatulla Rahman</h6>
                            <div class="d-flex align-items-center">
                                <span class="text-muted small me-3">
                                    <i class="far fa-calendar me-1"></i> 1/12/2026
                                </span>
                                <span class="text-muted small">
                                    <i class="far fa-user me-1"></i> @rahmatullarahman
                                </span>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="flag-icon flag-icon-bd me-1" title="Bangladesh" style="width: 20px; height: 15px;"></span>
                            <span class="badge bg-secondary">Offline</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats & Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="mb-2 fw-bold">Platform Performance</h5>
                            <p class="text-muted mb-0">Everything is running smoothly. No issues detected.</p>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex gap-2 justify-content-end">
                                <button class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i> Add User
                                </button>
                                <button class="btn btn-outline-secondary">
                                    <i class="fas fa-cog me-2"></i> Settings
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Flag Icons CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.5.0/css/flag-icon.min.css">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Activity Chart with enhanced design
        const ctx = document.getElementById('activityChart').getContext('2d');
        
        // Create gradient
        const gradient1 = ctx.createLinearGradient(0, 0, 0, 300);
        gradient1.addColorStop(0, 'rgba(58, 75, 134, 0.2)');
        gradient1.addColorStop(1, 'rgba(58, 75, 134, 0.05)');
        
        const gradient2 = ctx.createLinearGradient(0, 0, 0, 300);
        gradient2.addColorStop(0, 'rgba(40, 167, 69, 0.2)');
        gradient2.addColorStop(1, 'rgba(40, 167, 69, 0.05)');
        
        const gradient3 = ctx.createLinearGradient(0, 0, 0, 300);
        gradient3.addColorStop(0, 'rgba(23, 162, 184, 0.2)');
        gradient3.addColorStop(1, 'rgba(23, 162, 184, 0.05)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [
                    {
                        label: 'Users',
                        data: [25, 30, 35, 39],
                        borderColor: '#3a4b86',
                        backgroundColor: gradient1,
                        borderWidth: 3,
                        pointBackgroundColor: '#3a4b86',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Posts',
                        data: [8, 10, 12, 13],
                        borderColor: '#28a745',
                        backgroundColor: gradient2,
                        borderWidth: 3,
                        pointBackgroundColor: '#28a745',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Videos',
                        data: [12, 15, 16, 18],
                        borderColor: '#17a2b8',
                        backgroundColor: gradient3,
                        borderWidth: 3,
                        pointBackgroundColor: '#17a2b8',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        cornerRadius: 6,
                        displayColors: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false,
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            padding: 10,
                            callback: function(value) {
                                return value.toLocaleString();
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            padding: 10
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    });
</script>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --success-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }
    
    .stat-card {
        transition: all 0.3s ease;
        border-radius: 12px;
        overflow: hidden;
        position: relative;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .stat-card:hover::before {
        opacity: 1;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    }
    
    .hover-lift {
        transition: all 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-5px);
    }
    
    .icon-shape {
        transition: all 0.3s ease;
    }
    
    .bg-gradient-primary {
        background: var(--primary-gradient);
    }
    
    .bg-gradient-warning {
        background: var(--warning-gradient);
    }
    
    .bg-gradient-danger {
        background: var(--secondary-gradient);
    }
    
    .bg-gradient-secondary {
        background: linear-gradient(135deg, #868e96 0%, #495057 100%);
    }
    
    .bg-purple {
        background-color: #6f42c1;
    }
    
    .bg-purple-subtle {
        background-color: rgba(111, 66, 193, 0.1);
    }
    
    .text-purple {
        color: #6f42c1 !important;
    }
    
    .contributor-card {
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }
    
    .contributor-card:hover {
        border-color: #dee2e6;
        background: #f8f9fa !important;
        transform: translateX(5px);
    }
    
    .bg-light-hover {
        transition: all 0.3s ease;
    }
    
    .bg-light-hover:hover {
        background: #f8f9fa !important;
    }
    
    .avatar-placeholder {
        font-size: 14px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .rank-badge {
        font-size: 12px;
        font-weight: bold;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }
    
    .flag-icon {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border-radius: 2px;
    }
    
    .card {
        border-radius: 12px;
        overflow: hidden;
    }
    
    .progress {
        border-radius: 10px;
        overflow: hidden;
    }
</style>
@endsection