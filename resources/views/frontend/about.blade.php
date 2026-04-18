@extends('component.main')
@section('content')

<!-- Page Header Start -->
  <div class="container-fluid page-header py-5 mb-5 wow fadeIn"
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
            About Us
        </h1>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">

                <li class="breadcrumb-item">
                    <a href="/" class="text-white text-decoration-none">Home</a>
                </li>

                <li class="breadcrumb-item active text-white-50" aria-current="page">
                    About
                </li>

            </ol>
        </nav>

    </div>
</div>
    <!-- Page Header End -->



<!-- hero section -->
<div class="container-xxl py-3">
    <div class="container text-center">
        
        <!-- <p class="fs-5 fw-bold text-primary">About Us</p> -->

        <h1 class="display-5 mb-4">About Srichandra Gold</h1>

        <p class="mb-4 mx-auto" style="max-width: 800px;">
            Srichandra Gold is a leading Indian rice export company dedicated to supplying premium 
            rice to international buyers. With years of experience in the rice industry, 
            we understand the importance of quality, consistency and trust in global trade.
        </p>

    </div>
</div>

  <div class="container-xxl py-4">
    <div class="container">
        <div class="row g-5 align-items-end">

            <!-- IMAGE -->
            <div class="col-lg-3 col-md-5 wow fadeInUp" data-wow-delay="0.1s">
                <img class="img-fluid rounded" src="{{asset('assets/images/about-rice.jpg')}}" alt="Rice Grains">
            </div>

            <!-- MAIN CONTENT -->
            <div class="col-lg-6 col-md-7 wow fadeInUp" data-wow-delay="0.3s">
                
                     <h1 class="display-1 text-primary mb-0">10</h1>
                    <p class="text-primary mb-4">Years of Excellence</p>

                     <h1 class="display-6 mb-4">
                        Trusted Rice Export Partner from India
                    </h1>

                <!-- ABOUT US CONTENT -->
                     <p class="mb-2">
                        <strong>Srichandra Gold</strong> is a trusted name in the global rice export industry, delivering premium quality 
                         rice from India to international markets. We specialize in BPT, HMT and JSR varieties, 
                        serving clients across the USA, Middle East and Nepal.
                     </p>

                    <p class="mb-2">
                  With a strong focus on quality, hygiene and timely delivery, we ensure our customers receive the best in every shipment.
                    </p>

            
                   <div class="my-2">
                     <a class="btn btn-primary py-3 px-4" href="{{ route('frontend.products') }}" style="background-color: #CBA75F; color: black; border-color: #091F5B;">
                    Explore Products 
                    </a>
                   </div>
            </div>

            <!-- FEATURES -->
            <div class="col-lg-3 col-md-12 wow fadeInUp" data-wow-delay="0.5s">
                <div class="row g-5">

                    <!-- QUALITY -->
                    <div class="col-12 col-sm-6 col-lg-12">
                        <div class="border-start ps-4">
                            <i class="fa fa-seedling fa-3x text-primary mb-3"></i>
                            <h4 class="mb-3">Premium Quality</h4>
                            <span>
                                Carefully processed rice with superior texture, aroma and taste, ensuring consistent quality in every batch.
                            </span>
                        </div>
                    </div>

                    <!-- EXPORT -->
                    <div class="col-12 col-sm-6 col-lg-12">
                        <div class="border-start ps-4">
                            <i class="fa fa-shipping-fast fa-3x text-primary mb-3"></i>
                            <h4 class="mb-3">Global Export</h4>
                            <span>
                                Reliable worldwide delivery with secure packaging and efficient logistics for bulk and wholesale buyers.
                            </span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
    <!-- About End -->

<!-- mission -->
<div class="container-fluid  py-5 mt-5" style="background: linear-gradient(135deg, #f8f9fa, #eef2f7);">
    <div class="container">

        <!-- HEADING -->
        <div class="text-center mb-5">
            <p class="fs-5 fw-bold text-primary">Our Foundation</p>
            <h1 class="display-5">Driven by Purpose & Vision</h1>
        </div>

        <div class="row g-4">

            <!-- MISSION -->
            <div class="col-lg-6 col-md-12 wow fadeInUp" data-wow-delay="0.1s">
                <div class="p-5 bg-white rounded-4 shadow-lg h-100 position-relative mission-card">

                    <!-- ICON -->
                    <div class="icon-box mb-4" style="background-color: #FFFCED;">
                        <i class="fa fa-bullseye fa-2x " style="color: #CBA75F;"></i>
                    </div>

                    <h3 class="mb-3 text-[#0D3A6E]">Our Mission</h3>

                    <p class="mb-0 text-muted">
                        To deliver premium-quality rice that meets international standards while 
                        building long-term relationships with global buyers through trust, 
                        consistency and reliable service.
                    </p>

                </div>
            </div>

            <!-- VISION -->
            <div class="col-lg-6 col-md-12 wow fadeInUp" data-wow-delay="0.3s">
                <div class="p-5 bg-white rounded-4 shadow-lg h-100 position-relative vision-card">

                    <!-- ICON -->
                    <div class="icon-box mb-4 " style="background-color: #FFFCED;">
                        <i class="fa fa-eye fa-2x " style="color: #CBA75F;"></i>
                    </div>

                    <h3 class="mb-3 text-[#0D3A6E]">Our Vision</h3>

                    <p class="mb-0 text-muted">
                        To become a globally recognized rice export brand known for purity, 
                        superior quality and dependable supply across international markets.
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>


<!-- end mission -->

<!-- strength -->
<div class="container-xxl py-5 my-5">
    <div class="container text-center">

        <p class="fs-5 fw-bold text-primary">Our Strengths</p>

        <h1 class="display-5 mb-5">
            What Makes Us a Trusted Export Partner
        </h1>

        <div class="row g-4">

            <div class="col-md-3 wow fadeInUp" data-wow-delay="0.1s">
                <div class="p-4 border rounded shadow-sm h-100">
                    <i class="fa fa-network-wired fa-3x text-primary mb-3"></i>
                    <h5>Strong Sourcing</h5>
                    <p>Reliable sourcing network ensuring consistent supply of quality rice.</p>
                </div>
            </div>

            <div class="col-md-3 wow fadeInUp" data-wow-delay="0.2s">
                <div class="p-4 border rounded shadow-sm h-100">
                    <i class="fa fa-cogs fa-3x text-primary mb-3"></i>
                    <h5>Modern Processing</h5>
                    <p>Advanced milling and sorting techniques for superior grain quality.</p>
                </div>
            </div>

            <div class="col-md-3 wow fadeInUp" data-wow-delay="0.3s">
                <div class="p-4 border rounded shadow-sm h-100">
                    <i class="fa fa-globe fa-3x text-primary mb-3"></i>
                    <h5>Export Expertise</h5>
                    <p>Strong experience in handling international shipments and compliance.</p>
                </div>
            </div>

            <div class="col-md-3 wow fadeInUp" data-wow-delay="0.4s">
                <div class="p-4 border rounded shadow-sm h-100">
                    <i class="fa fa-user-tie fa-3x text-primary mb-3"></i>
                    <h5>Customer Focus</h5>
                    <p>Dedicated to building long-term partnerships with global clients.</p>
                </div>
            </div>

        </div>

    </div>
</div>
<!-- end strength -->

<!-- infra -->
 <div class="container-fluid py-5 bg-light">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- TEXT -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                
                <p class="fs-5 fw-bold text-primary">Infrastructure</p>

                <h1 class="display-5 mb-4">
                    Advanced Processing & Quality Assurance
                </h1>

                <p class="mb-4">
                    We utilize modern milling, sorting and packaging facilities to ensure 
                    every grain meets international export standards. Our infrastructure is 
                    designed to maintain hygiene, preserve freshness and deliver consistent quality.
                </p>

                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Automated milling process</li>
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Advanced sorting & grading</li>
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Hygienic packaging systems</li>
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Export-quality assurance checks</li>
                </ul>

            </div>

            <!-- IMAGE -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <img class="img-fluid rounded" src="{{asset('assets/images/export.jpg')}}" alt="Rice Processing">
            </div>

        </div>
    </div>
</div>
<!-- infra -->

<!-- team -->

<div class="container-fluid py-5 bg-white">
    <div class="container">

        <!-- HEADING -->
        <div class="text-center mb-5">
            <p class="text-warning fw-bold">Our Team</p>
            <h2 class="fw-bold">Connect With Our Experts</h2>
            <p class="text-muted">Reach out to our leadership and sales team for business inquiries, exports` and partnerships.</p>
        </div>

        <div class="row g-4">

            <!-- PERSON 1 -->
            <div class="col-lg-3 col-md-6">
                <div class="p-4 border rounded-4 h-100 shadow-sm text-center">

                    <h5 class="fw-bold mb-1">Vikas Bhardwaj</h5>
                    <p class="text-warning small mb-2">Consultant</p>
                      <!-- ICON + LABEL -->
                    <div class="mb-2 d-flex justify-content-center align-items-center gap-2">
                         <i class="fa fa-envelope fa-lg text-primary"></i>
                        <strong>Email:</strong>
                    </div>
                    <a href="mailto:vikas.vrk1989@gmail.com" class="text-decoration-none text-muted"> vikas.vrk1989@gmail.com</a>
                    <hr>


                </div>
            </div>

            <!-- PERSON 2 -->
            <div class="col-lg-3 col-md-6">
                <div class="p-4 border rounded-4 h-100 shadow-sm text-center">

                    <h5 class="fw-bold mb-1">Pawan Sharma</h5>
                    <p class="text-warning small mb-2">Sales Manager</p>
                     <div class="mb-2 d-flex justify-content-center align-items-center gap-2">
                         <i class="fa fa-envelope fa-lg text-primary"></i>
                         <strong>Email:</strong>
                    </div>
                   <a href="mailto:pawanpk12@gmail.com" class="text-decoration-none text-muted">pawanpk12@gmail.com</a>
                    <hr>

                </div>
            </div>

            <!-- PERSON 3 -->
            <div class="col-lg-3 col-md-6">
                <div class="p-4 border rounded-4 h-100 shadow-sm text-center">

                    <h5 class="fw-bold mb-1">Chandra Vadan Samineni</h5>
                    <p class="text-warning small mb-2">Managing Director</p>
                     <div class="mb-2 d-flex justify-content-center align-items-center gap-2">
                         <i class="fa fa-envelope fa-lg text-primary"></i>
                            <strong>Email:</strong>
                    </div>
                     <a href="mailto:scvchandras@gmail.com" class="text-decoration-none text-muted">scvchandras@gmail.com</a>
                    <hr>
                    
                </div>
            </div>

            <!-- PERSON 4 -->
            <div class="col-lg-3 col-md-6">
                <div class="p-4 border rounded-4 h-100 shadow-sm text-center">

                    <h5 class="fw-bold mb-1">Satish Kumar Mande</h5>
                    <p class="text-warning small mb-2">Operations Executive</p>
                     <div class="mb-2 d-flex justify-content-center align-items-center gap-2">
                         <i class="fa fa-envelope fa-lg text-primary"></i>
                            <strong>Email:</strong>
                    </div>
                 <a href="mailto:mandesatishkumar@gmail.com" class="text-decoration-none text-muted">mandesatishkumar@gmail.com</a>
                    <hr>
                    
                </div>
            </div>

        </div>

    </div>
</div>


@endsection