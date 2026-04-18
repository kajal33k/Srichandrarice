@extends('component.main')
@section('content')

<div class="container-fluid page-header py-5 mb-0 wow fadeIn"
     data-wow-delay="0.1s"
     style="
        background:
          linear-gradient(rgba(18, 58, 90, 0.6), rgba(27, 63, 92, 0.6)),
        url('{{ asset('assets/images/carousel-1.jpg') }}') center center no-repeat;
        background-size: cover;
        background-position: center;
        min-height: 300px;
     ">

    <div class="container text-center py-5">

        <h1 class="fw-bold text-white mb-3"
            style="font-size: clamp(28px, 5vw, 60px);">
            Certification
        </h1>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">

                <li class="breadcrumb-item">
                    <a href="/" class="text-white text-decoration-none">Home</a>
                </li>

                <li class="breadcrumb-item active text-white-50" aria-current="page">
                    Certifications
                </li>

            </ol>
        </nav>

    </div>
</div>


    <!-- Certifications -->




<div class="container-fluid py-5 bg-light">
    <div class="container">

        <!-- HEADING -->
        <div class="text-center mb-5">
            <p class="text-primary fw-bold">Certifications</p>
            <h2 class="fw-bold">Our Compliance & Export Credentials</h2>
            <p class="text-muted mx-auto" style="max-width:700px;">
                We adhere to international standards and regulatory requirements to ensure safe, legal and high-quality rice exports worldwide.
            </p>
        </div>

<div class="row g-4">

    <!-- APEDA -->
    <div class="col-lg-4 col-md-6">
        <div class="p-4 border rounded-4 h-100 shadow-sm bg-white text-center card-hover">
            <div class="mb-3">
                <img src="{{ asset('assets/images/logo.jpg') }}" alt="APEDA Logo" style="height:60px;">
            </div>
            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                <div class="text-primary fs-5">
                    <i class="fa fa-globe"></i>
                </div>
                <h5 class="fw-bold mb-0">APEDA Registration</h5>
            </div>
            <p class="text-muted mb-0 small">
               Registered with the Agricultural and Processed Food Products Export Development Authority (APEDA), ensuring compliance with export standards for agricultural products including rice.
            </p>
        </div>
    </div>

    <!-- IEC -->
    <div class="col-lg-4 col-md-6">
        <div class="p-4 border rounded-4 h-100 shadow-sm bg-white text-center card-hover">
            <div class="mb-3">
                <img src="{{ asset('assets/images/logo.jpg') }}" alt="IEC Logo" style="height:60px;">
            </div>
            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                <div class="text-primary fs-5">
                    <i class="fa fa-id-card"></i>
                </div>
                <h5 class="fw-bold mb-0">IEC (Import Export Code)</h5>
            </div>
            <p class="text-muted mb-0 small">
               Possession of a valid IEC allows us to legally import and export goods internationally, ensuring smooth and compliant cross-border trade operations.
            </p>
        </div>
    </div>

    <!-- FSSAI -->
    <div class="col-lg-4 col-md-6">
        <div class="p-4 border rounded-4 h-100 shadow-sm bg-white text-center card-hover">
            <div class="mb-3">
                <img src="{{ asset('assets/images/logo.jpg') }}" alt="FSSAI Logo" style="height:60px;">
            </div>
            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                <div class="text-primary fs-5">
                    <i class="fa fa-shield-alt"></i>
                </div>
                <h5 class="fw-bold mb-0">FSSAI Certified</h5>
            </div>
            <p class="text-muted mb-0 small">
                Certified by the Food Safety and Standards Authority of India (FSSAI), guaranteeing food safety, hygiene and quality standards in our rice processing and packaging.
            </p>
        </div>
    </div>

    <!-- LUT -->
    <div class="col-lg-4 col-md-6">
        <div class="p-4 border rounded-4 h-100 shadow-sm bg-white text-center card-hover">
            <div class="mb-3">
                <img src="{{ asset('assets/images/logo.jpg') }}" alt="LUT Logo" style="height:60px;">
            </div>
            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                <div class="text-primary fs-5">
                    <i class="fa fa-file-alt"></i>
                </div>
                <h5 class="fw-bold mb-0">LUT (Letter of Undertaking)</h5>
            </div>
            <p class="text-muted mb-0 small">
                Enables us to export goods without paying IGST, improving cost efficiency and ensuring faster international trade transactions.
            </p>
        </div>
    </div>

    <!-- Export Insurance -->
    <div class="col-lg-4 col-md-6">
        <div class="p-4 border rounded-4 h-100 shadow-sm bg-white text-center card-hover">
            <div class="mb-3">
                <img src="{{ asset('assets/images/logo.jpg') }}" alt="Insurance Logo" style="height:60px;">
            </div>
            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                <div class="text-primary fs-5">
                    <i class="fa fa-shield-alt"></i>
                </div>
                <h5 class="fw-bold mb-0">Export Insurance</h5>
            </div>
            <p class="text-muted mb-0 small">
               Our shipments are protected with export insurance, safeguarding against risks such as payment defaults and transit losses for secure global trade.
            </p>
        </div>
    </div>

</div>



@endsection