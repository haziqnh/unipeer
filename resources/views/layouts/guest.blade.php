<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
</head>

<body>
    <div class="container-fluid login-wrapper">
        <div class="row vh-100">
            {{ $slot }}
            <!-- Right Side (Image) -->
            <div class="col-md-5 d-none d-md-block p-0 left-panel">
                <img src="images/loginimage1.jpg" alt="Login Image" class="img-fluid beach vh-100 w-100 rounded-5">
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer" id="footer">
        <div class="container py-5">
            <div class="row justify-content-between align-items-start">

                <!-- Brand & Tagline -->
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h3 class="footer-brand">UNIPEER</h3>
                    <p class="footer-text">
                        A Final Year Project by a group of DIT students from UniKL MIIT — Advancing academic excellence through peer collaboration.
                    </p>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-5">
                    <h5 class="footer-heading">Contact</h5>
                    <ul class="footer-contact">
                        <li><i class="bi bi-envelope-fill"></i> unipeer-support@unikl.edu.my</li>
                        <li><i class="bi bi-telephone-fill"></i> +603-2175 4000</li>
                        <li><i class="bi bi-geo-alt-fill"></i> UniKL MIIT, Kuala Lumpur</li>
                    </ul>

                    <!-- Social Icons (Optional) -->
                    <div class="footer-social mt-3">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="footer-bottom mt-5 text-center">
                <p class="mb-0">&copy; 2025 UNIPeer | Developed for Universiti Kuala Lumpur (UniKL) MIIT</p>
            </div>
        </div>
    </footer>
    <!-- End Footer -->

    <!-- Bootstrap JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/landing.js') }}"></script>
</body>

</html>