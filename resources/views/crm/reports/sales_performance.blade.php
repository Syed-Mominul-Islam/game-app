@extends('layouts.admin')

@section('content')

<div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2><i class="fas fa-chart-line me-2"></i> Salesperson Performance Report</h2>
                    <p class="mb-0">Track and analyze sales team performance metrics</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <span class="badge bg-light text-dark"><i class="fas fa-calendar me-1"></i> 
                        {{ $startDate }} to {{ $endDate }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-4">
        

        <!-- Filter Section -->
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-filter me-2"></i> Report Filters</span>
                <button class="btn btn-sm btn-light filter-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                    <i class="fas fa-chevron-down"></i> Toggle Filters
                </button>
            </div>
            <div class="collapse show" id="filterCollapse">
                <div class="card-body">
                    <form method="GET" action="{{ route('crm.sales.performance.report') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="fromDate" class="form-label">From Date</label>
                                <input type="date" class="form-control" name="start_date" value="{{ $startDate }}">
                            </div>
                            <div class="col-md-3">
                                <label for="toDate" class="form-label">To Date</label>
                                <input type="date" class="form-control" name="end_date" value="{{ $endDate }}">
                            </div>
                            <div class="col-md-3">
                                <label for="userFilter" class="form-label">Sales Rep</label>
                                <select class="form-select" name="user_id">
                                    <option value="">All Sales Reps</option>
                                    @foreach($salesReps as $salesRep)
                                        <option value="{{ $salesRep->id }}" {{ request()->user_id == $salesRep->id ? 'selected' : '' }}>{{ $salesRep->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-sync-alt me-1"></i> Apply Filters
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-1"></i> Clear Filters
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Export Buttons -->
        <div class="export-buttons mt-4 d-flex justify-content-end">
            <button class="btn btn-success me-2 mt-2 mb-2" id="exportExcelBtn">
                <i class="fas fa-file-excel me-1"></i> Export to Excel
            </button>

        </div>

        <!-- Sales Report Table -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-table me-2"></i> Performance Details
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="table table-hover" id="performanceTable">
                        <thead>
                            <tr>
                                <th>Salesperson</th>
                                <th>Total Leads</th>
                                <th>Sales Leads</th>
                                <th>Buy Leads</th>
                                <th>Conversion Rate (%)</th>
                                <th>New Leads</th>
                                <th>Following Leads</th>
                                <th>Visit Leads</th>
                                <th>Top Buyer Leads</th>
                                <th>Win Leads</th>
                                <th>Sale Lost Leads</th>
                                <th>Initial Stage Leads</th>
                                <th>Buy Following Leads</th>
                                <th>Contract Leads</th>
                                <th>Buy Lost Leads</th>
                                <th>Buy Return Leads</th>
                                <th>Budget</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reportData as $data)
                                <tr>
                                    <td class="fw-bold">{{ $data['salesRep'] }}</td>
                                    <td>{{ $data['totalLeads'] }}</td>
                                    <td>{{ $data['salesLeads'] }}</td>
                                    <td>{{ $data['buyLeads'] }}</td>
                                    <td>
                                        <span class="badge bg-{{ $data['conversionRate'] >= 15 ? 'success' : ($data['conversionRate'] >= 10 ? 'warning' : 'danger') }}">
                                            {{ number_format($data['conversionRate'], 2) }}%
                                        </span>
                                    </td>
                                    <td>{{ $data['newLeads'] }}</td>
                                    <td>{{ $data['followingLeads'] }}</td>
                                    <td>{{ $data['visitLeads'] }}</td>
                                    <td>{{ $data['topBuyerLeads'] }}</td>
                                    <td>{{ $data['winLeads'] }}</td>
                                    <td>{{ $data['saleLostLeads'] }}</td>
                                    <td>{{ $data['initialStageLeads'] }}</td>
                                    <td>{{ $data['buyFollowingLeads'] }}</td>
                                    <td>{{ $data['contractLeads'] }}</td>
                                    <td>{{ $data['buyLostLeads'] }}</td>
                                    <td>{{ $data['buyReturnLeads'] }}</td>
                                    <td class="fw-bold">{{ number_format($data['totalBudget'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        {{--
                        <tfoot>
                            <tr class="summary-row">
                                <td>Totals / Averages</td>
                                <td>{{ $reportData->sum('totalLeads') }}</td>
                                <td>{{ $reportData->sum('salesLeads') }}</td>
                                <td>{{ $reportData->sum('buyLeads') }}</td>
                                <td>{{ number_format($reportData->avg('conversionRate'), 2) }}%</td>
                                <td>{{ $reportData->sum('newLeads') }}</td>
                                <td>{{ $reportData->sum('followingLeads') }}</td>
                                <td>{{ $reportData->sum('visitLeads') }}</td>
                                <td>{{ $reportData->sum('topBuyerLeads') }}</td>
                                <td>{{ $reportData->sum('winLeads') }}</td>
                                <td>{{ $reportData->sum('saleLostLeads') }}</td>
                                <td>{{ $reportData->sum('initialStageLeads') }}</td>
                                <td>{{ $reportData->sum('buyFollowingLeads') }}</td>
                                <td>{{ $reportData->sum('contractLeads') }}</td>
                                <td>{{ $reportData->sum('buyLostLeads') }}</td>
                                <td>{{ $reportData->sum('buyReturnLeads') }}</td>
                                <td>${{ number_format($reportData->sum('totalBudget'), 2) }}</td>
                            </tr>
                        </tfoot>

                        --}}
                    </table>
                </div>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Export to Excel functionality
            document.getElementById('exportExcelBtn').addEventListener('click', function() {
                // Create a simple table copy for export
                let table = document.getElementById('performanceTable');
                let html = table.outerHTML;
                
                // Create a blob and download link
                let blob = new Blob([html], {type: 'application/vnd.ms-excel'});
                let downloadLink = document.createElement('a');
                downloadLink.download = 'sales-performance-report.xls';
                downloadLink.href = window.URL.createObjectURL(blob);
                downloadLink.style.display = 'none';
                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
                
                // Show success message
                alert('Excel export started successfully!');
            });
            
            // Placeholder for PDF export
            document.getElementById('exportPdfBtn').addEventListener('click', function() {
                alert('PDF export functionality would be implemented here. This would typically require a server-side solution for proper generation.');
            });
            
            // Add some interactive features
            const filterCollapse = document.getElementById('filterCollapse');
            const filterToggle = document.querySelector('[data-bs-target="#filterCollapse"]');
            
            filterToggle.addEventListener('click', function() {
                const icon = this.querySelector('i');
                if (filterCollapse.classList.contains('show')) {
                    icon.classList.remove('fa-chevron-down');
                    icon.classList.add('fa-chevron-up');
                } else {
                    icon.classList.remove('fa-chevron-up');
                    icon.classList.add('fa-chevron-down');
                }
            });
        });
    </script>

@endsection
