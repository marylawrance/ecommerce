@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <div class="error-template">
                <h1 class="display-1 fw-bold text-maroon">404</h1>
                <h2 class="mb-3 text-maroon">Page Not Found!</h2>
                <p class="lead text-muted mb-4">
                    Sorry, the page you are looking for could not be found.
                </p>
                <div class="error-actions mt-4">
                    <a href="{{ route('home') }}" class="btn btn-maroon btn-lg me-3">
                        <i class="fas fa-home me-2"></i>Go Home
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-maroon btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i>Shop Now
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Help Section -->
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="fas fa-search fa-3x text-maroon mb-3"></i>
                    <h5 class="card-title text-maroon">Looking for something specific?</h5>
                    <p class="card-text text-muted">
                        Try searching for products or browse our categories to find what you need.
                    </p>
                    <div class="d-grid gap-2 d-md-block">
                        <a href="{{ route('products.index') }}" class="btn btn-maroon me-2">
                            Browse Products
                        </a>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-maroon">
                            View Categories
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
