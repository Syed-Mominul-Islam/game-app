@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Lead Activity Report</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('reports.lead-activity.generate') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="user_id">Assigned User</label>
                                    <select name="user_id" id="user_id" class="form-control">
                                        <option value="">All Users</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="activity_type">Activity Type</label>
                                    <select name="activity_type" id="activity_type" class="form-control">
                                        <option value="">All Types</option>
                                        @foreach($activityTypes as $type)
                                            <option value="{{ $type }}" {{ old('activity_type') == $type ? 'selected' : '' }}>
                                                {{ ucfirst($type) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="start_date">Start Date</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date') }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="end_date">End Date</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">Generate Report</button>
                                <button type="reset" class="btn btn-secondary">Reset</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- resources/views/reports/lead-activity-result.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Lead Activity Report Results</h4>
                    <a href="{{ route('reports.lead-activity.index') }}" class="btn btn-secondary">Back to Filters</a>
                </div>

                <div class="card-body">
                    @if($startDate && $endDate)
                        <div class="alert alert-info">
                            <strong>Date Range:</strong> {{ $startDate->format('d M Y') }} to {{ $endDate->format('d M Y') }}
                        </div>
                    @endif

                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5>Current Activities (Today)</h5>
                                    <h2>{{ $currentActivities->count() }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h5>Overdue Activities</h5>
                                    <h2>{{ $overdueActivities->count() }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5>Future Activities</h5>
                                    <h2>{{ $futureActivities->count() }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Report Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th>User Name</th>
                                    <th>Activity Type</th>
                                    <th class="text-center">Current (Today)</th>
                                    <th class="text-center">Overdue (Past)</th>
                                    <th class="text-center">Future (Upcoming)</th>
                                    <th class="text-center">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($report as $row)
                                    <tr>
                                        <td>{{ $row['user_name'] }}</td>
                                        <td>{{ ucfirst($row['activity_type']) }}</td>
                                        <td class="text-center">
                                            <span class="badge badge-primary">{{ $row['current_count'] }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-danger">{{ $row['overdue_count'] }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-success">{{ $row['future_count'] }}</span>
                                        </td>
                                        <td class="text-center">
                                            <strong>{{ $row['total_count'] }}</strong>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No pending activities found for the selected criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($report->count() > 0)
                                <tfoot>
                                    <tr class="font-weight-bold">
                                        <td colspan="2">Grand Total</td>
                                        <td class="text-center">{{ $report->sum('current_count') }}</td>
                                        <td class="text-center">{{ $report->sum('overdue_count') }}</td>
                                        <td class="text-center">{{ $report->sum('future_count') }}</td>
                                        <td class="text-center">{{ $report->sum('total_count') }}</td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection