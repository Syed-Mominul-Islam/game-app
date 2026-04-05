@extends('layouts.admin')

@section('content')
<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="mb-1 fw-bold">Support Settings</h2>
                    <p class="text-muted mb-0">Manage support contact information shown across the platform.</p>
                </div>
            </div>



            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="mb-1 fw-semibold">Contact Details</h5>
                    <p class="text-muted mb-0 small">Update the support heading, phone, WhatsApp, and email information.</p>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.support.update') }}">
                        @csrf

                        <div class="row g-4">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Heading</label>
                                <input
                                    type="text"
                                    name="heading"
                                    class="form-control form-control-lg @error('heading') is-invalid @enderror"
                                    value="{{ old('heading', $support->heading) }}"
                                    placeholder="Enter support heading"
                                >
                                @error('heading')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Sub Heading</label>
                                <input
                                    type="text"
                                    name="subheading"
                                    class="form-control form-control-lg @error('subheading') is-invalid @enderror"
                                    value="{{ old('subheading', $support->subheading) }}"
                                    placeholder="Enter support subheading"
                                >
                                @error('subheading')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <hr class="my-1">
                                <h6 class="fw-bold mb-0 mt-2">Phone Support</h6>
                                <p class="text-muted small mb-0">Add primary and secondary phone numbers.</p>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <input
                                    type="text"
                                    name="phone_number"
                                    class="form-control @error('phone_number') is-invalid @enderror"
                                    value="{{ old('phone_number', $support->phone_number) }}"
                                    placeholder="+8801XXXXXXXXX"
                                >
                                @error('phone_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone Number 2</label>
                                <input
                                    type="text"
                                    name="phone_number2"
                                    class="form-control @error('phone_number2') is-invalid @enderror"
                                    value="{{ old('phone_number2', $support->phone_number2) }}"
                                    placeholder="+8801XXXXXXXXX"
                                >
                                @error('phone_number2')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <hr class="my-1">
                                <h6 class="fw-bold mb-0 mt-2">WhatsApp Support</h6>
                                <p class="text-muted small mb-0">Add WhatsApp contact numbers for quick support.</p>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">WhatsApp Number</label>
                                <input
                                    type="text"
                                    name="whatsapp_number"
                                    class="form-control @error('whatsapp_number') is-invalid @enderror"
                                    value="{{ old('whatsapp_number', $support->whatsapp_number) }}"
                                    placeholder="+8801XXXXXXXXX"
                                >
                                @error('whatsapp_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">WhatsApp Number 2</label>
                                <input
                                    type="text"
                                    name="whatsapp_number2"
                                    class="form-control @error('whatsapp_number2') is-invalid @enderror"
                                    value="{{ old('whatsapp_number2', $support->whatsapp_number2) }}"
                                    placeholder="+8801XXXXXXXXX"
                                >
                                @error('whatsapp_number2')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <hr class="my-1">
                                <h6 class="fw-bold mb-0 mt-2">Email Support</h6>
                                <p class="text-muted small mb-0">Provide the main support email address.</p>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input
                                    type="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $support->email) }}"
                                    placeholder="support@example.com"
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold">
                                Update Support Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection