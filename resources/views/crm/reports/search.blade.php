<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-light">
            <tr>
                <th><input type="checkbox" id="select-all"></th>
                <th width="15%">Name</th>
                <th width="10%">Type</th>
                <th width="20%">Contact Info</th>
                <th width="15%">Status</th>
                <th width="15%">Follow Up Date</th>
                <th width="15%">Assign</th>
                <th width="10%">Created At</th>
                <th width="10%">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leads as $lead)
                <tr>
                    <td><input type="checkbox" class="lead-checkbox" name="lead_ids[]" value="{{ $lead->id }}"></td>
                    <td>
                        <a href="{{ route('leads.show', $lead->id) }}">
                            <span class="badge bg-primary bg-opacity-10 text-primary p-2">
                                <i class="fas fa-user me-1"></i> {{ $lead->name }}
                            </span>  
                        </a>
                    </td>
                    <td>
                        <span class="badge {{ $lead->type == 'buy' ? 'bg-success' : 'bg-info' }} bg-opacity-10 {{ $lead->type == 'buy' ? 'text-success' : 'text-info' }}">
                            {{ ucfirst($lead->type) }}
                        </span>
                    </td>
                    <td>
                        @if($lead->email)
                            <div><i class="fas fa-envelope me-1"></i> {{ $lead->email }}</div>
                        @endif
                        @if($lead->phone_number)
                            <div><i class="fas fa-phone me-1"></i> {{ $lead->phone_number }}</div>
                        @endif
                    </td>
                    <td>
                        <span class="badge" style="background-color: {{ $lead->status->color }}20; color: {{ $lead->status->color }};">
                            <i class="fas fa-tag me-1"></i> {{ $lead->status->name }}
                        </span>
                    </td>
                    <td>
                        @if($lead->follow_up)
                            <span class="badge bg-warning bg-opacity-10 text-warning">
                                <i class="fas fa-calendar me-1"></i> {{ \Carbon\Carbon::parse($lead->follow_up)->format('M d, Y') }}
                            </span>
                        @else
                            <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                Not set
                            </span>
                        @endif
                    </td>
                    <td>  

                            @forelse($lead->assignedUsers as $user)
                                 <div>
                                    ({{ $user->employee_no }})- {{ $user->name }}
                                    @if (!$loop->last)
                                        ,
                                    @endif
                                </div>
                            @empty
                                <div>Not yet assigned</div>
                            @endforelse
                    </td>
                    <td>{{ $lead->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('leads.edit', $lead->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>

                            <a href="{{ route('leads.show', $lead->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>

                            @hasrole('Super Admin')
                            <form action="{{ route('leads.destroy', $lead->id) }}" method="POST" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                            @endhasrole

                
                            <form action="{{ route('leads.archive', $lead->id) }}" method="POST" class="archive-form">
                                @csrf
                                
                                <button type="submit" class="btn btn-sm btn-outline-warning" title="Archive Lead">
                                    <i class="fas fa-archive"></i>
                                </button>
                            </form>
                          
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Pagination -->

<div class="d-flex justify-content-end mt-3">
    {{ $leads->links('pagination::bootstrap-5') }}
</div>



<script>
$(document).ready(function () {
    const leadStorageKey = 'selected_lead_ids';
    const exportRoute = "{{ route('leads.bulkAction') }}";
    const csrfToken = '{{ csrf_token() }}';

    console.log('🚀 Script initialized');

    // Initialize Select2 for the user select dropdown
    $('#assignUserSelect').select2({
        placeholder: "Select User(s)",
        allowClear: true,
    });

    // Clear storage on page navigation or filter changes
    clearStorageOnNavigation();

    // Load previously selected leads from LocalStorage
    loadSelectedLeadsFromStorage();

    // Handle "Select All"
    $('#select-all').on('change', function () {
        const isChecked = $(this).is(':checked');
        $('.lead-checkbox').prop('checked', isChecked);
        saveSelectedLeadsToStorage();
    });

    // Individual checkbox changes
    $(document).on('change', '.lead-checkbox', function () {
        saveSelectedLeadsToStorage();
        updateSelectAllCheckbox();
    });

    // Action dropdown logic
    $('select[name="action"]').on('change', function () {
        const selectedAction = $(this).val();
        $('#assignUserSelect').prop('disabled', selectedAction !== 'assign');
        if (selectedAction === 'assign') {
            $('#assignUserSelect').select2('enable');
        } else {
            $('#assignUserSelect').select2('disable');
        }
    });

    // Submit Form for Bulk Actions
    $('#bulkActionForm').on('submit', function (e) {
        e.preventDefault();

        const leadIds = JSON.parse(localStorage.getItem(leadStorageKey)) || [];
        const action = $('select[name="action"]').val();
        const assignIds = $('select[name="assign_ids[]"]').val();

        console.log('📋 Lead IDs from storage:', leadIds);
        console.log('🎯 Action:', action);
        console.log('👤 Assign IDs:', assignIds);

        // Validation
        if (leadIds.length === 0) {
            alert('Please select at least one lead.');
            return;
        }

        if (action === 'assign' && (!assignIds || assignIds.length === 0)) {
            alert('Please select at least one user to assign.');
            return;
        }

        // Export - use native form submit for file download
        if (action === 'export') {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = exportRoute;
            form.style.display = 'none';

            // CSRF Token
            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = csrfToken;
            form.appendChild(tokenInput);

            // Action
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = 'export';
            form.appendChild(actionInput);

            // lead_ids[]
            leadIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'lead_ids[]';
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
            
            // Clear storage after export
            cleanupAfterSuccess();
            return;
        }

        // AJAX for assign and other actions
        const requestData = {
            lead_ids: leadIds,
            action: action,
            assign_ids: assignIds,
            _token: csrfToken
        };

        $.ajax({
            url: exportRoute,
            method: "POST",
            data: requestData,
            success: function (response) {
                alert('Bulk action applied successfully.');
                cleanupAfterSuccess();
                location.reload();
            },
            error: function (xhr, status, error) {
                console.error('❌ AJAX Error:', error);
                let message = "An error occurred: " + error;
                if (xhr.responseJSON?.message) {
                    message = xhr.responseJSON.message;
                }
                alert(message);
            }
        });
    });

    // NEW: Clear storage on navigation or filter changes
    function clearStorageOnNavigation() {
        // Track current page state
        const currentPageState = {
            url: window.location.href,
            filters: getAppliedFilters()
        };
        
        const storedPageState = localStorage.getItem('current_page_state');
        
        // If page state changed, clear selections
        if (storedPageState !== JSON.stringify(currentPageState)) {
            localStorage.removeItem(leadStorageKey);
            console.log('🔄 Page state changed, cleared selections');
        }
        
        // Save current state
        localStorage.setItem('current_page_state', JSON.stringify(currentPageState));
    }

    // NEW: Get applied filters from URL or form
    function getAppliedFilters() {
        const urlParams = new URLSearchParams(window.location.search);
        return {
            search: urlParams.get('search') || '',
            status: urlParams.get('status') || '',
            page: urlParams.get('page') || '1',
            // Add other filter parameters here
        };
    }

    // Save selected leads to LocalStorage
    function saveSelectedLeadsToStorage() {
        const selected = $('.lead-checkbox:checked').map(function () {
            return this.value;
        }).get();
        localStorage.setItem(leadStorageKey, JSON.stringify(selected));
    }

    // Load selected leads from LocalStorage
    function loadSelectedLeadsFromStorage() {
        const storedData = localStorage.getItem(leadStorageKey);
        const selectedIds = JSON.parse(storedData) || [];
        
        // Only check boxes that exist on current page
        selectedIds.forEach(function(id) {
            const checkbox = $('.lead-checkbox[value="' + id + '"]');
            if (checkbox.length) {
                checkbox.prop('checked', true);
            }
        });
        
        updateSelectAllCheckbox();
    }

    // Update Select All checkbox state
    function updateSelectAllCheckbox() {
        const total = $('.lead-checkbox').length;
        const checked = $('.lead-checkbox:checked').length;
        $('#select-all').prop('checked', checked === total && total > 0);
        $('#select-all').prop('indeterminate', checked > 0 && checked < total);
    }

    // Cleanup function after success
    function cleanupAfterSuccess() {
        localStorage.removeItem(leadStorageKey);
        localStorage.removeItem('current_page_state');
        $('.lead-checkbox').prop('checked', false);
        $('#select-all').prop('checked', false);
        console.log('🗑️ Cleared lead IDs from storage and reset checkboxes');
    }

    // Clear storage when filter form is submitted
    $('form[method="GET"]').on('submit', function() {
        localStorage.removeItem(leadStorageKey);
        localStorage.removeItem('current_page_state');
        console.log('🔍 Filter applied, cleared selections');
    });

    // Clear storage when pagination links are clicked
    $(document).on('click', '.pagination a', function() {
        localStorage.removeItem(leadStorageKey);
        localStorage.removeItem('current_page_state');
        console.log('📄 Pagination clicked, cleared selections');
    });

    console.log('✅ Script loaded.');
});
</script>

{{--
<script>
   $(document).ready(function () {
    const leadStorageKey = 'selected_lead_ids';
    const exportRoute = "{{ route('leads.bulkAction') }}";
    const csrfToken = '{{ csrf_token() }}';

    console.log('🚀 Script initialized');

    // Initialize Select2 for the user select dropdown
    $('#assignUserSelect').select2({
        placeholder: "Select User(s)",
        allowClear: true, // Allow clearing selection
    });

    // Load previously selected leads from LocalStorage
    loadSelectedLeadsFromStorage();

    // Handle "Select All"
    $('#select-all').on('change', function () {
        const isChecked = $(this).is(':checked');
        $('.lead-checkbox').prop('checked', isChecked);
        saveSelectedLeadsToStorage();
    });

    // Individual checkbox changes
    $(document).on('change', '.lead-checkbox', function () {
        saveSelectedLeadsToStorage();
        updateSelectAllCheckbox();
    });

    // Action dropdown logic
    $('select[name="action"]').on('change', function () {
        const selectedAction = $(this).val();
        $('#assignUserSelect').prop('disabled', selectedAction !== 'assign');
        if (selectedAction === 'assign') {
            $('#assignUserSelect').select2('enable');
        } else {
            $('#assignUserSelect').select2('disable');
        }
    });

    // Submit Form for Bulk Actions
    $('#bulkActionForm').on('submit', function (e) {
        e.preventDefault();

        const leadIds = JSON.parse(localStorage.getItem(leadStorageKey)) || [];
        const action = $('select[name="action"]').val();
        const assignIds = $('select[name="assign_ids[]"]').val(); // Handle multiple user IDs

        console.log('📋 Lead IDs from storage:', leadIds);
        console.log('🎯 Action:', action);
        console.log('👤 Assign IDs:', assignIds);

        // Validation
        if (leadIds.length === 0) {
            alert('Please select at least one lead.');
            return;
        }

        if (action === 'assign' && (!assignIds || assignIds.length === 0)) {
            alert('Please select at least one user to assign.');
            return;
        }

        // Export - use native form submit for file download
        if (action === 'export') {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = exportRoute;
            form.style.display = 'none';

            // CSRF Token
            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = csrfToken;
            form.appendChild(tokenInput);

            // Action
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = 'export';
            form.appendChild(actionInput);

            // lead_ids[]
            leadIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'lead_ids[]';
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
            return;
        }

        // AJAX for assign and other actions
        const requestData = {
            lead_ids: leadIds,
            action: action,
            assign_ids: assignIds, // Send array of user IDs
            _token: csrfToken
        };

        $.ajax({
            url: exportRoute,
            method: "POST",
            data: requestData,
            success: function (response) {
                alert('Bulk action applied successfully.');
                cleanupAfterSuccess();
                location.reload();
            },
            error: function (xhr, status, error) {
                console.error('❌ AJAX Error:', error);
                let message = "An error occurred: " + error;
                if (xhr.responseJSON?.message) {
                    message = xhr.responseJSON.message;
                }
                alert(message);
            }
        });
    });

    // Save selected leads to LocalStorage
    function saveSelectedLeadsToStorage() {
        const selected = $('.lead-checkbox:checked').map(function () {
            return this.value;
        }).get();
        localStorage.setItem(leadStorageKey, JSON.stringify(selected));
    }

    // Load selected leads from LocalStorage after table content is updated
    function loadSelectedLeadsFromStorage() {
        const storedData = localStorage.getItem(leadStorageKey);
        const selectedIds = JSON.parse(storedData) || [];
        selectedIds.forEach(function(id) {
            $('.lead-checkbox[value="' + id + '"]').prop('checked', true);
        });
        updateSelectAllCheckbox();
    }

    // Update Select All checkbox state
    function updateSelectAllCheckbox() {
        const total = $('.lead-checkbox').length;
        const checked = $('.lead-checkbox:checked').length;
        $('#select-all').prop('checked', checked === total);
        $('#select-all').prop('indeterminate', checked > 0 && checked < total);
    }

    // Cleanup function after success
    function cleanupAfterSuccess() {
        localStorage.removeItem(leadStorageKey);
        $('.lead-checkbox').prop('checked', false);
        $('#select-all').prop('checked', false);
        console.log('🗑️ Cleared lead IDs from storage and reset checkboxes');
    }

    console.log('✅ Script loaded.');
});

</script>

--}}


{{--
<script>
    $(document).ready(function () {
    const leadStorageKey = 'selected_lead_ids';
    const exportRoute = "{{ route('leads.bulkAction') }}";
    const csrfToken = '{{ csrf_token() }}';

    console.log('🚀 Script initialized');

    // Load previously selected leads from LocalStorage
    loadSelectedLeadsFromStorage();

    // Handle "Select All"
    $('#select-all').on('change', function () {
        const isChecked = $(this).is(':checked');
        $('.lead-checkbox').prop('checked', isChecked);
        saveSelectedLeadsToStorage();
    });

    // Individual checkbox changes
    $(document).on('change', '.lead-checkbox', function () {
        saveSelectedLeadsToStorage();
        updateSelectAllCheckbox();
    });

    // Action dropdown logic
    $('select[name="action"]').on('change', function () {
        const selectedAction = $(this).val();
        $('#assignUserSelect').prop('disabled', selectedAction !== 'assign');
    });

    // Submit Form for Bulk Actions
    $('#bulkActionForm').on('submit', function (e) {
        e.preventDefault();

        const leadIds = JSON.parse(localStorage.getItem(leadStorageKey)) || [];
        const action = $('select[name="action"]').val();
        const assignId = $('select[name="assign_id"]').val();

        console.log('📋 Lead IDs from storage:', leadIds);
        console.log('🎯 Action:', action);
        console.log('👤 Assign ID:', assignId);

        // Validation
        if (leadIds.length === 0) {
            alert('Please select at least one lead.');
            return;
        }

        if (action === 'assign' && !assignId) {
            alert('Please select a user to assign.');
            return;
        }

        // Export - use native form submit for file download
        if (action === 'export') {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = exportRoute;
            form.style.display = 'none';

            // CSRF Token
            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = csrfToken;
            form.appendChild(tokenInput);

            // Action
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = 'export';
            form.appendChild(actionInput);

            // lead_ids[]
            leadIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'lead_ids[]';
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();

            // Cleanup after export form submission
            //cleanupAfterSuccess();
            return;
        }

        // AJAX for assign and other actions
        const requestData = {
            lead_ids: leadIds,
            action: action,
            assign_id: assignId,
            _token: csrfToken
        };

        $.ajax({
            url: exportRoute,
            method: "POST",
            data: requestData,
            success: function (response) {
                alert('Bulk action applied successfully.');
                
                // Cleanup after successful AJAX response
                cleanupAfterSuccess();
                
                location.reload();
            },
            error: function (xhr, status, error) {
                console.error('❌ AJAX Error:', error);
                let message = "An error occurred: " + error;
                if (xhr.responseJSON?.message) {
                    message = xhr.responseJSON.message;
                }
                alert(message);
            }
        });
    });

    // Efficient success message and reload function
    function showSuccessAndReload(message) {
        // Option 1: Use a non-blocking notification (recommended)
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification(message);
            setTimeout(() => location.reload(), 500);
        } else {
            // Option 2: Use a custom modal/toast instead of alert
            showCustomNotification(message, () => {
                location.reload();
            });
        }
    }

    // Custom notification function (fallback)
    function showCustomNotification(message, callback) {
        // Create a simple toast notification
        const toast = $(`
            <div id="success-toast" style="
                position: fixed; 
                top: 20px; 
                right: 20px; 
                background: #28a745; 
                color: white; 
                padding: 15px 20px; 
                border-radius: 5px; 
                z-index: 9999;
                font-weight: bold;
                box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            ">
                ${message}
                <button onclick="$(this).parent().remove(); if(typeof arguments[0] === 'function') arguments[0]();" 
                        style="margin-left: 10px; background: none; border: 1px solid white; color: white; padding: 2px 8px; cursor: pointer;">
                    OK
                </button>
            </div>
        `);
        
        $('body').append(toast);
        
        // Auto-remove after 3 seconds and reload
        setTimeout(() => {
            toast.remove();
            if (callback) callback();
        }, 3000);
        
        // Manual OK button click
        toast.find('button').on('click', function() {
            toast.remove();
            if (callback) callback();
        });
    }

    // Centralized cleanup function
    function cleanupAfterSuccess() {
        localStorage.removeItem(leadStorageKey);
        $('.lead-checkbox').prop('checked', false);
        $('#select-all').prop('checked', false);
        console.log('🗑️ Cleared lead IDs from storage and reset checkboxes');
    }

    // Save selected leads to LocalStorage
    function saveSelectedLeadsToStorage() {
        const selected = $('.lead-checkbox:checked').map(function () {
            return this.value;
        }).get();
        localStorage.setItem(leadStorageKey, JSON.stringify(selected));
    }

    // Load selected leads from LocalStorage after table content is updated
    function loadSelectedLeadsFromStorage() {
        const storedData = localStorage.getItem(leadStorageKey);
        const selectedIds = JSON.parse(storedData) || [];
        selectedIds.forEach(function(id) {
            $('.lead-checkbox[value="' + id + '"]').prop('checked', true);
        });
        updateSelectAllCheckbox();
    }

    // Update Select All checkbox state
    function updateSelectAllCheckbox() {
        const total = $('.lead-checkbox').length;
        const checked = $('.lead-checkbox:checked').length;
        $('#select-all').prop('checked', checked === total);
        $('#select-all').prop('indeterminate', checked > 0 && checked < total);
    }

    // Rebind events on table content update (filter, pagination, etc.)
    $(document).on('ajaxComplete', function () {
        loadSelectedLeadsFromStorage();
    });

    console.log('✅ Script loaded.');
});
</script>

--}}