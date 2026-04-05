@extends('layouts.admin')

@section('title', 'Elements')

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex justify-content-between align-items-center my-3">
        <h4 class="mb-0">Elements</h4>

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
            + Add Element
        </button>
    </div>



    {{-- Search (optional) --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('elements.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label mb-1">Search by Title</label>
                    <input type="text" name="title" value="{{ request('title') }}" class="form-control" placeholder="Type title...">
                </div>
                <div class="col-md-3">
                    <button class="btn btn-secondary">Search</button>
                    <a href="{{ route('elements.index') }}" class="btn btn-light">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Title</th>
                            <th>Animation</th>
                            <th>Sound</th>
                            <th width="170">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($elements as $index => $el)
                        <tr>
                            <td>{{ ($elements->currentPage() - 1) * $elements->perPage() + $index + 1 }}</td>
                            <td class="fw-semibold">{{ $el->title ?? '-' }}</td>
                            <td>
                                @if($el->animation)
                                    <a href="{{ asset($el->animation) }}" target="_blank">View / Download</a>
                                    <div class="small text-muted">{{ $el->animation }}</div>
                                @else
                                    <span class="text-muted">No animation</span>
                                @endif
                            </td>
                            <td>
                                @if($el->sound)
                                    <a href="{{ asset($el->sound) }}" target="_blank">Listen / Download</a>
                                    <div class="small text-muted">{{ $el->sound }}</div>
                                @else
                                    <span class="text-muted">No sound</span>
                                @endif
                            </td>
                            <td>
                                <button
                                    class="btn btn-sm btn-info text-white"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal"
                                    data-id="{{ $el->id }}"
                                    data-title="{{ $el->title ?? '' }}"
                                    data-animation="{{ $el->animation ? asset($el->animation) : '' }}"
                                    data-sound="{{ $el->sound ? asset($el->sound) : '' }}"
                                >
                                    Edit
                                </button>

                                <button
                                    class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    data-id="{{ $el->id }}"
                                    data-title="{{ $el->title ?? '' }}"
                                >
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No elements found.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $elements->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>

{{-- CREATE MODAL --}}
<div class="modal fade" id="createModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form class="modal-content" action="{{ route('elements.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Add Element</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Title</label>
          <input name="title" class="form-control" maxlength="40" placeholder="Optional title">
        </div>

        <div class="mb-3">
          <label class="form-label">Animation File</label>
          <input type="file" name="animation" class="form-control">
          <small class="text-muted">Any file type allowed (you can restrict later)</small>
        </div>

        <div class="mb-3">
          <label class="form-label">Sound File</label>
          <input type="file" name="sound" class="form-control">
          <small class="text-muted">Any file type allowed (you can restrict later)</small>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

{{-- EDIT MODAL --}}
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    {{-- Using POST route like you defined: Route::post('/admin/payment-methods/{paymentMethod}', update...) --}}
    {{-- For resource route it will be PUT/PATCH. But we can still do POST + @method('PUT') --}}
    <form class="modal-content" id="editForm" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="modal-header">
        <h5 class="modal-title">Edit Element</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Title</label>
          <input name="title" id="editTitle" class="form-control" maxlength="40" placeholder="Optional title">
        </div>

        <div class="mb-3">
          <label class="form-label">Animation File</label>
          <div class="mb-2">
            <a id="editAnimationLink" href="#" target="_blank" style="display:none;">View current animation</a>
          </div>
          <input type="file" name="animation" class="form-control">
          <small class="text-muted">Leave empty to keep old animation</small>
        </div>

        <div class="mb-3">
          <label class="form-label">Sound File</label>
          <div class="mb-2">
            <a id="editSoundLink" href="#" target="_blank" style="display:none;">Listen current sound</a>
          </div>
          <input type="file" name="sound" class="form-control">
          <small class="text-muted">Leave empty to keep old sound</small>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>

{{-- DELETE MODAL --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" id="deleteForm" method="POST">
      @csrf
      @method('DELETE')

      <div class="modal-header">
        <h5 class="modal-title">Delete Element</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p class="mb-0">Are you sure you want to delete <b id="deleteTitle"></b>?</p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger">Delete</button>
      </div>
    </form>
  </div>
</div>

{{-- JS: populate edit/delete modals --}}
<script>
const editModal = document.getElementById('editModal');
editModal.addEventListener('show.bs.modal', function (event) {
    const btn = event.relatedTarget;

    const id = btn.getAttribute('data-id');
    const title = btn.getAttribute('data-title') || '';
    const animation = btn.getAttribute('data-animation') || '';
    const sound = btn.getAttribute('data-sound') || '';

    // resource route default: /elements/{id}
    document.getElementById('editForm').action = "{{ url('elements') }}/" + id;

    document.getElementById('editTitle').value = title;

    const aLink = document.getElementById('editAnimationLink');
    if (animation) {
        aLink.href = animation;
        aLink.style.display = 'inline-block';
    } else {
        aLink.href = '#';
        aLink.style.display = 'none';
    }

    const sLink = document.getElementById('editSoundLink');
    if (sound) {
        sLink.href = sound;
        sLink.style.display = 'inline-block';
    } else {
        sLink.href = '#';
        sLink.style.display = 'none';
    }
});

const deleteModal = document.getElementById('deleteModal');
deleteModal.addEventListener('show.bs.modal', function (event) {
    const btn = event.relatedTarget;

    const id = btn.getAttribute('data-id');
    const title = btn.getAttribute('data-title') || 'this item';

    document.getElementById('deleteTitle').innerText = title;
    document.getElementById('deleteForm').action = "{{ url('elements') }}/" + id;
});
</script>
@endsection
