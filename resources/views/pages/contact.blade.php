@extends('layouts.app')

@section('title', ' - Contact Us')

@section('content')
<div class="container my-5">
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold mb-3" style="color:#800000;">Contact Us</h1>
            <p class="lead text-muted">We're here to help! Get in touch with our team</p>
        </div>
    </div>

    <div class="row">
        <!-- Contact Information -->
        <div class="col-lg-4 mb-5">
            <div class="card h-100 shadow-sm border-0" style="border-radius:15px;">
                <div class="card-body p-4">
                    <h3 class="h5 mb-4" style="color:#800000;">Get In Touch</h3>
                    
                    <div class="mb-4">
                        <div class="d-flex align-items-start mb-3">
                            <i class="fas fa-map-marker-alt me-3 mt-1" style="color:#800000;"></i>
                            <div>
                                <h6 class="mb-1">Address</h6>
                                <p class="text-muted mb-0">
                                    Hillside,Paldit Purok3<br>
                                    Sison,Pangasinan<br>
                                    Philippines
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex align-items-start mb-3">
                            <i class="fas fa-phone me-3 mt-1" style="color:#800000;"></i>
                            <div>
                                <h6 class="mb-1">Phone</h6>
                                <p class="text-muted mb-0">0951-8760-638</p>
                                <small class="text-muted">Mon-Fri 9:00 AM - 6:00 PM</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex align-items-start mb-3">
                            <i class="fas fa-envelope me-3 mt-1" style="color:#800000;"></i>
                            <div>
                                <h6 class="mb-1">Email</h6>
                                <p class="text-muted mb-0">admin@emfshop.com</p>
                                <small class="text-muted">We'll respond within 24 hours</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-clock me-3 mt-1" style="color:#800000;"></i>
                            <div>
                                <h6 class="mb-1">Business Hours</h6>
                                <p class="text-muted mb-1">Monday - Friday: 9:00 AM - 6:00 PM</p>
                                <p class="text-muted mb-1">Saturday: 10:00 AM - 4:00 PM</p>
                                <p class="text-muted mb-0">Sunday: Closed</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0" style="border-radius:15px;">
                <div class="card-body p-5">
                    <h3 class="h5 mb-4" style="color:#800000;">Send Us a Message</h3>

                    <!-- Success message -->
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    
                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" class="form-control" name="first_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" class="form-control" name="last_name" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" name="phone">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Subject *</label>
                            <select class="form-select" name="subject" required>
                                <option value="">Select a subject</option>
                                <option value="general">General Inquiry</option>
                                <option value="support">Customer Support</option>
                                <option value="order">Order Related</option>
                                <option value="technical">Technical Issue</option>
                                <option value="partnership">Business Partnership</option>
                                <option value="feedback">Feedback</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Message *</label>
                            <textarea class="form-control" name="message" rows="6" required></textarea>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="newsletter" value="1">
                            <label class="form-check-label">I would like to receive updates about new products and offers</label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn" style="background-color:#800000; color:white;">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="row mt-5">
        <div class="col-12">
            <h2 class="text-center h3 mb-4" style="color:#800000;">Frequently Asked Questions</h2>
        </div>
        
        <div class="col-lg-6 mb-4">
            <div class="card h-100 shadow-sm border-0" style="border-radius:15px;">
                <div class="card-body">
                    <h5 class="card-title" style="color:#800000;">
                        <i class="fas fa-question-circle me-2"></i>How can I track my order?
                    </h5>
                    <p class="card-text text-muted">
                        You can track your order by logging into your account and visiting the "My Orders" section. 
                        You'll receive email updates at each stage of your order's delivery.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mb-4">
            <div class="card h-100 shadow-sm border-0" style="border-radius:15px;">
                <div class="card-body">
                    <h5 class="card-title" style="color:#800000;">
                        <i class="fas fa-question-circle me-2"></i>What payment methods do you accept?
                    </h5>
                    <p class="card-text text-muted">
                        We accept PayPal, credit cards (Visa, MasterCard, American Express), 
                        and cash on delivery for eligible locations.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card h-100 shadow-sm border-0" style="border-radius:15px;">
                <div class="card-body">
                    <h5 class="card-title" style="color:#800000;">
                        <i class="fas fa-question-circle me-2"></i>How long does shipping take?
                    </h5>
                    <p class="card-text text-muted">
                        Standard shipping takes 3-5 business days within the Philippines. 
                        Express shipping options are available for faster delivery.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card h-100 shadow-sm border-0" style="border-radius:15px;">
                <div class="card-body">
                    <h5 class="card-title" style="color:#800000;">
                        <i class="fas fa-question-circle me-2"></i>What is your return policy?
                    </h5>
                    <p class="card-text text-muted">
                        We offer a 30-day return policy for most items. Items must be in original 
                        condition with tags attached. Please check our Privacy Policy for details.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
