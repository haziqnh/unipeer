<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - Index</title>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body>
    <div class="container-fluid">
        <!-- Navbar -->
        <div class="container">
            <header class="navbar navbar-expand-lg fixed-top">
                <div class="container-fluid">

                    <!-- Brand Text -->
                    <a class="navbar-brand" href="#">
                        <span class="material-icons">school</span>
                        <span class="logo-text">UNIPeer</span>
                    </a>

                    <!-- Mobile Menu Toggle -->
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <!-- Navbar Links -->
                    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                        <ul class="navbar-nav mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="#home">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#about">About</a>
                            </li>
                            <!-- <li class="nav-item">
                                <a class="nav-link" href="#footer">Contact</a>
                            </li> -->
                        </ul>

                        <!-- Buttons -->
                        <div class="d-flex ms-3">
                            <a href="{{ route('login') }}" class="btn btn-login">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-register">Register</a>
                        </div>
                    </div>

                </div>
            </header>
        </div>
        <!-- End Navbar -->


        <!-- Hero -->
        <section class="hero rounded d-flex align-items-center" id="home">
            <div class="container">
                <div class="row align-items-center">

                    <!-- Text Content -->
                    <div class="col-lg-6 col-md-12 text-center text-lg-start">
                        <h1 class="hero-title">
                            Empowering Students Through <span>Peer Learning</span>
                        </h1>
                        <p class="hero-subtitle">
                            UNIPeer connects learners and tutors at UniKL MIIT to promote collaboration, growth, and
                            academic success.
                        </p>
                        <div class="hero-buttons">
                            <a href="{{ route('register') }}" class="btn btn-register me-2">Get Started</a>
                            <a href="{{ route('login') }}" class="btn btn-outline-login">Login</a>
                        </div>
                    </div>

                    <!-- Illustration / Image -->
                    <div class="col-lg-6 d-none d-lg-block text-center">
                        <img src="images/PeerTutoringActivity.png" alt="Peer Tutoring Illustration"
                            class="hero-img img-fluid">
                    </div>
                </div>
            </div>
        </section>
        <!-- End Hero -->
        <!-- About -->
        <section class="about" id="about">
            <div class="container py-5">
                <div class="row align-items-center">

                    <!-- Image / Illustration -->
                    <div class="col-lg-6 mb-4 mb-lg-0 text-center">
                        <img src="images/PeerTutoringActivity2.png" alt="About UNIPeer" class="about-img img-fluid">
                    </div>

                    <!-- Text Content -->
                    <div class="col-lg-6">
                        <h2 class="about-title mb-3">About <span>UNIPeer</span></h2>
                        <p class="about-text mb-4">
                            UNIPeer is a web-based Peer Tutoring Management System designed for Universiti Kuala Lumpur
                            (UniKL) MIIT.
                            It connects students who need academic support with those who can provide it, creating a
                            structured,
                            transparent, and efficient way to manage peer learning.
                        </p>

                        <p class="about-text mb-4">
                            Key features of UNIPeer include session scheduling, tutor-learner matching,
                            and feedback collection.
                            The platform aims to enhance the academic experience by fostering collaboration and
                            knowledge-sharing among students.
                        </p>

                        <ul class="about-list">
                            <li><i class="bi bi-check-circle-fill"></i> Automated tutor-learner matching</li>
                            <li><i class="bi bi-check-circle-fill"></i> Session tracking and feedback</li>
                            <li><i class="bi bi-check-circle-fill"></i> Centralized reporting and analytics</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!-- End About -->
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
                        <li><i class="bi bi-envelope-fill"></i> support@unipeer.my</li>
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

    <!-- Bootstrap JS and Custom JS -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/landing.js') }}"></script>
</body>

</html>