<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Registration for Enterprise Resource Planning system">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ config('app.name', 'Live') }} - Registration</title>
    <!-- Laravel CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Favicon -->
    <link rel="icon" href="https://www.nazrulcity.com/images/icons/logo.svg" type="image/x-icon">
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --primary-hover: #1a252f;
            --secondary-color: #3498db;
            --accent-color: #f39c12;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --success-color: #28a745;
            --error-color: #dc3545;
        }
        
        body {
            background-color: #f8f9fa;
            background-image: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            overflow-x: hidden;
        }
        
        .signup-container {
            max-width: 500px;
            width: 100%;
            margin: 0 auto;
            padding: 2.5rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }
        
        .signup-container:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }
        
        .signup-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .signup-header img {
            height: 48px;
            margin-bottom: 1.25rem;
        }
        
        .signup-header h2 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 1.5rem;
        }
        
        .signup-header p {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .form-control {
            padding: 12px 15px;
            border-radius: 4px;
            border: 1px solid #ced4da;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        
        .form-control:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.15);
        }
        
        .btn-signup {
            background-color: var(--primary-color);
            border: none;
            padding: 12px;
            font-weight: 500;
            width: 100%;
            border-radius: 4px;
            transition: all 0.3s;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-size: 0.9rem;
        }
        
        .btn-signup:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
        }
        
        .btn-signup:active {
            transform: translateY(0);
        }
        
        .form-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: #6c757d;
            font-size: 0.85rem;
        }
        
        .form-footer a {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        
        .form-footer a:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }
        
        /* Input group styles */
        .input-group {
            margin-bottom: 1rem;
        }
        
        .input-group-text {
            background-color: #f8f9fa;
            border: 1px solid #ced4da;
            border-right: none;
            padding: 12px 15px;
        }
        
        .input-group .form-control {
            border-left: none;
            padding-left: 0;
        }
        
        .input-group:focus-within .input-group-text {
            color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .input-group:focus-within .form-control {
            border-color: var(--secondary-color);
        }
        
        .toggle-password {
            background-color: #f8f9fa;
            border: 1px solid #ced4da;
            border-left: none;
            cursor: pointer;
            padding: 12px 15px;
        }
        
        .toggle-password:hover {
            background-color: #e9ecef;
        }
        
        .password-strength {
            height: 4px;
            background-color: #e9ecef;
            margin: 0.5rem 0 1rem;
            border-radius: 2px;
            overflow: hidden;
        }
        
        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: width 0.3s, background-color 0.3s;
        }
        
        .terms-check {
            margin: 1.5rem 0;
        }
        
        .alert {
            border-radius: 4px;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
        }
        
        @media (max-width: 576px) {
            .signup-container {
                padding: 2rem 1.5rem;
                margin: 0 15px;
            }
            
            body {
                padding: 0;
            }
        }
        
        /* Accessibility focus styles */
        .form-control:focus, .btn:focus {
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        /* Loading state */
        .btn-loading .spinner-border {
            width: 1rem;
            height: 1rem;
            border-width: 0.15em;
        }
        
        /* Password requirements list */
        .password-requirements {
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: -0.5rem;
            margin-bottom: 1rem;
        }
        
        .password-requirements ul {
            padding-left: 1.25rem;
            margin-bottom: 0;
        }
        
        .requirement-met {
            color: var(--success-color);
        }
        
        .requirement-unmet {
            color: var(--error-color);
        }
        
        /* Laravel validation error styling */
        .is-invalid {
            border-color: var(--error-color);
        }
        
        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: var(--error-color);
        }
        
        .was-validated .form-control:invalid ~ .invalid-feedback,
        .was-validated .form-control:invalid ~ .invalid-tooltip,
        .form-control.is-invalid ~ .invalid-feedback,
        .form-control.is-invalid ~ .invalid-tooltip {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="signup-container">
            <div class="signup-header">
                {{--
                <img src="https://www.nazrulcity.com/images/icons/logo.svg" alt="{{ config('app.name', 'Enterprise ERP') }}" class="img-fluid">
                --}}
                <h2>Create Your Account</h2>
                <p class="text-muted">Join our platform</p>
            </div>
            
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Registration Error</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            <form method="POST" action="{{ route('register') }}" id="signupForm" class="needs-validation" novalidate>
                @csrf
                
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="first_name" class="form-label">First Name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input id="first_name" type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                   name="name" value="{{ old('name') }}" required autocomplete="given-name"
                                   placeholder="John">
                            @error('first_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="invalid-feedback" id="firstNameFeedback">
                            Please provide your first name.
                        </div>
                    </div>
                    
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                               name="email" value="{{ old('email') }}" required autocomplete="email"
                               placeholder="your.email@company.com">
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="invalid-feedback" id="emailFeedback">
                        Please provide a valid email address.
                    </div>
                </div>
                
<!--                 <div class="mb-3">
                    <label for="company" class="form-label">Company</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-building"></i></span>
                        <input id="company" type="text" class="form-control @error('company') is-invalid @enderror" 
                               name="company" value="{{ old('company') }}" required
                               placeholder="Your company name">
                        @error('company')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="invalid-feedback" id="companyFeedback">
                        Please provide your company name.
                    </div>
                </div> -->
                
<!--                 <div class="mb-3">
                    <label for="job_title" class="form-label">Job Title</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-briefcase"></i></span>
                        <input id="job_title" type="text" class="form-control @error('job_title') is-invalid @enderror" 
                               name="job_title" value="{{ old('job_title') }}" required
                               placeholder="Your position">
                        @error('job_title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="invalid-feedback" id="jobTitleFeedback">
                        Please provide your job title.
                    </div>
                </div> -->
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                               name="password" required autocomplete="new-password"
                               placeholder="••••••••" minlength="8">
                        <button class="btn btn-outline-secondary toggle-password" type="button" aria-label="Toggle password visibility">
                            <i class="fas fa-eye"></i>
                        </button>
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="password-strength">
                        <div class="password-strength-bar" id="passwordStrengthBar"></div>
                    </div>
                    <div class="invalid-feedback" id="passwordFeedback">
                        Password must meet all requirements.
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="password-confirm" class="form-label">Confirm Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input id="password-confirm" type="password" class="form-control" 
                               name="password_confirmation" required autocomplete="new-password"
                               placeholder="••••••••">
                        <button class="btn btn-outline-secondary toggle-password" type="button" aria-label="Toggle password visibility">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback" id="passwordConfirmFeedback">
                        Passwords must match.
                    </div>
                </div>
                
                <div class="terms-check">
                    <div class="form-check">
                        <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" id="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms of Service</a> and <a href="#">Privacy Policy</a>
                        </label>
                        @error('terms')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="invalid-feedback">
                            You must agree to the terms before registering.
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-signup mb-3" id="signupButton">
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                    <span class="ms-1">Create Account</span>
                </button>
                
                <div class="form-footer mt-3 pt-3 border-top">
                    Already have an account? <a href="{{ route('login') }}">Sign in</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Terms Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">Terms of Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Acceptance of Terms</h6>
                    <p>By accessing or using our Enterprise Resource Planning (ERP) system, you agree to comply with these Terms of Service.</p>
                    
                    <h6>2. User Responsibilities</h6>
                    <p>You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account.</p>
                    
                    <h6>3. Data Privacy</h6>
                    <p>We are committed to protecting your data in accordance with our Privacy Policy and applicable data protection laws.</p>
                    
                    <h6>4. Prohibited Activities</h6>
                    <p>You may not use the service for any illegal purpose or in any manner that could damage or impair the service.</p>
                    
                    <h6>5. Service Modifications</h6>
                    <p>We reserve the right to modify or discontinue the service at any time without notice.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript for form validation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form validation
            const form = document.getElementById('signupForm');
            
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                
                form.classList.add('was-validated');
            }, false);
            
            // Toggle password visibility
            const togglePasswordButtons = document.querySelectorAll('.toggle-password');
            togglePasswordButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const input = this.parentNode.querySelector('input');
                    const icon = this.querySelector('i');
                    
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            });
            
            // Password strength indicator
            const passwordInput = document.getElementById('password');
            if (passwordInput) {
                passwordInput.addEventListener('input', function() {
                    const strengthBar = document.getElementById('passwordStrengthBar');
                    const password = this.value;
                    let strength = 0;
                    
                    // Check for length
                    if (password.length >= 8) strength += 20;
                    // if (password.length >= 12) strength += 20;
                    
                    // // Check for uppercase letters
                    // if (/[A-Z]/.test(password)) strength += 20;
                    
                    // // Check for numbers
                    // if (/[0-9]/.test(password)) strength += 20;
                    
                    // // Check for special characters
                    // if (/[^A-Za-z0-9]/.test(password)) strength += 20;
                    
                    // Update strength bar
                    strengthBar.style.width = strength + '%';
                    
                    // Update color based on strength
                    if (strength < 40) {
                        strengthBar.style.backgroundColor = '#dc3545'; // red
                    } else if (strength < 80) {
                        strengthBar.style.backgroundColor = '#fd7e14'; // orange
                    } else {
                        strengthBar.style.backgroundColor = '#28a745'; // green
                    }
                });
            }
            
            // Confirm password validation
            const passwordConfirmInput = document.getElementById('password-confirm');
            if (passwordConfirmInput) {
                passwordConfirmInput.addEventListener('input', function() {
                    const password = document.getElementById('password').value;
                    const feedback = document.getElementById('passwordConfirmFeedback');
                    
                    if (this.value !== password) {
                        this.setCustomValidity("Passwords must match");
                        feedback.style.display = 'block';
                    } else {
                        this.setCustomValidity("");
                        feedback.style.display = 'none';
                    }
                });
            }
            
            // Show loading spinner on form submission
            form.addEventListener('submit', function() {
                const button = document.getElementById('signupButton');
                const spinner = button.querySelector('.spinner-border');
                
                button.disabled = true;
                spinner.classList.remove('d-none');
            });
        });
    </script>
</body>
</html>