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
            <i class="fas fa-edit me-2"></i>Edit Lead
        </h2>
        <a href="{{ route('leads.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Leads
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-user-edit me-1"></i> Lead Information
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('leads.update', $lead->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <!-- Basic Information Section -->
                <div class="form-section mb-4">
                    <h6><i class="fas fa-info-circle me-1"></i> Basic Information</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label required-field">Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $lead->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $lead->email) }}">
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
                                    <input type="tel" name="phone_number" id="phone_number" class="form-control @error('phone_number') is-invalid @enderror" value="{{ old('phone_number', $lead->phone_number) }}" required>

                                    @error('phone_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @error('country_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <span id="countryCodeError" class="text-danger"></span>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="optional_phone_number" class="form-label">Optional Phone Number</label>
                                <div class="input-group">
                                    <input type="tel" name="optional_phone_number" id="optional_phone_number" class="form-control @error('optional_phone_number') is-invalid @enderror" value="{{ old('optional_phone_number', $lead->optional_phone_number) }}" >

                                    @error('optional_phone_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror


                                    <span id="countryCodeError" class="text-danger"></span>
                                </div>
                            </div>
                        </div>

    


                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="type" class="form-label required-field">Type</label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required aria-label="Default select example">
                                    <option value="">Select Type</option>
                                    <option value="sale" {{ old('type', $lead->type) == 'sale' ? 'selected' : '' }}>Sale</option>
                                    <option value="buy" {{ old('type', $lead->type) == 'buy' ? 'selected' : '' }}>Buy</option>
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
                                <input type="text" class="form-control @error('occupation') is-invalid @enderror" id="occupation" name="occupation" value="{{ old('occupation', $lead->occupation) }}">
                                @error('occupation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="budget" class="form-label">Budget</label>
                                <input type="number" step="0.01" class="form-control @error('budget') is-invalid @enderror" id="budget" name="budget" value="{{ old('budget', $lead->budget) }}">
                                @error('budget')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label ">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2">{{ old('address', $lead->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mt-3">
                      {{--
                       @if(auth()->user()->hasRole(['Super Admin', 'Manager', 'IT']))
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="assign_id" class="form-label ">Assign To</label>
                                   <select class="form-select @error('assign_id') is-invalid @enderror"  name="user_id" required aria-label="Default select example">
                                            <option value="">Select Staff</option>
                                            @foreach($staffs as $staff)
                                            <option value="{{$staff->id}}" {{ old('assign_id', $lead->user_id) == $staff->id ? 'selected' : '' }}>{{$staff->name}}</option>
                                            @endforeach

                                    </select>
                                    @error('assign_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        @endif
                      --}}

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="source_ids" class="form-label">Lead Source</label>

                                <select class="form-control select2 @error('source_ids') is-invalid @enderror"
                                        id="source_ids" name="source_ids[]"
                                        multiple >
                                    @foreach($sources as $source)
                                        <option value="{{ $source->id }}"
                                            {{ in_array($source->id, old('source_ids', $lead->sources->pluck('id')->toArray())) ? 'selected' : '' }}>
                                            {{ $source->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('source_ids')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                        
                               
                            </div>
                        </div>


                        <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="project_ids" class="form-label">Project</label>

                                    <select class="form-control select2 @error('project_ids') is-invalid @enderror"
                                            id="project_ids" name="project_ids[]"
                                            multiple >
                                        @foreach($projects as $project)
                                            <option value="{{ $project->id }}"
                                                    {{ in_array($project->id, old('project_ids', $lead->projects->pluck('id')->toArray())) ? 'selected' : '' }}>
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
                                    <input type="number" step="0.01" class="form-control @error('land') is-invalid @enderror" id="land" name="land" value="{{ old('land', $lead->land) }}">
                                    @error('land')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mouza" class="form-label">Mouza</label>
                                    <input type="text" class="form-control @error('mouza') is-invalid @enderror" id="mouza" name="mouza" value="{{ old('mouza', $lead->mouza) }}">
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
                                        <option value="yes" {{ old('possession', $lead->possession) == 'yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="no" {{ old('possession', $lead->possession) == 'no' ? 'selected' : '' }}>No</option>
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
                                        <option value="yes" {{ old('case', $lead->case) == 'yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="no" {{ old('case', $lead->case) == 'no' ? 'selected' : '' }}>No</option>
                                    </select>
                                    @error('case')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="khatians" class="form-label">Khatian Details</label>
                            <textarea class="form-control @error('khatians') is-invalid @enderror" id="khatians" name="khatians" rows="2" placeholder="CS, RS, BS/BRS, DP, Mutation, DCR, Land Tax">{{ old('khatians', $lead->khatians) }}</textarea>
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
                                        <option value="deed" {{ old('deed_type', $lead->deed_type) == 'deed' ? 'selected' : '' }}>Deed</option>
                                        <option value="vaya deed" {{ old('deed_type', $lead->deed_type) == 'vaya deed' ? 'selected' : '' }}>Vaya Deed</option>
                                    </select>
                                    @error('deed_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="nid" class="form-label">NID Number</label>
                                    <input type="text" class="form-control @error('nid') is-invalid @enderror" id="nid" name="nid" value="{{ old('nid', $lead->nid) }}">
                                    @error('nid')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="media" class="form-label">Media</label>
                                    <input type="text" class="form-control @error('media') is-invalid @enderror" id="media" name="media" value="{{ old('media', $lead->media) }}">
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
                                    <input type="text" class="form-control @error('demarcation_north') is-invalid @enderror" id="demarcation_north" name="demarcation_north" value="{{ old('demarcation_north', $lead->demarcation_north) }}">
                                    @error('demarcation_north')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="demarcation_south" class="form-label">Demarcation - South</label>
                                    <input type="text" class="form-control @error('demarcation_south') is-invalid @enderror" id="demarcation_south" name="demarcation_south" value="{{ old('demarcation_south', $lead->demarcation_south) }}">
                                    @error('demarcation_south')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="demarcation_east" class="form-label">Demarcation - East</label>
                                    <input type="text" class="form-control @error('demarcation_east') is-invalid @enderror" id="demarcation_east" name="demarcation_east" value="{{ old('demarcation_east', $lead->demarcation_east) }}">
                                    @error('demarcation_east')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="demarcation_west" class="form-label">Demarcation - West</label>
                                    <input type="text" class="form-control @error('demarcation_west') is-invalid @enderror" id="demarcation_west" name="demarcation_west" value="{{ old('demarcation_west', $lead->demarcation_west) }}">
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
                        <i class="fas fa-save me-1"></i> Update Lead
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
        
        // Function to show/hide tabs based on lead type
        function updateTabs() {
            if (typeSelect.value === 'sale') {
                saleTab.classList.remove('d-none');
                buyTab.classList.add('d-none');
            } else if (typeSelect.value === 'buy') {
                saleTab.classList.add('d-none');
                buyTab.classList.remove('d-none');
            } else {
                // If no type selected, hide both tabs and activate additional tab
                saleTab.classList.add('d-none');
                buyTab.classList.add('d-none');
                
                // If either sale or buy tab is active, switch to additional tab
                if (saleTab.classList.contains('active') || buyTab.classList.contains('active')) {
                    additionalTab.click();
                }
            }
        }
        
        // Initial update
        updateTabs();
        
        // Update on change
        typeSelect.addEventListener('change', updateTabs);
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

    // Set the initial full number (with country code)
    @if($lead->phone_number)
        iti.setNumber("{{ $lead->phone_number }}"); // This automatically sets both country and number
    @endif

    // Automatically format the phone number when the user types
    input.addEventListener('input', function () {
        var formattedNumber = iti.getNumber();
        input.value = formattedNumber;
    });

    // On form submit: set the phone number and country code
    document.querySelector('form').addEventListener('submit', function (e) {
        var phone_number = iti.getNumber();
        document.querySelector('input[name="phone_number"]').value = phone_number;

        var country_code = iti.getSelectedCountryData().dialCode;
        document.querySelector('#country_code').value = country_code;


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
    });
</script>

@endsection