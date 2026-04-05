@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Archived Leads</h2>

    <!-- Search Form for Filtering by Phone Number -->
    <form method="GET" action="{{ route('leads.archived') }}" class="mb-4">
        <div class="row">
            <div class="col-md-4">
                <input type="text" name="phone_number" class="form-control" placeholder="Search by Phone Number" value="{{ $phone_number }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </div>
    </form>

    <!-- Display success message if any -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
   <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-1"></i> Request List
                </h5>

            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Archived By</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($archivedLeads as $lead)
                                <tr>
                                    <td>{{ $lead->id }}</td>
                                    <td>{{ $lead->name }}</td>
                                    <td>{{ $lead->email }}</td>
                                    <td>{{ $lead->phone_number }}</td>
                                  	<td>{{ $lead->archiveUser->name ?? '' }}</td>
                                    <td>{{ $lead->is_archived ? 'Archived' : 'Active' }}</td>
                                    <td>
                                        <!-- Restore Archived Lead Button -->
                                        <a href="{{ route('leads.show', $lead->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="{{ route('leads.restore', $lead->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                                            <button type="submit" class="btn btn-success btn-sm">Restore</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    {{ $archivedLeads->links('pagination::bootstrap-5') }}
</div>
@endsection
