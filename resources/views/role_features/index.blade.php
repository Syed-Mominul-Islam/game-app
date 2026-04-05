@extends('layouts.admin')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h4 class="mb-0">Role Wise Feature Management</h4>
            <small class="text-muted">Enable/Disable features based on selected role</small>
        </div>

        {{-- Add Feature Button (only when role selected) --}}
        @if($selectedRole)
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFeatureModal">
                + Add Feature
            </button>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Role Select --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('role.features.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Select Role</label>
                        <select name="role_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Choose role...</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ (string)$selectedRole === (string)$role->id ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @if($selectedRole)
                        <div class="col-md-8 text-md-end">
                            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                                Managing features for Role ID: {{ $selectedRole }}
                            </span>
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if($selectedRole)

    {{-- Feature List --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex align-items-center justify-content-between">
            <div class="fw-semibold">Feature List</div>
            <small class="text-muted">Toggle to enable/disable</small>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Feature</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-4">Toggle</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($features as $feature)
                            @php
                                $isEnabled = $feature->status === 'enable';
                                $label = str_replace('_', ' ', $feature->feature_name);
                            @endphp

                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-capitalize">{{ $label }}</div>
                                    <div class="text-muted small">{{ $feature->feature_name }}</div>
                                </td>

                                <td class="text-center">
                                    @if($isEnabled)
                                        <span class="badge rounded-pill bg-success">Enabled</span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary">Disabled</span>
                                    @endif
                                </td>

                                <td class="text-end pe-4">
                                    <form method="POST" action="{{ route('role.features.toggle', $feature->id) }}" class="d-inline">
                                        @csrf
                                        <div class="form-check form-switch d-inline-flex align-items-center gap-2">
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                role="switch"
                                                id="toggle_{{ $feature->id }}"
                                                {{ $isEnabled ? 'checked' : '' }}
                                                onchange="this.form.submit()"
                                            >
                                            <label class="form-check-label small text-muted" for="toggle_{{ $feature->id }}">
                                                {{ $isEnabled ? 'On' : 'Off' }}
                                            </label>
                                        </div>
                                    </form>
                                </td>

                                <td class="text-center">
                                    <form method="POST" action="{{ route('role.features.destroy', $feature->id) }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    No features found for this role.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Add Feature Modal --}}
    <div class="modal fade" id="addFeatureModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add Role Wise Feature</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('role.features.store') }}">
                @csrf

                <div class="modal-body">

                    {{-- Role Select --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Role</label>
                        <select name="role_id" class="form-select" required>
                            <option value="">Choose Role...</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ old('role_id', $selectedRole) == $role->id ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Feature Name --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Feature Name</label>
                        <input
                            type="text"
                            name="feature_name"
                            class="form-control"
                            placeholder="e.g. user_create"
                            value="{{ old('feature_name') }}"
                            required
                        >
                    </div>

                    {{-- Status --}}
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="enable" {{ old('status')=='enable'?'selected':'' }}>
                                Enable
                            </option>
                            <option value="disable" {{ old('status')=='disable'?'selected':'' }}>
                                Disable
                            </option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Save Feature
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

    @endif

</div>



@if($selectedRole && $errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = new bootstrap.Modal(document.getElementById('addFeatureModal'));
        modal.show();
    });
</script>
@endif
@endsection