@extends('layouts.admin')

@section('content')

 <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mt-4">
                <i class="fas fa-tags me-2"></i> Stage Skip Permission Request
            </h2>

        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-1"></i> Request List
                </h5>
<!--                 <div class="d-flex">
                    <input type="text" id="sourceSearch" class="form-control form-control-sm" placeholder="Search sources...">
                </div> -->
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Lead</th>
                                <th>Current Stage</th>
                                <th>New Stage</th>
                                <th>Reason</th>
                                <th>Requested By</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stageRequests as $index => $request)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $request->lead->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-info">
                                            {{ $request->currentStatus->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning">
                                            {{ $request->newStatus->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>{{ $request->reason }}</td>
                                    <td>{{ $request->addedBy->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-secondary text-capitalize">
                                            {{ $request->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('leads.show', $request->lead_id) }}" class="btn btn-sm btn-outline-primary" title="View Lead">
                                            <i class="fas fa-eye"></i>
                                        </a>
                            
                                        <form action="{{ route('stage-permission.approve', $request->id) }}" method="POST" class="d-inline-block">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Approve">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('stage-permission.cancel', $request->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to cancel this request?');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger" title="Cancel">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>

                                     
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No pending stage requests found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    






@endsection

