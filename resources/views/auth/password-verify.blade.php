@extends('layouts.app')

@section('title', ' - Verify OTP')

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
.btn-secondary {
    background-color: #6c757d;
    border-color: #6c757d;
}
.btn-secondary:hover {
    background-color: #5a6268;
    border-color: #545b62;
}
.card-header h2 {
    color: #800000;
}
.form-control:focus {
    border-color: #800000;
    box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.25);
}
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-6">
        <div class="card">
            <div class="card-header">
                <h2 class="text-center mb-0">Verify OTP</h2>
                <p class="text-center text-secondary mb-0">Enter the 6-digit OTP sent to {{ $email }}</p>
            </div>
            <div class="card-body p-4">
                <!-- Development Mode OTP Display -->
                @if(session('show_dev_otp') && session('dev_otp'))
                    <div class="alert alert-info mb-4">
                        <h6><i class="fas fa-info-circle"></i> Development Mode</h6>
                        <p class="mb-1"><strong>Your OTP is: {{ session('dev_otp') }}</strong></p>
                        <small class="text-muted">This is only shown in development mode for testing purposes.</small>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.verify.otp') }}">
                    @csrf
                    
                    <div class="form-group mb-3">
                        <label for="otp" class="form-label">6-Digit OTP</label>
                        <input type="text" 
                               class="form-control @error('otp') is-invalid @enderror text-center" 
                               id="otp" 
                               name="otp" 
                               value="{{ old('otp') }}" 
                               placeholder="Enter 6-digit OTP"
                               maxlength="6"
                               required 
                               autofocus>
                        @error('otp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-secondary">OTP expires in 10 minutes</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="fas fa-check me-2"></i>Verify OTP
                    </button>
                </form>

                <div class="text-center mb-3">
                    <form method="POST" action="{{ route('password.resend.otp') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">
                            <i class="fas fa-redo me-1"></i>Resend OTP
                        </button>
                    </form>
                </div>

                <hr class="mt-4 mb-4">

                <div class="text-center">
                    <a href="{{ route('password.request') }}" class="btn btn-outline-primary">
                        Change Email Address
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('otp').addEventListener('input', function(e) {
    e.target.value = e.target.value.replace(/[^0-9]/g, '').slice(0, 6);
});
</script>
@endpush
@endsection
