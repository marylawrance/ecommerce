@extends('layouts.app')

@section('title', 'Server Error')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <div class="error-template">
                <h1 class="display-1 fw-bold text-maroon">500</h1>
                <h2 class="mb-3 text-maroon">Server Error!</h2>
                <p class="lead text-muted mb-4">
                    We're sorry, but something went wrong on our end. Our team has been notified and is working to fix the issue.
                </p>
                <div class="error-actions mt-4">
                    <a href="{{ route('home') }}" class="btn btn-maroon btn-lg me-3">
                        <i class="fas fa-home me-2"></i>Go Home
                    </a>
                    <button onclick="history.back()" class="btn btn-outline-maroon btn-lg">
                        Go Back
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Help Section -->
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="fas fa-tools fa-3x text-maroon mb-3"></i>
                    <h5 class="card-title text-maroon">Need Help?</h5>
                    <p class="card-text text-muted">
                        If the problem persists, please contact our support team and we'll help you resolve this issue.
                    </p>
                    <div class="d-grid gap-2 d-md-block">
                        <a href="mailto:support@smartsph.com" class="btn btn-maroon me-2">
                            <i class="fas fa-envelope me-2"></i>Contact Support
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-maroon">
                            <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Maroon Theme */
.text-maroon { color: #800000 !important; }
.btn-maroon { background-color: #800000; color: #fff; border: none; }
.btn-maroon:hover { background-color: #660000; color: #fff; }
.btn-outline-maroon { color: #800000; border-color: #800000; }
.btn-outline-maroon:hover { background-color: #800000; color: #fff; border-color: #660000; }

.error-template {
    padding: 40px 15px;
}

.error-template h1 {
    font-size: 8rem;
    margin: 0;
    line-height: 1;
}

.error-template h2 {
    font-size: 2.5rem;
    margin-bottom: 20px;
}

.error-actions .btn {
    padding: 12px 24px;
    font-size: 1.1rem;
    border-radius: 50px;
    text-decoration: none;
}

@media (max-width: 768px) {
    .error-template h1 { font-size: 4rem; }
    .error-template h2 { font-size: 1.8rem; }
    .error-actions .btn { display: block; width: 100%; margin-bottom: 10px; }
}
</style>
@endsection
