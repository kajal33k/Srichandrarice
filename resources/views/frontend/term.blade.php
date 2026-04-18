@extends('component.main')
@section('content')


<!-- Page Header Start -->
     <div class="container-fluid page-header py-5 mb-5 wow fadeIn"
     data-wow-delay="0.1s"
     style="
        background:
        linear-gradient(rgba(15, 66, 41, 0.6), rgba(15, 66, 41, 0.6)),
        url('{{ asset('assets/images/carousel-1.jpg') }}') center center no-repeat;
        background-size: cover;
        background-position: center;
        min-height: 300px;
     ">

    <div class="container text-center py-5">

        <h1 class="fw-bold text-white mb-3"
            style="font-size: clamp(28px, 5vw, 60px);">
            Terms
        </h1>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">

                <li class="breadcrumb-item">
                    <a href="/" class="text-white text-decoration-none">Home</a>
                </li>

                <li class="breadcrumb-item active text-white-50" aria-current="page">
                    Terms
                </li>

            </ol>
        </nav>

    </div>
</div>
    <!-- Page Header End -->
<div class="container py-5">
    <div class="policy-container">

        <!-- TITLE -->
        <h2 class="fw-bold mb-3">Privacy Policy – Sri Chandra Gold</h2>
        <!-- <p class="text-muted">Effective Date: [Add Date]</p> -->

        <!-- INTRO -->
        <h4 class="mt-4">1. Our Commitment to Your Privacy</h4>
        <p>
            Welcome to <strong>Sri Chandra Gold</strong>. We respect your privacy and are committed to protecting your personal information.
            This policy explains how we collect, use and safeguard your data when you interact with our website or services.
        </p>

        <!-- DATA COLLECTION -->
        <h4 class="mt-4">2. Information We Collect</h4>
        <ul>
            <li><strong>Personal Information:</strong> Name, phone number, email, address</li>
            <li><strong>Business Details:</strong> GST, company name (for bulk buyers)</li>
            <li><strong>Order Details:</strong> BPT, JSR, HMT rice orders, quantity, packaging</li>
            <li><strong>Communication:</strong> Emails, inquiries, support requests</li>
            <li><strong>Usage Data:</strong> IP address, browser, pages visited</li>
        </ul>

        <!-- USAGE -->
        <h4 class="mt-4">3. How We Use Your Information</h4>
        <ul>
            <li>To process rice orders and inquiries</li>
            <li>To manage wholesale and retail clients</li>
            <li>To provide customer support</li>
            <li>To improve our services and website</li>
            <li>To send updates (only if opted-in)</li>
        </ul>

        <!-- PRODUCTS -->
        <h4 class="mt-4">4. Product Information</h4>
        <p>
            We deal in premium rice varieties including <strong>BPT, JSR and HMT</strong>.
            Product quality is maintained through strict sourcing and processing standards.
            However, natural variations may occur due to agricultural conditions.
        </p>

        <!-- SHARING -->
        <h4 class="mt-4">5. Sharing of Information</h4>
        <p>We do not sell your personal data. We may share information with:</p>
        <ul>
            <li>Delivery partners for order fulfillment</li>
            <li>Payment gateways (if applicable)</li>
            <li>Technical service providers</li>
        </ul>

        <!-- COOKIES -->
        <h4 class="mt-4">6. Cookies</h4>
        <p>
            Our website may use cookies to enhance your experience. You can disable cookies in your browser settings.
        </p>

        <!-- SECURITY -->
        <h4 class="mt-4">7. Data Security</h4>
        <p>
            We take reasonable measures to protect your data, but no system is 100% secure.
        </p>

        <!-- TERMS -->
        <h4 class="mt-4">8. Terms of Use</h4>
        <ul>
            <li>All content belongs to Sri Chandra Gold</li>
            <li>Unauthorized use is prohibited</li>
            <li>Prices and availability may change without notice</li>
            <li>Orders are subject to confirmation</li>
        </ul>

        <!-- UPDATES -->
        <h4 class="mt-4">9. Policy Updates</h4>
        <p>
            We may update this policy from time to time. Please check this page periodically.
        </p>

        <!-- CONTACT -->
        <h4 class="mt-4">10. Contact Us</h4>
        <p>
            <strong>Sri Chandra Gold</strong><br>
            83 A 2 Bhavani Nagar, Kodad, Suryapet Dist Telangana, 508206, India.<br>
            Phone:  +91 77991 45678<br>
            Email:  samineniventures18@gmail.com
        </p>

    </div>
</div>


@endsection