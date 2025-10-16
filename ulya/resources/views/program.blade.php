@extends('layouts.app')

@section('title', 'Jadwal Program')

@section('content')

    <h1 class="text-center mb-5 text-primary fw-bold">Jadwal Program Unggulan SCTV</h1>
    <p class="text-center text-muted mb-4">Berikut adalah beberapa program yang menjadi andalan kami.</p>

    <div class="row g-4">

        <!-- Item Program 1 -->
        <div class="col-md-6 col-lg-4">
            <div class="card card-program shadow-sm h-100 border-0">
                <img src="https://placehold.co/400x250/28a745/ffffff?text=FTV" class="card-img-top rounded-top" alt="FTV SCTV">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-success">FTV SCTV</h5>
                    <p class="card-text text-muted">Film Televisi dengan cerita romantis, komedi, dan drama ringan. Tayang setiap pagi, siang, dan sore hari.</p>
                    <span class="badge bg-success">Setiap Hari</span>
                </div>
            </div>
        </div>

        <!-- Item Program 2 -->
        <div class="col-md-6 col-lg-4">
            <div class="card card-program shadow-sm h-100 border-0">
                <img src="https://placehold.co/400x250/dc3545/ffffff?text=Liputan+6+Sore" class="card-img-top rounded-top" alt="Liputan 6">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-danger">Liputan 6 Petang</h5>
                    <p class="card-text text-muted">Berita terkini dan terpercaya dari dalam dan luar negeri. Menjadi sumber informasi utama di Indonesia.</p>
                    <span class="badge bg-danger">Setiap Hari Pukul 18:00 WIB</span>
                </div>
            </div>
        </div>

        <!-- Item Program 3 -->
        <div class="col-md-6 col-lg-4">
            <div class="card card-program shadow-sm h-100 border-0">
                <img src="https://placehold.co/400x250/ffc107/495057?text=Sinetron+Unggulan" class="card-img-top rounded-top" alt="Sinetron SCTV">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-warning">Sinetron Prime Time</h5>
                    <p class="card-text text-muted">Drama unggulan yang selalu dinanti-nanti dengan alur cerita yang memikat.</p>
                    <span class="badge bg-warning text-dark">Setiap Malam Pukul 19:30 WIB</span>
                </div>
            </div>
        </div>
    </div>

    <section class="mt-5 text-center p-4 bg-light rounded shadow-sm">
        <h3 class="mb-3 text-secondary">Butuh informasi program lebih lanjut?</h3>
        <p>Kirimkan masukan Anda melalui halaman Feedback.</p>
        <a href="{{ route('feedback.index') }}" class="btn btn-sctv-primary">Kirim Feedback Sekarang</a>
    </section>

@endsection
