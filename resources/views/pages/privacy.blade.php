@extends('layouts.app')

@section('title', ' - Privacy Policy')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-maroon shadow-sm">
            <div class="card-header bg-maroon text-white">
                <h1><i class="fas fa-shield-alt me-2"></i>Privacy Policy</h1>
            </div>
            <div class="card-body">
                <p class="lead text-maroon">Your privacy is important to us. This Privacy Policy explains how we collect, use, and protect your information.</p>
                
                <h4 class="text-maroon">Information We Collect</h4>
                <p>We collect information you provide directly to us, such as when you create an account, make a purchase, or contact us for support.</p>
                
                <h4 class="text-maroon">How We Use Your Information</h4>
                <ul>
                    <li>To provide and maintain our services</li>
                    <li>To process transactions and send related information</li>
                    <li>To send technical notices and support messages</li>
                    <li>To communicate with you about products, services, and events</li>
                </ul>
                
                <h4 class="text-maroon">Information Sharing</h4>
                <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy.</p>
                
                <h4 class="text-maroon">Data Security</h4>
                <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
                
                <h4 class="text-maroon">Contact Us</h4>
                <p>If you have any questions about this Privacy Policy, please contact us at <a href="mailto:privacy@emfshop.com" class="text-maroon">privacy@emfshop.com</a></p>
                
                <p class="text-muted mt-4"><small>Last updated: {{ date('F d, Y') }}</small></p>
            </div>
        </div>
    </div>
</div>
@endsection
