@extends('layouts.app')

@section('title', ' - Login')

@push('styles')
<style>
/* Maroon Theme */
.text-primary {
    color: #800000 !important;
}
.btn-primary {
    background-color: #800000;
    border-color: #800000;
}
.btn-primary:hover {
    background-color: #a00000;
    border-color: #a00000;
}
.btn-outline-primary {
    color: #800000;
    border-color: #800000;
}
.btn-outline-primary:hover {
    background-color: #800000;
    color: #fff;
}
.btn-outline-secondary {
    color: #800000;
    border-color: #800000;
}
.btn-outline-secondary:hover {
    background-color: #800000;
    color: #fff;
}
.form-control:focus {
    border-color: #800000;
    box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.25);
}
.card-header h2 {
    color: #800000;
}
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-6">
        <div class="card">
            <div class="card-header">
                <h2 class="text-center mb-0">Welcome Back</h2>
                <p class="text-center text-secondary mb-0">Login to your EMF_SHOP account</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf
                    
                    <div class="form-group mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required 
                               autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               id="password" 
                               name="password" 
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">
                            <input type="checkbox" name="remember" id="remember">
                            Remember me
                        </label>
                    </div>

                    <!-- reCAPTCHA Component -->
                    <x-recaptcha action="login" />

                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </button>

                    <div class="text-center">
                        <a href="{{ route('password.request') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-key me-2"></i>Forgot Your Password?
                        </a>
                    </div>
                </form>

                <hr class="mt-4 mb-4">

                <div class="text-center">
                    <p class="mb-3">Don't have an account?</p>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary">
                        <i class="fas fa-user-plus me-2"></i>Create New Account
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
