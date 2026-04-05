
<div class="row mb-4">
    <!-- Total Leads Card -->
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

    <!-- Sales Leads Card -->
    <div class="col-md-3 mb-3">
        <div class="card stat-card sales h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-muted">Sales Leads</h6>
                        <h2 class="stat-number" style="color: #4cc9f0;">{{ $saleLeads }}</h2>
                        <div class="text-muted">
                            @if($totalLeads > 0)
                                {{ round(($saleLeads / $totalLeads) * 100, 1) }}% of total leads
                            @else
                                0% of total leads
                            @endif
                        </div>
                    </div>
                    <div class="display-4 opacity-25" style="color:#4cc9f0;">
                        <i class="fas fa-handshake"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Buy Leads Card -->
    <div class="col-md-3 mb-3">
        <div class="card stat-card buy h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-muted">Buy Leads</h6>
                        <h2 class="stat-number" style="color: #7209b7;">{{ $buyLeads }}</h2>
                        <div class="text-muted">
                            @if($totalLeads > 0)
                                {{ round(($buyLeads / $totalLeads) * 100, 1) }}% of total leads
                            @else
                                0% of total leads
                            @endif
                        </div>
                    </div>
                    <div class="display-4 opacity-25" style="color:#7209b7;">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Budget Card -->
    <div class="col-md-3 mb-3">
        <div class="card stat-card budget h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-muted">Total Budget</h6>
                        <h2 class="stat-number" style="color: #f72585;">${{ number_format($totalBudget, 2) }}</h2>
                    </div>
                    <div class="display-4 opacity-25" style="color: #f72585;">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
