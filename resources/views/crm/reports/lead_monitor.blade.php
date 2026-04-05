@extends('layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="dashboard-header">
        <h2><i class="fas fa-chart-line me-2"></i> Lead Monitor Dashboard</h2>
    </div>

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="filter-section">
                <h5 class="mb-4"><i class="fas fa-filter me-2"></i> Filter Leads</h5>
                <form id="filterForm" action="{{ route('crm.lead.monitor.filter') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="fromDate" class="form-label">From Date</label>
                            <input type="date" class="form-control" name="start_date" id="fromDate" value="{{ request('start_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="toDate" class="form-label">To Date</label>
                            <input type="date" class="form-control" name="end_date" id="toDate" value="{{ request('end_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="statusFilter" class="form-label">Stage</label>
                            <select class="form-select" name="status" id="statusFilter">
                                <option value="">All Stages</option>
                                @foreach($statuses as $status)
                                    <option value="{{ $status->id }}" {{ request('status') == $status->id ? 'selected' : '' }}>{{ $status->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="userFilter" class="form-label">Sales Rep</label>
                            <select class="form-select" name="user_id" id="userFilter">
                                <option value="">All Sales Rep</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary me-2" id="applyFilters">
                                <i class="fas fa-sync-alt me-1"></i> Apply Filters
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="resetFilters">
                                <i class="fas fa-times me-1"></i> Clear
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-2 text-muted">Total Leads</h6>
                            <h2 class="stat-number text-primary">{{ $totalLeads }}</h2>
                    
                        </div>
                        <div class="display-4 text-primary opacity-25">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card sales h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-2 text-muted">Sales Leads</h6>
                            <h2 class="stat-number" style="color: #4cc9f0;">{{ $saleLeads }}</h2>
                            <div class="text-muted">
                                {{ $totalLeads > 0 ? round(($saleLeads / $totalLeads) * 100, 1) : 0 }}% of total leads
                            </div>
                        </div>
                        <div class="display-4 opacity-25" style="color: #4cc9f0;">
                            <i class="fas fa-handshake"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card buy h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-2 text-muted">Buy Leads</h6>
                            <h2 class="stat-number" style="color: #7209b7;">{{ $buyLeads }}</h2>
                            <div class="text-muted">
                                {{ $totalLeads > 0 ? round(($buyLeads / $totalLeads) * 100, 1) : 0 }}% of total leads
                            </div>
                        </div>
                        <div class="display-4 opacity-25" style="color: #7209b7;">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card budget h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-2 text-muted">Total Budget</h6>
                            <h2 class="stat-number" style="color: #f72585;">৳{{ number_format($totalBudget) }}</h2>
                            
                        </div>
                        <div class="display-4 opacity-25" style="color: #f72585;">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status-wise Breakdown -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Status-wise Breakdown</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($statuses as $status)
                        @php
                            $statusLeads = $leads->where('status_id', $status->id);
                            $statusCount = $statusLeads->count();
                            $saleCount = $statusLeads->where('type', 'sale')->count();
                            $buyCount = $statusLeads->where('type', 'buy')->count();
                            $percentage = $totalLeads > 0 ? ($statusCount / $totalLeads) * 100 : 0;
                        @endphp
                        <div class="col-md-4 mb-3">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title d-flex justify-content-between">
                                        <span class="status-badge bg-info">{{ $status->name }}</span>
                                        <span class="text-muted">{{ $statusCount }}</span>
                                    </h6>
                                    <div class="mb-2">
                                        <!-- Show Sale count if present -->
                                        @if($saleCount > 0)
                                            <span class="lead-type-badge sale-badge me-1">Sales: {{ $saleCount }}</span>
                                        @endif
                                        
                                        <!-- Show Buy count if present -->
                                        @if($buyCount > 0)
                                            <span class="lead-type-badge buy-badge">Buy: {{ $buyCount }}</span>
                                        @endif
                                    </div>
                                    <small class="text-muted">{{ $statusCount }} leads for follow-up</small>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="filterToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <i class="fas fa-filter me-2"></i>
            <strong class="me-auto">Filter Status</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body"></div>
    </div>
</div>


<style>
    :root {
        --primary-color: #4361ee;
        --secondary-color: #3f37c9;
        --success-color: #4cc9f0;
        --light-bg: #f8f9fa;
        --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    
    .card {
        border-radius: 12px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: transform 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
    }
    
    .stat-card {
        border-left: 4px solid var(--primary-color);
    }
    
    .stat-card.sales {
        border-left-color: #4cc9f0;
    }
    
    .stat-card.buy {
        border-left-color: #7209b7;
    }
    
    .stat-card.budget {
        border-left-color: #f72585;
    }
    
    .stat-number {
        font-size: 2.2rem;
        font-weight: 700;
    }
    
    .filter-section {
        background-color: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: var(--card-shadow);
    }
    
    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }
    
    .btn-primary:hover {
        background-color: var(--secondary-color);
        border-color: var(--secondary-color);
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
    }
    
    .progress {
        height: 8px;
        border-radius: 4px;
    }
    
    .lead-type-badge {
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .sale-badge {
        background-color: rgba(76, 201, 240, 0.15);
        color: #4cc9f0;
    }
    
    .buy-badge {
        background-color: rgba(114, 9, 183, 0.15);
        color: #7209b7;
    }
    
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #e9ecef;
    }
    
    .toast-container {
        z-index: 1100;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Set default dates for filter if not already set
        const today = new Date();
        const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
        
        if (!document.getElementById('fromDate').value) {
            document.getElementById('fromDate').valueAsDate = firstDayOfMonth;
        }
        
        if (!document.getElementById('toDate').value) {
            document.getElementById('toDate').valueAsDate = today;
        }
        
        // Reset filters functionality
        document.getElementById('resetFilters').addEventListener('click', function() {
            // Reset date inputs to default
            document.getElementById('fromDate').valueAsDate = firstDayOfMonth;
            document.getElementById('toDate').valueAsDate = today;
            
            // Reset select inputs
            document.getElementById('statusFilter').selectedIndex = 0;
            document.getElementById('userFilter').selectedIndex = 0;
            
            // Show a confirmation message
            showToast('Filters have been reset to default values');
            
            // Submit the form to refresh data
            document.getElementById('filterForm').submit();
        });
        
        // Function to show toast messages
        // function showToast(message) {
        //     const toastBody = document.querySelector('#filterToast .toast-body');
        //     toastBody.textContent = message;
            
        //     const toast = new bootstrap.Toast(document.getElementById('filterToast'));
        //     toast.show();
        // }
        
        // Show toast if there are any flash messages
        @if (session('status'))
            showToast("{{ session('status') }}");
        @endif
    });
</script>

@endsection