@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mt-4">
                <i class="fas fa-comment me-2"></i> My Message List
            </h2>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-1"></i> Message List
                </h5>
<!--                 <div class="d-flex">
                    <input type="text" id="messageSearch" class="form-control form-control-sm" placeholder="Search messages...">
                </div> -->
            </div>
            <div class="card-body">
                <!-- Navigation Tabs -->
                <ul class="nav nav-tabs mb-3" id="messageTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="current-tab" data-bs-toggle="tab" data-bs-target="#current" type="button" role="tab" aria-controls="current" aria-selected="true">
                            <i class="fas fa-clock me-1"></i> Current Messages
                            <span class="badge bg-primary ms-1">{{ $currentMessages->count() }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="overdue-tab" data-bs-toggle="tab" data-bs-target="#overdue" type="button" role="tab" aria-controls="overdue" aria-selected="false">
                            <i class="fas fa-exclamation-triangle me-1"></i> Overdue Messages
                            <span class="badge bg-danger ms-1">{{ $overdueMessages->count() }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="future-tab" data-bs-toggle="tab" data-bs-target="#future" type="button" role="tab" aria-controls="future" aria-selected="false">
                            <i class="fas fa-calendar me-1"></i> Future Messages
                            <span class="badge bg-success ms-1">{{ $futureMessages->count() }}</span>
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content" id="messageTabsContent">
                    <!-- Current Messages Tab -->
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
                                    @forelse($currentMessages as $message)
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary bg-opacity-10 text-primary p-2">
                                                    <i class="fas fa-user me-1"></i> {{ $message->lead->name }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $message->activity_type == 'message' ? 'bg-success' : 'bg-info' }} bg-opacity-10 {{ $message->activity_type == 'message' ? 'text-success' : 'text-info' }}">
                                                    {{ ucfirst($message->lead->type) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge" style="background-color: {{ $message->lead->status->color }}20; color: {{ $message->lead->status->color }};">
                                                    <i class="fas fa-tag me-1"></i> {{ $message->lead->status->name }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($message->date)
                                                    <span class="badge bg-warning bg-opacity-10 text-warning">
                                                        <i class="fas fa-calendar me-1"></i> {{ \Carbon\Carbon::parse($message->date)->format('M d, Y') }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                                        Not set
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                   <a href="{{ route('leads.show', $message->lead->id) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">No current messages scheduled for today.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Overdue Messages Tab -->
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
                                    @forelse($overdueMessages as $message)
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary bg-opacity-10 text-primary p-2">
                                                    <i class="fas fa-user me-1"></i> {{ $message->lead->name }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $message->activity_type == 'message' ? 'bg-success' : 'bg-info' }} bg-opacity-10 {{ $message->activity_type == 'message' ? 'text-success' : 'text-info' }}">
                                                    {{ ucfirst($message->lead->type) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge" style="background-color: {{ $message->lead->status->color }}20; color: {{ $message->lead->status->color }};">
                                                    <i class="fas fa-tag me-1"></i> {{ $message->lead->status->name }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($message->date)
                                                    <span class="badge bg-danger bg-opacity-10 text-danger">
                                                        <i class="fas fa-calendar me-1"></i> {{ \Carbon\Carbon::parse($message->date)->format('M d, Y') }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                                        Not set
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($message->date && \Carbon\Carbon::parse($message->date)->isPast())
                                                    <span class="badge bg-danger">
                                                        {{ \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($message->date)) }} days
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                   <a href="{{ route('leads.show', $message->lead->id) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">No overdue messages found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Future Messages Tab -->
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
                                    @forelse($futureMessages as $message)
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary bg-opacity-10 text-primary p-2">
                                                    <i class="fas fa-user me-1"></i> {{ $message->lead->name }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $message->activity_type == 'message' ? 'bg-success' : 'bg-info' }} bg-opacity-10 {{ $message->activity_type == 'message' ? 'text-success' : 'text-info' }}">
                                                    {{ ucfirst($message->lead->type) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge" style="background-color: {{ $message->lead->status->color }}20; color: {{ $message->lead->status->color }};">
                                                    <i class="fas fa-tag me-1"></i> {{ $message->lead->status->name }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($message->date)
                                                    <span class="badge bg-success bg-opacity-10 text-success">
                                                        <i class="fas fa-calendar me-1"></i> {{ \Carbon\Carbon::parse($message->date)->format('M d, Y') }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                                        Not set
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($message->date && \Carbon\Carbon::parse($message->date)->isFuture())
                                                    <span class="badge bg-success">
                                                        {{ \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($message->date)) }} days
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                   <a href="{{ route('leads.show', $message->lead->id) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">No future messages scheduled.</td>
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
        $('#messageSearch').on('keyup', function() {
            const value = $(this).val().toLowerCase();
            $('.tab-pane.active table tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        // Reinitialize search when switching tabs
        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
            $('#messageSearch').trigger('keyup');
        });
    });
</script>
@endpush