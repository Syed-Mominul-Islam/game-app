@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-edit me-2"></i>Review Lead Change Request
                        </h4>
                        <div class="badge bg-light text-primary fs-6 p-2">
                            Lead ID: {{ $lead->id }}
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    {{-- Display Success or Error Messages --}}
                    @if(session('success'))
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @elseif(session('error'))
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card bg-light border-0">
                                <div class="card-body p-3">
                                    <h6 class="card-title text-muted mb-2">Lead Information</h6>
                                    <p class="mb-1"><strong>Name:</strong> {{ $lead->name }}</p>
                                    <p class="mb-1"><strong>Email:</strong> {{ $lead->email }}</p>
                                    <p class="mb-0"><strong>Phone:</strong> {{ $lead->phone_number }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light border-0">
                                <div class="card-body p-3">
                                    <h6 class="card-title text-muted mb-2">Change Request Details</h6>
                                    <p class="mb-1"><strong>Request ID:</strong> {{ $change_request->id }}</p>
                                    <p class="mb-1"><strong>Status:</strong> 
                                        <span class="badge bg-warning text-dark">Pending Review</span>
                                    </p>
                                    <p class="mb-0"><strong>Submitted:</strong> 
                                        {{ $change_request->created_at->format('M j, Y g:i A') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive rounded">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="20%">Field</th>
                                    <th width="30%">Current Value</th>
                                    <th width="40%">Requested Change</th>
                                    <th width="10%" class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Name Field -->
                                <tr>
                                    <td class="fw-bold">Name</td>
                                    <td>{{ $lead->name }}</td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" class="form-control form-control-sm @error('name') is-invalid @enderror" 
                                                   name="name" value="{{ old('name', $change_request->name ?? $lead->name) }}">
                                        </div>
                                        @error('name')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td class="text-center">
                                        @if($lead->name != ($change_request->name ?? $lead->name))
                                            <span class="badge bg-warning">Changed</span>
                                        @else
                                            <span class="badge bg-secondary">Same</span>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Email Field -->
                                <tr>
                                    <td class="fw-bold">Email</td>
                                    <td>{{ $lead->email }}</td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" 
                                                   name="email" value="{{ old('email', $change_request->email ?? $lead->email) }}">
                                        </div>
                                        @error('email')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td class="text-center">
                                        @if($lead->email != ($change_request->email ?? $lead->email))
                                            <span class="badge bg-warning">Changed</span>
                                        @else
                                            <span class="badge bg-secondary">Same</span>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Phone Number Field -->
                                <tr>
                                    <td class="fw-bold">Phone Number</td>
                                    <td>{{ $lead->phone_number }}</td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                            <input type="tel" class="form-control form-control-sm @error('phone_number') is-invalid @enderror" 
                                                   name="phone_number" value="{{ old('phone_number', $change_request->phone_number ?? $lead->phone_number) }}">
                                        </div>
                                        @error('phone_number')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td class="text-center">
                                        @if($lead->phone_number != ($change_request->phone_number ?? $lead->phone_number))
                                            <span class="badge bg-warning">Changed</span>
                                        @else
                                            <span class="badge bg-secondary">Same</span>
                                        @endif
                                    </td>
                                </tr>
                              
                                <tr>
                                    <td class="fw-bold">Optional Phone Number</td>
                                    <td>{{ $lead->optional_phone_number }}</td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                            <input type="tel" class="form-control form-control-sm @error('optional_phone_number') is-invalid @enderror" 
                                                   name="optional_phone_number" value="{{ old('optional_phone_number', $change_request->optional_phone_number ?? $lead->optional_phone_number) }}">
                                        </div>
                                        @error('phone_number')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td class="text-center">
                                        @if($lead->optional_phone_number != ($change_request->optional_phone_number ?? $lead->optional_phone_number))
                                            <span class="badge bg-warning">Changed</span>
                                        @else
                                            <span class="badge bg-secondary">Same</span>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Address Field -->
                                <tr>
                                    <td class="fw-bold">Address</td>
                                    <td>{{ $lead->address }}</td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text"><i class="fas fa-home"></i></span>
                                            <textarea class="form-control form-control-sm @error('address') is-invalid @enderror" 
                                                      name="address" rows="2">{{ old('address', $change_request->address ?? $lead->address) }}</textarea>
                                        </div>
                                        @error('address')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td class="text-center">
                                        @if($lead->address != ($change_request->address ?? $lead->address))
                                            <span class="badge bg-warning">Changed</span>
                                        @else
                                            <span class="badge bg-secondary">Same</span>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Budget Field -->
                                <tr>
                                    <td class="fw-bold">Budget</td>
                                    <td>{{ $lead->budget }}</td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text"><i class="fas fa-money-bill-wave"></i></span>
                                            <input type="number" step="0.01" class="form-control form-control-sm @error('budget') is-invalid @enderror" 
                                                   name="budget" value="{{ old('budget', $change_request->budget ?? $lead->budget) }}">
                                        </div>
                                        @error('budget')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td class="text-center">
                                        @if($lead->budget != ($change_request->budget ?? $lead->budget))
                                            <span class="badge bg-warning">Changed</span>
                                        @else
                                            <span class="badge bg-secondary">Same</span>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Land Area Field -->
                                <tr>
                                    <td class="fw-bold">Land Area (Decimal)</td>
                                    <td>{{ $lead->land }}</td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text"><i class="fas fa-ruler-combined"></i></span>
                                            <input type="number" step="0.01" class="form-control form-control-sm @error('land') is-invalid @enderror" 
                                                   name="land" value="{{ old('land', $change_request->land ?? $lead->land) }}">
                                        </div>
                                        @error('land')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td class="text-center">
                                        @if($lead->land != ($change_request->land ?? $lead->land))
                                            <span class="badge bg-warning">Changed</span>
                                        @else
                                            <span class="badge bg-secondary">Same</span>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Possession Field -->
                                <tr>
                                    <td class="fw-bold">Possession</td>
                                    <td>
                                        <span class="badge {{ $lead->possession == 'yes' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ ucfirst($lead->possession) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text"><i class="fas fa-key"></i></span>
                                            <select class="form-select form-select-sm @error('possession') is-invalid @enderror" name="possession">
                                                <option value="yes" {{ old('possession', $change_request->possession ?? $lead->possession) == 'yes' ? 'selected' : '' }}>Yes</option>
                                                <option value="no" {{ old('possession', $change_request->possession ?? $lead->possession) == 'no' ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>
                                        @error('possession')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td class="text-center">
                                        @if($lead->possession != ($change_request->possession ?? $lead->possession))
                                            <span class="badge bg-warning">Changed</span>
                                        @else
                                            <span class="badge bg-secondary">Same</span>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Case Field -->
                                <tr>
                                    <td class="fw-bold">Case</td>
                                    <td>
                                        <span class="badge {{ $lead->case == 'yes' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ ucfirst($lead->case) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text"><i class="fas fa-gavel"></i></span>
                                            <select class="form-select form-select-sm @error('case') is-invalid @enderror" name="case">
                                                <option value="yes" {{ old('case', $change_request->case ?? $lead->case) == 'yes' ? 'selected' : '' }}>Yes</option>
                                                <option value="no" {{ old('case', $change_request->case ?? $lead->case) == 'no' ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>
                                        @error('case')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td class="text-center">
                                        @if($lead->case != ($change_request->case ?? $lead->case))
                                            <span class="badge bg-warning">Changed</span>
                                        @else
                                            <span class="badge bg-secondary">Same</span>
                                        @endif
                                    </td>
                                </tr>

                                <!-- NID Field -->
                                <tr>
                                    <td class="fw-bold">NID Number</td>
                                    <td>{{ $lead->nid }}</td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                            <input type="text" class="form-control form-control-sm @error('nid') is-invalid @enderror" 
                                                   name="nid" value="{{ old('nid', $change_request->nid ?? $lead->nid) }}">
                                        </div>
                                        @error('nid')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td class="text-center">
                                        @if($lead->nid != ($change_request->nid ?? $lead->nid))
                                            <span class="badge bg-warning">Changed</span>
                                        @else
                                            <span class="badge bg-secondary">Same</span>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Media Field -->
                                <tr>
                                    <td class="fw-bold">Media</td>
                                    <td>{{ $lead->media }}</td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text"><i class="fas fa-photo-video"></i></span>
                                            <input type="text" class="form-control form-control-sm @error('media') is-invalid @enderror" 
                                                   name="media" value="{{ old('media', $change_request->media ?? $lead->media) }}">
                                        </div>
                                        @error('media')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td class="text-center">
                                        @if($lead->media != ($change_request->media ?? $lead->media))
                                            <span class="badge bg-warning">Changed</span>
                                        @else
                                            <span class="badge bg-secondary">Same</span>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Source Field -->
                                <tr>
                                    <td class="fw-bold">Lead Sources</td>
                                    <td>
                                        @if($lead->sources->count() > 0)
                                            @foreach($lead->sources as $source)
                                                <span class="badge bg-info me-1">{{ $source->name }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-muted">No sources</span>
                                        @endif
                                    </td>
                                 <td>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text"><i class="fas fa-funnel-dollar"></i></span>
                                        <select class="form-select form-select-sm @error('source_ids') is-invalid @enderror" name="source_ids[]" multiple size="3">
                                            @foreach($sources as $source)
                                                <option value="{{ $source->id }}" 
                                                    {{ in_array($source->id, old('source_ids', json_decode($change_request->source_ids, true))) ? 'selected' : '' }}>
                                                    {{ $source->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('source_ids')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </td>

                                    <td class="text-center">
                                        @php
                                            $currentSources = $lead->sources->pluck('id')->toArray();
                                            $requestedSources = old('source_ids', json_decode($change_request->source_ids, true));
                                        @endphp
                                        @if(count(array_diff($currentSources, $requestedSources)) > 0 || count(array_diff($requestedSources, $currentSources)) > 0)
                                            <span class="badge bg-warning">Changed</span>
                                        @else
                                            <span class="badge bg-secondary">Same</span>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Project Field -->
                                <tr>
                                    <td class="fw-bold">Projects</td>
                                    <td>
                                        @if($lead->projects->count() > 0)
                                            @foreach($lead->projects as $project)
                                                <span class="badge bg-primary me-1">{{ $project->name }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-muted">No projects</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text"><i class="fas fa-building"></i></span>
                                            <select class="form-select form-select-sm @error('project_ids') is-invalid @enderror" name="project_ids[]" multiple size="3">
                                                @foreach($projects as $project)
                                                    <option value="{{ $project->id }}" 
                                                        {{ in_array($project->id, old('project_ids', json_decode($change_request->project_ids, true))) ? 'selected' : '' }}>
                                                        {{ $project->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('project_ids')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $currentProjects = $lead->projects->pluck('id')->toArray();
                                            $requestedProjects = old('project_ids', json_decode($change_request->project_ids, true));
                                        @endphp
                                        @if(count(array_diff($currentProjects, $requestedProjects)) > 0 || count(array_diff($requestedProjects, $currentProjects)) > 0)
                                            <span class="badge bg-warning">Changed</span>
                                        @else
                                            <span class="badge bg-secondary">Same</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        @hasrole('Super Admin')
                        <form action="{{ route('leadChanges.reject', $change_request->id) }}" method="POST" class="me-2">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger px-4" onclick="return confirm('Are you sure you want to reject this change?')">
                                <i class="fas fa-times me-1"></i> Reject Changes
                            </button>
                        </form>
                        <form action="{{ route('leadChanges.approve', $change_request->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success px-4" onclick="return confirm('Are you sure you want to approve this change?')">
                                <i class="fas fa-check me-1"></i> Approve Changes
                            </button>
                        </form>
                        @endhasrole
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 10px;
    }
    .table th {
        border-top: none;
        font-weight: 600;
        color: #495057;
    }
    .table td {
        vertical-align: middle;
    }
    .input-group-text {
        background-color: #f8f9fa;
        border-right: none;
    }
    .form-control, .form-select {
        border-left: none;
    }
    .form-control:focus, .form-select:focus {
        box-shadow: none;
        border-color: #ced4da;
    }
    .badge {
        font-size: 0.75em;
    }
</style>
@endsection