@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mt-4">
                <i class="fas fa-cogs me-2"></i> Configuration Management
            </h2>
            @if(count($configurations) == 0)
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createConfigurationModal">
                <i class="fas fa-plus me-1"></i> Add New Configuration
            </button>
            @endif
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-1"></i> Configuration List
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="30%">Activity Complete</th>
                                <th width="30%">Activity Cancel</th>
                                <th width="10%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($configurations as $config)
                                <tr>
                                    <td>{{ $config->activity_complete }} Day/s</td>
                                    <td>{{ $config->activity_cancel }} Day/s</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <!-- Edit Button -->
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editConfigurationModal{{ $config->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            <!-- Delete Form -->
                                            <form action="{{ route('configurations.destroy', $config->id) }}" method="POST" class="delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Edit Configuration Modal -->
                                <div class="modal fade" id="editConfigurationModal{{ $config->id }}" tabindex="-1" aria-labelledby="editConfigurationModalLabel{{ $config->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title" id="editConfigurationModalLabel{{ $config->id }}">
                                                    <i class="fas fa-edit me-1"></i> Edit Configuration
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('configurations.update', $config->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="activityComplete{{ $config->id }}" class="form-label">Activity after Completed (Day)</label>
                                                        <input type="number" name="activity_complete" class="form-control" id="activityComplete{{ $config->id }}" value="{{ $config->activity_complete }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="activityCancel{{ $config->id }}" class="form-label">Activity after Cancel (Day) </label>
                                                        <input type="number" name="activity_cancel" class="form-control" id="activityCancel{{ $config->id }}" value="{{ $config->activity_cancel }}" required>
                                                    </div>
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

    <!-- Create Configuration Modal (For First Time Creation) -->
    <div class="modal fade" id="createConfigurationModal" tabindex="-1" aria-labelledby="createConfigurationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="createConfigurationModalLabel">
                        <i class="fas fa-plus me-1"></i> Add New Configuration
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('configurations.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="newActivityComplete" class="form-label">Activity after Completed (Day) </label>
                            <input type="number" name="activity_complete" class="form-control" id="newActivityComplete" required>
                        </div>
                        <div class="mb-3">
                            <label for="newActivityCancel" class="form-label">Activity after Cancel (Day) </label>
                            <input type="number" name="activity_cancel" class="form-control" id="newActivityCancel" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Create Configuration
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .form-control-color {
        height: calc(3.5rem + 2px);
        width: 100%;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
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
