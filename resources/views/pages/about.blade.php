@extends('layouts.app')

@section('title', ' - About Us')

@section('content')

<style>
    /* Maroon Theme */
    :root {
        --maroon: #800000;
        --maroon-light: #a83232;
        --text-dark: #000;
        --text-muted: #555;
    }

    /* Team Card */
    .team-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 30px;
        border-top: 4px solid var(--maroon);
        transition: 0.3s ease;
        box-shadow: 0 6px 20px rgba(0,0,0,0.10);
    }

    .team-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.18);
        border-color: var(--maroon-light);
    }

    /* Team Image */
    .team-img {
        width: 160px;
        height: 160px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid var(--maroon);
        box-shadow: 0 5px 15px rgba(0,0,0,0.20);
        transition: 0.3s;
    }

    .team-card:hover .team-img {
        transform: scale(1.05);
        border-color: var(--maroon-light);
    }

    /* Text */
    .team-name {
        font-weight: 700;
        color: var(--text-dark);
    }

    .team-role {
        color: var(--maroon);
        font-weight: 600;
    }

    .team-text {
        color: var(--text-muted);
    }

    /* Section Background */
    .team-section {
        background: #ffffff;
        padding: 60px 0;
    }
</style>


<div class="container my-5">

    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold mb-3" style="color:var(--maroon);">About EMF-SHOP</h1>
            <p class="lead" style="color:var(--text-muted);">
                Your trusted partner in online shopping excellence
            </p>
        </div>
    </div>


    <!-- Meet Our Team -->
    <section class="team-section">
        <div class="container">

            <!-- Section Title -->
            <div class="row mb-5 text-center">
                <div class="col-12">
                    <h2 class="fw-bold" style="color:var(--maroon);">Meet Our Team</h2>
                    <p style="color:var(--text-muted);">The passionate people behind EMF-SHOP</p>
                </div>
            </div>

            <div class="row g-4">

                <!-- Member 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-card text-center">

                        <img src="backend/img/user mary.jpg" class="team-img mb-3">

                        <h5 class="team-name">MARY LAWRANCE BALANE</h5>
                        <p class="team-role">Lead Developer</p>

                        <p class="team-text small">
                            Expert in PHP, Laravel, and database engineering who ensures smooth,
                            secure, and high-performance system functionality.
                        </p>
                    </div>
                </div>

                <!-- Member 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-card text-center">

                        <img src="backend/img/user elvin.jpg" class="team-img mb-3">

                        <h5 class="team-name">ELVIN OSIDA</h5>
                        <p class="team-role">System Designer</p>

                        <p class="team-text small">
                            Creates clean, modern, and responsive UI/UX layouts that elevate the
                            user shopping experience.
                        </p>
                    </div>
                </div>

                <!-- Member 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-card text-center">

                        <img src="backend/img/user frankie.jpg" class="team-img mb-3">

                        <h5 class="team-name">FRANKIE PARINO</h5>
                        <p class="team-role">Project Coordinator</p>

                        <p class="team-text small">
                            Ensures organized workflow, timely outputs, and smooth coordination
                            across all development tasks.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- Contact CTA -->
    <div class="row mt-5">
        <div class="col-lg-8 mx-auto text-center">
            <div class="card shadow-sm rounded-4" style="background:var(--maroon); color:white;">
                <div class="card-body p-5">
                    <h3 class="mb-3">Want to Know More?</h3>
                    <p class="mb-4">
                        We'd love to hear from you! Whether you have questions, feedback, or simply
                        want to reach out, our team is ready to assist anytime.
                    </p>
                    <a href="{{ route('contact') }}" class="btn btn-light btn-lg rounded-pill">
                        <i class="fas fa-envelope me-2"></i>Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
