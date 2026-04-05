@extends('layouts.admin')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.ckeditor.com/ckeditor5/36.0.0/classic/ckeditor.js"></script>

<style>
    .lead-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
    }
    .detail-card {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 1.25rem;
        margin-bottom: 1rem;
    }
    .detail-item {
        margin-bottom: 0.75rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #e9ecef;
    }
    .detail-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    .activity-badge {
        padding: 0.35rem 0.65rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .nav-tabs .nav-link.active {
        font-weight: 600;
        border-bottom: 3px solid #0d6efd;
    }
    .stat-card {
        border-left: 4px solid !important;
    }
    .activity-image {
        max-width: 200px;
        border-radius: 8px;
        margin-top: 10px;
    }
    @media (max-width: 768px) {
        .lead-avatar {
            width: 60px;
            height: 60px;
        }
    }


     /* Confetti animation */
        .confetti {
            position: fixed;
            width: 10px;
            height: 10px;
            background-color: #f0f;
            animation: fall linear forwards;
            z-index: 9998;
            pointer-events: none;
        }
        
        @keyframes fall {
            to {
                transform: translateY(100vh) rotate(720deg);
                opacity: 0;
            }
        }
        
        /* Congratulations overlay */
        .congratulations-overlay {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: linear-gradient(135deg, #ffffff 0%, #fff9c4 100%);
            border-radius: 16px;
            border: 3px solid gold;
            box-shadow: 0 10px 40px rgba(255,215,0,0.4);
            padding: 2rem;
            z-index: 9999;
            max-width: 90%;
            width: 450px;
            text-align: center;
            animation: popIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: none;
        }
        
        @keyframes popIn {
            0% { transform: translate(-50%, -50%) scale(0.5); opacity: 0; }
            100% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
        }
        
        .trophy-icon {
            font-size: 4rem;
            color: gold;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
            animation: pulse 1.5s infinite;
            margin-bottom: 1rem;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        .celebrate-title {
            color: #28a745;
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
            margin-bottom: 1rem;
        }
        
        .btn-gold {
            background: linear-gradient(to bottom, gold, #ffcc00);
            border: 1px solid #cc9900;
            color: #333;
            font-weight: bold;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
        }
        
        .btn-gold:hover {
            background: linear-gradient(to bottom, #ffcc00, gold);
            color: #000;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .close-overlay {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #999;
            cursor: pointer;
            transition: color 0.2s;
        }
        
        .close-overlay:hover {
            color: #333;
        }
        
        .overlay-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9997;
            display: none;
        }
</style>


<div class="container-fluid py-4">
    <!-- Header Section -->
<!--     <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Lead Details</h1>
        </div>
    </div> -->


    <div class="d-flex justify-content-between align-items-center mb-4">
        {{--
        <a href="{{ session('leads_return_url', route('leads.index')) }}" class="btn btn-outline-secondary me-2">
            <i class="fas fa-arrow-left"></i> Back
        </a>
                <a href="javascript:history.back()" class="btn btn-outline-secondary me-2">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        --}}
        <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary me-2">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        
        <div>
            <h1 class="h3 mb-1">Lead Details</h1>
        </div>

        <!-- Display Serial Number and Total Count -->
        <div class="d-flex align-items-center">


            <!-- Previous and Next Buttons -->
            <div class="btn-group" role="group">
                @if($previousLead)
                    <a href="{{ route('leads.show', $previousLead->id) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Previous
                    </a>
                @else
                    <button class="btn btn-secondary disabled">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                @endif

                @if($nextLead)
                    <a href="{{ route('leads.show', $nextLead->id) }}" class="btn btn-primary">
                        Next <i class="fas fa-arrow-right"></i>
                    </a>
                @else
                    <button class="btn btn-secondary disabled">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                @endif
            </div>
            <span class="me-3 px-2">
                <!-- Serial number (index + 1) and total count -->
                 {{ $serial }} / {{ $totalLeads }} <!-- Serial and Total count -->
            </span>
        </div>
    </div>


    <!-- Enhanced Lead Summary Card -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <!-- Lead Info Section -->
                <div class="col-md-8">
                    <div class="d-flex align-items-start">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h2 class="h4 mb-0">{{ $lead->name }}</h2>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#changeStatusModal"><i class="fas fa-exchange-alt me-1"></i> Change Stage</a></li>
                                        
                                    </ul>
                                </div>
                            </div>
                            
                            @if($lead->occupation || $lead->address)
                            <p class="text-muted mb-3">
                                <i class="fas fa-briefcase me-1"></i>{{ $lead->occupation ?? '' }}{{ $lead->occupation && $lead->address ? ' • ' : '' }}
                                <i class="fas fa-map-marker-alt me-1 ms-2"></i>{{ $lead->address ?? '' }}
                            </p>
                            @endif
                            
                            <!-- Status and Type Badges -->
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-primary rounded-pill px-3 py-2">
                                       Lead Type:   <i class="fas fa-tag me-1"></i>{{ ucfirst($lead->type) }}
                                    </span>
                                </div>

                                <div class="d-flex align-items-center">
                                    <span class="badge bg-success rounded-pill px-3 py-2">
                                     Lead Stage:    <i class="fas fa-flag me-1"></i>{{ $lead->status->name ?? 'No Status' }}
                                    </span>
                                </div>
                                @if($lead->user)
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-info rounded-pill px-3 py-2">
                                        <i class="fas fa-user me-1"></i>{{ $lead->user->name }}
                                    </span>
                                </div>
                                @endif
                            </div>
                            
                            <!-- Next Follow-up -->
                            @if($lead->follow_up)
                            <div class="bg-light rounded p-3 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-warning rounded-circle p-2 me-3">
                                        <i class="fas fa-calendar-check text-white"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Next Follow-up</h6>
                                        <p class="mb-0 text-dark fw-bold">
                                            {{ \Carbon\Carbon::parse($lead->follow_up)->format('l, M d, Y') }}
                                            <span class="badge bg-warning text-dark ms-2">
                                                {{ \Carbon\Carbon::parse($lead->follow_up)->diffForHumans() }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons Section -->
                <div class="col-md-4">
                    <div class="border-start-md ps-md-4">
                        <!-- Quick Actions -->
                        <h6 class="text-muted text-uppercase small mb-3">Quick Actions</h6>
                        <div class="d-grid gap-2 mb-4">
                            @if($lead->phone_number)
                            <a href="tel:{{ $lead->country_code ?? '' }}{{ $lead->phone_number }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-phone-alt me-1"></i> Call
                            </a>
                            @endif
                            @if($lead->email)
                            <a href="mailto:{{ $lead->email }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-envelope me-1"></i> Email
                            </a>
                            @endif
                            @if($lead->phone_number)
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-sms me-1"></i> Message
                            </a>
                            @endif
      
                        </div>
                        
                        <!-- Lead Source -->
                        @if($lead->sources && $lead->sources->count())
                            <div class="mb-3">
                                <h6 class="text-muted text-uppercase small mb-2">Lead Sources</h6>
                                @foreach($lead->sources as $source)
                                    <span class="badge bg-light text-dark me-1 mb-1">
                                        <i class="fas fa-funnel-dollar me-1"></i>{{ $source->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        
                        <!-- Project Info -->
                        @if($lead->projects && $lead->projects->count())
                            <div class="mb-3">
                                <h6 class="text-muted text-uppercase small mb-2">Lead Projects</h6>
                                @foreach($lead->projects as $project)
                                    <span class="badge bg-light text-dark me-1 mb-1">
                                        <i class="fas fa-industry me-1"></i>{{ $project->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                    </div>
                </div>
            </div>
            
            <!-- Additional Info Bar -->
            <div class="row mt-4 pt-3 border-top">
                <div class="col-md-12">
                    <div class="d-flex flex-wrap justify-content-between">
                        <div class="d-flex align-items-center me-4 mb-2">
                            <div class="bg-light rounded-circle p-2 me-2">
                                <i class="fas fa-phone text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Phone</small>
                                <span class="fw-bold">{{ $lead->country_code ?? '' }} {{ $lead->phone_number ?? 'N/A' }}</span>
                            </div>
                        </div>

                        @if($lead->optional_phone_number)

                        <div class="d-flex align-items-center me-4 mb-2">
                            <div class="bg-light rounded-circle p-2 me-2">
                                <i class="fas fa-phone text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Additional Phone</small>
                                <span class="fw-bold">{{ $lead->optional_phone_number ?? 'N/A' }}</span>
                            </div>
                        </div>

                        @endif
                        
                        <div class="d-flex align-items-center me-4 mb-2">
                            <div class="bg-light rounded-circle p-2 me-2">
                                <i class="fas fa-envelope text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Email</small>
                                <span class="fw-bold">{{ $lead->email ?? 'N/A' }}</span>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center me-4 mb-2">
                            <div class="bg-light rounded-circle p-2 me-2">
                                <i class="fas fa-calendar-day text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Created</small>
                                <span class="fw-bold">{{ $lead->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-light rounded-circle p-2 me-2">
                                <i class="fas fa-sync-alt text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Last Updated</small>
                                <span class="fw-bold">{{ $lead->updated_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <div class="card border-0 p-4 mb-4 mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0"><i class="fas fa-clock me-2 text-warning"></i> Pending Activity</h4>
            @if($pending_activity)
                <span class="badge bg-warning">Pending</span>
            @else
                <span class="badge bg-success">Completed</span>
            @endif
        </div>
        
        @if($pending_activity)
        <div class="row">
            <div class="col-12">
                <div class="card border-start border-3 
                    @if($pending_activity->activity_type == 'call') border-success
                    @elseif($pending_activity->activity_type == 'meeting') border-info
                    @elseif($pending_activity->activity_type == 'message') border-warning
                    @elseif($pending_activity->activity_type == 'visit') border-primary
                    @elseif($pending_activity->activity_type == 'follow up') border-primary
                    
                    @endif">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge 
                                @if($pending_activity->activity_type == 'call') bg-success
                                @elseif($pending_activity->activity_type == 'meeting') bg-info
                                @elseif($pending_activity->activity_type == 'message') bg-warning
                                @elseif($pending_activity->activity_type == 'visit') bg-primary
                                @elseif($pending_activity->activity_type == 'follow up') bg-primary
                                @endif">
                                <i class="fas 
                                    @if($pending_activity->activity_type == 'call') fa-phone
                                    @elseif($pending_activity->activity_type == 'meeting') fa-envelope
                                    @elseif($pending_activity->activity_type == 'message') fa-comment
                                    @elseif($pending_activity->activity_type == 'visit') fa-map-marker-alt
                                    @elseif($pending_activity->activity_type == 'follow up') fa-calendar 
                                    @endif me-1"></i> 
                                {{ ucfirst($pending_activity->activity_type) }}
                            </span>
                            <span class="text-muted small">{{ \Carbon\Carbon::parse($pending_activity->date)->format('l, M d, Y h:i A') }}</span>
                        </div>

                        <h6>{{ ($pending_activity->instruction) }}</h6>
                        
                        <h5 class="card-title">
                            <i class="fas fa-clock me-1 text-warning"></i>
                            {{ \Carbon\Carbon::parse($pending_activity->date)->format('l, M d, Y h:i A') }}
                        </h5>
                        
                        @if($pending_activity->notes)
                        <div class="alert alert-light mt-3">
                            <h6 class="alert-heading">Notes:</h6>
                            <p class="mb-0">{{ $pending_activity->notes }}</p>
                        </div>
                        @endif
                        
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>
                                Generated by: System

                            </small>
                        </div>
                        
                        @if($pending_activity->image)
                        <div class="mt-3">
                            <h6>Attachment:</h6>
                            <img src="{{ asset($pending_activity->image) }}" class="img-thumbnail" style="max-height: 150px;" alt="Activity attachment">
                        </div>
                        @endif
                    </div>
                    <div class="card-footer bg-transparent d-flex justify-content-between">
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#markDoneModal" data-activity-id="{{ $pending_activity->id }}">
                            <i class="fas fa-check me-1"></i> Mark as Done
                        </button>
                        <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#cancelActivityModal" data-activity-id="{{ $pending_activity->id }}">
                            <i class="fas fa-times me-1"></i> Cancel Activity
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
            <h5 class="text-success">No Pending Activities</h5>
            <p class="text-muted">All activities are completed. Great job!</p>
        </div>
        @endif
    </div>

        <div class="card border-0 p-4 mb-4 mt-4">
             <div class="row">
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="card stat-card border-0 shadow h-100 py-2 border-left-primary">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Activities</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activityStats['total'] ?? 0 }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-2 mb-4">
                        <div class="card stat-card border-0 shadow h-100 py-2 border-left-success pe-auto" data-bs-toggle="modal" data-bs-target="#totalActivitiesModal" style="cursor: pointer;">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Calls Made</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activityStats['call'] ?? 0 }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-2 mb-4">
                        <div class="card stat-card border-0 shadow h-100 py-2 border-left-success " data-bs-toggle="modal" data-bs-target="#detail_message_activity" style="cursor: pointer;">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                   Messages Sent</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activityStats['message'] ?? 0 }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-2 mb-4">
                        <div class="card stat-card border-0 shadow h-100 py-2 border-left-info" data-bs-toggle="modal" data-bs-target="#detail_email_activity" style="cursor: pointer;">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Meeting Done</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activityStats['meeting'] ?? 0 }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="card stat-card border-0 shadow h-100 py-2 border-left-warning" data-bs-toggle="modal" data-bs-target="#detail_visit_activity" style="cursor: pointer;">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Site Visits</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activityStats['visit'] ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>




        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs" id="leadTabs" role="tablist">
            <!-- Overview Tab -->
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">
                    <i class="fas fa-info-circle me-1"></i> Overview
                </button>
            </li>

            <!-- Activities Tab -->
            <li class="nav-item" role="activities">
                <button class="nav-link" id="activities-tab" data-bs-toggle="tab" data-bs-target="#activities" type="button" role="tab">
                    <i class="fas fa-tasks me-1"></i> Activities ({{$activities->count()}})
                </button>
            </li>

            <!-- Notes Tab -->
            <li class="nav-item" role="notes">
                <button class="nav-link" id="notes-tab" data-bs-toggle="tab" data-bs-target="#notes" type="button" role="tab">
                    <i class="fas fa-sticky-note me-1"></i> Notes ({{$notes->count()}})
                </button>
            </li>

            <!-- Notes Tab -->
            <li class="nav-item" role="logs">
                <button class="nav-link" id="logs-tab" data-bs-toggle="tab" data-bs-target="#logs" type="button" role="tab">
                    <i class="fas fa-sticky-note me-1"></i> logs ({{$leadActivities->count()}})
                </button>
            </li>
            
        </ul>

        <!-- Tab Content -->
        <div class="tab-content bg-white p-3 border-left border-right border-bottom rounded-bottom shadow-sm" id="leadTabsContent">
            
            <!-- Overview Tab -->
            <div class="tab-pane fade show active" id="overview" role="tabpanel">
                <div class="row">
                    <!-- Contact Information -->
                    <div class="col-lg-6">
                        @if($lead->email || $lead->phone_number || $lead->address || $lead->occupation || $lead->lead_source || $lead->user || $lead->project)
                            <div class="detail-card">
                                <h5 class="mb-3"><i class="fas fa-address-card me-2"></i> Contact Information</h5>

                                @if($lead->email)
                                    <div class="detail-item">
                                        <div class="text-muted small">Email</div>
                                        <div class="fw-bold">{{ $lead->email }}</div>
                                    </div>
                                @endif

                                @if($lead->phone_number)
                                    <div class="detail-item">
                                        <div class="text-muted small">Phone</div>
                                        <div class="fw-bold">{{ $lead->country_code ?? '' }} {{ $lead->phone_number }}</div>
                                    </div>
                                @endif

                                @if($lead->address)
                                    <div class="detail-item">
                                        <div class="text-muted small">Address</div>
                                        <div class="fw-bold">{{ $lead->address }}</div>
                                    </div>
                                @endif

                                @if($lead->occupation)
                                    <div class="detail-item">
                                        <div class="text-muted small">Occupation</div>
                                        <div class="fw-bold">{{ $lead->occupation }}</div>
                                    </div>
                                @endif

                                @if($lead->lead_source)
                                    <div class="detail-item">
                                        <div class="text-muted small">Lead Source</div>
                                        <div class="fw-bold">{{ $lead->lead_source }}</div>
                                    </div>
                                @endif

                                @if($lead->user)
                                    <div class="detail-item">
                                        <div class="text-muted small">Assigned To</div>
                                        <div class="fw-bold">{{ $lead->user->name }}</div>
                                    </div>
                                @endif

                                @if($lead->project)
                                    <div class="detail-item">
                                        <div class="text-muted small">Project</div>
                                        <div class="fw-bold">{{ $lead->project->name }}</div>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if($lead->budget)
                            <div class="detail-card">
                                <h5 class="mb-3"><i class="fas fa-money-bill-wave me-2"></i> Financial Information</h5>

                                <div class="detail-item">
                                    <div class="text-muted small">Budget</div>
                                    <div class="fw-bold">৳ {{ number_format($lead->budget, 2) }}</div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Land Details -->
                    <div class="col-lg-6">
                        @if($lead->land || $lead->mouza || $lead->possession || $lead->case)
                            <div class="detail-card">
                                <h5 class="mb-3"><i class="fas fa-map-marked-alt me-2"></i> Land Information</h5>

                                @if($lead->land)
                                    <div class="detail-item">
                                        <div class="text-muted small">Land Area</div>
                                        <div class="fw-bold">{{ $lead->land }} Decimal</div>
                                    </div>
                                @endif

                                @if($lead->mouza)
                                    <div class="detail-item">
                                        <div class="text-muted small">Mouza</div>
                                        <div class="fw-bold">{{ $lead->mouza }}</div>
                                    </div>
                                @endif

                                @if($lead->possession)
                                    <div class="detail-item">
                                        <div class="text-muted small">Possession</div>
                                        <div class="fw-bold">{{ ucfirst($lead->possession) }}</div>
                                    </div>
                                @endif

                                @if($lead->case)
                                    <div class="detail-item">
                                        <div class="text-muted small">Case Status</div>
                                        <div class="fw-bold">{{ ucfirst($lead->case) }}</div>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if($lead->khatians || $lead->deed_type || $lead->vaya_deed || $lead->nid)
                            <div class="detail-card">
                                <h5 class="mb-3"><i class="fas fa-file-contract me-2"></i> Documentation</h5>

                                @if($lead->khatians)
                                    <div class="detail-item">
                                        <div class="text-muted small">Khatians</div>
                                        <div class="fw-bold">{{ $lead->khatians }}</div>
                                    </div>
                                @endif

                                @if($lead->deed_type)
                                    <div class="detail-item">
                                        <div class="text-muted small">Deed Type</div>
                                        <div class="fw-bold">{{ ucfirst(str_replace('_', ' ', $lead->deed_type)) }}</div>
                                    </div>
                                @endif

                                @if($lead->vaya_deed)
                                    <div class="detail-item">
                                        <div class="text-muted small">Vaya Deed</div>
                                        <div class="fw-bold">{{ $lead->vaya_deed }}</div>
                                    </div>
                                @endif

                                @if($lead->nid)
                                    <div class="detail-item">
                                        <div class="text-muted small">NID</div>
                                        <div class="fw-bold">{{ $lead->nid }}</div>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if($lead->demarcation_north || $lead->demarcation_south || $lead->demarcation_east || $lead->demarcation_west)
                            <div class="detail-card">
                                <h5 class="mb-3"><i class="fas fa-draw-polygon me-2"></i> Demarcation</h5>

                                @if($lead->demarcation_north)
                                    <div class="detail-item">
                                        <div class="text-muted small">North</div>
                                        <div class="fw-bold">{{ $lead->demarcation_north }}</div>
                                    </div>
                                @endif

                                @if($lead->demarcation_south)
                                    <div class="detail-item">
                                        <div class="text-muted small">South</div>
                                        <div class="fw-bold">{{ $lead->demarcation_south }}</div>
                                    </div>
                                @endif

                                @if($lead->demarcation_east)
                                    <div class="detail-item">
                                        <div class="text-muted small">East</div>
                                        <div class="fw-bold">{{ $lead->demarcation_east }}</div>
                                    </div>
                                @endif

                                @if($lead->demarcation_west)
                                    <div class="detail-item">
                                        <div class="text-muted small">West</div>
                                        <div class="fw-bold">{{ $lead->demarcation_west }}</div>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if($lead->follow_up)
                            <div class="detail-card">
                                <h5 class="mb-3"><i class="fas fa-calendar-check me-2"></i> Timeline</h5>

                                <div class="detail-item">
                                    <div class="text-muted small">Next Follow-up</div>
                                    <div class="fw-bold">{{ \Carbon\Carbon::parse($lead->follow_up)->format('M d, Y') }}</div>
                                </div>
                            </div>
                        @endif


                        @hasrole('Super Admin')

                        <div class="detail-card">
                           <h3>Assigned Users</h3>
                            <ul class="list-group">
                                @forelse($lead->assignedUsers as $user)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $user->name }}</strong> 
                                            <span class="text-muted">({{ $user->employee_no }})</span>
                                        </div>
                                        <form action="{{ route('leads.deassign', ['leadId' => $lead->id, 'userId' => $user->id]) }}" method="POST" class="mb-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to deassign this user?')">
                                                Deassign
                                            </button>
                                        </form>
                                    </li>
                                @empty
                                    <li class="list-group-item text-muted">No users assigned yet.</li>
                                @endforelse
                            </ul>

                        </div>

                        @endhasrole


                    </div>
                </div>
            </div>

            <!-- Activities Tab -->
            <div class="tab-pane fade show" id="activities" role="tabpanel">
                @if($activities->count() > 0)
                    <div class="activity-grid">
                        @foreach($activities as $activity)
                            <div class="activity-card card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge 
                                            @if($activity->activity_type == 'call') bg-success
                                            @elseif($activity->activity_type == 'meeting') bg-info
                                            @elseif($activity->activity_type == 'message') bg-warning text-dark
                                            @elseif($activity->activity_type == 'visit') bg-primary
                                             @elseif($activity->activity_type == 'follow up') bg-primary
                                            @endif rounded-pill px-3 py-2">
                                            <i class="fas 
                                                @if($activity->activity_type == 'call') fa-phone
                                                @elseif($activity->activity_type == 'meeting') fa-envelope
                                                @elseif($activity->activity_type == 'message') fa-comment
                                                @elseif($activity->activity_type == 'visit') fa-map-marker-alt
                                                @endif me-1"></i>
                                            {{ ucfirst($activity->activity_type) }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <i class="fas fa-calendar-day text-primary me-1"></i>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($activity->date)->format('M d, Y') }}</small>
                                        </div>
                                        <div>
                                            <i class="fas fa-clock text-warning me-1"></i>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($activity->date)->format('h:i A') }}</small>
                                        </div>
                                    </div>
                                    <h6>{{ ($activity->instruction) }}</h6>
                                    @if($activity->note)
                                        <div class="activity-notes bg-light p-3 rounded mb-3">
                                            <p class="mb-0 small">{{ $activity->note }}</p>
                                        </div>
                                    @endif
									{{--
                                    @if($activity->image)
                                        <div class="activity-image mb-3">
                                            <img src="{{ asset($activity->image) }}" class="img-thumbnail rounded"  target="_blank" alt="Activity image" 
                                                style="max-width: 200px; cursor: pointer;"
                                            
                                                data-bs-toggle="modal" 
                                                data-bs-target="#imageModal" 
                                                data-image-src="{{ asset($activity->image) }}" >
                                        </div>
                                    @endif
                                  --}}
                                  
                                  
                                  @if($activity->image)
                                        <div class="activity-image mb-3">
                                            <a href="{{ asset($activity->image) }}" target="_blank">
                                                <img src="{{ asset($activity->image) }}"
                                                     class="img-thumbnail rounded"
                                                     alt="Activity image"
                                                     style="max-width: 200px; cursor: zoom-in;">
                                            </a>
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-user-circle me-1"></i>
                                            {{ $activity->creator->name ?? 'System' }}
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-history me-1"></i>
                                            {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}
                                        </small>
                                    </div>
                                  @if($activity->status == 'pending')
                                      <div class="mt-3 text-end">
                                          <form action="{{ route('activities.destroy', $activity->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this activity?');">
                                              @csrf
                                              @method('DELETE')
                                              <button type="submit" class="btn btn-danger btn-sm">
                                                  <i class="fas fa-trash-alt me-1"></i> Delete
                                              </button>
                                          </form>
                                      </div>
                                  @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-tasks fa-4x text-gray-300 mb-3"></i>
                            <h5 class="text-gray-500 mb-2">No Activities Yet</h5>
                            <p class="text-muted mb-4">No activities recorded for this status phase.</p>
                            <button class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Add Activity
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Notes Tab -->
            <div class="tab-pane fade show" id="notes" role="tabpanel">
                <div>
                    <!-- Add Note button placed at the top -->
                    <button class="btn btn-primary btn-add-note" data-bs-toggle="modal" data-bs-target="#addNoteModal" >
                        <i class="fas fa-plus me-1"></i> Add Note
                    </button>
                </div>

                @if($notes->count() > 0)
                    <!-- Notes grid section -->
                    <div class="notes-grid mt-3">
                        @foreach($notes as $note)
                            <div class="note-card card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-info rounded-pill px-3 py-2">
                                            <i class="fas fa-sticky-note me-1"></i> Note
                                        </span>
                                    </div>

                                    @if($note->note)
                                        <div class="note-content bg-light p-3 rounded mb-3">
                                            <p class="mb-0">{!! $note->note !!}</p>
                                        </div>
                                    @endif

                                    @if($note->media)
                                        <div class="note-media mb-3">
                                            @php
                                                $mediaPath = asset($note->media);
                                                $fileExtension = pathinfo($note->media, PATHINFO_EXTENSION);
                                            @endphp

                                            @if(in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']))  <!-- Check for image extensions -->
                                                <img src="{{ $mediaPath }}" class="img-thumbnail rounded" alt="Note attachment" 
                                                    style="max-width: 200px; cursor: pointer;"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#imageModal" 
                                                    data-image-src="{{ $mediaPath }}">
                                            
                                            @elseif(in_array($fileExtension, ['mp4', 'avi', 'mov']))  <!-- Check for video extensions -->
                                                <video controls class="img-thumbnail rounded" style="max-width: 200px; cursor: pointer;">
                                                    <source src="{{ $mediaPath }}" type="video/{{ $fileExtension }}">
                                                    Your browser does not support the video tag.
                                                </video>

                                            @elseif(in_array($fileExtension, ['mp3', 'wav']))  <!-- Check for audio extensions -->
                                                  <audio controls class="img-thumbnail rounded" style="max-width: 200px;">
                                                    <source src="{{ $mediaPath }}" type="audio/{{ $fileExtension }}">
                                                    Your browser does not support the audio element.
                                                </audio>
                                            
                                            {{-- PDF Preview --}}
                                            @elseif($fileExtension === 'pdf')
                                                <iframe src="{{ $mediaPath }}" width="400px" height="400px" class="img-fluid" class="border rounded">
                                                    Your browser does not support embedded PDFs.
                                                </iframe>
                                                <div class="mt-2">
                                                    <a href="{{ $mediaPath }}" target="_blank" class="btn btn-sm btn-primary">
                                                        Open PDF in new tab
                                                    </a>
                                                </div>

                                            {{-- Unsupported File --}}
                                            @else
                                                <p>Unsupported file type.</p>
                                            @endif
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-user-circle me-1"></i>
                                            {{ $note->creator->name ?? 'System' }}
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ \Carbon\Carbon::parse($note->created_at)->format('M d, Y h:i A') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-sticky-note fa-4x text-gray-300 mb-3"></i>
                            <h5 class="text-gray-500 mb-2">No Notes Yet</h5>
                            <p class="text-muted mb-4">No notes recorded for this status phase.</p>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNoteModal">
                                <i class="fas fa-plus me-1"></i> Add Note
                            </button>
                        </div>
                    </div>
                @endif
            </div>



            <!-- Log Tab -->
            <div class="tab-pane fade show" id="logs" role="tabpanel">

                @if($leadActivities->count() > 0)
                    <!-- Notes grid section -->
                    <div class="notes-grid mt-3">
                        @foreach($leadActivities as $log)
                            <div class="note-card card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-info rounded-pill px-3 py-2">
                                            <i class="fas fa-sticky-note me-1"></i> {{ ucfirst(str_replace('_', ' ', $log->field)) }}
                                        </span>

                                        <small class="text-muted">
                                            {{ $log->created_at->format('M d, Y h:i A') }}
                                        </small>
                                    </div>

          

                                    @php
                                        $old = json_decode($log->old_values, true);
                                    
                                        $new = json_decode($log->new_values, true);
                                    @endphp

                                    <p class="mb-0">
                                        <strong>New:</strong>
                                        <span class="text-success">
                                            {{ is_array($new) ? implode(', ', array_map(fn($k, $v) => "$k: $v", array_keys($new), $new)) : ($log->new_value ?? '—') }}
                                        </span>
                                    </p>

                                    <p class="mb-1">
                                        <strong>Old:</strong>
                                        <span class="text-danger">
                                            {{ is_array($old) ? implode(', ', array_map(fn($k, $v) => "$k: $v", array_keys($old), $old)) : ($log->old_value ?? '—') }}
                                        </span>
                                    </p>


                                    <p class="mb-2 mt-3">
                                        <strong>Changed By:</strong> {{ $log->user?->name ?? 'System' }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-sticky-note fa-4x text-gray-300 mb-3"></i>
                            <h5 class="text-gray-500 mb-2">No Log found</h5>
                        </div>
                    </div>
                @endif

            </div>



</div>




<!-- Mark as Done Modal -->
<div class="modal fade" id="markDoneModal" tabindex="-1" aria-labelledby="markDoneModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="markDoneModalLabel"><i class="fas fa-check-circle me-2"></i> Mark Activity as Completed</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{route('activities.store', $lead->id)}}" method="POST" enctype="multipart/form-data">
                @csrf
              
                <div class="modal-body">
                   
                    
                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label for="next_activity_type" class="form-label">Current Activity</label>
                            @if($pending_activity)
                            <select class="form-select" id="next_activity_type" name="current_activity_type">
                                <option value="">Select</option>
                                <option value="call" {{ $pending_activity->activity_type == 'call' ? 'selected' : '' }}>Call</option>
                                <option value="meeting" {{ $pending_activity->activity_type == 'meeting' ? 'selected' : '' }}>Meeting</option>
                                <option value="message" {{ $pending_activity->activity_type == 'message' ? 'selected' : '' }}>Message</option>
                                <option value="visit" {{ $pending_activity->activity_type == 'visit' ? 'selected' : '' }}>Site Visit</option>
                            </select>
                            @endif
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="next_activity_type" class="form-label">Next Activity</label>
                            <select class="form-select" id="next_activity_type" name="activity_type">
                                <option value="">Select </option>
                                <option value="call">Call</option>
                                <option value="meeting">Meeting</option>
                                <option value="message">Message</option>
                                <option value="visit">Site Visit</option>
                            </select>
                        </div>

                    @php
                        $today = date('Y-m-d');
                    @endphp
                    
                    <div class="col-md-4 mb-3">
                        <label for="next_follow_up_date" class="form-label">Next Follow-up Date (if needed)</label>
                        <input type="datetime-local" class="form-control" id="next_follow_up_date" name="next_follow_up_date"  min="{{ now()->format('Y-m-d\TH:i') }}">
                    </div>
                    
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Note</label>
                        <textarea class="form-control" id="note" name="note" rows="4" placeholder="Add details about this outcome..." required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="completion_image" class="form-label">Attachment (Optional)</label>
                        <input class="form-control" type="file" id="completion_image" name="image" accept="image/*">
                        <div class="form-text">Add images or documents that show the activity results.</div>
                    </div>
                    <input type="hidden" name="note_type" value="completed">
                    <input type="hidden" name="activity_id" value="{{$pending_activity->id ?? ''}}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Mark as Completed</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Cancel Activity Modal -->
<div class="modal fade" id="cancelActivityModal" tabindex="-1" aria-labelledby="cancelActivityModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="cancelActivityModalLabel"><i class="fas fa-times-circle me-2"></i> Cancel Activity</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{route('activities.store', $lead->id)}}" method="POST" enctype="multipart/form-data">
                @csrf
        
                <div class="modal-body">
                    
                    
                    <div class="mb-3">
                        <label for="cancellation_details" class="form-label">Reason</label>
                        <textarea class="form-control" id="cancellation_details" name="note" rows="3" placeholder="Provide details about why this activity is being canceled..."></textarea>
                    </div>
                    
                    
                    <div class="mb-3">
                        <label for="cancellation_attachment" class="form-label">Attachment (Optional)</label>
                        <input class="form-control" type="file" id="cancellation_attachment" name="image" accept="image/*">
                    </div>
                </div>
                <input type="hidden" name="note_type" value="canceled">
                <input type="hidden" name="activity_id" value="{{$pending_activity->id ?? ''}}">
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Confirm Cancellation</button>
                </div>
            </form>
        </div>
    </div>
</div>



<div class="modal fade" id="changeStatusModal" tabindex="-1" aria-labelledby="changeStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="changeStatusModalLabel">
                    <i class="fas fa-exchange-alt me-2"></i>Change Lead Stage
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="changeStatusForm" action="{{route('crm.lead_stage.update', $lead->id)}}" method="POST">
                @csrf
               
                <div class="modal-body">
                    <div class="mb-4">
                        <h6 class="mb-3">Current Lead: <strong>{{ $lead->name }}</strong></h6>
                        <div class="current-status bg-light rounded p-3 mb-3">
                            <small class="text-muted d-block">Current Stage</small>
                            <span class="badge bg-info">
                                {{ $lead->status->name ?? 'No Stage' }}
                            </span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="status_id" class="form-label">Select New Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status_id" name="status_id" required>
                            <option value="">-- Select Stage --</option>
                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}" 
                                    {{ $lead->status_id == $status->id ? 'selected' : '' }}
                                    data-color="{{ $status->color }}">
                                    {{ $status->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Stage
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Add Note Modal -->
    <div class="modal fade" id="addNoteModal" tabindex="-1" aria-labelledby="addNoteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addNoteModalLabel">
                        <i class="fas fa-plus-circle me-2"></i>Add New Note
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="noteForm" action="{{ route('notes.store', $lead->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <!-- Note Content with CKEditor -->
                        <div class="mb-3">
                            <label for="noteText" class="form-label">Note Content <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="noteText" rows="5" name="note" placeholder="Enter your note here..." required></textarea>
                        </div>
                        
                        <!-- Add Image (Optional) -->
                        <div class="mb-3">
                            <label class="form-label">Add Image (Optional)</label>
                            <div class="upload-btn-wrapper">
                                <input type="file" id="noteMedia" name="media" accept="image/*,video/*,audio/*,pdf/*">
                            </div>
                            <div class="form-text">Max file size: 5MB. Supported formats: JPG, PNG, GIF, MP4, MP3, WAV, PDF, etc.</div>
                        </div>
                        
                    </div>
                    
                    <!-- Modal Footer -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="saveNoteBtn">
                            <i class="fas fa-save me-1"></i> Save Note
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>



 <!-- call activities -->
    <div class="modal fade" id="totalActivitiesModal" tabindex="-1" aria-labelledby="totalActivitiesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="totalActivitiesModalLabel"><i class="fas fa-tasks activity-icon"></i> Call Activities ({{$call_activity->count()}})</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    @if($call_activity->count() > 0)
                    <div class="activity-grid">
                        @foreach($call_activity as $activity)
                            <div class="activity-card card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge 
                                            @if($activity->activity_type == 'call') bg-success
                                            @elseif($activity->activity_type == 'meeting') bg-info
                                            @elseif($activity->activity_type == 'message') bg-warning text-dark
                                            @elseif($activity->activity_type == 'visit') bg-primary
                                             @elseif($activity->activity_type == 'follow up') bg-primary
                                            @endif rounded-pill px-3 py-2">
                                            <i class="fas 
                                                @if($activity->activity_type == 'call') fa-phone
                                                @elseif($activity->activity_type == 'meeting') fa-envelope
                                                @elseif($activity->activity_type == 'message') fa-comment
                                                @elseif($activity->activity_type == 'visit') fa-map-marker-alt
                                                @endif me-1"></i>
                                            {{ ucfirst($activity->activity_type) }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <i class="fas fa-calendar-day text-primary me-1"></i>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($activity->date)->format('M d, Y') }}</small>
                                        </div>
                                        <div>
                                            <i class="fas fa-clock text-warning me-1"></i>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($activity->date)->format('h:i A') }}</small>
                                        </div>
                                    </div>
                                    <h6>{{ ($activity->instruction) }}</h6>
                                    @if($activity->note)
                                        <div class="activity-notes bg-light p-3 rounded mb-3">
                                            <p class="mb-0 small">{{ $activity->note }}</p>
                                        </div>
                                    @endif

                                    @if($activity->image)
                                        <div class="activity-image mb-3">
                                            <img src="{{ asset($activity->image) }}" class="img-thumbnail rounded" alt="Activity image" 
                                                style="max-width: 200px; cursor: pointer;"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#imageModal" 
                                                data-image-src="{{ asset($activity->image) }}">
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-user-circle me-1"></i>
                                            {{ $activity->creator->name ?? 'System' }}
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-history me-1"></i>
                                            {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-tasks fa-4x text-gray-300 mb-3"></i>
                            <h5 class="text-gray-500 mb-2">No Activities Yet</h5>
                        </div>
                    </div>
                @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>



     <!-- meeting activities -->
    <div class="modal fade" id="detail_email_activity" tabindex="-1" aria-labelledby="detail_email_activityLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detail_email_activityLabel"><i class="fas fa-tasks activity-icon"></i> Meeting Done ({{$meeting_activity->count()}})</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    @if($meeting_activity->count() > 0)
                    <div class="activity-grid">
                        @foreach($meeting_activity as $activity)
                            <div class="activity-card card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge 
                                            @if($activity->activity_type == 'call') bg-success
                                            @elseif($activity->activity_type == 'meeting') bg-info
                                            @elseif($activity->activity_type == 'message') bg-warning text-dark
                                            @elseif($activity->activity_type == 'visit') bg-primary
                                             @elseif($activity->activity_type == 'follow up') bg-primary
                                            @endif rounded-pill px-3 py-2">
                                            <i class="fas 
                                                @if($activity->activity_type == 'call') fa-phone
                                                @elseif($activity->activity_type == 'meeting') fa-envelope
                                                @elseif($activity->activity_type == 'message') fa-comment
                                                @elseif($activity->activity_type == 'visit') fa-map-marker-alt
                                                @endif me-1"></i>
                                            {{ ucfirst($activity->activity_type) }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <i class="fas fa-calendar-day text-primary me-1"></i>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($activity->date)->format('M d, Y') }}</small>
                                        </div>
                                        <div>
                                            <i class="fas fa-clock text-warning me-1"></i>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($activity->date)->format('h:i A') }}</small>
                                        </div>
                                    </div>
                                    <h6>{{ ($activity->instruction) }}</h6>
                                    @if($activity->note)
                                        <div class="activity-notes bg-light p-3 rounded mb-3">
                                            <p class="mb-0 small">{{ $activity->note }}</p>
                                        </div>
                                    @endif

                                    @if($activity->image)
                                        <div class="activity-image mb-3">
                                            <img src="{{ asset($activity->image) }}" class="img-thumbnail rounded" alt="Activity image" 
                                                style="max-width: 200px; cursor: pointer;"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#imageModal" 
                                                data-image-src="{{ asset($activity->image) }}">
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-user-circle me-1"></i>
                                            {{ $activity->creator->name ?? 'System' }}
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-history me-1"></i>
                                            {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-tasks fa-4x text-gray-300 mb-3"></i>
                            <h5 class="text-gray-500 mb-2">No Activities Yet</h5>
                        </div>
                    </div>
                @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>



     <!-- Message activities -->
    <div class="modal fade" id="detail_message_activity" tabindex="-1" aria-labelledby="detail_message_activityLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detail_message_activityLabel"><i class="fas fa-tasks activity-icon"></i> Message Activities ({{$message_activity->count()}})</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    @if($message_activity->count() > 0)
                    <div class="activity-grid">
                        @foreach($message_activity as $activity)
                            <div class="activity-card card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge 
                                            @if($activity->activity_type == 'call') bg-success
                                            @elseif($activity->activity_type == 'email') bg-info
                                            @elseif($activity->activity_type == 'message') bg-warning text-dark
                                            @elseif($activity->activity_type == 'visit') bg-primary
                                             @elseif($activity->activity_type == 'follow up') bg-primary
                                            @endif rounded-pill px-3 py-2">
                                            <i class="fas 
                                                @if($activity->activity_type == 'call') fa-phone
                                                @elseif($activity->activity_type == 'email') fa-envelope
                                                @elseif($activity->activity_type == 'message') fa-comment
                                                @elseif($activity->activity_type == 'visit') fa-map-marker-alt
                                                @endif me-1"></i>
                                            {{ ucfirst($activity->activity_type) }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <i class="fas fa-calendar-day text-primary me-1"></i>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($activity->date)->format('M d, Y') }}</small>
                                        </div>
                                        <div>
                                            <i class="fas fa-clock text-warning me-1"></i>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($activity->date)->format('h:i A') }}</small>
                                        </div>
                                    </div>
                                    <h6>{{ ($activity->instruction) }}</h6>
                                    @if($activity->note)
                                        <div class="activity-notes bg-light p-3 rounded mb-3">
                                            <p class="mb-0 small">{{ $activity->note }}</p>
                                        </div>
                                    @endif

                                    @if($activity->image)
                                        <div class="activity-image mb-3">
                                            <img src="{{ asset($activity->image) }}" class="img-thumbnail rounded" alt="Activity image" 
                                                style="max-width: 200px; cursor: pointer;"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#imageModal" 
                                                data-image-src="{{ asset($activity->image) }}">
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-user-circle me-1"></i>
                                            {{ $activity->creator->name ?? 'System' }}
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-history me-1"></i>
                                            {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-tasks fa-4x text-gray-300 mb-3"></i>
                            <h5 class="text-gray-500 mb-2">No Activities Yet</h5>
                        </div>
                    </div>
                @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>



     <!-- Visit activities -->
    <div class="modal fade" id="detail_visit_activity" tabindex="-1" aria-labelledby="detail_visit_activityLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detail_visit_activityLabel"><i class="fas fa-tasks activity-icon"></i> Visit Activities ({{$visit_activity->count()}}) </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    @if($visit_activity->count() > 0)
                    <div class="activity-grid">
                        @foreach($visit_activity as $activity)
                            <div class="activity-card card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge 
                                            @if($activity->activity_type == 'call') bg-success
                                            @elseif($activity->activity_type == 'email') bg-info
                                            @elseif($activity->activity_type == 'message') bg-warning text-dark
                                            @elseif($activity->activity_type == 'visit') bg-primary
                                             @elseif($activity->activity_type == 'follow up') bg-primary
                                            @endif rounded-pill px-3 py-2">
                                            <i class="fas 
                                                @if($activity->activity_type == 'call') fa-phone
                                                @elseif($activity->activity_type == 'email') fa-envelope
                                                @elseif($activity->activity_type == 'message') fa-comment
                                                @elseif($activity->activity_type == 'visit') fa-map-marker-alt
                                                @endif me-1"></i>
                                            {{ ucfirst($activity->activity_type) }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <i class="fas fa-calendar-day text-primary me-1"></i>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($activity->date)->format('M d, Y') }}</small>
                                        </div>
                                        <div>
                                            <i class="fas fa-clock text-warning me-1"></i>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($activity->date)->format('h:i A') }}</small>
                                        </div>
                                    </div>
                                    <h6>{{ ($activity->instruction) }}</h6>
                                    @if($activity->note)
                                        <div class="activity-notes bg-light p-3 rounded mb-3">
                                            <p class="mb-0 small">{{ $activity->note }}</p>
                                        </div>
                                    @endif

                                    @if($activity->image)
                                        <div class="activity-image mb-3">
                                            <img src="{{ asset($activity->image) }}" class="img-thumbnail rounded" alt="Activity image" 
                                                style="max-width: 200px; cursor: pointer;"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#imageModal" 
                                                data-image-src="{{ asset($activity->image) }}">
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-user-circle me-1"></i>
                                            {{ $activity->creator->name ?? 'System' }}
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-history me-1"></i>
                                            {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-tasks fa-4x text-gray-300 mb-3"></i>
                            <h5 class="text-gray-500 mb-2">No Activities Yet</h5>
                        </div>
                    </div>
                @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

<!-- Skip modal -->
<div class="modal fade" id="confirmSkipModal" tabindex="-1" aria-labelledby="confirmSkipModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="confirmSkipModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i> Request Stage Skip
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="confirmSkipForm">
                @csrf
                <input type="hidden" name="lead_id" id="permission_lead_id">
                <input type="hidden" name="current_status_id" id="permission_current_status_id">
                <input type="hidden" name="new_status_id" id="permission_new_status_id">

                <div class="modal-body">
                    <p id="skipMessage" class="mb-3"></p>

                    <div class="mb-3">
                        <label for="skip_reason" class="form-label">Reason for skipping stage <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="reason" id="skip_reason" rows="3" required></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-paper-plane me-1"></i> Submit Skip Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>



 <!-- Congratulations Overlay -->
    <div class="overlay-backdrop" id="overlayBackdrop"></div>
    
    <div class="congratulations-overlay" id="congratulationsOverlay">
        <button class="close-overlay" id="closeOverlay">
            <i class="fas fa-times"></i>
        </button>
        
        <div class="trophy-icon">
            <i class="fas fa-trophy"></i>
        </div>
        
        <h3 class="celebrate-title">
            <i class="fas fa-trophy me-2"></i> CONGRATULATIONS!
        </h3>
        
        <h4 class="mb-3">You've Successfully Closed This Lead!</h4>
        @if($lead->type == 'sale')
        <p class="lead mb-4">This lead has been marked as <span class="badge bg-success">WON</span> </p>

        @else
        <p class="lead mb-4">This lead has been marked as <span class="badge bg-success">Contract</span> </p>
        @endif
        
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <button type="button" class="btn btn-gold" id="celebrateBtn">
                <i class="fas fa-check-circle me-1"></i> Great!
            </button>

        </div>
    </div>



<style>
    .nav-pills .nav-link {
        border-radius: 0.5rem;
        margin-right: 0.5rem;
        padding: 0.75rem 1.25rem;
    }
    
    .nav-pills .nav-link.active {
        background-color: #0d6efd;
        box-shadow: 0 2px 4px rgba(13, 110, 253, 0.3);
    }
    
    .activity-card, .note-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .activity-card:hover, .note-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1) !important;
    }
    
    .activity-notes, .note-content {
        border-left: 4px solid #0d6efd;
    }
    
    .empty-state {
        padding: 2rem;
    }
    
    .activity-grid, .notes-grid {
        max-height: 600px;
        overflow-y: auto;
        padding-right: 0.5rem;
    }
    
    /* Custom scrollbar */
    .activity-grid::-webkit-scrollbar, .notes-grid::-webkit-scrollbar {
        width: 6px;
    }
    
    .activity-grid::-webkit-scrollbar-track, .notes-grid::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .activity-grid::-webkit-scrollbar-thumb, .notes-grid::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }
    
    .activity-grid::-webkit-scrollbar-thumb:hover, .notes-grid::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Image modal functionality
        const imageModal = document.getElementById('imageModal');
        if (imageModal) {
            imageModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const imageSrc = button.getAttribute('data-image-src');
                document.getElementById('modalImage').src = imageSrc;
            });
        }
    });
</script>


<script>
    document.getElementById('noteMedia').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const previewContainer = document.createElement('div');
        
        if (file) {
            const fileType = file.type.split('/')[0];
            
            if (fileType === 'image') {
                const imgPreview = document.createElement('img');
                imgPreview.src = URL.createObjectURL(file);
                imgPreview.classList.add('img-thumbnail');
                imgPreview.style.maxWidth = '200px';
                previewContainer.appendChild(imgPreview);
            } else if (fileType === 'video') {
                const videoPreview = document.createElement('video');
                videoPreview.src = URL.createObjectURL(file);
                videoPreview.controls = true;
                videoPreview.style.maxWidth = '200px';
                previewContainer.appendChild(videoPreview);
            } else if (fileType === 'audio') {
                const audioPreview = document.createElement('audio');
                audioPreview.src = URL.createObjectURL(file);
                audioPreview.controls = true;
                previewContainer.appendChild(audioPreview);
            }
            
            document.querySelector('.modal-body').appendChild(previewContainer);
        }
    });
</script>



<script>
document.getElementById('changeStatusForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let form = e.target;
    let formData = new FormData(form);
    let action = form.action;

    fetch(action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': formData.get('_token'),
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.skipped) {
            // Show skip modal
            document.getElementById('permission_lead_id').value = data.lead_id;
            document.getElementById('permission_current_status_id').value = data.current_status_id;
            document.getElementById('permission_new_status_id').value = formData.get('status_id');

            document.getElementById('skipMessage').innerHTML = `
                <strong>Current Stage:</strong> ${data.current_status}<br>
                <strong>New Stage:</strong> ${data.new_status}<br><br>
                ${data.message}
            `;
            let skipModal = new bootstrap.Modal(document.getElementById('confirmSkipModal'));
            skipModal.show();
        } else {
            window.location.reload();
        }
    })
    .catch(error => {
        console.error('AJAX request failed:', error);
    });
});

// Handle skip permission form submission
document.getElementById('confirmSkipForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let form = e.target;
    let formData = new FormData(form);

    fetch("{{ route('stage-permissions.store') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': formData.get('_token'),
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Skip request submitted for approval.');
            const modal = bootstrap.Modal.getInstance(document.getElementById('confirmSkipModal'));
            modal.hide();
            window.location.reload();
        } else {
            alert(data.message || 'Failed to submit skip request.');
        }
    })
    .catch(error => {
        console.error('Error submitting skip request:', error);
        alert('Something went wrong.');
    });
});
</script>

@php
    $isWonLead = ($lead->type === 'sale' && $lead->status_id === 5) || 
                 ($lead->type === 'buy' && $lead->status_id === 9);
@endphp

 <script>
        // Function to create confetti effect
        function createConfetti() {
            const colors = ['#ff0000', '#00ff00', '#0000ff', '#ffff00', '#ff00ff', '#00ffff', '#ff9900'];
            const container = document.body;
            
            for (let i = 0; i < 100; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + 'vw';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.width = (Math.random() * 10 + 5) + 'px';
                confetti.style.height = (Math.random() * 10 + 5) + 'px';
                confetti.style.animationDuration = (Math.random() * 3 + 2) + 's';
                container.appendChild(confetti);
                
                // Remove confetti after animation completes
                setTimeout(() => {
                    confetti.remove();
                }, 5000);
            }
        }

        // Show overlay and create confetti when page loads if lead is won
        document.addEventListener('DOMContentLoaded', function() {
            // This would be your actual condition in your application
            // For demonstration, I'm always showing it
            const isWonLead =  @json($isWonLead); // Replace with your actual condition: ($lead->type == 'sale' && $lead->status_id == 6) || ($lead->type == 'buy' && $lead->status_id == 10)
            
            if (isWonLead) {
                // Create confetti
                createConfetti();
                
                // Show overlay after a brief delay
                setTimeout(function() {
                    document.getElementById('congratulationsOverlay').style.display = 'block';
                    document.getElementById('overlayBackdrop').style.display = 'block';
                }, 500);
            }
        });

        // Close overlay when clicking the close button
        document.getElementById('closeOverlay').addEventListener('click', function() {
            document.getElementById('congratulationsOverlay').style.display = 'none';
            document.getElementById('overlayBackdrop').style.display = 'none';
        });

        // Close overlay when clicking the backdrop
        document.getElementById('overlayBackdrop').addEventListener('click', function() {
            document.getElementById('congratulationsOverlay').style.display = 'none';
            document.getElementById('overlayBackdrop').style.display = 'none';
        });

        // Close overlay when clicking the celebrate button
        document.getElementById('celebrateBtn').addEventListener('click', function() {
            document.getElementById('congratulationsOverlay').style.display = 'none';
            document.getElementById('overlayBackdrop').style.display = 'none';
        });
    </script>





<script>
    let editorInstance;

    // Initialize CKEditor when the modal is opened
    $('#addNoteModal').on('shown.bs.modal', function () {
        if (!editorInstance) {
            ClassicEditor
                .create(document.querySelector('#noteText'), {
                    // Plugins to include basic text formatting features
                    toolbar: [
                        'heading', 
                        'bold', 
                        'italic', 
                        'underline', 
                        'strikethrough', 
                        'link', 
                        'bulletedList', 
                        'numberedList', 
                        'blockquote',
                        'alignment',  // To allow text alignment (left, right, center)
                        'code', 
                        'subscript', 
                        'superscript',
                        'insertTable', // To insert tables
                        'undo', 
                        'redo',
                    ],
                    // Configuration options
                    heading: {
                        options: [
                            { model: 'paragraph', title: 'Normal', class: 'ck-heading_paragraph' },
                            { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                            { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                            { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                        ]
                    },
                    alignment: {
                        options: ['left', 'center', 'right', 'justify']  // Text alignment options
                    }
                })
                .then(editor => {
                    editorInstance = editor;  // Save the editor instance
                    console.log('CKEditor initialized!');
                })
                .catch(error => {
                    console.error('There was an error initializing CKEditor:', error);
                });
        }
    });

    // Capture the form submission
    $('#saveNoteBtn').on('click', function (e) {
        e.preventDefault();  // Prevent the default form submission

        if (editorInstance) {
            // Get the content from CKEditor
            const editorContent = editorInstance.getData();
            
            // Update the textarea with CKEditor content before submission
            $('#noteText').val(editorContent);

            // Optionally, validate the content
            if (!editorContent.trim()) {
                alert("Note content cannot be empty.");
                return;
            }

            // Submit the form manually after updating the textarea
            $('#noteForm').submit();
        } else {
            console.error("CKEditor instance not initialized.");
        }
    });

    // Optionally, destroy CKEditor instance when the modal is closed (if needed)
    $('#addNoteModal').on('hidden.bs.modal', function () {
        if (editorInstance) {
            editorInstance.destroy().then(() => {
                editorInstance = null;
                console.log('CKEditor instance destroyed!');
            });
        }
    });
</script>




@endsection