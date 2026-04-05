@extends('layouts.admin')

@section('content')

 <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mt-4">
                <i class="fas fa-tags me-2"></i> Lead Edit Request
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
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Requested By</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingChanges as $change)
                                    <tr>
                                        <td>{{ $change->name }}</td>
                                        <td>{{ $change->type }}</td>
                                        <td>{{ $change->added_by->name }}</td>
                                        <td>
                                            {{-- Approve and Reject actions --}}
                                            <a href="{{ route('leadChanges.edit', $change->lead_id) }}" class="btn btn-warning btn-sm">View</a>
                          
                                            <form action="{{ route('leadChanges.approve', $change->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Are you sure you want to approve this change?')">Approve</button>
                                            </form>
                                            <form action="{{ route('leadChanges.reject', $change->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to reject this change?')">Reject</button>
                                            </form>
                                        
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    






@endsection

