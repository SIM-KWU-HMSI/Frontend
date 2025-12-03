<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIM Kewirausahaan HMSI</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- CUSTOM CSS KITA -->
    <style>
        /* === VARIABLES === */
        :root {
            --primary-purple: #6f42c1;
            --secondary-purple: #8a63d2;
            --light-purple: #e2d9f3;
            --dark-purple: #59359a;
            --accent-teal: #20c997;
        }

        /* === GLOBAL STYLES === */
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: linear-gradient(135deg, #f8f9fa 0%, #e2d9f3 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-content {
            flex: 1;
        }

        /* === NAVBAR === */
        .navbar {
            background: linear-gradient(135deg, var(--primary-purple), var(--dark-purple)) !important;
            box-shadow: 0 4px 12px rgba(111, 66, 193, 0.2);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            color: white !important;
            font-size: 1.4rem;
        }

        .navbar-brand i {
            font-size: 1.6rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: white !important;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        /* === BUTTONS === */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple)) !important;
            border: none !important;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease !important;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--dark-purple), var(--primary-purple)) !important;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(111, 66, 193, 0.3);
        }

        .btn-outline-primary {
            color: var(--primary-purple) !important;
            border-color: var(--primary-purple) !important;
            font-weight: 600;
            border-radius: 10px;
            padding: 0.75rem 2rem;
        }

        .btn-outline-primary:hover {
            background: var(--primary-purple) !important;
            color: white !important;
        }

        .btn-lg {
            padding: 1rem 2.5rem !important;
            font-size: 1.1rem;
        }

        /* === CARDS === */
        .auth-card {
            max-width: 450px;
            margin: 3rem auto;
            border-radius: 20px;
            border: none;
            box-shadow: 0 15px 35px rgba(111, 66, 193, 0.15);
            overflow: hidden;
        }

        .auth-card .card-header {
            background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
            color: white;
            padding: 1.5rem;
            border-bottom: none;
            text-align: center;
        }

        .feature-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(111, 66, 193, 0.15);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: var(--light-purple);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: var(--primary-purple);
            font-size: 2rem;
        }

        /* === FOOTER === */
        .footer-contact {
            background: var(--dark-purple);
            color: white;
            border-top: 5px solid var(--accent-teal);
            padding: 3rem 0 2rem;
            margin-top: auto;
        }

        .footer-contact h5 {
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: white;
        }

        .footer-contact i {
            font-size: 1.2rem;
            width: 30px;
            color: var(--accent-teal);
        }

        /* === FORM STYLES === */
        .form-control:focus {
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 0.25rem rgba(111, 66, 193, 0.25);
        }

        .input-group-text {
            background-color: var(--light-purple);
            border-color: #dee2e6;
            color: var(--primary-purple);
        }

        /* === TEXT COLORS === */
        .text-primary {
            color: var(--primary-purple) !important;
        }

        .text-success {
            color: var(--accent-teal) !important;
        }

        /* === HERO SECTION === */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
            color: white;
            border-radius: 20px;
            padding: 4rem 2rem;
            margin: 2rem 0 4rem;
            text-align: center;
        }

        .hero-section h1 {
            font-weight: 800;
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
        }

        .hero-section .lead {
            font-size: 1.3rem;
            opacity: 0.9;
            max-width: 700px;
            margin: 0 auto 2rem;
        }

        /* === SDG CARDS === */
        .sdg-card {
            border-left: 5px solid var(--primary-purple);
            border-radius: 10px;
            transition: transform 0.3s ease;
            height: 100%;
        }

        .sdg-card:hover {
            transform: translateY(-8px);
        }

        /* === UTILITY === */
        .rounded-circle-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-purple);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .bg-purple {
            background-color: var(--primary-purple) !important;
        }

        .bg-teal {
            background-color: var(--accent-teal) !important;
        }

        .required-field::after {
            content: " *";
            color: #dc3545;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-shop-window me-2"></i>SIM Kewirausahaan HMSI
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @if(session('user_role') === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/dashboard">
                                <i class="bi bi-speedometer2 me-1"></i>Dashboard Admin
                            </a>
                        </li>
                    @elseif(session('user_role') === 'user')
                        <li class="nav-item">
                            <a class="nav-link" href="/dashboard">
                                <i class="bi bi-house-door me-1"></i>Dashboard
                            </a>
                        </li>
                    @endif

                    @if(session('user_role'))
                        <li class="nav-item">
                            <a class="nav-link" href="/catalog">
                                <i class="bi bi-grid-3x3-gap me-1"></i>Katalog
                            </a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="/logout">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link">
                                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="/login">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/register">
                                <i class="bi bi-person-plus me-1"></i>Registrasi
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-contact">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <h4 class="mb-3">
                        <i class="bi bi-headset me-2"></i>Butuh Bantuan? Hubungi Customer Service
                    </h4>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-telephone me-3"></i>
                                <div>
                                    <small class="opacity-75">Telepon/WA</small>
                                    <div class="fw-bold fs-5">0812-3456-7890</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-instagram me-3"></i>
                                <div>
                                    <small class="opacity-75">Instagram</small>
                                    <div class="fw-bold fs-5">@kwu_hmsi</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-envelope me-3"></i>
                                <div>
                                    <small class="opacity-75">Email</small>
                                    <div class="fw-bold fs-5">cs@kwuhmsi.telkomuniv.ac.id</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <h5 class="mb-3">SIM Kewirausahaan HMSI</h5>
                    <p class="mb-1">Telkom University Surabaya</p>
                    <p class="opacity-75 mb-0">
                        &copy; {{ date('Y') }} Kelompok 9 - Proyek Perangkat Lunak
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script>
        // Toggle password visibility
        document.addEventListener('DOMContentLoaded', function() {
            const toggleButtons = document.querySelectorAll('[id^="togglePassword"]');
            toggleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const passwordInput = document.getElementById(this.dataset.target || 'password');
                    const icon = this.querySelector('i');

                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    } else {
                        passwordInput.type = 'password';
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    }
                });
            });
        });
    </script>
</body>
</html>
