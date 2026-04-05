<!-- crm/reports/partials/search.blade.php -->

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-muted">Total Leads</h6>
                        <h2 class="stat-number text-primary">{{ $cardsData['totalLeads'] }}</h2>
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
                        <h2 class="stat-number" style="color: #4cc9f0;">{{ $cardsData['saleLeads'] }}</h2>
                        <div class="text-muted">{{ round(($cardsData['saleLeads'] / $cardsData['totalLeads']) * 100, 1) }}% of total leads</div>
                    </div>
                    <div class="display-4 opacity-25" style="color:#4cc9f0;">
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
                        <h2 class="stat-number" style="color: #7209b7;">{{ $cardsData['buyLeads'] }}</h2>
                        <div class="text-muted">{{ round(($cardsData['buyLeads'] / $cardsData['totalLeads']) * 100, 1) }}% of total leads</div>
                    </div>
                    <div class="display-4 opacity-25" style="color:#7209b7;">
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
                        <h2 class="stat-number" style="color: #f72585;">${{ number_format($cardsData['totalBudget'], 2) }}</h2>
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
    @foreach($statusWise as $status)
        <div class="col-md-4 mb-3">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-title d-flex justify-content-between">
                        <span class="status-badge bg-info">{{ $status['status_name'] }}</span>
                        <span class="text-muted">{{ $status['total'] }}</span>
                    </h6>
                    <div class="mb-2">
                        <span class="lead-type-badge sale-badge me-1">{{ $status['sale'] }} Sales</span>
                        <span class="lead-type-badge buy-badge">{{ $status['buy'] }} Buy</span>
                    </div>
                    <div class="progress mb-2">
                        <div class="progress-bar bg-info" style="width: {{ round(($status['sale'] / max($status['total'],1)) * 100) }}%"></div>
                    </div>
                    <small class="text-muted">{{ round(($status['sale'] / max($status['total'], 1)) * 100) }}% sales mix</small>
                </div>
            </div>
        </div>
    @endforeach
</div>
