@extends('layouts.admin')

@section('content')


<!-- Include the intl-tel-input CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css">

<!-- Include the intl-tel-input JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/inputmask/5.0.7/inputmask.min.js"></script>


@if ($errors->has('phone_number'))
    <script>
        toastr.error(`{!! $errors->first('phone_number') !!}`, "Duplicate Phone");
    </script>
@endif

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mt-4">
            <i class="fas fa-plus-circle me-2"></i>Create Lead
        </h2>
        <a href="{{ route('leads.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Leads
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-user-plus me-1"></i> Lead Information
            </h5>
        </div>
        <div class="card-body">
            <form id="leadForm" action="{{ route('leads.store') }}" method="POST">
                @csrf
                
                <!-- Basic Information Section -->
                <div class="form-section mb-4">
                    <h6><i class="fas fa-info-circle me-1"></i> Basic Information</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label required-field">Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="phone_number" class="form-label required-field">Phone Number</label>
                                <div class="input-group">
                                    <input type="tel" name="phone_number" id="phone_number" class="form-control @error('phone_number') is-invalid @enderror" value="{{ old('phone_number') }}" required  pattern="[\+0-9]*" title="Please enter a valid phone number with digits (0-9) and an optional plus sign (+).">

                                    @error('phone_number')
                                        <div class="invalid-feedback">{!! $message !!}</div>
                                    @enderror

          

                                    <span id="countryCodeError" class="text-danger"></span>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="optional_phone_number" class="form-label ">Optional Phone Number</label>
                                <div class="input-group">
                                    <input type="tel" name="optional_phone_number" id="optional_phone_number" class="form-control @error('optional_phone_number') is-invalid @enderror" value="{{ old('optional_phone_number') }}" >

                                    @error('optional_phone_number')
                                        <div class="invalid-feedback">{!! $message !!}</div>
                                    @enderror

          

                                    <span id="countryCodeError" class="text-danger"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden field for country code (used for validation) -->
                        <input type="hidden" name="country_code" id="country_code" value="">


                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="type" class="form-label required-field">Type</label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required aria-label="Default select example">
                                    <option value="">Select Type</option>
                                    <option value="sale" {{ old('type') == 'sale' ? 'selected' : '' }}>Sale</option>
                                    <option value="buy" {{ old('type') == 'buy' ? 'selected' : '' }}>Buy</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="occupation" class="form-label ">Occupation</label>
                                <input type="text" class="form-control @error('occupation') is-invalid @enderror" id="occupation" name="occupation" value="{{ old('occupation') }}">
                                @error('occupation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="budget" class="form-label">Budget</label>
                                <input type="number" step="0.01" class="form-control @error('budget') is-invalid @enderror" id="budget" name="budget" value="{{ old('budget') }}">
                                @error('budget')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label ">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2">{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mt-3">
                       @if(auth()->user()->hasRole(['Super Admin', 'Manager', 'IT']))
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="occupation" class="form-label ">Assign To</label>
                                   <select class="form-select select2 @error('assign_id') is-invalid @enderror"  
                                            name="assign_id" id="assign_id" required aria-label="Default select example">
                                        <option value="">Select Staff</option>
                                        @foreach($staffs as $staff)
                                            <option value="{{ $staff->id }}" {{ old('assign_id') == $staff->id ? 'selected' : '' }}>
                                                {{ $staff->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('occupation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="source_ids" class="form-label">Lead Source</label>
                                <select class="form-control select2 @error('source_ids') is-invalid @enderror" 
                                        id="source_ids" name="source_ids[]" multiple>
                                    @foreach($sources as $source)
                                        <option value="{{ $source->id }}" 
                                            {{ in_array($source->id, old('source_ids', [])) ? 'selected' : '' }}>
                                            {{ $source->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('source_ids')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="project_id" class="form-label">Project</label>
                                    <select class="form-control select2 @error('project_ids') is-invalid @enderror" 
                                            id="project_ids" name="project_ids[]" multiple>
                                        @foreach($projects as $project)
                                            <option value="{{ $project->id }}" 
                                                    {{ in_array($project->id, old('project_ids', [])) ? 'selected' : '' }}>
                                                {{ $project->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('project_ids')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                    </div>
                </div>

                <!-- Tab Navigation -->
                <ul class="nav nav-tabs" id="leadTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="buy-tab" data-bs-toggle="tab" data-bs-target="#buy" type="button" role="tab" aria-controls="buy" aria-selected="false">Buy Information</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="sale-tab" data-bs-toggle="tab" data-bs-target="#sale" type="button" role="tab" aria-controls="sale" aria-selected="false">Sale Information</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="additional-tab" data-bs-toggle="tab" data-bs-target="#additional" type="button" role="tab" aria-controls="additional" aria-selected="true">Additional Information</button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content" id="leadTabContent">
                    <!-- Buy Information Tab -->
                    <div class="tab-pane fade" id="buy" role="tabpanel" aria-labelledby="buy-tab">
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="land" class="form-label">Land Area (Decimal)</label>
                                    <input type="number" step="0.01" class="form-control @error('land') is-invalid @enderror" id="land" name="land" value="{{ old('land') }}">
                                    @error('land')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mouza" class="form-label">Mouza</label>
                                    <input type="text" class="form-control @error('mouza') is-invalid @enderror" id="mouza" name="mouza" value="{{ old('mouza') }}">
                                    @error('mouza')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="possession" class="form-label">Possession</label>
                                    <select class="form-control @error('possession') is-invalid @enderror" id="possession" name="possession">
                                        <option value="">Select Option</option>
                                        <option value="yes" {{ old('possession') == 'yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="no" {{ old('possession') == 'no' ? 'selected' : '' }}>No</option>
                                    </select>
                                    @error('possession')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="case" class="form-label">Case</label>
                                    <select class="form-control @error('case') is-invalid @enderror" id="case" name="case">
                                        <option value="">Select Option</option>
                                        <option value="yes" {{ old('case') == 'yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="no" {{ old('case') == 'no' ? 'selected' : '' }}>No</option>
                                    </select>
                                    @error('case')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="khatians" class="form-label">Khatian Details</label>
                            <textarea class="form-control @error('khatians') is-invalid @enderror" id="khatians" name="khatians" rows="2" placeholder="CS, RS, BS/BRS, DP, Mutation, DCR, Land Tax">{{ old('khatians') }}</textarea>
                            @error('khatians')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="deed_type" class="form-label">Deed Type</label>
                                    <select class="form-control @error('deed_type') is-invalid @enderror" id="deed_type" name="deed_type">
                                        <option value="">Select Type</option>
                                        <option value="deed" {{ old('deed_type') == 'deed' ? 'selected' : '' }}>Deed</option>
                                        <option value="vaya deed" {{ old('deed_type') == 'vaya deed' ? 'selected' : '' }}>Vaya Deed</option>
                                    </select>
                                    @error('deed_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="nid" class="form-label">NID Number</label>
                                    <input type="text" class="form-control @error('nid') is-invalid @enderror" id="nid" name="nid" value="{{ old('nid') }}">
                                    @error('nid')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="media" class="form-label">Media</label>
                                    <input type="text" class="form-control @error('media') is-invalid @enderror" id="media" name="media" value="{{ old('media') }}">
                                    @error('media')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                           
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="demarcation_north" class="form-label">Demarcation - North</label>
                                    <input type="text" class="form-control @error('demarcation_north') is-invalid @enderror" id="demarcation_north" name="demarcation_north" value="{{ old('demarcation_north') }}">
                                    @error('demarcation_north')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="demarcation_south" class="form-label">Demarcation - South</label>
                                    <input type="text" class="form-control @error('demarcation_south') is-invalid @enderror" id="demarcation_south" name="demarcation_south" value="{{ old('demarcation_south') }}">
                                    @error('demarcation_south')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="demarcation_east" class="form-label">Demarcation - East</label>
                                    <input type="text" class="form-control @error('demarcation_east') is-invalid @enderror" id="demarcation_east" name="demarcation_east" value="{{ old('demarcation_east') }}">
                                    @error('demarcation_east')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="demarcation_west" class="form-label">Demarcation - West</label>
                                    <input type="text" class="form-control @error('demarcation_west') is-invalid @enderror" id="demarcation_west" name="demarcation_west" value="{{ old('demarcation_west') }}">
                                    @error('demarcation_west')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sale Information Tab -->
                    <div class="tab-pane fade" id="sale" role="tabpanel" aria-labelledby="sale-tab">

                    </div>

                    <!-- Additional Information Tab -->
                    <div class="tab-pane fade show active" id="additional" role="tabpanel" aria-labelledby="additional-tab">
                        <div class="row mt-3">
                            
                            

                        </div>
                        
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Create Lead
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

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
    .tab-content {
        padding: 1.5rem 0;
    }
    .nav-tabs .nav-link {
        color: #6e707e;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
    }
    .nav-tabs .nav-link.active {
        color: #4e73df;
        border-bottom: 3px solid #4e73df;
        background-color: transparent;
        border-top: none;
        border-left: none;
        border-right: none;
    }
    .conditional-tab {
        display: none;
    }
</style>



<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const saleTab = document.getElementById('sale-tab');
    const buyTab = document.getElementById('buy-tab');
    const additionalTab = document.getElementById('additional-tab');
    
    // Store previous selection to track changes
    let previousType = typeSelect.value;
    
    // Function to clear form fields in a specific tab
    function clearTabFields(tabId) {
        const tabPane = document.getElementById(tabId);
        if (tabPane) {
            console.log('Clearing fields in tab:', tabId);
            
            // Clear all input fields
            const inputs = tabPane.querySelectorAll('input[type="text"], input[type="number"], input[type="email"], input[type="tel"]');
            inputs.forEach(input => {
                input.value = '';
                console.log('Cleared input:', input.name);
            });
            
            // Clear all textarea fields
            const textareas = tabPane.querySelectorAll('textarea');
            textareas.forEach(textarea => {
                textarea.value = '';
                console.log('Cleared textarea:', textarea.name);
            });
            
            // Reset all select fields to their default option
            const selects = tabPane.querySelectorAll('select');
            selects.forEach(select => {
                select.selectedIndex = 0;
                console.log('Reset select:', select.name);
            });
            
            // Remove validation error classes
            const errorFields = tabPane.querySelectorAll('.is-invalid');
            errorFields.forEach(field => {
                field.classList.remove('is-invalid');
            });
            
            // Hide error messages
            const errorMessages = tabPane.querySelectorAll('.invalid-feedback');
            errorMessages.forEach(message => {
                message.style.display = 'none';
            });
        }
    }
    
    // Function to check if tab has filled fields
    function hasFilledFields(tabId) {
        const tabPane = document.getElementById(tabId);
        if (!tabPane) return false;
        
        const inputs = tabPane.querySelectorAll('input[type="text"], input[type="number"], input[type="email"], input[type="tel"], textarea');
        
        for (let input of inputs) {
            if (input.value.trim() !== '') {
                return true;
            }
        }
        
        const selects = tabPane.querySelectorAll('select');
        for (let select of selects) {
            if (select.selectedIndex > 0) {
                return true;
            }
        }
        
        return false;
    }
    
    // Function to activate a tab using Bootstrap's Tab API
    function activateTab(tabElement) {
        // Use Bootstrap's Tab constructor to properly activate the tab
        const tabInstance = new bootstrap.Tab(tabElement);
        tabInstance.show();
    }
    
    // Function to show/hide tabs and clear fields based on lead type
    function updateTabs() {
        const selectedType = typeSelect.value;
        console.log('Updating tabs for type:', selectedType);
        
        if (selectedType === 'sale') {
            // Show sale tab, hide buy tab
            saleTab.parentElement.style.display = 'block';
            buyTab.parentElement.style.display = 'none';
            
            // Clear buy tab fields if switching from buy
            if (previousType === 'buy') {
                clearTabFields('buy');
            }
            
            // If buy tab was active, switch to sale tab
            if (buyTab.classList.contains('active')) {
                activateTab(saleTab);
            }
            
        } else if (selectedType === 'buy') {
            // Show buy tab, hide sale tab
            buyTab.parentElement.style.display = 'block';
            saleTab.parentElement.style.display = 'none';
            
            // Clear sale tab fields if switching from sale
            if (previousType === 'sale') {
                clearTabFields('sale');
            }
            
            // If sale tab was active, switch to buy tab
            if (saleTab.classList.contains('active')) {
                activateTab(buyTab);
            }
            
        } else {
            // If no type selected, hide both tabs
            saleTab.parentElement.style.display = 'none';
            buyTab.parentElement.style.display = 'none';
            
            // Clear both tab fields
            clearTabFields('sale');
            clearTabFields('buy');
            
            // If either sale or buy tab is active, switch to additional tab
            if (saleTab.classList.contains('active') || buyTab.classList.contains('active')) {
                activateTab(additionalTab);
            }
        }
        
        // Update previous type
        previousType = selectedType;
    }
    
    // Alternative method without Bootstrap Tab API (in case Bootstrap 5 syntax is different)
    function activateTabManual(tabElement, contentId) {
        // Remove active from all tabs
        document.querySelectorAll('.nav-link').forEach(tab => {
            tab.classList.remove('active');
            tab.setAttribute('aria-selected', 'false');
        });
        
        // Remove active from all tab content
        document.querySelectorAll('.tab-pane').forEach(pane => {
            pane.classList.remove('show', 'active');
        });
        
        // Activate the target tab
        tabElement.classList.add('active');
        tabElement.setAttribute('aria-selected', 'true');
        
        // Activate the target content
        const contentElement = document.getElementById(contentId);
        if (contentElement) {
            contentElement.classList.add('show', 'active');
        }
    }
    
    // Enhanced updateTabs with manual tab activation
    function updateTabsManual() {
        const selectedType = typeSelect.value;
        console.log('Updating tabs for type:', selectedType);
        
        if (selectedType === 'sale') {
            // Show sale tab, hide buy tab
            saleTab.parentElement.style.display = 'block';
            buyTab.parentElement.style.display = 'none';
            
            // Clear buy tab fields if switching from buy
            if (previousType === 'buy') {
                clearTabFields('buy');
            }
            
            // If buy tab was active or no tab is active, switch to sale tab
            if (buyTab.classList.contains('active') || (!saleTab.classList.contains('active') && !additionalTab.classList.contains('active'))) {
                activateTabManual(saleTab, 'sale');
            }
            
        } else if (selectedType === 'buy') {
            // Show buy tab, hide sale tab
            buyTab.parentElement.style.display = 'block';
            saleTab.parentElement.style.display = 'none';
            
            // Clear sale tab fields if switching from sale
            if (previousType === 'sale') {
                clearTabFields('sale');
            }
            
            // If sale tab was active or no tab is active, switch to buy tab
            if (saleTab.classList.contains('active') || (!buyTab.classList.contains('active') && !additionalTab.classList.contains('active'))) {
                activateTabManual(buyTab, 'buy');
            }
            
        } else {
            // If no type selected, hide both tabs
            saleTab.parentElement.style.display = 'none';
            buyTab.parentElement.style.display = 'none';
            
            // Clear both tab fields
            clearTabFields('sale');
            clearTabFields('buy');
            
            // If either sale or buy tab is active, switch to additional tab
            if (saleTab.classList.contains('active') || buyTab.classList.contains('active')) {
                activateTabManual(additionalTab, 'additional');
            }
        }
        
        // Update previous type
        previousType = selectedType;
    }
    
    // Single change handler
    typeSelect.addEventListener('change', function(e) {
        const currentType = this.value;
        let shouldProceed = true;
        
        // Optional: Ask for confirmation if fields are filled
        if (previousType === 'buy' && currentType !== 'buy' && hasFilledFields('buy')) {
            shouldProceed = confirm('Switching will clear all Buy Information fields. Continue?');
        } else if (previousType === 'sale' && currentType !== 'sale' && hasFilledFields('sale')) {
            shouldProceed = confirm('Switching will clear all Sale Information fields. Continue?');
        }
        
        if (!shouldProceed) {
            // Revert the selection
            this.value = previousType;
            return;
        }
        
        // Try Bootstrap API first, fallback to manual method
        try {
            updateTabs();
        } catch (error) {
            console.log('Bootstrap Tab API failed, using manual method:', error);
            updateTabsManual();
        }
    });
    
    // Initial setup
    previousType = typeSelect.value;
    
    // Try Bootstrap API first, fallback to manual method
    try {
        updateTabs();
    } catch (error) {
        console.log('Bootstrap Tab API failed on init, using manual method:', error);
        updateTabsManual();
    }
});
</script>





<script>
    // Initialize intl-tel-input on the phone_number input field
    var input = document.querySelector("#phone_number");
    var iti = window.intlTelInput(input, {
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
        initialCountry: "auto",
        preferredCountries: ['bd'],
        separateDialCode: false,
        nationalMode: false,
        formatOnDisplay: false,
    });

    // Automatically format the phone number when the user types (on input)
    input.addEventListener('input', function () {
        var formattedNumber = iti.getNumber();
        input.value = formattedNumber;
    });

    // Example: Submit the formatted number and country code
    document.querySelector('form').addEventListener('submit', function (e) {
        var phone_number = iti.getNumber(); // Get the formatted phone number
        document.querySelector('input[name="phone_number"]').value = phone_number;

        // Get the country code
        var country_code = iti.getSelectedCountryData().dialCode;

        // Set country code value to hidden field for submission
        document.querySelector('#country_code').value = country_code;

        // Check if country code is empty and prevent form submission if required
        if (!country_code) {
            e.preventDefault(); // Prevent form submission
            document.querySelector('#countryCodeError').textContent = "Please select a country code."; // Display error message
            // Optionally, you can also highlight the phone number field
            document.querySelector('input[name="phone_number"]').classList.add('is-invalid');
        } else {
            // Remove the error message if country code is valid
            document.querySelector('#countryCodeError').textContent = "";
            document.querySelector('input[name="phone_number"]').classList.remove('is-invalid');
        }
    });
</script>

<script>
    $(document).ready(function() {
        $('#source_ids').select2({
            placeholder: "Select Source(s)",
            allowClear: true,
            width: '100%'
        });

        $('#project_ids').select2({
            placeholder: "Select Project(s)",
            allowClear: true,
            width: '100%'
        });

        $('#assign_id').select2({
            placeholder: "Select Staff",
            allowClear: true,
            width: '100%'
        });
    });
</script>


<script>
    let isFormDirty = false;

    // detect form changes
    document.querySelectorAll('#leadForm input, #leadForm textarea, #leadForm select')
        .forEach(el => {
            el.addEventListener('change', () => {
                isFormDirty = true;
            });
        });

    // beforeunload event (refresh, back, close, new link)
    window.addEventListener('beforeunload', function (e) {
        if (isFormDirty) {
            e.preventDefault();
            e.returnValue = ''; // required for Chrome
        }
    });

    // If form submitted, don't show warning
    document.getElementById('leadForm').addEventListener('submit', function () {
        isFormDirty = false;
    });
</script>



@endsection