<!-- resources/views/auth/register.blade.php -->
@extends('layouts.app')

@section('content')
<div class="background-layer"></div>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <a href="{{ url('/') }}" class="logo">{{ config('app.name', 'Laravel') }}<span>.</span></a>
            <h2 class="auth-title">Create Account</h2>
            <p class="auth-subtitle">Sign up to get started with your account</p>
        </div>

        @if ($errors->any())
            <div class="message error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form class="auth-form" method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <div class="input-group">
                <label for="name">{{ __('Name') }}</label>
                <div class="input-wrapper">
                    <i class="fas fa-user input-icon"></i>
                    <input 
                        id="name" 
                        type="text" 
                        class="form-input @error('name') is-invalid @enderror" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required 
                        autocomplete="name" 
                        autofocus
                        placeholder="Enter your full name"
                    >
                    @error('name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="input-group">
                <label for="email">{{ __('Email Address') }}</label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope input-icon"></i>
                    <input 
                        id="email" 
                        type="email" 
                        class="form-input @error('email') is-invalid @enderror" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autocomplete="email"
                        placeholder="Enter your email address"
                    >
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="input-group">
                <label for="password">{{ __('Password') }}</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input 
                        id="password" 
                        type="password" 
                        class="form-input @error('password') is-invalid @enderror" 
                        name="password" 
                        required 
                        autocomplete="new-password"
                        placeholder="Enter your password"
                    >
                    <button type="button" class="password-toggle" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </button>
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="input-group">
                <label for="password-confirm">{{ __('Confirm Password') }}</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input 
                        id="password-confirm" 
                        type="password" 
                        class="form-input" 
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        placeholder="Confirm your password"
                    >
                    <button type="button" class="password-toggle" id="togglePasswordConfirm">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="auth-button" id="registerBtn">
                {{ __('Register') }}
            </button>

            <div class="form-footer">
                <p class="register-link">
                    Already have an account? 
                    <a class="auth-link-primary" href="{{ route('login') }}">Sign in</a>
                </p>
            </div>
        </form>
    </div>
</div>

<style>
    /* Reuse the same CSS from login page */
    /* ... (same CSS as login page) ... */
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Password toggle functionality
        const toggleBtn = document.getElementById('togglePassword');
        const toggleBtnConfirm = document.getElementById('togglePasswordConfirm');
        
        function setupPasswordToggle(buttonId, inputId) {
            const btn = document.getElementById(buttonId);
            if (btn) {
                btn.addEventListener('click', function() {
                    const passwordInput = document.getElementById(inputId);
                    const toggleIcon = this.querySelector('i');
                    
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        toggleIcon.classList.remove('fa-eye');
                        toggleIcon.classList.add('fa-eye-slash');
                    } else {
                        passwordInput.type = 'password';
                        toggleIcon.classList.remove('fa-eye-slash');
                        toggleIcon.classList.add('fa-eye');
                    }
                });
            }
        }
        
        setupPasswordToggle('togglePassword', 'password');
        setupPasswordToggle('togglePasswordConfirm', 'password-confirm');

        // Form validation
        function validateForm() {
            const name = document.getElementById('name')?.value.trim() || '';
            const email = document.getElementById('email')?.value.trim() || '';
            const password = document.getElementById('password')?.value || '';
            const passwordConfirm = document.getElementById('password-confirm')?.value || '';
            const registerBtn = document.getElementById('registerBtn');
            
            if (!registerBtn) return false;

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const isValid = name.length >= 3 && 
                          emailRegex.test(email) && 
                          password.length >= 8 && 
                          password === passwordConfirm;
            
            return isValid;
        }

        // Password strength indicator
        function checkPasswordStrength(password) {
            let strength = 0;
            
            if (password.length >= 8) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            return strength;
        }

        // Real-time password validation
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password-confirm');
        
        if (passwordInput && confirmInput) {
            passwordInput.addEventListener('input', function() {
                const strength = checkPasswordStrength(this.value);
                const errorElement = this.parentElement.querySelector('.error-message');
                
                // Remove existing error if any
                if (this.value.length >= 8 && !this.classList.contains('is-invalid')) {
                    this.style.borderColor = 'var(--accent-success)';
                } else if (this.value.length > 0 && this.value.length < 8) {
                    this.style.borderColor = 'var(--accent-error)';
                } else {
                    this.style.borderColor = '';
                }
                
                // Check confirmation match
                if (confirmInput.value && this.value !== confirmInput.value) {
                    confirmInput.style.borderColor = 'var(--accent-error)';
                } else if (confirmInput.value) {
                    confirmInput.style.borderColor = 'var(--accent-success)';
                }
                
                validateForm();
            });
            
            confirmInput.addEventListener('input', function() {
                if (passwordInput.value && this.value !== passwordInput.value) {
                    this.style.borderColor = 'var(--accent-error)';
                } else if (this.value) {
                    this.style.borderColor = 'var(--accent-success)';
                } else {
                    this.style.borderColor = '';
                }
                
                validateForm();
            });
        }

        // Add input validation
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('input', validateForm);
            
            // Add/remove error class based on Laravel validation
            if (input.classList.contains('is-invalid')) {
                const icon = input.parentElement.querySelector('.input-icon');
                if (icon) {
                    icon.style.color = 'var(--accent-error)';
                }
            }
        });

        // Form submission loading state
        const registerForm = document.getElementById('registerForm');
        if (registerForm) {
            registerForm.addEventListener('submit', function(e) {
                const registerBtn = document.getElementById('registerBtn');
                if (registerBtn && validateForm()) {
                    registerBtn.classList.add('loading');
                    registerBtn.disabled = true;
                    registerBtn.innerHTML = '<span>Creating Account...</span>';
                }
            });
        }

        // Auto focus on name field
        setTimeout(() => {
            const nameField = document.getElementById('name');
            if (nameField) nameField.focus();
        }, 500);
    });
</script>
@endsection