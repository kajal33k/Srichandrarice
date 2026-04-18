@extends('component.main')
@section('content')
<style>
    /* Default (desktop) */
/* Default (Laptop/Desktop) */
.site-logo {
    width: 160px;
    height: 160px;
}

/* Large Tablet */
@media (max-width: 992px) {
    .site-logo {
        width: 140px;
        height: 140px;
    }
}

/* 468px – 768px (MAKE IT LIKE LAPTOP) */
@media (min-width: 468px) and (max-width: 768px) {

    .hero-panel .d-flex {
        flex-direction: row !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: left !important;
    }

    .hero-panel .navbar-brand {
        margin-bottom: 0 !important;
        margin-right: 15px !important;
    }

    .site-logo {
        width: 48px !important;
        height: 48px !important;
    }
}

/* Small Mobile */
@media (max-width: 480px) {
    .site-logo {
        display: none;
    }
}
@media (min-width: 468px) and (max-width: 768px) {
    
    .tab {
        flex-direction: row !important;
        justify-content: center !important;
    }

    .tab a {
        width: auto !important;
    }
}
    .testimonial-section .testimonial-slider {
        min-height: 260px;
        transition: border-color 0.3s;
    }

    .testimonial-nav {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        font-size: 1.4rem;
        color: #0d1d6e;
        background-color: #FBF6E3;
    }

    .testimonial-nav:hover {
        background-color: #efdfa1;
        color: #FBF6E3;
    }
</style>
    <!-- Carousel Start -->
    <div class="container-fluid p-0 wow fadeIn" data-wow-delay="0.1s">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="{{ asset('assets/images/rice-field (2).jpg') }}" alt="Image">

                    <div class="carousel-caption d-flex align-items-center justify-content-center p-0">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8 text-center text-lg-start">

                                <div class="hero-panel rounded-4 p-2 p-md-5 ">

                                   <div class=" d-flex flex-column flex-md-row align-items-center justify-content-center justify-content-lg-start gap-3 mb-2">
                                            <a href="{{ route('frontend.index') }}" class="navbar-brand d-flex align-items-center p-0 m-0 mb-2 mb-md-0">
                                                <img src="{{ asset('assets/images/logo.jpg') }}"
                                                     alt="Sri Chandra Gold Logo"
                                                     class="img-fluid rounded-circle site-logo"
                                                     style="width: clamp(110px, 20vw, 180px); height: clamp(110px, 20vw, 180px); object-fit: cover;">
                                            </a>
                                               <div class="text-center text-md-start">
                                                <h1 class="display-6 display-md-4 fw-bold gold-gradient text-white mb-1" style="line-height:1.1; font-size: clamp(32px, 4vw, 52px);">
                                                    Srichandra Gold
                                                </h1>
                                                <p class="text-black fw-bold text-uppercase mb-0" style="letter-spacing:3px; font-size:14px; color:black">
                                                    Premium Rice Exporter
                                                </p>
                                            </div>
                                        
                                        </div>

                                        <h2 class="display-5 fw-bold text-white md:mb-3 mb-1" style="line-height:1.1;">
                                            Premium Rice <br class="d-none d-md-block">
                                            for Global Markets
                                        </h2>

                                        <p class="text-white-50 md:mb-4 mb-1" style="max-width:640px; font-size:16px;">
                                            Hand-harvested from single-origin farms, our signature BPT, HMT and JSR
                                            grades combine soft texture, natural aroma and export-grade consistency
                                            demanded by chefs worldwide.
                                        </p>

                                  <div class="tab d-flex flex-column flex-md-row gap-3 justify-content-center justify-content-lg-start">

    <a href="{{ route('frontend.contact') }}" class="btn btn-primary border-success px-3 px-md-4 py-2 py-md-3 fw-semibold shadow" style="background-color: #CBA75F; color: white; border-color: #091F5B;">
        Get Quote
    </a>

    <a href="{{ route('frontend.products') }}" class="btn btn-outline-light px-3 px-md-4 py-2 py-md-3 fw-semibold shadow">
        View Products
    </a>

</div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="{{ asset('assets/images/hero-rice2.jpg') }}" alt="Image">

                    <div class="carousel-caption d-flex align-items-center justify-content-center p-0">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8 text-center text-lg-start">

                                    <div class="hero-panel hero-panel-alt rounded-4 p-4 p-md-5">

                                        <div class=" d-flex flex-column flex-md-row align-items-center justify-content-center justify-content-lg-start gap-3 mb-2">
                                            <a href="{{ route('frontend.index') }}" class="navbar-brand d-flex align-items-center p-0 m-0 mb-2 mb-md-0">
                                                <img src="{{ asset('assets/images/logo.jpg') }}"
                                                     alt="Sri Chandra Gold Logo"
                                                     class="img-fluid rounded-circle site-logo"
                                                     style="width: clamp(110px, 20vw, 180px); height: clamp(110px, 20vw, 180px); object-fit: cover;">
                                            </a>
                                               <div class="text-center text-md-start">
                                                <h1 class="display-6 display-md-4 fw-bold gold-gradient text-white mb-1" style="line-height:1.1; font-size: clamp(32px, 4vw, 52px);">
                                                    Srichandra Gold
                                                </h1>
                                                <p class="text-black fw-bold text-uppercase mb-0" style="letter-spacing:3px; font-size:14px; color:black">
                                                    Premium Rice Exporter
                                                </p>
                                            </div>
                                        
                                        </div>


                                        <h2 class="display-5 fw-bold text-white mb-3" style="line-height:1.1;">
                                            Export-ready  <br class="d-none d-md-block">
                                            for Culinary Professionals
                                        </h2>

                                        <p class="text-white-50 mb-4" style="max-width:640px; font-size:16px;">
                                            Precision milling, premium packaging and weekly compliance updates keep our
                                            export partners ahead of seasonality and regulatory demands.
                                        </p>

                                       
<div class="tab d-flex flex-column flex-md-row gap-3 justify-content-center justify-content-lg-start">

    <a href="{{ route('frontend.contact') }}" class="btn btn-primary border-success px-3 px-md-4 py-2 py-md-3 fw-semibold shadow" style="background-color: #CBA75F; color: white; border-color: #091F5B;">
        Get Quote
    </a>

    <a href="{{ route('frontend.products') }}" class="btn btn-outline-light px-3 px-md-4 py-2 py-md-3 fw-semibold shadow">
        View Products
    </a>

</div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Top Feature Start -->
    <div class="container-fluid top-feature py-3 pt-lg-0">
        <div class="container py-5 pt-lg-0">
            <div class="row gx-0">
                <div class="col-lg-4 wow fadeIn" data-wow-delay="0.1s">
               <div class="bg-white shadow d-flex align-items-center h-100 p-3" style="min-height: 160px;">
    
       <div class="d-flex align-items-start w-100">
        
        <!-- ICON -->
        <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle bg-light"
             style="width: 60px; height: 60px;">
            <i class="fa fa-shield-alt text-primary"></i>
        </div>

        <!-- CONTENT -->
        <div class="ps-3">
            <h5 class="mb-1 fw-semibold">Quality Assured Rice</h5>
            <p class="mb-0 text-muted" style="font-size: 14px; line-height: 1.6;">
                We deliver premium-grade rice with strict quality checks, ensuring purity, consistency and superior taste in every grain.
            </p>
        </div>

        </div>

        </div>
                </div>
                <div class="col-lg-4 wow fadeIn" data-wow-delay="0.3s">
                    <div class="bg-white shadow d-flex align-items-center h-100 px-2" style="min-height: 160px;">
                     <div class="d-flex align-items-start">

    <!-- ICON -->
    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle bg-light"
         style="width: 60px; height: 60px;">
        <i class="fa fa-users text-primary"></i>
    </div>

    <!-- CONTENT -->
    <div class="ps-3">
        <h5 class="mb-1 fw-semibold">Global Export Support</h5>
        <p class="mb-0 text-muted" style="font-size: 14px; line-height: 1.6;">
            Reliable bulk supply with secure packaging and timely delivery for international buyers and distributors worldwide.
        </p>
    </div>

</div>
                    </div>
                </div>
                  <div class="col-lg-4 wow fadeIn" data-wow-delay="0.3s">
                    <div class="bg-white shadow d-flex align-items-center h-100 px-2" style="min-height: 160px;">
                  <div class="d-flex align-items-start">

    <!-- ICON -->
    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle bg-light"
         style="width: 60px; height: 60px;">
        <i class="fa fa-phone text-primary"></i>
    </div>

    <!-- CONTENT -->
    <div class="ps-3">
        <h5 class="mb-1 fw-semibold">Trusted Partnerships</h5>
        <p class="mb-0 text-muted" style="font-size: 14px; line-height: 1.6;">
            Creating lasting relationships with buyers through transparency, consistent pricing and dependable service support.
        </p>
    </div>

</div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    <!-- Top Feature End -->




<div class="container-fluid py-5 bg-light">
    <div class="container">

        <!-- HEADING -->
        <div class="text-center mb-5">
            <p class="fs-5 fw-bold text-primary">Rice Categories</p>
            <h1 class="fw-bold mb-3" style="font-size: clamp(26px, 4vw, 40px);">
                Explore Our Rice Varieties
            </h1>
            <p class="text-muted mx-auto" style="max-width:700px;">
                Choose the right rice category for your market and menu, from premium rice to bulk-ready rice.
            </p>
        </div>

        <div class="row g-3 d-flex justify-content-center gap-5">

          
            <!-- CARD 2 -->
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow rounded-4 overflow-hidden">

                    <img src="{{ asset('assets/images//products/30kg/bpt30green - Copy.png') }}"
                         alt="BPT Rice"
                         style="width:100%; height:320px; object-fit:cover;">

                    <div class="card-body d-flex flex-column">
                        <p class="text-primary small fw-bold mb-2">Specialty</p>
                        <h5 class="fw-bold">BPT Rice</h5>
                        <p class="text-muted" style="font-size:14px;">
                            Fine-grain rice ideal for daily meals and premium markets.
                        </p>

                        <a href="{{ route('frontend.product.bpt') }}"
                           class="btn btn-outline-primary mt-auto w-100">
                            View Details
                        </a>
                    </div>

                </div>
            </div>

            <!-- CARD 3 -->
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow rounded-4 overflow-hidden">

                    <img src="{{ asset('assets/images//products/30kg/hmt30purple - Copy.png') }}"
                         alt="HMT Rice"
                         style="width:100%; height:320px; object-fit:cover;">

                    <div class="card-body d-flex flex-column">
                        <p class="text-primary small fw-bold mb-2">Everyday</p>
                        <h5 class="fw-bold">HMT Rice</h5>
                        <p class="text-muted" style="font-size:14px;">
                            Reliable rice with smooth texture and long shelf life.
                        </p>

                        <a href="{{ route('frontend.product.hmt') }}"
                           class="btn btn-outline-primary mt-auto w-100">
                            View Details
                        </a>
                    </div>

                </div>
            </div>

            <!-- CARD 4 -->
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow rounded-4 overflow-hidden">

                    <img src="{{ asset('assets/images/products/30kg/jsr30daily - Copy.png') }}"
                         alt="JSR Rice"
                         style="width:100%; height:320px; object-fit:cover;">

                    <div class="card-body d-flex flex-column">
                        <p class="text-primary small fw-bold mb-2">Premium Grain</p>
                        <h5 class="fw-bold">JSR Rice</h5>
                        <p class="text-muted" style="font-size:14px;">
                            Long grains with excellent cooking expansion and appearance.
                        </p>

                        <a href="{{ route('frontend.product.jsr') }}"
                           class="btn btn-outline-primary mt-auto w-100">
                            View Details
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
    <!-- Rice Categories End -->

    <!-- About Start -->
<div class="container-xxl py-3">
    <div class="container text-center">
        
        <!-- <p class="fs-5 fw-bold text-primary">About Us</p> -->

        <h1 class="display-5 mb-4 pt-5">About Srichandra Gold</h1>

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
                     <a class="btn btn-primary py-3 px-4" href="{{ route('frontend.products') }}"  style="background-color: #CBA75F; color: black; border-color: #091F5B;">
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


    <!-- Facts Start -->
    <div class="container-fluid facts my-5 py-5" data-parallax="scroll" data-image-src="{{asset('assets/images/field-rice.jpg')}}">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.1s">
                    <h1 class="display-4 text-white" data-toggle="counter-up">20</h1>
                    <p class="fs-6 fw-semi-bold text-light">K Tons</p>
                    <span class="fs-5 fw-semi-bold text-light">Annual Capacity</span>
                </div>
                <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.3s">
                    <h1 class="display-4 text-white" data-toggle="counter-up">10</h1>
                    <p class="fs-6 fw-semi-bold text-light">Years</p>
                    <span class="fs-5 fw-semi-bold text-light">Markets Served</span>
                </div>
                <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.5s">
                    <h1 class="display-4 text-white" data-toggle="counter-up">5</h1>
                    <p class="fs-6 fw-semi-bold text-light">Years</p>
                    <span class="fs-5 fw-semi-bold text-light">Export</span>
                </div>
                <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.7s">
                    <h1 class="display-4 text-white" data-toggle="counter-up">99</h1>
                    <p class="fs-6 fw-semi-bold text-light">%</p>
                    <span class="fs-5 fw-semi-bold text-light">Quality Score</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Facts End -->


    <!-- Features Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 align-items-center">

            <!-- LEFT CONTENT -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                
                <p class="fs-5 fw-bold text-primary">Why Choose Us</p>

                <h1 class="display-5 mb-4">
                    Your Reliable Partner for Quality Rice Export
                </h1>

                <p class="mb-4">
                    At Srichandra Gold, we focus on delivering premium rice that meets global expectations. 
                    From sourcing to packaging and export, every step is handled with precision to ensure quality, consistency, 
                    and timely delivery for our international clients.
                </p>

                <!-- KEY POINTS -->
                <ul class="list-unstyled mb-4">
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Premium quality grains</li>
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Strict quality control process</li>
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> International export standards</li>
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Reliable supply chain management</li>
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Competitive pricing for bulk buyers</li>
                </ul>

                <a class="btn btn-primary py-3 px-4" href="{{ route('frontend.products') }}"  style="background-color: #CBA75F; color: black; border-color: #091F5B;">
                    Explore Products 
                </a>
            </div>

            <!-- RIGHT FEATURES -->
            <div class="col-lg-6">
                <div class="row g-4 align-items-center">

                    <!-- COLUMN 1 -->
                    <div class="col-md-6">
                        <div class="row g-4">

                            <!-- QUALITY -->
                            <div class="col-12 wow fadeIn" data-wow-delay="0.3s">
                                <div class="text-center rounded py-5 px-4" style="box-shadow: 0 0 45px rgba(0,0,0,.08);">
                                    
                                    <div class="btn-square bg-light rounded-circle mx-auto mb-4" style="width:90px;height:90px;">
                                        <i class="fa fa-seedling fa-3x text-primary"></i>
                                    </div>

                                    <h4 class="mb-2">Premium Quality</h4>
                                    <span>Finely processed grains with superior taste, texture and purity.</span>
                                </div>
                            </div>

                            <!-- QUALITY CONTROL -->
                            <div class="col-12 wow fadeIn" data-wow-delay="0.5s">
                                <div class="text-center rounded py-5 px-4" style="box-shadow: 0 0 45px rgba(0,0,0,.08);">
                                    
                                    <div class="btn-square bg-light rounded-circle mx-auto mb-4" style="width:90px;height:90px;">
                                        <i class="fa fa-shield-alt fa-3x text-primary"></i>
                                    </div>

                                    <h4 class="mb-2">Strict Quality Control</h4>
                                    <span>Multiple quality checks to ensure consistency and export-grade standards.</span>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- COLUMN 2 -->
                    <div class="col-md-6">
                        <div class="row g-4">

                            <!-- EXPORT -->
                            <div class="col-12 wow fadeIn" data-wow-delay="0.7s">
                                <div class="text-center rounded py-5 px-4" style="box-shadow: 0 0 45px rgba(0,0,0,.08);">
                                    
                                    <div class="btn-square bg-light rounded-circle mx-auto mb-4" style="width:90px;height:90px;">
                                        <i class="fa fa-globe fa-3x text-primary"></i>
                                    </div>

                                    <h4 class="mb-2">International Standards</h4>
                                    <span>Compliant with global export regulations and packaging norms.</span>
                                </div>
                            </div>

                            <!-- SUPPLY -->
                            <div class="col-12 wow fadeIn" data-wow-delay="0.9s">
                                <div class="text-center rounded py-5 px-4" style="box-shadow: 0 0 45px rgba(0,0,0,.08);">
                                    
                                    <div class="btn-square bg-light rounded-circle mx-auto mb-4" style="width:90px;height:90px;">
                                        <i class="fa fa-truck fa-3x text-primary"></i>
                                    </div>

                                    <h4 class="mb-2">Reliable Supply</h4>
                                    <span>Efficient logistics and timely delivery for bulk and wholesale orders.</span>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
    <!-- Features End -->


    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="fs-5 fw-bold text-primary">Our Services</p>
                <h1 class="display-5 mb-5">Services That We Offer For You</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item rounded d-flex h-100">
                        <div class="service-img rounded">
                            <img class="img-fluid" src="{{asset('assets/images/field-rice.jpg')}}" alt="">
                        </div>
                        <div class="service-text rounded p-5">
                            <div class="btn-square rounded-circle mx-auto mb-3">
                                <!-- <img class="img-fluid" src="{{asset('assets/img/icon/icon-3.png')}}" alt="Icon"> -->
                                 <i class="fa fa-certificate fa-3x text-primary"></i>
                            </div>
                            <h4 class="mb-3">Premium Quality Rice</h4>
                            <p class="mb-4">High-grade rice processed with strict quality control to ensure purity, aroma and consistency.</p>
                            <a class="btn btn-sm" href="{{ route('frontend.products') }}"><i class="fa fa-plus text-primary me-2"></i>Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item rounded d-flex h-100">
                        <div class="service-img rounded">
                            <img class="img-fluid" src="{{asset('assets/images/puring-rice.jpg')}}" alt="">
                        </div>
                        <div class="service-text rounded p-5">
                            <div class="btn-square rounded-circle mx-auto mb-3">
                                <!-- <img class="img-fluid" src="{{asset('assets/img/icon/icon-6.png')}}" alt="Icon"> -->
                                 <i class="fa fa-globe fa-3x text-primary"></i>
                            </div>
                            <h4 class="mb-3">Global Export</h4>
                            <p class="mb-4"> Reliable international shipping with export-ready packaging and compliance with global standards.</p>
                            <a class="btn btn-sm" href="{{ route('frontend.about') }}"><i class="fa fa-plus text-primary me-2"></i>Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item rounded d-flex h-100">
                        <div class="service-img rounded">
                            <img class="img-fluid" src="{{asset('assets/images/sherryjm.jpg')}}" alt="">
                        </div>
                        <div class="service-text rounded p-5">
                            <div class="btn-square rounded-circle mx-auto mb-3">
                                <!-- <img class="img-fluid" src="{{asset('assets/img/icon/icon-5.png')}}" alt="Icon"> -->
                                <i class="fa fa-box-open fa-3x text-primary"></i>
                            </div>
                            <h4 class="mb-3">Secure Packaging</h4>
                            <p class="mb-4">Hygienic and durable packaging that preserves freshness and protects rice during transport.</p>
                            <a class="btn btn-sm" href="{{ route('frontend.packaging') }}"><i class="fa fa-plus text-primary me-2"></i>Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item rounded d-flex h-100">
                        <div class="service-img rounded">
                            <img class="img-fluid" src="{{asset('assets/images/gallery-shipping.jpg')}}" alt="">
                        </div>
                        <div class="service-text rounded p-5">
                            <div class="btn-square rounded-circle mx-auto mb-3">
                                <!-- <img class="img-fluid" src="{{asset('assets/img/icon/icon-4.png')}}" alt="Icon"> -->
                                <i class="fa fa-box fa-3x text-primary"></i>
                            </div>
                            <h4 class="mb-3">Bulk Supply</h4>
                            <p class="mb-4"> Large-scale rice supply for wholesalers, retailers and distributors at competitive prices.</p>
                            <a class="btn btn-sm" href="{{ route('frontend.about') }}"><i class="fa fa-plus text-primary me-2"></i>Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item rounded d-flex h-100">
                        <div class="service-img rounded">
                            <img class="img-fluid" src="{{asset('assets/img/service-5.jpg')}}" alt="">
                        </div>
                        <div class="service-text rounded p-5">
                            <div class="btn-square rounded-circle mx-auto mb-3">
                                <!-- <img class="img-fluid" src="{{asset('assets/img/icon/icon-8.png')}}" alt="Icon"> -->
                                <i class="fa fa-cogs fa-3x text-primary"></i>
                            </div>
                            <h4 class="mb-3">Advanced Processing</h4>
                            <p class="mb-4">Modern milling and processing techniques to maintain rice quality and nutritional value.</p>
                            <a class="btn btn-sm" href="{{ route('frontend.packaging') }}"><i class="fa fa-plus text-primary me-2"></i>Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item rounded d-flex h-100">
                        <div class="service-img rounded">
                            <img class="img-fluid" src="{{asset('assets/img/service-6.jpg')}}" alt="">
                        </div>
                        <div class="service-text rounded p-5">
                            <div class="btn-square rounded-circle mx-auto mb-3">
                                <!-- <img class="img-fluid" src="{{asset('assets/img/icon/icon-2.png')}}" alt="Icon"> -->
                                <i class="fa fa-handshake fa-3x text-primary"></i>
                            </div>
                            <h4 class="mb-3">Trusted Partnerships</h4>
                            <p class="mb-4"> Building long-term relationships with buyers through reliability, transparency and quality service.</p>
                            <a class="btn btn-sm" href="{{ route('frontend.about') }}"><i class="fa fa-plus text-primary me-2"></i>Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->


    <section class="container-fluid py-5 bg-light overflow-hidden">
    <div class="container">
        <div class="row g-5 align-items-center">

            <!-- LEFT -->
            <div class="col-lg-5">
                <p class="text-uppercase text-primary fw-semibold small mb-2">Testimonial</p>

                <h2 class="fw-bold display-4 mb-4">
                    What Our Clients Say About Us!
                </h2>

                <p class="text-muted">
                   Delivering premium quality rice across international markets with consistency, trust, and excellence. Our global partners rely on us for timely delivery and export-grade standards.
                </p>
            </div>

            <!-- RIGHT CARD -->
            <div class="col-lg-7 ">
                <div class="testimonial-card p-4 p-md-5 rounded-4 shadow-lg position-relative overflow-hidden bg-white">

               
                    <!-- USER -->
                    <div class="d-flex align-items-center mb-4">
                        <img id="testimonial-avatar"
                             class="rounded-circle border border-3 border-white shadow"
                             width="70" height="70"
                             src="">

                        <div class="ms-3">
                            <h5 class="mb-1 fw-bold text-dark" id="testimonial-name"></h5>
                            <small class="text-muted" id="testimonial-role"></small>
                        </div>
                    </div>

                    <!-- TEXT -->
                    <p id="testimonial-quote" class="text-secondary fs-6 mb-3"></p>

                    <!-- LOCATION -->
                    <p id="testimonial-location" class="text-end text-muted small"></p>

                    <!-- NAV -->
                    <div class="d-flex justify-content-between mt-4">
                        <button id="testimonial-prev" class="btn btn-outline-primary rounded-circle px-3">‹</button>
                        <button id="testimonial-next" class="btn btn-primary rounded-circle px-3">›</button>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
<script>
(() => {
    const testimonials = [
        {
            quote: "Srichandra Gold keeps our kitchens stocked with export-grade BPT rice even during peak demand. The quality is outstanding.The quality, aroma, and consistency are exactly what our international standards require.",
            name: "Chef Arjun Lal",
            role: "Executive Chef, Azure Plate",
            location: "Dubai, UAE",
            avatar: "https://randomuser.me/api/portraits/men/48.jpg"
        },
        {
            quote: "Srichandra Gold delivers premium rice to international markets with reliable logistics, export-grade packaging, and consistent quality, earning trust from global buyers and ensuring satisfaction across diverse customer needs.",
            name: "Mohammed Rashid",
            role: "Food Importer",
            location: "Saudi Arabia",
            avatar: "https://randomuser.me/api/portraits/men/7.jpg"
        },
        {
            quote: "One of our best-selling imported rice products.Their rice quality and packaging are excellent. Our customers in the USA appreciate the aroma and texture, making it one of our best-selling imported products.",
            name: "John Peterson",
            role: "Retail Distributor",
            location: "USA",
            avatar: "https://randomuser.me/api/portraits/men/26.jpg"
        }
    ];

    let current = 0;

    const avatar = document.getElementById('testimonial-avatar');
    const quote = document.getElementById('testimonial-quote');
    const name = document.getElementById('testimonial-name');
    const role = document.getElementById('testimonial-role');
    const location = document.getElementById('testimonial-location');

    function update(index) {
        const t = testimonials[index];
        avatar.src = t.avatar;
        quote.textContent = t.quote;
        name.textContent = t.name;
        role.textContent = t.role;
        location.textContent = t.location;
    }

    document.getElementById('testimonial-next').onclick = () => {
        current = (current + 1) % testimonials.length;
        update(current);
    };

    document.getElementById('testimonial-prev').onclick = () => {
        current = (current - 1 + testimonials.length) % testimonials.length;
        update(current);
    };

    // AUTO SLIDE
    setInterval(() => {
        current = (current + 1) % testimonials.length;
        update(current);
    }, 5000);

    update(current);
})();
</script>
    <!-- Testimonial Start -->
    <!-- <section class="container-xxl py-5 testimonial-section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5 wow fadeInUp" data-wow-delay="0.1s">
                    <p class="fs-5 fw-bold text-primary mb-2">Testimonial</p>
                    <h2 class="display-5 fw-bold text-dark mb-4">What Our Clients Say About Us!</h2>
                    <p class="text-muted mb-4"> Delivering premium quality rice across international markets with consistency, trust, and excellence. 
    Our global partners rely on us for timely delivery and export-grade standards.</p>
                   
                </div>
                <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="testimonial-slider bg-white border border-1 border-primary rounded-4 shadow-sm p-4 position-relative">
                        <div class="d-flex align-items-center">
                            <img id="testimonial-avatar" class="rounded-circle border border-2 border-white shadow-sm" width="90" height="90" src="{{asset('assets/images/c1.jpg')}}" alt="Client avatar">
                            <div class="ms-4">
                                <h4 class="h5 mb-1 text-primary" id="testimonial-name">Client Name</h4>
                                <p class="mb-0 text-muted" id="testimonial-role">Profession</p>
                            </div>
                        </div>
                        <p class="fs-6 text-secondary mt-4 mb-0" id="testimonial-quote">Dolores sed duo clita tempor justo dolor et stet lorem kasd labore dolore lorem ipsum. At lorem lorem magna ut et, nonumy et labore et tempor diam tempor erat.</p>
                        <p class="text-end text-muted mt-4 small" id="testimonial-location">Location</p>
                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button class="btn btn-primary btn-sm testimonial-nav shadow-sm" id="testimonial-prev" aria-label="Previous testimonial">‹</button>
                            <button class="btn btn-primary btn-sm testimonial-nav shadow-sm" id="testimonial-next" aria-label="Next testimonial">›</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- Testimonial End -->

    <!-- <script>
        (() => {
            const testimonials = [
                {
                    quote: '  Srichandra Gold keeps our kitchens stocked with export-grade BPT rice even during peak seasonal demand.The quality, aroma, and consistency are exactly what our international standards require.',
                    name: 'Chef Arjun Lal',
                    role: 'Executive Chef, Azure Plate',
                    location: 'Dubai, UAE',
                    avatar: 'https://randomuser.me/api/portraits/men/48.jpg',
                },
                {
                    quote: 'Srichandra Gold proudly supplies premium rice to international markets with reliable logistics,export-grade packaging, and consistent quality trusted by global buyers.',
                    name: 'Mohammed Rashid',
                    role: 'Food Importer, Al Noor Trading',
                    location: 'Riyadh, Saudi Arabia',
                    avatar: 'https://randomuser.me/api/portraits/men/26.jpg',
                },
                {
                    quote: ' Their rice quality and packaging are excellent. Our customers in the USA appreciate the aroma and texture, making it one of our best-selling imported products.',
                    name: 'John Peterson',
                    role: 'Retail Distributor, FreshMart',
                    location: 'New York, USA',
                    avatar: 'https://randomuser.me/api/portraits/men/69.jpg',
                },
            ];

            let current = 0;
            const avatar = document.getElementById('testimonial-avatar');
            const quote = document.getElementById('testimonial-quote');
            const nameEl = document.getElementById('testimonial-name');
            const role = document.getElementById('testimonial-role');
            const locationEl = document.getElementById('testimonial-location');

            const updateTestimonial = (index) => {
                const testimonial = testimonials[index];
                avatar.src = testimonial.avatar;
                quote.textContent = testimonial.quote;
                nameEl.textContent = testimonial.name;
                role.textContent = testimonial.role;
                locationEl.textContent = testimonial.location;
            };

            document.getElementById('testimonial-next').addEventListener('click', () => {
                current = (current + 1) % testimonials.length;
                updateTestimonial(current);
            });

            document.getElementById('testimonial-prev').addEventListener('click', () => {
                current = (current - 1 + testimonials.length) % testimonials.length;
                updateTestimonial(current);
            });

            updateTestimonial(current);
        })();
    </script> -->


    <!-- Quote Start -->
    <div class="container-fluid quote my-5 py-5 overflow-hidden" data-parallax="scroll" data-image-src="{{asset('assets/images/field.jpg')}}">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="bg-white rounded p-4 p-sm-5 wow fadeIn" data-wow-delay="0.5s">
                        <h1 class="display-5 text-center mb-5">Get A Free Quote</h1>
                        <form method="POST" action="{{ route('contact.send') }}" novalidate>
                            @csrf

                            <div class="row g-3">

                                <!-- NAME -->
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="name" placeholder="Your Name"
                                            style="background-color: #FFFCED;" required>
                                        <label>Your Name <span class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <!-- EMAIL -->
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" name="email" placeholder="Email"
                                            style="background-color: #FFFCED;" required>
                                        <label>Email <span class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <!-- PHONE -->
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" name="phone" placeholder="Phone"
                                            style="background-color: #FFFCED;"
                                            pattern="[0-9]{10}" title="Enter a valid 10-digit phone number" required>
                                        <label>Phone <span class="text-danger">*</span></label>
                                    </div>
                                </div>

                             <div class="col-md-6">
                                <div class="form-floating">
                                    <input 
                                        type="text" 
                                        class="form-control" 
                                        name="country" 
                                        placeholder="Country"
                                        style="background-color: #FFFCED;"
                                        autocomplete="country"
                                    >
                                    <label for="country">Country</label>
                                </div>
                            </div>
                                <!-- PRODUCT -->
                                <div class="col-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="product" placeholder="Product"
                                            style="background-color: #FFFCED;">
                                        <label>Product</label>
                                    </div>
                                </div>

                                <!-- QUANTITY -->
                                <div class="col-6">
                                    <div class="form-floating">
                                        <input type="number" class="form-control" name="quantity" placeholder="Quantity"
                                            style="background-color: #FFFCED;" min="1">
                                        <label>Quantity</label>
                                    </div>
                                </div>

                                <!-- MESSAGE -->
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" name="message"
                                            placeholder="Leave a message here"
                                            style="height: 100px; background-color: #FFFCED;"></textarea>
                                        <label>Message</label>
                                    </div>
                                </div>

                                <!-- CAPTCHA -->
                                <div class="col-md-6 col-12">
                                    <div class="p-3 rounded-3 shadow-sm"
                                        style="background: #FFFCED; border: 1px solid #f3e2b3;">

                                        <!-- QUESTION -->
                                        <div class="mb-2 fw-bold text-primary" id="captchaQuestion">
                                            Loading...
                                        </div>

                                        <!-- INPUT -->
                                        <input type="text"
                                            name="captcha"
                                            id="captchaInput"
                                            class="form-control"
                                            placeholder="Enter answer"
                                            required>

                                        <!-- HIDDEN -->
                                        <input type="hidden" name="captcha_correct" id="captchaCorrect">

                                        <!-- ERROR -->
                                        <small id="captchaError" class="text-danger d-none">
                                            Wrong answer, try again.
                                        </small>

                                    </div>
                                </div>

                                <!-- BUTTON -->
                                <div class="col-md-6 col-12 d-flex align-items-end">
                                    <button type="submit"
                                        class="btn w-100 py-3 fw-semibold"
                                        style="background: linear-gradient(135deg, #CBA75F, #e5c987);
                                            color: black;
                                            border-radius: 10px;
                                            border: none;
                                            transition: 0.3s;">
                                        Send Inquiry
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quote End -->

    <!-- exporter market -->
<div class="container-fluid py-5 ">
            <div class="container text-center">

                 <!-- HEADING -->
                 <p class="fs-5 fw-bold text-primary">Export Markets</p>

                 <h1 class="display-5 mb-4">
                    Delivering Quality Across Global Markets 🌍
                </h1>

                 <p class="mb-5 mx-auto" style="max-width: 700px;">
                     Srichandra Gold proudly supplies premium rice to international markets with reliable logistics, 
                    export-grade packaging and consistent quality trusted by global buyers.
                </p>

                <!-- COUNTRIES GRID -->
                <div class="row g-4 justify-content-center">

                     <!-- COUNTRY ITEM -->
                <div class="col-6 col-md-4 col-lg-2 wow fadeInUp" data-wow-delay="0.1s">
                     <div class="border rounded-pill py-3 px-3 shadow-sm " style="background-color: #CBA75F; color: black; border-color: #091F5B;">
                    <span class="fw-bold">USA</span>
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-2 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="border rounded-pill py-3 px-3 shadow-sm " style="background-color: #CBA75F; color: black; border-color: #091F5B;">
                         <span class="fw-bold">UAE</span>
                    </div>
                </div>

                    <div class="col-6 col-md-4 col-lg-2 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="border rounded-pill py-3 px-3 shadow-sm " style="background-color: #CBA75F; color: black; border-color: #091F5B;">
                            <span class="fw-bold">Saudi Arabia</span>
                         </div>
                    </div>

                    <div class="col-6 col-md-4 col-lg-2 wow fadeInUp" data-wow-delay="0.4s">
                        <div class="border rounded-pill py-3 px-3 shadow-sm "style="background-color: #CBA75F; color: black; border-color: #091F5B;">
                             <span class="fw-bold">Nepal</span>
                        </div>
                    </div>

                    <div class="col-6 col-md-4 col-lg-2 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="border rounded-pill py-3 px-3 shadow-sm " style="background-color: #CBA75F; color: black; border-color: #091F5B;">
                            <span class="fw-bold">Qatar</span>
                         </div>
                    </div>

                <div class="col-6 col-md-4 col-lg-2 wow fadeInUp" data-wow-delay="0.6s">
                        <div class="border rounded-pill py-3 px-3 shadow-sm " style="background-color: #CBA75F; color: black; border-color: #091F5B;">
                            <span class="fw-bold">Oman</span>
                        </div>
                    </div>

                </div>

             <!-- EXTRA TRUST LINE -->
              <p class="mt-5 text-muted">
                 Expanding our global footprint with trusted partners worldwide.
             </p>

            </div>
</div>
    <!-- exporter market -->

<!-- cta btn -->
<div class="container-fluid bg-primary mt-5 ">
    <div class="container">
        <div class="bg-primary text-white rounded p-5 text-center position-relative overflow-hidden">

            <!-- CONTENT -->
            <h1 class="display-5 text-white mb-3">
                Looking for a Reliable Rice Supplier?
            </h1>

            <p class="mb-4 fs-5">
                Partner with SriChandra Gold for premium rice. 
                Get competitive pricing, consistent quality and timely global delivery.
            </p>

            <!-- BUTTON -->
            <a href="{{ route('frontend.contact') }}" class="btn btn-light text-black fw-bold py-3 px-5 rounded-pill" style="background-color: #CBA75F; color: black; border-color: #091F5B;">
                Send Inquiry
            </a>

        </div>
    </div>
</div>
<!-- end cta btn -->



@endsection
