@extends('layouts.app')

@section('styles')
@parent
<style>
/* ================================
   Maroon Theme
================================= */
:root {
    --maroon: #800000;
    --maroon-dark: #a00000;
    --maroon-light: #b33c3c;
}

/* Text colors */
.text-primary {
    color: var(--maroon) !important;
}
.text-white {
    color: #fff !important;
}
.text-muted {
    color: #5a0000 !important; /* dark maroon for muted text */
}

/* Buttons */
.btn-primary {
    background-color: var(--maroon);
    border-color: var(--maroon);
}
.btn-primary:hover {
    background-color: var(--maroon-dark);
    border-color: var(--maroon-dark);
}
.btn-outline-primary {
    color: var(--maroon);
    border-color: var(--maroon);
}
.btn-outline-primary:hover {
    background-color: var(--maroon);
    color: #fff;
}
.btn-secondary, .btn-secondary:hover, .btn-secondary:disabled {
    background-color: #5a0000;
    border-color: #5a0000;
    color: #fff;
}

/* Badges */
.badge.bg-primary {
    background-color: var(--maroon);
}
.badge.bg-secondary {
    background-color: #5a0000;
}

/* Category Cards */
.category-card {
    position: relative;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}
.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

/* Hover overlay */
.card-hover-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(128, 0, 0, 0.85);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    border-radius: 0.375rem;
}
.category-card:hover .card-hover-overlay {
    opacity: 1;
}
.overlay-content {
    text-align: center;
    transform: translateY(20px);
    transition: transform 0.3s ease;
}
.category-card:hover .overlay-content {
    transform: translateY(0);
}

/* Featured Category Card */
.bg-primary .card-hover-overlay {
    background: rgba(255, 255, 255, 0.95);
}
.bg-primary .overlay-content i {
    color: var(--maroon) !important;
}
</style>
@endsection


@section('content')
<div class="container my-5">
    <!-- Page Header -->
    <div class="row mb-5 text-center">
        <div class="col-12">
            <h1 class="display-4 fw-bold mb-3 text-primary">Shop by Category</h1>
            <p class="lead text-muted">Discover our wide range of product categories</p>
        </div>
    </div>

    <!-- Categories Grid -->
    @if($categories->count() > 0)
        <div class="row">
            @foreach($categories as $category)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    @if($category->products_count > 0)
                        <a href="{{ route('categories.show', $category->slug) }}" class="text-decoration-none d-block h-100">
                            <div class="card h-100 shadow-sm category-card">
                                <div class="card-body text-center d-flex flex-column">
                                    <div class="mb-3">
                                        <i class="fas fa-tag display-4 text-primary"></i>
                                    </div>
                                    <h5 class="card-title mb-3 text-dark">{{ $category->name }}</h5>
                                    @if($category->description)
                                        <p class="card-text text-muted mb-3">{{ Str::limit($category->description, 100) }}</p>
                                    @endif
                                    <div class="mt-auto">
                                        <div class="mb-3">
                                            <span class="badge bg-primary">
                                                <i class="fas fa-box me-1"></i>{{ $category->products_count }} Products
                                            </span>
                                        </div>
                                        <div class="btn btn-primary w-100">Browse Products</div>
                                    </div>
                                </div>
                                <div class="card-hover-overlay">
                                    <div class="overlay-content">
                                        <i class="fas fa-eye fa-2x text-white"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @else
                        <div class="card h-100 shadow-sm category-card">
                            <div class="card-body text-center d-flex flex-column">
                                <div class="mb-3">
                                    <i class="fas fa-tag display-4 text-muted"></i>
                                </div>
                                <h5 class="card-title mb-3 text-muted">{{ $category->name }}</h5>
                                @if($category->description)
                                    <p class="card-text text-muted mb-3">{{ Str::limit($category->description, 100) }}</p>
                                @endif
                                <div class="mt-auto">
                                    <div class="mb-3">
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-box me-1"></i>{{ $category->products_count }} Products
                                        </span>
                                    </div>
                                    <button class="btn btn-secondary w-100" disabled>
                                        <i class="fas fa-info-circle me-2"></i>No Products Yet
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="row">
            <div class="col-12 text-center py-5">
                <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                <h3 class="text-muted">No categories available</h3>
                <p class="text-muted mb-4">We're currently updating our product categories. Please check back soon!</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">
                    <i class="fas fa-box me-2"></i>Browse All Products
                </a>
            </div>
        </div>
    @endif

    <!-- Featured Categories -->
    @if($categories->count() > 4)
        <div class="row mt-5">
            <div class="col-12 text-center mb-4">
                <h2 class="h3 text-primary">Popular Categories</h2>
            </div>
            @php
                $featuredCategories = $categories->sortByDesc('products_count')->take(3);
            @endphp
            @foreach($featuredCategories as $featuredCategory)
                <div class="col-md-4 mb-4">
                    <a href="{{ route('categories.show', $featuredCategory->slug) }}" class="text-decoration-none d-block h-100">
                        <div class="card bg-primary text-white h-100 category-card">
                            <div class="card-body text-center">
                                <i class="fas fa-star display-5 mb-3"></i>
                                <h4 class="mb-3">{{ $featuredCategory->name }}</h4>
                                <p class="mb-4">{{ $featuredCategory->products_count }} premium products available</p>
                                <div class="btn btn-light">
                                    <i class="fas fa-shopping-bag me-2"></i>Shop Now
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Category Benefits -->
    <div class="row mt-5 text-center">
        <div class="col-12 mb-4">
            <h2 class="h3 text-primary">Why Shop by Category?</h2>
        </div>
        <div class="col-md-4 mb-4">
            <i class="fas fa-search fa-3x text-primary mb-3"></i>
            <h5>Easy Discovery</h5>
            <p class="text-muted">Find exactly what you're looking for with our organized category system.</p>
        </div>
        <div class="col-md-4 mb-4">
            <i class="fas fa-filter fa-3x text-primary mb-3"></i>
            <h5>Better Filtering</h5>
            <p class="text-muted">Narrow down your search with category-specific filtering options.</p>
        </div>
        <div class="col-md-4 mb-4">
            <i class="fas fa-thumbs-up fa-3x text-primary mb-3"></i>
            <h5>Quality Assured</h5>
            <p class="text-muted">Each category is carefully curated to ensure the best products.</p>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="row mt-5">
        <div class="col-lg-8 mx-auto">
            <div class="card bg-light">
                <div class="card-body text-center p-5">
                    <h3 class="mb-3">Can't Find What You're Looking For?</h3>
                    <p class="text-muted mb-4">
                        Our team is constantly adding new categories and products. 
                        Contact us if you have specific requirements or suggestions.
                    </p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('contact') }}" class="btn btn-primary">
                            <i class="fas fa-envelope me-2"></i>Contact Us
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-box me-2"></i>Browse All Products
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
