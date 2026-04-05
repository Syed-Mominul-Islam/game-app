@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mt-4">
                <i class="fas fa-phone me-2"></i> My Call List
            </h2>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-1"></i> Call List
                </h5>
       <!--          <div class="d-flex">
                    <input type="text" id="callSearch" class="form-control form-control-sm" placeholder="Search calls...">
                </div> -->
            </div>
            <div class="card-body">
                <!-- Navigation Tabs -->
                <ul class="nav nav-tabs mb-3" id="callTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="current-tab" data-bs-toggle="tab" data-bs-target="#current" type="button" role="tab" aria-controls="current" aria-selected="true">
                            <i class="fas fa-clock me-1"></i> Current Calls
                            <span class="badge bg-primary ms-1">{{ $currentCalls->count() }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="overdue-tab" data-bs-toggle="tab" data-bs-target="#overdue" type="button" role="tab" aria-controls="overdue" aria-selected="false">
                            <i class="fas fa-exclamation-triangle me-1"></i> Overdue Calls
                            <span class="badge bg-danger ms-1">{{ $overdueCalls->count() }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="future-tab" data-bs-toggle="tab" data-bs-target="#future" type="button" role="tab" aria-controls="future" aria-selected="false">
                            <i class="fas fa-calendar me-1"></i> Future Calls
                            <span class="badge bg-success ms-1">{{ $futureCalls->count() }}</span>
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content" id="callTabsContent">
                    <!-- Current Calls Tab -->
                    <div class="tab-pane fade show active" id="current" role="tabpanel" aria-labelledby="current-tab">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th width="15%">Lead</th>
                                        <th width="10%">Type</th>
                                        <th width="15%">Status</th>
                                        <th width="15%">Follow Up Date</th>
                                        <th width="10%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($currentCalls as $call)
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary bg-opacity-10 text-primary p-2">
                                                    <i class="fas fa-user me-1"></i> {{ $call->lead->name }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $call->activity_type == 'call' ? 'bg-success' : 'bg-info' }} bg-opacity-10 {{ $call->activity_type == 'call' ? 'text-success' : 'text-info' }}">
                                                    {{ ucfirst($call->lead->type) }}
                                                </span>
                                            </td>
                                            
                                            <td>
                                                <span class="badge" style="background-color: {{ $call->lead->status->color }}20; color: {{ $call->lead->status->color }};">
                                                    <i class="fas fa-tag me-1"></i> {{ $call->lead->status->name }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($call->date)
                                                    <span class="badge bg-warning bg-opacity-10 text-warning">
                                                        <i class="fas fa-calendar me-1"></i> {{ \Carbon\Carbon::parse($call->date)->format('M d, Y') }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                                        Not set
                                                    </span>
                                                @endif
                                            </td>
                        
                                            <td>
                                                <div class="d-flex gap-2">
                                                   <a href="{{ route('leads.show', $call->lead->id) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">No current calls scheduled for today.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Overdue Calls Tab -->
                    <div class="tab-pane fade" id="overdue" role="tabpanel" aria-labelledby="overdue-tab">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th width="15%">Lead</th>
                                        <th width="10%">Type</th>
                                        <th width="15%">Status</th>
                                        <th width="15%">Follow Up Date</th>
                                        <th width="10%">Days Overdue</th>
                                        <th width="10%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($overdueCalls as $call)
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary bg-opacity-10 text-primary p-2">
                                                    <i class="fas fa-user me-1"></i> {{ $call->lead->name }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $call->activity_type == 'call' ? 'bg-success' : 'bg-info' }} bg-opacity-10 {{ $call->activity_type == 'call' ? 'text-success' : 'text-info' }}">
                                                    {{ ucfirst($call->lead->type) }}
                                                </span>
                                            </td>
                                            
                                            <td>
                                                <span class="badge" style="background-color: {{ $call->lead->status->color }}20; color: {{ $call->lead->status->color }};">
                                                    <i class="fas fa-tag me-1"></i> {{ $call->lead->status->name }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($call->date)
                                                    <span class="badge bg-danger bg-opacity-10 text-danger">
                                                        <i class="fas fa-calendar me-1"></i> {{ \Carbon\Carbon::parse($call->date)->format('M d, Y') }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                                        Not set
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($call->date && \Carbon\Carbon::parse($call->date)->isPast())
                                                    <span class="badge bg-danger">
                                                        {{ \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($call->date)) }} days
                                                    </span>
                                                @endif
                                            </td>
                        
                                            <td>
                                                <div class="d-flex gap-2">
                                                   <a href="{{ route('leads.show', $call->lead->id) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">No overdue calls found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Future Calls Tab -->
                    <div class="tab-pane fade" id="future" role="tabpanel" aria-labelledby="future-tab">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th width="15%">Lead</th>
                                        <th width="10%">Type</th>
                                        <th width="15%">Status</th>
                                        <th width="15%">Follow Up Date</th>
                                        <th width="10%">Days Until</th>
                                        <th width="10%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($futureCalls as $call)
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary bg-opacity-10 text-primary p-2">
                                                    <i class="fas fa-user me-1"></i> {{ $call->lead->name }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $call->activity_type == 'call' ? 'bg-success' : 'bg-info' }} bg-opacity-10 {{ $call->activity_type == 'call' ? 'text-success' : 'text-info' }}">
                                                    {{ ucfirst($call->lead->type) }}
                                                </span>
                                            </td>
                                            
                                            <td>
                                                <span class="badge" style="background-color: {{ $call->lead->status->color }}20; color: {{ $call->lead->status->color }};">
                                                    <i class="fas fa-tag me-1"></i> {{ $call->lead->status->name }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($call->date)
                                                    <span class="badge bg-success bg-opacity-10 text-success">
                                                        <i class="fas fa-calendar me-1"></i> {{ \Carbon\Carbon::parse($call->date)->format('M d, Y') }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                                        Not set
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($call->date && \Carbon\Carbon::parse($call->date)->isFuture())
                                                    <span class="badge bg-success">
                                                        {{ \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($call->date)) }} days
                                                    </span>
                                                @endif
                                            </td>
                        
                                            <td>
                                                <div class="d-flex gap-2">
                                                   <a href="{{ route('leads.show', $call->lead->id) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">No future calls scheduled.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Search functionality
        $('#callSearch').on('keyup', function() {
            const value = $(this).val().toLowerCase();
            $('.tab-pane.active table tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        // Reinitialize search when switching tabs
        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
            $('#callSearch').trigger('keyup');
        });
    });
</script>
@endpush