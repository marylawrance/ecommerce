@extends('layouts.app')

@section('title', ' - Set New Password')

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
                <h2 class="text-center mb-0">Set New Password</h2>
                <p class="text-center text-secondary mb-0">Create a strong password for your account</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('password.reset') }}">
                    @csrf
                    
                    <input type="hidden" name="email" value="{{ $email }}">
                    
                    <div class="form-group mb-3">
                        <label for="password" class="form-label">New Password</label>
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
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" 
                               class="form-control" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="fas fa-lock me-2"></i>Reset Password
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
