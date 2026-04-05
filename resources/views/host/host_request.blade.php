@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-3">
        <h4 class="fw-semibold mb-1">Host Applications</h4>
        <p class="text-muted mb-0">Review and manage host applications</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">

            <!-- Tabs + per page -->
            <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">

                <ul class="nav nav-pills gap-2 host-tabs">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Pending</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Approved</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Rejected</a>
                    </li>
                </ul>

                <select class="form-select form-select-sm w-auto">
                    <option>10</option>
                    <option>25</option>
                    <option>50</option>
                </select>
            </div>

            <!-- Empty table -->
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th class="ps-4">User</th>
                            <th>Agency</th>
                            <th>Status</th>
                            <th>Application Date</th>
                            <th class="pe-4">Review Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                No applications found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div class="d-flex justify-content-between align-items-center px-4 py-3 border-top">
                <small class="text-muted">Showing 0 to 0 of 0 entries</small>

                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled"><a class="page-link" href="#">«</a></li>
                    <li class="page-item disabled"><a class="page-link" href="#">‹</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item disabled"><a class="page-link" href="#">›</a></li>
                    <li class="page-item disabled"><a class="page-link" href="#">»</a></li>
                </ul>
            </div>

        </div>
    </div>
</div>

<!-- Simple tabs JS -->
<script>
    document.querySelectorAll('.host-tabs .nav-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            document.querySelectorAll('.host-tabs .nav-link').forEach(x => x.classList.remove('active'));
            link.classList.add('active');
        });
    });
</script>

<!-- Minimal CSS: only fixes active text visibility, keeps theme colors (dark mode safe) -->
<style>
    .host-tabs .nav-link.active{
        color: var(--bs-white) !important;
    }
</style>
@endsection
