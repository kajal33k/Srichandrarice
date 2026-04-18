@extends('component.main')
@section('title', 'JSR Rice')
@section('content')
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
           JSR Rice
        </h1>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">

                 <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('frontend.products') }}">Products</a></li>
                <li class="breadcrumb-item active" aria-current="page">JSR Rice</li>

            </ol>
        </nav>

    </div>
</div>



<div class="container-xxl py-5 bg-white">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 order-lg-2">
                <div class="p-2 rounded-4 shadow"
                         style="background: linear-gradient(135deg, #d4af37, #f8e7a0); max-width: 380px; margin:auto;">
                    
                        <div class="bg-white rounded-3 p-2">
                         <img src="{{asset('assets/images/jsr-rice.jpg')}}" 
                             class="img-fluid w-100 rounded-3" 
                             alt="JSR Rice">
                        </div>

                    </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <p class="fs-5 fw-bold text-primary">Premium Grain Selection</p>
                <h1 class="display-5 mb-4">JSR rice with elongated grain and brilliant whiteness</h1>
                <p class="mb-4 text-muted">JSR rice is recognized for its clean grain appearance, exceptional cooking expansion and reliable quality. It is a preferred choice for premium retail and institutional supply chains.</p>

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

                <a href="{{ route('frontend.contact') }}" class="btn px-4 py-3 text-white fw-semibold"  style="background-color: #CBA75F; color: black; border-color: #091F5B;">ENQUIRE NOW</a>
            </div>
        </div>
    </div>
</div>




<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-5">
            <p class="fs-5 fw-bold text-primary">Gallery</p>
            <h2 class="display-6">JSR Rice Product Images</h2>
            <p class="text-muted mx-auto" style="max-width:700px;">Explore the JSR rice gallery from our product image collection.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="overflow-hidden rounded-top-4">
                        <img src="{{ asset('assets/images/products/1kg/jsr1daily.png') }}" alt="JSR 1kg Pack" class="card-img-top">
                    </div>
                    <div class="card-body">
                        <p class="text-primary small fw-bold mb-2">SC GOLD BRAND</p>
                        <h5 class="card-title">JSR 1kg Pack</h5>
                        <p class="card-text text-muted">Ideal trial pack for premium JSR rice with elegant grains.</p>
                        <p class="small text-muted mb-0"><strong>Grain:</strong> Medium | <strong>Weight:</strong> 1kg</p>
                    </div>
                    <div class="card-footer bg-white border-0 pt-0">
                        <a href="{{ route('frontend.contact') }}" class="btn btn-primary w-100">ENQUIRE NOW</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="overflow-hidden rounded-top-4">
                        <img src="{{ asset('assets/images/products/5kg/jsr5daily.png') }}" alt="JSR 5kg Pack" class="card-img-top">
                    </div>
                    <div class="card-body">
                        <p class="text-primary small fw-bold mb-2">SC GOLD BRAND</p>
                        <h5 class="card-title">JSR 5kg Pack</h5>
                        <p class="card-text text-muted">Premium retail size for families and gourmet kitchens.</p>
                        <p class="small text-muted mb-0"><strong>Grain:</strong> Medium | <strong>Weight:</strong> 5kg</p>
                    </div>
                    <div class="card-footer bg-white border-0 pt-0">
                        <a href="{{ route('frontend.contact') }}" class="btn btn-primary w-100">ENQUIRE NOW</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="overflow-hidden rounded-top-4">
                        <img src="{{ asset('assets/images/products/10kg/jsr10daily.png') }}" alt="JSR 10kg Pack" class="card-img-top">
                    </div>
                    <div class="card-body">
                        <p class="text-primary small fw-bold mb-2">SC GOLD BRAND</p>
                        <h5 class="card-title">JSR 10kg Pack</h5>
                        <p class="card-text text-muted">Great for larger households and premium meal preparation.</p>
                        <p class="small text-muted mb-0"><strong>Grain:</strong> Medium | <strong>Weight:</strong> 10kg</p>
                    </div>
                    <div class="card-footer bg-white border-0 pt-0">
                        <a href="{{ route('frontend.contact') }}" class="btn btn-primary w-100">ENQUIRE NOW</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="overflow-hidden rounded-top-4">
                        <img src="{{ asset('assets/images/products/26kg/jsr26daily.png') }}" alt="JSR 26kg Pack" class="card-img-top">
                    </div>
                    <div class="card-body">
                        <p class="text-primary small fw-bold mb-2">SC GOLD BRAND</p>
                        <h5 class="card-title">JSR 26kg Pack</h5>
                        <p class="card-text text-muted">Bulk packaging tailored for premium retail and export.</p>
                        <p class="small text-muted mb-0"><strong>Grain:</strong> Medium | <strong>Weight:</strong> 26kg</p>
                    </div>
                    <div class="card-footer bg-white border-0 pt-0">
                        <a href="{{ route('frontend.contact') }}" class="btn btn-primary w-100">ENQUIRE NOW</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="overflow-hidden rounded-top-4">
                        <img src="{{ asset('assets/images/products/30kg/jsr30daily.png') }}" alt="JSR 30kg Pack" class="card-img-top">
                    </div>
                    <div class="card-body">
                        <p class="text-primary small fw-bold mb-2">SC GOLD BRAND</p>
                        <h5 class="card-title">JSR 30kg Pack</h5>
                        <p class="card-text text-muted">Large format for distributors who demand uniform quality.</p>
                        <p class="small text-muted mb-0"><strong>Grain:</strong> Medium | <strong>Weight:</strong> 30kg</p>
                    </div>
                    <div class="card-footer bg-white border-0 pt-0">
                        <a href="{{ route('frontend.contact') }}" class="btn btn-primary w-100">ENQUIRE NOW</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid py-5 bg-light">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <div class="bg-white rounded-4 shadow-sm p-5 h-100">
                    <p class="fs-5 fw-bold text-primary">Cooking Methods</p>
                    <h2 class="mb-4">Best way to cook JSR Rice</h2>
                    <p class="text-muted mb-4">Rinse the rice thoroughly and soak it in water for 30 minutes before cooking to ensure fluffy, separate grains and enhance aroma.</p>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="border rounded-4 p-4 h-100">
                                <div class="mb-3 text-primary"><i class="fa fa-fire fa-2x"></i></div>
                                <h5 class="mb-2">Open Pan</h5>
                                <p class="text-muted small">Take 6 cups of water for 1 cup of rice (200g). Boil water, add rice and cook uncovered over medium heat for 7-10 minutes. Stir occasionally, then drain and serve.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded-4 p-4 h-100">
                                <div class="mb-3 text-primary"><i class="fa fa-water fa-2x"></i></div>
                                <h5 class="mb-2">Covered Pan</h5>
                                <p class="text-muted small">Use 2 cups of water for 1 cup rice. Bring to boil, cover and simmer for 10-12 minutes. Remove from heat and let it rest for 5-7 minutes before serving.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded-4 p-4 h-100">
                                <div class="mb-3 text-primary"><i class="fa fa-bolt fa-2x"></i></div>
                                <h5 class="mb-2">Microwave</h5>
                                <p class="text-muted small">Use 2.5 cups of water for 1 cup rice in a microwave-safe container. Cook for 15 minutes, fluff and let stand for 5 minutes before serving.</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 border-top pt-4">
                        <h5 class="mb-3">Usage</h5>
                        <p class="text-muted">Perfect for biryani, pulao, fried rice and premium daily meals with a refined white grain presentation.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="bg-white rounded-4 shadow-sm p-5 h-100 position-relative overflow-hidden">
                    <!-- <span class="position-absolute top-0 end-0 text-primary opacity-10 display-1" style="font-size: 3rem;">JSR</span> -->
                    <p class="fs-5 fw-bold text-primary">Nutritional Facts (Approx)</p>
                    <div class="table-responsive">
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-muted">Protein, g/100gm</td>
                                    <td class="text-end fw-semibold">8.09</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Total fat, g/100gm</td>
                                    <td class="text-end fw-semibold">3.82</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Carbohydrates/100gm</td>
                                    <td class="text-end fw-semibold">77.33</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Energy/100gm</td>
                                    <td class="text-end fw-semibold">376.06</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Fiber g/100gm</td>
                                    <td class="text-end fw-semibold">0.36</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Sodium, mg/100g</td>
                                    <td class="text-end fw-semibold">1.9</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="p-3 rounded-4 bg-light">
                                    <strong class="d-block">Net Weight</strong>
                                    <span class="text-muted">Varies by pack</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded-4 bg-light">
                                    <strong class="d-block">Pack Sizes</strong>
                                    <span class="text-muted">1kg, 5kg, 10kg, 26kg, 50kg</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <p class="mb-1"><strong>Use before:</strong> 24 months from packing</p>
                            <p class="mb-0 text-muted">Brand Contact: +91 77991 45678</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
        