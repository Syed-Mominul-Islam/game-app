@extends('layouts.admin')

@section('content')
<style>
    /* (Same custom CSS styles as before - you can leave them unchanged) */
</style>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mt-4">
            <i class="fas fa-chart-line me-2"></i> Lead Activities Report
        </h2>
    </div>

    <!-- Filter Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form id="reportForm">
                <div class="form-section mb-4">
                    <h6><i class="fas fa-filter me-1"></i> Filters</h6>
                    <div class="row">

                        <!-- Activity Type -->
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Activity Type</label>
                                <select class="form-control" name="activity">
                                    <option value="">All</option>
                                    <option value="call">Call</option>
                                    <option value="meeting">Meeting</option>
                                    <option value="message">Message</option>
                                    <option value="visit">Visit</option>
                                    <option value="follow up">Follow Up</option>
                                </select>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Stage</label>
                                <select class="form-control" name="status">
                                    <option value="">All Stages</option>
                                    @foreach($statuses as $status)
                                        <option value="{{ $status->id }}">{{ $status->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>


                         <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Activity Status</label>
                                <select class="form-control" name="activity_status">
                                    <option value="">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="completed">Completed</option>
                                    <option value="canceled">Canceled</option>
                                </select>
                            </div>
                        </div>


                        <!-- Assigned To -->
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Assigned To</label>
                                <select class="form-control" name="assigned_id">
                                    <option value="">All Users</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Start Date -->
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">From Date</label>
                                <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                            </div>
                        </div>

                        <!-- End Date -->
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">To Date</label>
                                <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                            </div>
                        </div>

                        
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-outline-secondary" id="resetBtn">
                        <i class="fas fa-redo me-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Section -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list me-1"></i> Activity Report
            </h5>
        </div>
        <div class="card-body">
            <div id="results" class="mt-4">
                {{-- Injected by AJAX --}}
                @include('crm.reports.partials.stage_activity_table', ['activities' => $activities])
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script>
    $(document).ready(function() {
        // Submit filter form via AJAX
        $('#reportForm').on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize();

            $.ajax({
                url: "{{ route('crm.report.activity') }}",
                method: "GET",
                data: formData,
                success: function(response) {
                    $('#results').html(response);
                },
                error: function(xhr) {
                    alert("An error occurred while fetching the report.");
                }
            });
        });

        // Reset filters
        $('#resetBtn').on('click', function() {
            $('#reportForm')[0].reset();
            // Optionally refetch full data
            $('#reportForm').submit();
        });
    });
</script>
@endsection
