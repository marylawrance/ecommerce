@extends('layouts.app')

@section('title', ' - Change Password')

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
                <h2 class="text-center mb-0">Change Password</h2>
                <p class="text-center text-secondary mb-0">Update your account password</p>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.change') }}">
                    @csrf
                    
                    <div class="form-group mb-3">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" 
                               class="form-control @error('current_password') is-invalid @enderror" 
                               id="current_password" 
                               name="current_password" 
                               required 
                               autofocus>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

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
                        <small class="form-text text-muted">
                            Password must be at least 8 characters and contain letters and numbers.
                        </small>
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
                        <i class="fas fa-key me-2"></i>Change Password
                    </button>
                </form>

                <hr class="mt-4 mb-4">

                <div class="text-center">
                    <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">
                        Back to Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
