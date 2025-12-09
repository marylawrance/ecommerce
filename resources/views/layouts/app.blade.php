<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EMF_SHOP') }} @yield('title')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/lazada-style.css') }}" rel="stylesheet">

    <style>
        /* Maroon Theme */
        .bg-maroon { background-color: #800000 !important; }
        .text-maroon { color: #800000 !important; }
        .btn-maroon { background-color: #800000; color: white; }
        .btn-maroon-outline { border: 1px solid #800000; color: #800000; background-color: transparent; }
        .btn-maroon-outline:hover { background-color: #800000; color: white; }
        .navbar-nav .nav-link { color: white !important; }
        .navbar-nav .nav-link:hover { color: #ffcccc !important; }
        .team-img { border-radius: 5px; }
    </style>

    @stack('styles')
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-maroon shadow-sm">
    <div class="container">
        <!-- Logo + Name -->
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img src="{{ asset('backend/img/emf.jpg') }}" alt="EMF-SHOP Logo" class="me-2" style="height:40px; width:auto; border-radius:5px;">
            <span class="fw-bold"></span>
        </a>

        <!-- Hamburger -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links + Search + User Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="d-flex flex-column flex-lg-row w-100 align-items-center justify-content-between">
                
                <!-- Links -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('categories.index') }}">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>

                <!-- Search Form -->
                <form class="d-flex me-lg-3 mb-2 mb-lg-0" method="GET" action="{{ route('products.index') }}">
                    <input class="form-control me-2" type="search" name="search" placeholder="Search products..." value="{{ request('search') }}" style="max-width: 250px;">
                    <button class="btn btn-light text-maroon" type="submit"><i class="fas fa-search"></i></button>
                </form>

                <!-- User Menu -->
                @auth
                <div class="d-flex align-items-center mt-2 mt-lg-0">
                    <a class="nav-link position-relative me-3 text-white" href="{{ route('cart.index') }}">
                        <i class="fas fa-shopping-cart"></i>
                        @if(auth()->user()->cart_items_count > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ auth()->user()->cart_items_count }}</span>
                        @endif
                    </a>

                    <div class="dropdown">
                        <a class="btn btn-light dropdown-toggle text-maroon" href="#" role="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user me-1"></i>{{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}">Profile</a></li>
                            @if(auth()->check() && auth()->user()->isAdmin())
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.categories.index') }}"><i class="fas fa-tags me-2"></i>Admin Panel</a></li>
                            <li><hr class="dropdown-divider"></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('orders.index') }}">My Orders</a></li>
                            <li><a class="dropdown-item" href="{{ route('products.sell') }}">Sell Products</a></li>
                            <li><a class="dropdown-item" href="{{ route('products.my-products') }}">My Products</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
                @else
                <div class="d-flex mt-2 mt-lg-0">
                    <a class="btn btn-light text-maroon me-2" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-maroon" href="{{ route('register') }}">Register</a>
                </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="pt-4 pb-4">
    <div class="container">
        <!-- Flash Messages -->
        @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}</div>
        @endif
        @if(session('info'))
        <div class="alert alert-info"><i class="fas fa-info-circle me-2"></i>{{ session('info') }}</div>
        @endif

        @yield('content')
    </div>
</main>

<!-- Footer -->
<footer class="bg-light py-4 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5>EMF-SHOP</h5>
                <p>Your one-stop online shopping destination for quality products at great prices.</p>
            </div>
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <a href="{{ route('privacy') }}" class="d-block text-maroon mb-1">Privacy Policy</a>
                <a href="{{ route('terms') }}" class="d-block text-maroon">Terms of Service</a>
            </div>
            <div class="col-md-4">
                <h5>Contact Us</h5>
                <p><i class="fas fa-envelope me-2"></i>admin@emfshop.com<br>
                   <i class="fas fa-phone me-2"></i>0951-8760638</p>
            </div>
        </div>
        <hr>
        <div class="text-center text-muted">&copy; {{ date('Y') }} EMF-SHOP. All rights reserved.</div>
    </div>
</footer>

<!-- JS Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')

</body>
</html>
