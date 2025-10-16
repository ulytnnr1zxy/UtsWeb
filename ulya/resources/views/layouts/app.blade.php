<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCTV - @yield('title', 'Selalu Terdepan, Selalu di Hati')</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar-custom {
            background-color: #007bff; /* Warna biru SCTV/Bootstrap Primary */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand, .nav-link {
            font-weight: 600;
            color: #ffffff !important;
            transition: color 0.3s;
        }
        .nav-link:hover {
            color: #ffc107 !important; /* Highlight kuning/oranye saat hover */
        }
        .hero-section {
            background: linear-gradient(rgba(0, 123, 255, 0.7), rgba(0, 123, 255, 0.9));
            background-size: cover;
            color: white;
            padding: 5rem 0;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            margin-bottom: 2rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }
        .card-program {
            transition: transform 0.3s, box-shadow 0.3s;
            border-radius: 10px;
        }
        .card-program:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        .footer-custom {
            background-color: #343a40;
            color: white;
            padding: 2rem 0;
            margin-top: 3rem;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }
        .btn-sctv-primary {
            background-color: #f7941e; /* Oranye khas SCTV */
            border-color: #f7941e;
            color: white;
            border-radius: 8px;
            transition: background-color 0.3s;
        }
        .btn-sctv-primary:hover {
            background-color: #e57e00;
            border-color: #e57e00;
            color: white;
        }
    </style>
</head>
<body>

    <!-- Header & Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">SCTV</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('program') }}">Jadwal Program</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('feedback.index') }}">Feedback (CRUD)</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        {{-- Konten Halaman akan dimasukkan di sini --}}
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-custom">
        <div class="container text-center">
            <p>&copy; 2025 PT Surya Citra Televisi. Hak Cipta Dilindungi.</p>
            <p class="small">Dibuat untuk Ujian Tengah Semester (UTS) - Web Development.</p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Tempat untuk script spesifik halaman --}}
    @yield('scripts')

</body>
</html>
