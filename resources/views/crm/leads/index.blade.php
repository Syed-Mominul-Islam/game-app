@extends('layouts.admin')

@section('content')


    <style>
        .form-section {
            background-color: #f8f9fc;
            border-radius: 0.35rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 3px solid #4e73df;
        }
        .form-section h6 {
            color: #4e73df;
            margin-bottom: 1rem;
        }
        .required-field::after {
            content: "*";
            color: #e74a3b;
            margin-left: 4px;
        }
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #e3e6f0;
        }
        .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
        }
        .btn-primary:hover {
            background-color: #2e59d9;
            border-color: #2e59d9;
        }
        .result-card {
            border-left: 3px solid #4e73df;
            transition: transform 0.2s;
        }
        .result-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .status-badge {
            font-size: 0.85rem;
            padding: 0.35rem 0.65rem;
        }
        .pagination .page-item.active .page-link {
            background-color: #4e73df;
            border-color: #4e73df;
        }
        .pagination .page-link {
            color: #4e73df;
        }
        .table th {
            border-top: none;
            font-weight: 600;
            color: #6e707e;
        }
        .lead-status {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 5px;
        }
        .status-new { background-color: #4e73df; }
        .status-contacted { background-color: #36b9cc; }
        .status-qualified { background-color: #1cc88a; }
        .status-proposal { background-color: #f6c23e; }
        .status-negotiation { background-color: #ff9f43; }
        .status-closed { background-color: #e74a3b; }
    </style>


    <!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mt-4">
                <i class="fas fa-users me-2"></i>Lead Management
            </h2>
            <a href="{{ route('leads.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Create Lead
            </a>
        </div>

            <div class="card shadow-sm mb-4">
<!--             <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-search me-1"></i> Search Filters
                </h5>
            </div> -->
            <div class="card-body">
                <form id="reportForm">
                    <!-- Basic Filters Section -->
                    <div class="form-section mb-4">
                        <h6><i class="fas fa-filter me-1"></i> Filters</h6>
                        <div class="row">
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="leadSearch" class="form-label">Name or Phone</label>
                                    <input type="text" id="leadSearch" name="phone_number" class="form-control" placeholder="Search leads...">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Stage</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="">All Stage</option>
                                        @foreach($statuses as $status)
                                            <option value="{{ $status->id }}" {{ request('status') == $status->id ? 'selected' : '' }}>
                                                {{ $status->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            @hasrole('Sales')
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label for="user_id" class="form-label">Assigned To</label>
                                        <select class="form-control" id="user_id" name="user_id">
                                            <option value="{{ auth()->user()->id }}">
                                                {{ auth()->user()->name }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            @else
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label for="user_id" class="form-label">Assigned To</label>
                                        <select class="form-control" id="user_id" name="user_id">
                                            <option value="">All Users</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endhasrole



                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">Follow-Up From</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">Follow-Up To</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date') }}">
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="mb-3">
                                    <label for="sort" class="form-label">Sort</label>
                                    <select id="sort" class="form-select" name="sort">
                                        <option value="created_at|desc">Newest</option>
                                        <option value="created_at|asc">Oldest</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="mb-3">
                                    <label for="leadType" class="form-label">Type</label>
                                    <select id="leadType" class="form-select" name="type">
                                        <option value="">Type</option>
                                        <option value="sale">Sale</option>
                                        <option value="buy">Buy</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="budgetRange" class="form-label">Budget Range</label>
                                        <div class="d-flex align-items-center">
                                            <input type="number" class="form-control" id="minBudget" name="min_budget" placeholder="Min" value="{{ request('min_budget') }}">
                                            <span class="mx-2">to</span>
                                            <input type="number" class="form-control" id="maxBudget" name="max_budget" placeholder="Max" value="{{ request('max_budget') }}">
                                        </div>
                                    </div>
                                </div>

          
                                <!-- Source Filter -->
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="source_id" class="form-label">Source</label>
                                        <div class="d-flex align-items-center">
                                            <select name="source_id" class="form-control">
                                                <option value="">Select Source</option>
                                                @foreach($sources as $source)
                                                    <option value="{{ $source->id }}" {{ request('source_id') == $source->id ? 'selected' : '' }}>
                                                        {{ $source->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Project Filter -->
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="project_id" class="form-label">Project</label>
                                        <div class="d-flex align-items-center">
                                            <select name="project_id" class="form-control">
                                                <option value="">Select Project</option>
                                                @foreach($projects as $project)
                                                    <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                                        {{ $project->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                           

                            </div>

                            <div class="col-md-1">
                                <div class="mb-3">
                                    <label for="perPage" class="form-label">Per page</label>
                                    <select id="perPage" class="form-select" name="per_page" onchange="this.form.submit()">
                                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                        <option value="200" {{ request('per_page') == 200 ? 'selected' : '' }}>200</option>
                                        <option value="500" {{ request('per_page') == 500 ? 'selected' : '' }}>500</option>
                                        <option value="1000" {{ request('per_page') == 1000 ? 'selected' : '' }}>1000</option>
                                        <option value="2000" {{ request('per_page') == 2000 ? 'selected' : '' }}>2000</option>
                                        <option value="3000" {{ request('per_page') == 3000 ? 'selected' : '' }}>3000</option>
                                        <option value="4000" {{ request('per_page') == 4000 ? 'selected' : '' }}>4000</option>
                                        <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>All</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a type="button" class="btn btn-outline-secondary" href="{{route('leads.index')}}" id="resetBtn-">
                            <i class="fas fa-redo me-1"></i> Reset Filters
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i> Search
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-1"></i> Leads List
                </h5>
                <form method="POST" action="{{route('leads.bulkAction')}}" id="bulkActionForm">
                    @csrf
                    <div class="d-flex align-items-center gap-2">
                        <select name="action" class="form-select form-select-sm" required style="width: 180px;">
                            <option value="">Select Action</option>
                            <option value="export">Export to Excel</option>
                            <option value="assign">Assign to User</option>
                        </select>
                        
                       <select name="assign_ids[]" class="form-select form-select-sm" style="width: 180px;" id="assignUserSelect" multiple disabled>
                            <option value="">Select User(s)</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->employee_no }})</option>
                            @endforeach
                        </select>
                      


                        <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                    </div>
                </form>

            </div>
            <div class="card-body">

                <!-- Result Section -->
                <div id="results" class="mt-4">
                    <!-- AJAX results will appear here -->
                    @include('crm.reports.search', ['leads' => $leads])
                </div>
               
                </div>

          
            </div>
        </div>
    </div>




<script>
    $(document).ready(function() {
        // Handle form submission via AJAX
        $('#reportForm').on('submit', function(e) {
            e.preventDefault(); // Prevent form from reloading the page

            var formData = $(this).serialize(); // Serialize the form data

            $.ajax({
                url: "{{ route('leads.index') }}",  // Your route to the controller
                method: "GET",  // GET method for AJAX request
                data: formData,  // Send form data
                success: function(response) {
                    $('#results').html(response);  // Update the results section with the response
                },
                error: function(xhr, status, error) {
                    alert("An error occurred: " + error);  // Handle error
                }
            });
        });

        // Handle reset button
        $('#resetBtn').on('click', function() {
            $('#reportForm')[0].reset();  // Reset the form
            $('#results').empty();  // Clear results
        });
    });
</script>


{{--
<script>

    
$(document).ready(function () {
    const $form = $('#reportForm');

    // Refill form inputs from query string on page load
    const urlParams = new URLSearchParams(window.location.search);
    for (const [key, value] of urlParams.entries()) {
        $form.find(`[name="${key}"]`).val(value);
    }

    // Handle form submission via AJAX
    $form.on('submit', function (e) {
        e.preventDefault();

        const formData = $form.serialize();

        // Update the URL with query string
        const newUrl = `${window.location.pathname}?${formData}`;
        history.pushState(null, '', newUrl);

        // Perform AJAX request
        $.ajax({
            url: "{{ route('leads.index') }}",
            method: "GET",
            data: formData,
            success: function (response) {
                $('#results').html(response);
            },
            error: function (xhr, status, error) {
                alert("An error occurred: " + error);
            }
        });
    });

    // Handle reset button
    $('#resetBtn-').on('click', function () {
        $form[0].reset(); // Reset form
        history.pushState(null, '', window.location.pathname); // Remove query string
        $('#results').empty(); // Clear results
    });

    // Automatically trigger the search if filters are present in the URL
    if (window.location.search.length > 0) {
        $form.trigger('submit');
    }
});



 
</script>
--}}


@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Search functionality
        $('#leadSearch').on('keyup', function() {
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