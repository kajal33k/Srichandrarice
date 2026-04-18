@extends('component.main')
@section('content')

<!-- Page Header Start -->
     <div class="container-fluid page-header py-5 wow fadeIn"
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
            Products
        </h1>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">

                <li class="breadcrumb-item">
                    <a href="/" class="text-white text-decoration-none">Home</a>
                </li>

                <li class="breadcrumb-item active text-white-50" aria-current="page">
                    Product
                </li>

            </ol>
        </nav>

    </div>
</div>
    <!-- Page Header End -->


<div class="container- py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <p class="fs-5 fw-bold text-primary">Srichandra Gold Collection</p>
            <h1 class="display-5 mb-4">Signature Rice Varieties</h1>
            <p class="text-muted mx-auto" style="max-width:800px;">Discover our core rice ranges in a modern premium layout. Each variety is crafted for a special dish, texture and export requirement.</p>
        </div>
       
    
    </div>
</div>



<div class="container-fluid pb-5 bg-light">
    <div class="container">

        <!-- PRODUCT 2 (BPT) -->
        <div class="row align-items-center g-5 py-4">

            <!-- TEXT -->
            <div class="col-lg-6 order-lg-1 order-2">

                <p class="text-uppercase fw-bold text-warning small mb-2">
                    Premium Quality
                </p>

                <h2 class="fw-bold mb-3">BPT Rice</h2>

                <p class="text-muted mb-4">
                    Known for its great taste and softness, BPT rice is a preferred choice for households and food service industries that value consistent quality.
                </p>

    <div class="row g-3 mb-4">

        <div class="col-6 col-md-6">
            <div class="p-3 border rounded-3 h-100 bg-white shadow-sm">
                <strong class=" font-bold">Grain Type:</strong>
                <div class="fw-semibold">Fine grain, thin</div>
             </div>
        </div>

        <div class="col-6 col-md-6">
            <div class="p-3 border rounded-3 h-100 bg-white shadow-sm">
                <strong class=" font-bold">Texture & Quality:</strong>
                <div class="fw-semibold">Soft, non-sticky, excellent taste</div>
            </div>
        </div>

        <div class="col-6 col-md-6">
            <div class="p-3 border rounded-3 h-100 bg-white shadow-sm">
                <strong class=" font-bold">Target Markets:</strong>
                <div class="fw-semibold">
                    Domestic, Middle East, Africa</div>
            </div>
        </div>

        <div class="col-6 col-md-6">
            <div class="p-3 border rounded-3 h-100 bg-white shadow-sm">
                <strong class=" font-bold">Packaging:</strong>
                <div class="fw-semibold">
               1kg, 5 kg, 10 kg, 26 kg, 30 kg, Bulk</div>
            </div>
        </div>

        <div class="col-12 col-md-12">
            <div class="p-3 border rounded-3 h-100 bg-white shadow-sm">
                <strong class=" font-bold">Usage:</strong>
                <div class="fw-semibold">
                Perfect for pulao, fried rice, biryani and daily meals — BPT rice carries premium aroma and a soft, fluffy finish.</div>
            </div>
        </div>

    </div>

                <a href="{{ route('frontend.product.bpt') }}" 
                   class="btn btn-dark px-4 py-2 rounded-3">
                    View Details
                </a>

            </div>

            <!-- IMAGE -->
            <div class="col-lg-6 order-lg-2 order-1 text-center">
                <div class="p-2 rounded-4 shadow"
                     style="background: linear-gradient(135deg, #d4af37, #f8e7a0); max-width: 400px; margin:auto;">
                    
                    <div class="bg-white rounded-3 p-2">
                        <img src="{{asset('assets/images/bpt-rice.jpg')}}" 
                             class="img-fluid w-100 rounded-3" 
                             alt="BPT Rice">
                    </div>

                </div>
            </div>

        </div>

        <!-- PRODUCT 3 (HMT) -->
        <div class="row align-items-center g-5 py-4">

            <!-- IMAGE -->
            <div class="col-lg-6 text-center">
                <div class="p-2 rounded-4 shadow"
                     style="background: linear-gradient(135deg, #d4af37, #f8e7a0); max-width: 380px; margin:auto;">
                    
                    <div class="bg-white rounded-3 p-2">
                        <img src="{{asset('assets/images/hmt-rice.jpg')}}" 
                             class="img-fluid w-100 rounded-3" 
                             alt="HMT Rice">
                    </div>

                </div>
            </div>

            <!-- TEXT -->
            <div class="col-lg-6">

                <p class="text-uppercase fw-bold text-warning small mb-2">
                    Classic Choice
                </p>

                <h2 class="fw-bold mb-3">HMT Rice</h2>

                <p class="text-muted mb-4">
                    Slightly larger grain size with excellent cooking expansion. Ideal for value-focused markets and large-scale supply.
                </p>

    <div class="row g-3 mb-4">

        <div class="col-6 col-md-6">
            <div class="p-3 border rounded-3 h-100 bg-white shadow-sm">
                <strong class=" font-bold">Grain Type:</strong>
                <div class="fw-semibold">Fine grain, thin</div>
             </div>
        </div>

        <div class="col-6 col-md-6">
            <div class="p-3 border rounded-3 h-100 bg-white shadow-sm">
                <strong class=" font-bold">Texture & Quality:</strong>
                <div class="fw-semibold">Soft, non-sticky, excellent taste</div>
            </div>
        </div>

        <div class="col-6 col-md-6">
            <div class="p-3 border rounded-3 h-100 bg-white shadow-sm">
                <strong class=" font-bold">Target Markets:</strong>
                <div class="fw-semibold">
                    Domestic, Middle East, Africa</div>
            </div>
        </div>

        <div class="col-6 col-md-6">
            <div class="p-3 border rounded-3 h-100 bg-white shadow-sm">
                <strong class=" font-bold">Packaging:</strong>
                <div class="fw-semibold">
               1kg, 5 kg, 10 kg, 26 kg, 30 kg, Bulk</div>
            </div>
        </div>

        <div class="col-12 col-md-12">
            <div class="p-3 border rounded-3 h-100 bg-white shadow-sm">
                <strong class=" font-bold">Usage:</strong>
                <div class="fw-semibold">
               Ideal for pulao, fried rice and daily meals — HMT rice brings firm separate grains and reliable cooking performance.</div>
            </div>
        </div>

    </div>

                <a href="{{ route('frontend.product.hmt') }}" 
                   class="btn btn-dark px-4 py-2 rounded-3">
                    View Details
                </a>

            </div>

        </div>

        <!-- PRODUCT 4 (JSR) -->
        <div class="row align-items-center g-5 py-4">

            <!-- TEXT -->
            <div class="col-lg-6 order-lg-1 order-2">

                <p class="text-uppercase fw-bold text-warning small mb-2">
                    Premium Rice
                </p>

                <h2 class="fw-bold mb-3">JSR Rice</h2>

                <p class="text-muted mb-4">
                    Elongated grain with superior whiteness and excellent cooking properties for premium retail use.
                </p>

    <div class="row g-3 mb-4">

        <div class="col-6 col-md-6">
            <div class="p-3 border rounded-3 h-100 bg-white shadow-sm">
                <strong class=" font-bold">Grain Type:</strong>
                <div class="fw-semibold">Fine grain, thin</div>
             </div>
        </div>

        <div class="col-6 col-md-6">
            <div class="p-3 border rounded-3 h-100 bg-white shadow-sm">
                <strong class=" font-bold">Texture & Quality:</strong>
                <div class="fw-semibold">Soft, non-sticky, excellent taste</div>
            </div>
        </div>

        <div class="col-6 col-md-6">
            <div class="p-3 border rounded-3 h-100 bg-white shadow-sm">
                <strong class=" font-bold">Target Markets:</strong>
                <div class="fw-semibold">
                    Domestic, Middle East, Africa</div>
            </div>
        </div>

        <div class="col-6 col-md-6">
            <div class="p-3 border rounded-3 h-100 bg-white shadow-sm">
                <strong class=" font-bold">Packaging:</strong>
                <div class="fw-semibold">
              1kg, 5 kg, 10 kg, 26 kg, 30 kg, Bulk</div>
            </div>
        </div>

           <div class="col-12 col-md-12">
            <div class="p-3 border rounded-3 h-100 bg-white shadow-sm">
                <strong class=" font-bold">Usage:</strong>
                <div class="fw-semibold">
               Perfect for biryani, pulao, fried rice and premium daily meals with a refined white grain presentation.</div>
            </div>
        </div>

    </div>

                <a href="{{ route('frontend.product.jsr') }}" 
                   class="btn btn-dark px-4 py-2 rounded-3">
                    View Details
                </a>

            </div>

            <!-- IMAGE -->
            <div class="col-lg-6 order-lg-2 order-1 text-center">
                <div class="p-2 rounded-4 shadow"
                     style="background: linear-gradient(135deg, #d4af37, #f8e7a0); max-width: 380px; margin:auto;">
                    
                    <div class="bg-white rounded-3 p-2">
                        <img src="{{asset('assets/images/jsr-rice.jpg')}}" 
                             class="img-fluid w-100 rounded-3" 
                             alt="JSR Rice">
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>



@endsection