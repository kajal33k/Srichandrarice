<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Shri Chandra Gold')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="keywords" content="@yield('keywords', '')">
    <meta name="description" content="@yield('description', '')">

    <!-- Favicon -->
    <link href="{{ asset('/assets/images/logo.jpg') }}" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;500&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
      <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">



    <!-- Bootstrap -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}?v={{ time() }}" rel="stylesheet">
    

    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/style.css') }}?v={{ time() }}" rel="stylesheet">

</head>

<body>
    <!-- Rice Categories Start -->
  <style>
    .rice{
       height: 350px;
       object-fit: cover; 
    }


    .rice-card img {
        height: 350px;
        object-fit: cover;
    }

    .rice-card .card-body {
        display: flex;
        flex-direction: column;
    }

    .rice-card .card-text {
        flex-grow: 1;
    }
</style>
    <!-- HEADER -->
    @include('component.header')

    <!-- MAIN CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    @include('component.footer')

    <!-- BACK TO TOP -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top">
        <i class="bi bi-arrow-up"></i>
    </a>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="{{ asset('/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('/assets/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('/assets/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('/assets/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('/assets/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('/assets/lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('/assets/lib/parallax/parallax.min.js') }}"></script>
    <script src="{{ asset('/assets/lib/isotope/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('/assets/lib/lightbox/js/lightbox.min.js') }}"></script>

    <script src="{{ asset('assets/js/main.js') }}"></script>

<!-- CAPTCHA SCRIPT -->
<script>
    function generateCaptcha() {
        let num1 = Math.floor(Math.random() * 10);
        let num2 = Math.floor(Math.random() * 10);

        document.getElementById("captchaQuestion").innerHTML =
            `What is ${num1} + ${num2}? <span class="text-danger">*</span>`;

        document.getElementById("captchaCorrect").value = num1 + num2;
    }

    generateCaptcha();

    document.querySelector("form").addEventListener("submit", function (e) {

        let form = this;

        // 🔹 Reset previous errors
        document.getElementById("captchaError").classList.add("d-none");

        // 🔹 Check normal form validation first
        if (!form.checkValidity()) {
            e.preventDefault();
            form.reportValidity(); // shows browser validation messages
            return;
        }

        // 🔹 CAPTCHA validation
        let userAnswer = document.getElementById("captchaInput").value.trim();
        let correctAnswer = document.getElementById("captchaCorrect").value;

        if (userAnswer === "" || userAnswer != correctAnswer) {
            e.preventDefault();

            document.getElementById("captchaError").classList.remove("d-none");

            // Optional: regenerate CAPTCHA on wrong answer
            generateCaptcha();
            document.getElementById("captchaInput").value = "";

            return;
        }
    });
</script>

</body>
</html>