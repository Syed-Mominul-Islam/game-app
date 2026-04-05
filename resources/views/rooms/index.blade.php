@extends('layouts.admin')

@section('title', 'Rooms Management')

@section('content')
<div class="container-fluid px-4 py-3">

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1 fw-bold">Rooms Management</h1>
            <div class="text-muted">Filter rooms by type and status, then close / ban / delete.</div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-rotate-left me-1"></i> Reset
            </a>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-1">Please fix the errors:</div>
            <ul class="mb-0">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
        <div class="card-body">
            <form method="GET" action="{{ route('rooms.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                            <input type="text" name="search" class="form-control"
                                   placeholder="Search by room name..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select">
                            <option value="">All Types</option>
                            <option value="audio" {{ request('type') === 'audio' ? 'selected' : '' }}>Audio</option>
                            <option value="video" {{ request('type') === 'video' ? 'selected' : '' }}>Video</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="live" {{ request('status') === 'live' ? 'selected' : '' }}>Live</option>
                            <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                            <option value="banned" {{ request('status') === 'banned' ? 'selected' : '' }}>Banned</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-filter me-1"></i> Apply
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-body">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                <div class="text-muted">
                    Showing <span class="fw-semibold">{{ $rooms->count() }}</span> rooms
                    @if(method_exists($rooms, 'total'))
                        out of <span class="fw-semibold">{{ $rooms->total() }}</span>
                    @endif
                </div>

                <div class="small text-muted">
                    Tip: Use filters for faster moderation.
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">#</th>
                            <th>Room</th>
                            <th>Host</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="text-center">Members</th>
                            <th>Created</th>
                            <th class="text-end" style="width: 180px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rooms as $index => $room)
                            <tr>
                                <td class="text-muted">
                                    @if(method_exists($rooms, 'firstItem'))
                                        {{ $rooms->firstItem() + $index }}
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </td>

                                <td>
                                    <div class="fw-semibold">{{ $room->room_name }}</div>
                                    <div class="text-muted small">
                                        {{ $room->room_topic ?? '—' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $room->host->name ?? 'Unknown' }}
                                    </div>
                                    <div class="text-muted small">
                                        {{ $room->host->email ?? '' }}
                                    </div>
                                </td>

                                <td>
                                    @php
                                        $typeClass = $room->type === 'video' ? 'info' : 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $typeClass }}-subtle text-{{ $typeClass }} border border-{{ $typeClass }}-subtle">
                                        {{ strtoupper($room->type ?? '-') }}
                                    </span>
                                </td>

                                <td>
                                    @php
                                        $statusMap = [
                                            'live'   => ['success', 'Live'],
                                            'closed' => ['warning', 'Closed'],
                                            'banned' => ['danger', 'Banned'],
                                        ];
                                        [$stColor, $stLabel] = $statusMap[$room->status] ?? ['secondary', ucfirst($room->status ?? '-')];
                                    @endphp
                                    <span class="badge bg-{{ $stColor }}-subtle text-{{ $stColor }} border border-{{ $stColor }}-subtle">
                                        {{ $stLabel }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-dark-subtle text-dark border border-dark-subtle">
                                        {{ $room->members_count ?? ($room->members->count() ?? 0) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="small">
                                        {{ optional($room->created_at)->format('Y-m-d') }}
                                    </div>
                                    <div class="text-muted small">
                                        {{ optional($room->created_at)->format('h:i A') }}
                                    </div>
                                </td>

                                <td class="text-end">
                                    <div class="btn-group btn-group-sm" role="group">

                                        {{-- Close --}}
                                        <button type="button"
                                                class="btn btn-outline-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#closeModal"
                                                data-id="{{ $room->id }}"
                                                data-name="{{ $room->room_name }}">
                                            <i class="fa-solid fa-circle-stop"></i>
                                        </button>

                                        {{-- Ban --}}
                                        <button type="button"
                                                class="btn btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#banModal"
                                                data-id="{{ $room->id }}"
                                                data-name="{{ $room->room_name }}">
                                            <i class="fa-solid fa-ban"></i>
                                        </button>

                                        {{-- Delete --}}
                                        <button type="button"
                                                class="btn btn-outline-dark"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteModal"
                                                data-id="{{ $room->id }}"
                                                data-name="{{ $room->room_name }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-inbox fs-1 d-block mb-2"></i>
                                    No rooms found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if(method_exists($rooms, 'links'))
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted small">
                        Showing {{ $rooms->firstItem() }} to {{ $rooms->lastItem() }} of {{ $rooms->total() }} entries
                    </div>
                    <div>
                        {{ $rooms->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>

{{-- CLOSE MODAL --}}
<div class="modal fade" id="closeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content" id="closeForm">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-warning">
                    <i class="fa-solid fa-circle-stop me-1"></i> Close Room
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Close room: <span class="fw-bold" id="closeRoomName"></span> ?
                <div class="text-muted small mt-2">Room status will be changed to <b>closed</b>.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">Yes, Close</button>
            </div>
        </form>
    </div>
</div>

{{-- BAN MODAL --}}
<div class="modal fade" id="banModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content" id="banForm">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="fa-solid fa-ban me-1"></i> Ban Room
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Ban room: <span class="fw-bold" id="banRoomName"></span> ?
                <div class="text-muted small mt-2">Room status will be changed to <b>banned</b>.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Yes, Ban</button>
            </div>
        </form>
    </div>
</div>

{{-- DELETE MODAL --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content" id="deleteForm">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-dark">
                    <i class="fa-solid fa-trash me-1"></i> Delete Room
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Delete room: <span class="fw-bold" id="deleteRoomName"></span> ?
                <div class="text-muted small mt-2">This will permanently remove the room record.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-dark">Yes, Delete</button>
            </div>
        </form>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    // Close modal setup
    const closeModal = document.getElementById('closeModal');
    closeModal?.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');

        document.getElementById('closeRoomName').textContent = name ?? '';
        document.getElementById('closeForm').action = "{{ url('rooms') }}/" + id + "/close";
    });

    // Ban modal setup
    const banModal = document.getElementById('banModal');
    banModal?.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');

        document.getElementById('banRoomName').textContent = name ?? '';
        document.getElementById('banForm').action = "{{ url('rooms') }}/" + id + "/ban";
    });

    // Delete modal setup
    const deleteModal = document.getElementById('deleteModal');
    deleteModal?.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');

        document.getElementById('deleteRoomName').textContent = name ?? '';
        document.getElementById('deleteForm').action = "{{ url('rooms') }}/" + id;
    });

});
</script>


@endsection
