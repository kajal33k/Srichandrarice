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
            Contact Us
        </h1>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">

                <li class="breadcrumb-item">
                    <a href="/" class="text-white text-decoration-none">Home</a>
                </li>

                <li class="breadcrumb-item active text-white-50" aria-current="page" >
                    Contact Us
                </li>

            </ol>
        </nav>

    </div>
</div>

    <!-- Page Header End -->

    <!-- Contact Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <p class="fs-5 fw-bold text-primary">Contact Us</p>
                    <h1 class="display-5 mb-5">If You Have Any Query, Please Contact Us</h1>
                    <p class="mb-4">Connect with us to explore premium rice export opportunities tailored to your business.</p>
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

                            <!-- COUNTRY -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="country" placeholder="Country"
                                        style="background-color: #FFFCED;">
                                    <label>Country</label>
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
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s" style="min-height: 450px;">
                    <div class="position-relative rounded overflow-hidden h-100">
                        <iframe class="position-relative w-100 h-100" src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d15262.472746591473!2d79.96026481229761!3d16.993321162164495!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1s83%20A%202%20Bhavani%20Nagar%2C%20Kodad%2C%20Suryapet%20Dist%20Telangana%2C%20508206%2C%20India.!5e0!3m2!1sen!2sin!4v1775034331509!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" frameborder="0" style="min-height: 450px; border:0;" allowfullscreen="" aria-hidden="false"
                        tabindex="0"></iframe>
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->



@endsection