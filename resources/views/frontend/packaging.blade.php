@extends('component.main')
@section('content')


<!-- Page Header Start -->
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
            Quality Assurance
        </h1>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">

                <li class="breadcrumb-item">
                    <a href="/" class="text-white text-decoration-none">Home</a>
                </li>

                <li class="breadcrumb-item active text-white-50" aria-current="page">
                    Quality Assurance
                </li>

            </ol>
        </nav>

    </div>
</div>
    <!-- Page Header End -->

<!-- QUALITY PROCESS SECTION START -->
<section class="py-5 bg-light" style="background:#f8f9fa;">

  

<!-- QUALITY INTRO SECTION START -->

        <!-- HEADING -->
        <h2 class="fw-bold mb-3 px-4 lg:px-0 text-center" style="font-size: clamp(28px, 4vw, 42px);">
            The Srichandra Gold Standard
        </h2>

        <!-- SUBTEXT -->
        <p class="text-muted py-5 px-4 lg:px-0" style="max-width:800px; margin:auto; font-size: clamp(15px, 2vw, 18px); line-height:1.7;">
            In today’s rice market, consistency matters the most. At <strong>Srichandra Gold</strong>, 
            our carefully designed quality process ensures that every grain you receive is uniform, clean and dependable. 
            From sourcing to packaging, we maintain strict standards so our customers can rely on us for 
            consistent quality and long-term trust in every bag.
        </p>


<!-- QUALITY INTRO SECTION END -->

    <div class="container">

        <!-- STEP 1 -->
        <div class="row align-items-center bg-white rounded shadow-sm p-4 mb-4">

            <!-- IMAGE -->
            <div class="col-md-5 mb-3 mb-md-0">
                <img src="{{ asset('assets/images/carefully paddy.png') }}" 
                     class="img-fluid rounded" alt="Paddy">
            </div>

            <!-- CONTENT -->
            <div class="col-md-7">
                <h4 class="fw-bold text-primary mb-3">
                    1. Careful Paddy Selection
                </h4>

                <p class="text-muted">
                    We begin by sourcing high-quality paddy from trusted farmers, ensuring uniformity and purity from the very first stage.
                </p>

                <ul class="text-muted">
                    <li>Consistent grain size & maturity</li>
                    <li>Optimal moisture content</li>
                    <li>Low impurities</li>
                    <li>Farm-level traceability</li>
                </ul>
            </div>
        </div>

        <!-- STEP 2 -->
        <!-- <div class="row align-items-center bg-white rounded shadow-sm p-4 mb-4 flex-md-row-reverse">

            <div class="col-md-5 mb-3 mb-md-0">
                <img src="{{ asset('assets/images/milling.jpg') }}" 
                     class="img-fluid rounded" alt="Milling">
            </div>

            <div class="col-md-7">
                <h4 class="fw-bold text-primary mb-3">
                    2. Advanced Milling Process
                </h4>

                <p class="text-muted">
                    Our modern milling ensures minimal grain damage and a superior finish that enhances both appearance and cooking quality.
                </p>

                <ul class="text-muted">
                    <li>Gentle dehusking</li>
                    <li>Precision polishing</li>
                    <li>Automated sorting</li>
                    <li>Hygienic processing</li>
                </ul>
            </div>
        </div> -->

      
        <!-- STEP 4 -->
        <div class="row align-items-center bg-white rounded shadow-sm p-4 mb-4 flex-md-row-reverse">

            <div class="col-md-5 mb-3 mb-md-0">
                <img src="{{ asset('assets/images/secure.png') }}" 
                     class="img-fluid rounded" alt="Packaging">
            </div>

            <div class="col-md-7">
                <h4 class="fw-bold text-primary mb-3">
                    2. Secure Packaging
                </h4>

                <p class="text-muted">
                    Our packaging ensures freshness, protection and long shelf life during storage and transportation.
                </p>

                <ul class="text-muted">
                    <li>Food-grade packaging</li>
                    <li>Moisture protection</li>
                    <li>Clear labeling</li>
                    <li>Custom packaging options</li>
                </ul>
            </div>
          </div>

  
  <!-- STEP 3 -->
        <div class="row align-items-center bg-white rounded shadow-sm p-4 mb-4">

            <div class="col-md-5 mb-3 mb-md-0">
                <img src="{{ asset('assets/images/strict quality.png') }}" 
                     class="img-fluid rounded" alt="Quality Check">
            </div>

            <div class="col-md-7">
                <h4 class="fw-bold text-primary mb-3">
                    3. Strict Quality Control
                </h4>

                <p class="text-muted">
                    Every batch undergoes rigorous inspection to maintain consistency and meet our high-quality standards.
                </p>

                <ul class="text-muted">
                    <li>Multi-stage inspection</li>
                    <li>Process monitoring</li>
                    <li>Batch verification</li>
                    <li>Quality assurance checks</li>
                </ul>
            </div>
        </div>


    </div>
</section>

<!-- QUALITY ASSURANCE SECTION END -->


<section class="py-5 bg-light">
  <div class="container">

    <!-- Heading -->
    <div class="text-center mb-5">
      <h2 class="fw-bold text-primary display-6">Packaging & Logistics</h2>
      <p class="text-muted fs-5">
        Export-ready packaging solutions designed for global shipping standards.
      </p>
    </div>

    <!-- Intro -->
    <div class="text-center mb-5">
      <p class="text-muted mx-auto" style="max-width:700px;">
        From retail pouches to bulk container loads, our packaging ensures durability,
        compliance and branding flexibility for international markets.
      </p>
    </div>

    <!-- FEATURES -->
    <div class="row g-4 mb-5">

      <div class="col-md-6 col-lg-3">
        <div class="p-4 bg-white rounded shadow-sm h-100 feature-card">
          <h6 class="fw-bold">Private Labeling</h6>
          <p class="text-muted small">
            Custom branding with your logo and design across all packaging formats.
          </p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="p-4 bg-white rounded shadow-sm h-100 feature-card">
          <h6 class="fw-bold">Moisture-Safe Packaging</h6>
          <p class="text-muted small">
            Multi-layer barrier packaging with moisture-proof inner liners.
          </p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="p-4 bg-white rounded shadow-sm h-100 feature-card">
          <h6 class="fw-bold">Container-Ready</h6>
          <p class="text-muted small">
            Optimized pallet loading for 20ft & 40ft containers (FCL & LCL).
          </p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="p-4 bg-white rounded shadow-sm h-100 feature-card">
          <h6 class="fw-bold">Custom Labeling</h6>
          <p class="text-muted small">
            Compliance labeling with nutrition info & barcodes for export markets.
          </p>
        </div>
      </div>

    </div>

    <!-- PACKAGING TABLE -->
    <div class="mb-5">
      <h4 class="fw-bold mb-3">Available Packaging Sizes</h4>

      <div class="table-responsive">
        <table class="table table-bordered border-primary align-middle">
          <thead class="table  text-center">
            <tr class="bg-primary text-white">
              <th>Size</th>
              <th>Type</th>
              <th>Material</th>
              <th>MOQ</th>
            </tr>
          </thead>
          <tbody class="text-center">
            <tr>
              <td>1 kg</td>
              <td>Retail Pack</td>
              <td>BOPP / Laminated Pouch</td>
              <td>20,000 pcs</td>
            </tr>
            <tr>
              <td>5 kg</td>
              <td>Retail / Semi-Wholesale</td>
              <td>BOPP / Non-Woven Bag</td>
              <td>5,000 pcs</td>
            </tr>
            <tr>
              <td>10 kg</td>
              <td>Wholesale</td>
              <td>Non-Woven / PP Bag</td>
              <td>2,000 pcs</td>
            </tr>
            <tr>
              <td>26 kg</td>
              <td>Bulk Wholesale</td>
              <td>PP Woven Bag</td>
              <td>1,000 pcs</td>
            </tr>
            <tr>
              <td>50 kg</td>
              <td>Export Bulk</td>
              <td>PP Woven Bag + Inner Liner</td>
              <td>500 pcs</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- LOGISTICS -->
  <section class="py-5 bg-light">
  <div class="container">

    <!-- Small Label -->
    <p class="text-uppercase text-primary font-bold small mb-1" style="letter-spacing:2px;">
      Logistics
    </p>

    <!-- Title -->
    <h2 class="fw-bold mb-4">
      Container Loading Specifications
    </h2>

    <div class="row g-4">

      <!-- 20ft Container -->
      <div class="col-md-6">
        <div class="card custom-card p-4 h-100">
          <h5 class="fw-semibold mb-4">20ft Container</h5>

          <div class="d-flex justify-content-between border-bottom py-2">
            <span class="text-muted">Net Capacity</span>
            <span class="fw-medium">24–26 MT</span>
          </div>

          <div class="d-flex justify-content-between border-bottom py-2">
            <span class="text-muted">26kg Bags</span>
            <span class="fw-medium">~1,000 bags</span>
          </div>

          <div class="d-flex justify-content-between py-2">
            <span class="text-muted">50kg Bags</span>
            <span class="fw-medium">~500 bags</span>
          </div>
        </div>
      </div>

      <!-- 40ft Container -->
      <div class="col-md-6">
        <div class="card custom-card p-4 h-100">
          <h5 class="fw-semibold mb-4">40ft Container</h5>

          <div class="d-flex justify-content-between border-bottom py-2">
            <span class="text-muted">Net Capacity</span>
            <span class="fw-medium">26–28 MT</span>
          </div>

          <div class="d-flex justify-content-between border-bottom py-2">
            <span class="text-muted">26kg Bags</span>
            <span class="fw-medium">~1,100 bags</span>
          </div>

          <div class="d-flex justify-content-between py-2">
            <span class="text-muted">50kg Bags</span>
            <span class="fw-medium">~550 bags</span>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>

  </div>
</section>
<div class="container-fluid bg-primary ">
   
        <div class="bg-primary text-white rounded p-5 text-center position-relative overflow-hidden">

            <!-- CONTENT -->
            <h1 class="display-5 text-white mb-3">
                Need Custom Packaging?
            </h1>

            <p class="mb-4 fs-5">
              We provide private labeling and tailored packaging solutions for global markets.
            </p>

            <!-- BUTTON -->
            <a href="#" class="btn btn-light text-primary fw-bold py-3 px-5 rounded-pill">
                 Discuss Packaging Options
            </a>

        </div>
   
</div>
@endsection