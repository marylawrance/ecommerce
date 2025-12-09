@extends('layouts.app')

@section('title', ' - Reset Password')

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
                <h2 class="text-center mb-0">Reset Password</h2>
                <p class="text-center text-secondary mb-0">Enter your email to receive an OTP</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('password.request.otp') }}">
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

                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="fas fa-paper-plane me-2"></i>Send OTP
                    </button>
                </form>

                <hr class="mt-4 mb-4">

                <div class="text-center">
                    <a href="{{ route('login') }}" class="btn btn-outline-primary">
                        Back to Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
