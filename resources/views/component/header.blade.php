   <!-- Navbar Start -->
    <style>
        .navbar .dropdown-toggle::after {
            display: none !important;
            content: none !important;
        }
    </style>

    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->


    <!-- Topbar Start -->
    <div class="container-fluid bg-dark text-light px-0 py-2">
        <div class="row gx-0 align-items-center">
            <div class="col-12 col-lg-7 px-3 px-lg-5 text-center text-lg-start mb-2 mb-lg-0">
                <div class="d-flex flex-column flex-md-row flex-wrap justify-content-center justify-content-lg-start align-items-center gap-2">
                    <span class="text-white small"><i class="fa fa-phone-alt me-2"></i> <a class="text-white text-decoration-none" href="tel:+917799145678">+91 77991 45678</a></span>
                   
                </div>
            </div>
            <div class="col-12 col-lg-5 px-3 px-lg-5 text-center text-lg-end">
                <!-- <div class="d-flex justify-content-center justify-content-lg-end gap-2">
                    <a class="btn btn-link text-light p-0" href=""><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-link text-light p-0" href=""><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-link text-light p-0" href=""><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-link text-light p-0" href=""><i class="fab fa-instagram"></i></a>
                </div> -->
                     <span class="text-white small"><i class="fa fa-envelope me-2"></i> <a class="text-white text-decoration-none" href="mailto:scchandras@gmail.com">samineniventures18@gmail.com</a></span>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


 
    <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0">
        <a href="{{ route('frontend.index') }}" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
           <img src="{{asset('assets/images/logo.jpg')}}" alt="" class="img-fluid p-2" style="width: 100px; height: 80px; object-fit: cover; border-radius: 50%;">
        </a>

        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="{{ route('frontend.index') }}" class="nav-item nav-link @if(request()->routeIs('frontend.index')) active @endif">Home</a>
                <a href="{{ route('frontend.about') }}" class="nav-item nav-link @if(request()->routeIs('frontend.about')) active @endif">About</a>
                <div class="nav-item dropdown">
                    <a href="{{ route('frontend.products') }}" class="nav-link dropdown-toggle @if(request()->routeIs(['frontend.products', 'frontend.product.bpt', 'frontend.product.hmt', 'frontend.product.jsr'])) active @endif" data-bs-toggle="dropdown">Products</a>
                    <div class="dropdown-menu bg-white m-0">
                        <a href="{{ route('frontend.products') }}" class="dropdown-item">All Products</a>
                        <!-- <a href="{{ route('frontend.product.premium') }}" class="dropdown-item">Premium Sona Masoori</a> -->
                        <a href="{{ route('frontend.product.bpt') }}" class="dropdown-item">BPT Rice</a>
                        <a href="{{ route('frontend.product.hmt') }}" class="dropdown-item">HMT Rice</a>
                        <a href="{{ route('frontend.product.jsr') }}" class="dropdown-item">JSR Rice</a>
                       
                    </div>
                </div>
                <a href="{{ route('frontend.certification') }}" class="nav-item nav-link @if(request()->routeIs('frontend.certification')) active @endif">Certification</a>
                <a href="{{ route('frontend.packaging') }}" class="nav-item nav-link @if(request()->routeIs('frontend.packaging')) active @endif">
Quality Assurance</a>
               
                <a href="{{ route('frontend.contact') }}" class="nav-item nav-link @if(request()->routeIs('frontend.contact')) active @endif">Contact</a>
            </div>
            <a href="tel:+917799145678" class="btn btn-primary py-4 px-lg-4 rounded-0 d-none d-lg-block" style="background-color: #CBA75F; color: white; ">Inquiry<i class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav>
    <!-- Navbar End -->
