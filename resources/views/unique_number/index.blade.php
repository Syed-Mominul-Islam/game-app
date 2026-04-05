@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h4 class="mb-1 fw-bold">Unique Numbers</h4>
            <div class="text-muted">Manage unique number pricing and validity</div>
        </div>

        <div class="d-flex gap-2">
            {{--
            <div class="input-group" style="max-width: 320px;">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" id="tableSearch" class="form-control" placeholder="Search unique number...">
            </div>

            --}}

            <button class="btn btn-primary px-4 shadow-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#createModal">
                <i class="bi bi-plus-lg me-1"></i> Create
            </button>
        </div>
    </div>



    {{-- Table Card --}}
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th style="width:70px;">#</th>
                            <th>Unique Number</th>
                            <th>Coin Value</th>
                            <th>Validity Type</th>
                            <th>Validity</th>
                            <th class="text-end" style="width:140px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($uniqueNumbers as $key => $item)
                            <tr>
                                <td class="text-muted">{{ $key + 1 }}</td>
                                <td class="fw-semibold">{{ $item->unique_number }}</td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                        {{ $item->coin_value }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                        {{ $item->validity_type }}
                                    </span>
                                </td>
                                <td>
                                    @if($item->validity_type === 'Permanent')
                                        <span class="text-success fw-semibold">Permanent</span>
                                    @else
                                        {{ $item->validity ?? '-' }}
                                    @endif
                                </td>

                                <td class="text-end">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal"
                                            data-id="{{ $item->id }}"
                                            data-unique_number="{{ $item->unique_number }}"
                                            data-coin_value="{{ $item->coin_value }}"
                                            data-validity_type="{{ $item->validity_type }}"
                                            data-validity="{{ $item->validity }}">
                                         <i class="fa-solid fa-pen-to-square"></i>
                                    </button>

                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-id="{{ $item->id }}"
                                            data-name="{{ $item->unique_number }}">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        No unique numbers found.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

{{-- =========================
    CREATE MODAL
========================= --}}
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('unique-numbers.store') }}">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Create Unique Number</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Unique Number</label>
                    <input type="text" name="unique_number" class="form-control" required maxlength="30" value="{{ old('unique_number') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Coin Value</label>
                    <input type="number" name="coin_value" class="form-control" required min="0" value="{{ old('coin_value') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Validity Type</label>
                    <select name="validity_type" class="form-select" id="create_validity_type" required>
                        <option value="">Select</option>
                        <option value="Day">Day</option>
                        <option value="Month">Month</option>
                        <option value="Year">Year</option>
                        <option value="Permanent">Permanent</option>
                    </select>
                </div>

                <div class="mb-2" id="create_validity_wrap">
                    <label class="form-label">Validity</label>
                    <input type="text" name="validity" class="form-control" placeholder="Example: 7 (days), 1 (month), etc." value="{{ old('validity') }}">
                    <div class="form-text">Leave empty if Permanent.</div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

{{-- =========================
    EDIT MODAL
========================= --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" id="editForm">
            @csrf
            @method('PUT')

            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Unique Number</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Unique Number</label>
                    <input type="text" name="unique_number" id="edit_unique_number" class="form-control" required maxlength="30">
                </div>

                <div class="mb-3">
                    <label class="form-label">Coin Value</label>
                    <input type="number" name="coin_value" id="edit_coin_value" class="form-control" required min="0">
                </div>

                <div class="mb-3">
                    <label class="form-label">Validity Type</label>
                    <select name="validity_type" class="form-select" id="edit_validity_type" required>
                        <option value="Day">Day</option>
                
                        <option value="Month">Month</option>
                        <option value="Year">Year</option>
                        <option value="Permanent">Permanent</option>
                    </select>
                </div>

                <div class="mb-2" id="edit_validity_wrap">
                    <label class="form-label">Validity</label>
                    <input type="text" name="validity" id="edit_validity" class="form-control">
                    <div class="form-text">Leave empty if Permanent.</div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>

        </form>
    </div>
</div>

{{-- =========================
    DELETE MODAL
========================= --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" id="deleteForm">
            @csrf
            @method('DELETE')

            <div class="modal-header">
                <h5 class="modal-title fw-bold text-danger">Delete Unique Number</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                Are you sure you want to delete
                <span class="fw-bold" id="deleteName"></span>?
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Yes, Delete</button>
            </div>
        </form>
    </div>
</div>



<script>
document.addEventListener('DOMContentLoaded', function () {

    // Simple search
    const searchInput = document.getElementById('tableSearch');
    const rows = () => document.querySelectorAll('#dataTable tbody tr');

    searchInput?.addEventListener('keyup', function () {
        const q = this.value.toLowerCase();
        rows().forEach(r => {
            const text = r.innerText.toLowerCase();
            r.style.display = text.includes(q) ? '' : 'none';
        });
    });

    // Toggle validity input (Create)
    const createType = document.getElementById('create_validity_type');
    const createWrap = document.getElementById('create_validity_wrap');
    createType?.addEventListener('change', function () {
        if (this.value === 'Permanent') {
            createWrap.style.display = 'none';
            createWrap.querySelector('input').value = '';
        } else {
            createWrap.style.display = 'block';
        }
    });

    // Fill EDIT modal
    const editModal = document.getElementById('editModal');
    const editWrap  = document.getElementById('edit_validity_wrap');

    editModal?.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;

        const id = btn.getAttribute('data-id');
        const unique_number = btn.getAttribute('data-unique_number');
        const coin_value = btn.getAttribute('data-coin_value');
        const validity_type = btn.getAttribute('data-validity_type');
        const validity = btn.getAttribute('data-validity');

        // set action
        const form = document.getElementById('editForm');
        form.action = "{{ url('unique-numbers') }}/" + id;

        // set fields
        document.getElementById('edit_unique_number').value = unique_number ?? '';
        document.getElementById('edit_coin_value').value = coin_value ?? '';
        document.getElementById('edit_validity_type').value = validity_type ?? 'Day';
        document.getElementById('edit_validity').value = validity ?? '';

        // toggle validity
        if (validity_type === 'Permanent') {
            editWrap.style.display = 'none';
            document.getElementById('edit_validity').value = '';
        } else {
            editWrap.style.display = 'block';
        }
    });

    // Toggle validity input (Edit)
    const editType = document.getElementById('edit_validity_type');
    editType?.addEventListener('change', function () {
        if (this.value === 'Permanent') {
            editWrap.style.display = 'none';
            document.getElementById('edit_validity').value = '';
        } else {
            editWrap.style.display = 'block';
        }
    });

    // Fill DELETE modal
    const deleteModal = document.getElementById('deleteModal');
    deleteModal?.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;

        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');

        document.getElementById('deleteName').textContent = name ?? '';

        const form = document.getElementById('deleteForm');
        form.action = "{{ url('unique-numbers') }}/" + id;
    });

});
</script>
@endsection
