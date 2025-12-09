@extends('layouts.app')

@section('title', ' - Terms of Service')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-maroon shadow-sm">
            <div class="card-header bg-maroon text-white">
                <h1><i class="fas fa-file-contract me-2"></i>Terms of Service</h1>
            </div>
            <div class="card-body">
                <p class="lead text-maroon">Please read these Terms of Service carefully before using our website and services.</p>
                
                <h4 class="text-maroon">Acceptance of Terms</h4>
                <p>By accessing and using this website, you accept and agree to be bound by the terms and provisions of this agreement.</p>
                
                <h4 class="text-maroon">Use License</h4>
                <p>Permission is granted to temporarily download one copy of the materials on SmartShopPH's website for personal, non-commercial transitory viewing only.</p>
                
                <h4 class="text-maroon">Product Information</h4>
                <ul>
                    <li>We strive to provide accurate product descriptions and pricing</li>
                    <li>All prices are subject to change without notice</li>
                    <li>We reserve the right to limit quantities on any item</li>
                </ul>
                
                <h4 class="text-maroon">Ordering and Payment</h4>
                <ul>
                    <li>All orders are subject to acceptance and availability</li>
                    <li>We reserve the right to refuse or cancel any order</li>
                    <li>Payment must be received in full before shipment</li>
                </ul>
                
                <h4 class="text-maroon">Disclaimer</h4>
                <p>The materials on SmartShopPH's website are provided on an 'as is' basis. EMF_SHOP makes no warranties, expressed or implied, and hereby disclaims and negates all other warranties including without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights.</p>
                
                <h4 class="text-maroon">Contact Information</h4>
                <p>If you have any questions about these Terms of Service, please contact us at <a href="mailto:legal@emfshop.com" class="text-maroon">legal@emfshp.com</a></p>
                
                <p class="text-muted mt-4"><small>Last updated: {{ date('F d, Y') }}</small></p>
            </div>
        </div>
    </div>
</div>
@endsection
