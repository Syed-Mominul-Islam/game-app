@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mt-4">
                <i class="fas fa-tags me-2"></i>Stage Management
            </h2>
<!--             <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createStatusModal">
                <i class="fas fa-plus me-1"></i> Add new Stage
            </button> -->
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-1"></i> Stage List
                </h5>
<!--                 <div class="d-flex">
                    <input type="text" id="statusSearch" class="form-control form-control-sm" placeholder="Search statuses...">
                </div> -->
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="20%">Status Name</th>
                                <th width="20%">Type</th>
                                <th width="20%">Color</th>
                                <th width="15%">Serial Number</th>
                                <th width="20%">Created At</th>
                                <th width="10%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($statuses as $status)
                                <tr>
                                    <td>
                                        <span class="badge bg-primary bg-opacity-10 text-primary p-2">
                                            <i class="fas fa-tag me-1"></i> {{ $status->name }}
                                        </span>
                                    </td>
                                    <td class="capitalize">{{ $status->type }}</td>
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                            <span class="color-badge" style="background-color: {{ $status->color }};"></span> 
                                            {{ $status->color }}
                                        </span>
                                    </td>
                                    <td >{{ $status->serial ?? 'N/A' }}</td>
                                 
                                    <td>{{ $status->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editStatusModal{{ $status->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            <form action="{{ route('statuses.destroy', $status->id) }}" method="POST" class="delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Edit Status Modal -->
                                <div class="modal fade" id="editStatusModal{{ $status->id }}" tabindex="-1" aria-labelledby="editStatusModalLabel{{ $status->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title" id="editStatusModalLabel{{ $status->id }}">
                                                    <i class="fas fa-edit me-1"></i> Edit Stage
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('statuses.update', $status->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="statusName{{ $status->id }}" class="form-label">Stage Name</label>
                                                        <input type="text" name="name" class="form-control" id="statusName{{ $status->id }}" value="{{ $status->name }}" required maxlength="25">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="statusColor{{ $status->id }}" class="form-label">Color</label>
                                                        <input type="color" name="color" class="form-control form-control-color" id="statusColor{{ $status->id }}" value="{{ $status->color }}" required>
                                                    </div>
                                                    {{--
                                                    <div class="mb-3">
                                                        <label for="statusSerial{{ $status->id }}" class="form-label">Serial Number</label>
                                                        <input type="number" name="serial" class="form-control" id="statusSerial{{ $status->id }}" value="{{ $status->serial }}" placeholder="Enter serial number" min="1">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="statusFollowUp{{ $status->id }}" class="form-label">Follow-up Days</label>
                                                        <input type="number" name="follow_up" class="form-control" id="statusFollowUp{{ $status->id }}" value="{{ $status->follow_up }}" placeholder="Enter follow-up days" min="1">
                                                    </div>
                                                    --}}
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                        <i class="fas fa-times me-1"></i> Cancel
                                                    </button>
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fas fa-save me-1"></i> Save 
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Status Modal -->
    <div class="modal fade" id="createStatusModal" tabindex="-1" aria-labelledby="createStatusModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="createStatusModalLabel">
                        <i class="fas fa-plus me-1"></i> Add New Stage
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('statuses.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="newStatusName" class="form-label">Stage Name</label>
                            <input type="text" name="name" class="form-control" id="newStatusName" required placeholder="Enter Stage name" maxlength="25">
                        </div>
                        <div class="mb-3">
                            <label for="newStatusColor" class="form-label">Color</label>
                            <input type="color" name="color" class="form-control form-control-color" id="newStatusColor" value="#0d6efd" required>
                        </div>
                        <div class="mb-3">
                            <label for="follow_up" class="form-label">Follow Up After (Days)</label>
                            <input type="number" name="follow_up" class="form-control" id="follow_up" required min="1">
                        </div>
                        <div class="mb-3">
                            <label for="newStatusSerial" class="form-label">Serial Number</label>
                            <input type="number" name="serial" class="form-control" id="newStatusSerial" placeholder="Enter serial number" min="1">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Create Stage
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .color-badge {
        width: 20px;
        height: 20px;
        display: inline-block;
        border-radius: 50%;
        margin-right: 8px;
        vertical-align: middle;
        border: 1px solid #dee2e6;
    }
    .form-control-color {
        height: calc(3.5rem + 2px);
        width: 100%;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Search functionality
        $('#statusSearch').on('keyup', function() {
            const value = $(this).val().toLowerCase();
            $('table tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        // Confirm before delete
        $('.delete-form').on('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });
</script>
@endpush
