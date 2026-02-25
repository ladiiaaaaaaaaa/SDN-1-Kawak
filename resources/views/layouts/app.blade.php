<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SDN 1 Kawak')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a5f7a;
            --primary-dark: #0f3d54;
            --secondary-color: #2c5aa0;
            --accent-color: #d32f2f;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --info-color: #3498db;
            --light-bg: #f5f6f7;
            --soft-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            --hover-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
            --text-dark: #2c3e50;
            --text-muted: #7f8c8d;
            --border-color: #e0e0e0;
        }
        
        * {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background-color: #ffffff;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
            box-shadow: var(--soft-shadow);
            border-bottom: 3px solid #ffffff;
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.4rem;
            color: white !important;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }
        
        .navbar-brand:hover {
            transform: scale(1.02);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .nav-link {
            color: white !important;
            transition: all 0.3s ease;
            position: relative;
            padding: 0.5rem 1rem !important;
            font-weight: 500;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background-color: var(--accent-color);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .nav-link:hover {
            transform: translateY(-2px);
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 100px 0;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }
        
        .hero-section::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(211, 47, 47, 0.1);
            border-radius: 50%;
            bottom: -50px;
            left: -50px;
        }
        
        .hero-section h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
            line-height: 1.2;
            letter-spacing: -1px;
        }
        
        .hero-section .lead {
            font-size: 1.25rem;
            position: relative;
            z-index: 1;
            font-weight: 300;
            opacity: 0.95;
        }
        
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: var(--soft-shadow);
            transition: all 0.3s cubic-bezier(0.23, 1, 0.320, 1);
            overflow: hidden;
            background: white;
            border-top: 4px solid var(--secondary-color);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }
        
        .card img {
            transition: transform 0.4s ease;
        }
        
        .card:hover img {
            transform: scale(1.03);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            border-radius: 6px;
            padding: 10px 28px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
            box-shadow: 0 2px 8px rgba(26, 95, 122, 0.3);
            font-size: 1rem;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(26, 95, 122, 0.5);
            color: white;
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        .btn-secondary {
            background-color: #7f8c8d;
            border: none;
            border-radius: 6px;
            color: white;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        
        .btn-secondary:hover {
            background-color: #5d6d7b;
            transform: translateY(-2px);
        }
        
        .btn-outline-light {
            border: 2px solid white;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        
        .btn-outline-light:hover {
            background-color: rgba(211, 47, 47, 0.1);
            transform: translateY(-2px);
        }
        
        .footer {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: #ecf0f1;
            padding: 50px 0 20px;
            margin-top: 60px;
            border-top: 3px solid var(--accent-color);
        }
        
        .footer h5 {
            color: white;
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }
        
        .footer a {
            color: #bdc3c7;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .footer a:hover {
            color: var(--accent-color);
        }
        
        .footer p {
            color: #bdc3c7;
        }
        
        .announcement-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 700;
            margin-bottom: 10px;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }
        
        .announcement-badge:hover {
            transform: scale(1.05);
        }
        
        .announcement-academic {
            background-color: #e3f2fd;
            color: #1565c0;
        }
        
        .announcement-event {
            background-color: #fff3e0;
            color: #e65100;
        }
        
        .announcement-holiday {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        
        .bg-light {
            background-color: #f5f6f7 !important;
        }
        
        h2, h3, h4, h5 {
            color: var(--text-dark);
            font-weight: 700;
        }
        
        .form-control, .form-select {
            border: 1px solid var(--border-color);
            border-radius: 6px;
            transition: all 0.3s ease;
            background-color: white;
            font-size: 1rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            background-color: white;
            box-shadow: 0 0 0 3px rgba(26, 95, 122, 0.1);
        }
        
        .form-label {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .alert {
            border: none;
            border-radius: 6px;
            border-left: 4px solid;
        }
        
        .alert-info {
            background-color: #e3f2fd;
            color: #1565c0;
            border-left-color: #1565c0;
        }
        
        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border-left-color: #2e7d32;
        }
        
        .alert-danger {
            background-color: #ffebee;
            color: #c62828;
            border-left-color: #c62828;
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 0.85rem;
        }
        
        .text-muted {
            color: var(--text-muted) !important;
        }
        
        section {
            transition: all 0.3s ease;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-book"></i> SDN 1 Kawak
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Profil Sekolah
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}">Tentang Kami</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.staff') }}">Tim Guru</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.facilities') }}">Fasilitas</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.achievements') }}">Prestasi</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('news.index') }}">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('announcements.index') }}">Pengumuman</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('gallery.index') }}">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('announcements.calendar') }}">Kalender</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('registration.form') }}">Pendaftaran</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <h5>Tentang Kami</h5>
                    <p>SDN 1 Kawak berkomitmen memberikan pendidikan berkualitas untuk generasi muda.</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Navigasi</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-decoration-none text-white-50 hover-white">Beranda</a></li>
                        <li><a href="{{ route('news.index') }}" class="text-decoration-none text-white-50 hover-white">Berita</a></li>
                        <li><a href="{{ route('announcements.index') }}" class="text-decoration-none text-white-50 hover-white">Pengumuman</a></li>
                        <li><a href="{{ route('gallery.index') }}" class="text-decoration-none text-white-50 hover-white">Galeri</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Kontak</h5>
                    <p class="text-white-50">
                        <i class="bi bi-telephone"></i> (0274) 123-4567<br>
                        <i class="bi bi-envelope"></i> sekolah@example.com<br>
                        <i class="bi bi-geo-alt"></i> Alamat Sekolah
                    </p>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Ikuti Kami</h5>
                    <div>
                        <a href="#" class="text-white-50 text-decoration-none me-2">Facebook</a><br>
                        <a href="#" class="text-white-50 text-decoration-none me-2">Instagram</a><br>
                        <a href="#" class="text-white-50 text-decoration-none me-2">Twitter</a>
                    </div>
                </div>
            </div>
            <hr class="bg-white-50">
            <div class="text-center text-white-50">
                <p>&copy; 2026 SDN 1 Kawak. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
