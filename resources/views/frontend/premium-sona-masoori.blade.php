@extends('component.main')
@section('title', 'Premium Sona Masoori Rice')
@section('content')

<div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center py-5">
        <h1 class="display-3 text-white mb-4 animated slideInDown">Premium Sona Masoori Rice</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('frontend.products') }}">Products</a></li>
                <li class="breadcrumb-item active" aria-current="page">Premium Sona Masoori</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container-xxl py-5 bg-white">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                    <div class="p-2 rounded-4 shadow"
                         style="background: linear-gradient(135deg, #d4af37, #f8e7a0); max-width: 380px; margin:auto;">
                    
                        <div class="bg-white rounded-3 p-2">
                         <img src="{{asset('assets/images/premium.png')}}" 
                             class="img-fluid w-100 rounded-3" 
                             alt="BPT Rice">
                        </div>

                    </div>
            </div>
            <div class="col-lg-6">
                <p class="fs-5 fw-bold text-primary">Flagship Rice Category</p>
                <h1 class="display-5 mb-4">Soft, silky, export-grade rice with premium aroma</h1>
                <p class="mb-4 text-muted">Premium Sona Masoori rice is cultivated for export markets where every grain must deliver a soft texture, elegant aroma, and uniform cooking performance. It is ideal for gourmet kitchens, retail premium packaging, and international distribution.</p>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <strong>Grain Type:</strong>
                        <span class="text-muted ms-2">Medium grain, slender</span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Texture:</strong>
                        <span class="text-muted ms-2">Soft, fluffy, non-sticky</span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Markets:</strong>
                        <span class="text-muted ms-2">Europe, Middle East, USA</span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Packaging:</strong>
                        <span class="text-muted ms-2">5 kg, 10 kg, 25 kg, Bulk</span>
                    </div>
                </div>

                <a href="{{ route('frontend.contact') }}" class="btn px-4 py-3 text-white fw-semibold" style="background:#1e3d2f; border-radius:8px;">ENQUIRE NOW</a>
            </div>
        </div>
    </div>
</div>

<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-5">
          
            <h2 class="display-6">Premium Sona Masoori Rice Images</h2>
            <p class="text-muted mx-auto" style="max-width:700px;">Browse the product gallery sourced from our premium rice image collection.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="overflow-hidden rounded-top-4">
                        <img src="{{ asset('assets/images/products/1kg/jsr1daily.png') }}" alt="JSR Boiled Rice" class="card-img-top">
                    </div>
                    <div class="card-body">
                        <p class="text-primary small fw-bold mb-2">MRI BRAND</p>
                        <h5 class="card-title">JSR Boiled Rice</h5>
                        <p class="card-text text-muted">Superior nutritional value and satisfying texture, ideal for everyday meals.</p>
                        <p class="small text-muted mb-0"><strong>Grain:</strong> Medium/Long | <strong>Weight:</strong> 1kg</p>
                    </div>
                    <div class="card-footer bg-white border-0 pt-0">
                        <a href="{{ route('frontend.contact') }}" class="btn btn-primary w-100">ENQUIRE NOW</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="overflow-hidden rounded-top-4">
                        <img src="{{ asset('assets/images/products/5kg/hmt5pulao.png') }}" alt="HMT Boiled Rice" class="card-img-top">
                    </div>
                    <div class="card-body">
                        <p class="text-primary small fw-bold mb-2">MRI BRAND</p>
                        <h5 class="card-title">HMT Boiled Rice</h5>
                        <p class="card-text text-muted">Robust and nutritious with separate, fluffy grains after cooking.</p>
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
                        <img src="{{ asset('assets/images/products/10kg/bpt10biryani.png') }}" alt="BPT Boiled Rice" class="card-img-top">
                    </div>
                    <div class="card-body">
                        <p class="text-primary small fw-bold mb-2">MRI BRAND</p>
                        <h5 class="card-title">BPT Boiled Rice</h5>
                        <p class="card-text text-muted">Wholesome and satisfying with rich aroma, ideal for daily consumption.</p>
                        <p class="small text-muted mb-0"><strong>Grain:</strong> Medium-Short | <strong>Weight:</strong> 10kg</p>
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
                        <p class="text-primary small fw-bold mb-2">MRI BRAND</p>
                        <h5 class="card-title">JSR 26kg Pack</h5>
                        <p class="card-text text-muted">Premium bulk packaging for export markets with elegant cooking quality.</p>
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
                        <img src="{{ asset('assets/images/products/30kg/hmt30pulao.png') }}" alt="HMT 30kg Pack" class="card-img-top">
                    </div>
                    <div class="card-body">
                        <p class="text-primary small fw-bold mb-2">MRI BRAND</p>
                        <h5 class="card-title">HMT 30kg Pack</h5>
                        <p class="card-text text-muted">Bulk-ready rice with dependable cooking performance for large kitchens.</p>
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

@endsection
