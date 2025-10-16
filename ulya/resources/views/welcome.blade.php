@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

    <header class="hero-section text-center rounded-3 shadow-lg">
        <div class="container">
            <h1 class="display-3 fw-bold">PT Surya Citra Televisi (SCTV)</h1>
            <p class="lead">Selalu Terdepan, Selalu di Hati. Menghadirkan tayangan berkualitas untuk keluarga Indonesia.</p>
            <a href="{{ route('program') }}" class="btn btn-lg btn-sctv-primary mt-3">Lihat Program Unggulan</a>
        </div>
    </header>

    <section class="py-5">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <h2 class="text-primary fw-bold mb-3">Visi Kami</h2>
                <p class="fs-5">Menjadi jaringan televisi swasta terkemuka di Indonesia yang konsisten menyajikan program-program inspiratif, edukatif, dan menghibur bagi seluruh lapisan masyarakat.</p>
                <ul class="list-unstyled">
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Fokus pada kualitas tayangan.</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Inovasi teknologi penyiaran.</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Keterlibatan komunitas yang tinggi.</li>
                </ul>
            </div>
            <div class="col-lg-6 mb-4">
                <h2 class="text-primary fw-bold mb-3">Sejarah Singkat</h2>
                <p>Didirikan pada tahun 1990 di Surabaya, SCTV telah berkembang pesat menjadi salah satu stasiun televisi nasional terbesar di Indonesia. Dengan komitmen pada berita yang cepat dan program hiburan yang variatif, SCTV terus memimpin dalam industri media.</p>
                <img src="https://placehold.co/600x300/e9ecef/495057?text=Logo+SCTV+Historis" class="img-fluid rounded shadow-sm" alt="Sejarah SCTV">
            </div>
        </div>
    </section>

@endsection
