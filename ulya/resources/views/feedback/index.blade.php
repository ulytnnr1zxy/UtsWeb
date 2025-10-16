@extends('layouts.app')

@section('title', 'Feedback & Masukan')

@section('content')

    <h1 class="text-center mb-5 text-primary fw-bold">Kirim Masukan Anda (CRUD)</h1>
    <p class="text-center text-muted mb-4">Gunakan formulir ini untuk memberikan masukan (CREATE) dan lihat data masukan yang sudah ada (READ).</p>

    <!-- Menampilkan pesan dari Controller setelah POST/DELETE -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Kolom Form (CREATE) -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow border-0 rounded-3">
                <div class="card-header bg-primary text-white fw-bold">
                    Formulir Masukan Baru (CREATE)
                </div>
                <div class="card-body">
                    <!-- Form untuk CREATE (menghubungkan ke FeedbackController@store) -->
                    <form action="{{ route('feedback.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Anda</label>
                            <input type="text" class="form-control rounded-pill @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required>
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control rounded-pill @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="masukan" class="form-label">Masukan/Saran</label>
                            <textarea class="form-control rounded-3 @error('masukan') is-invalid @enderror" id="masukan" name="masukan" rows="4" required>{{ old('masukan') }}</textarea>
                            @error('masukan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <button type="submit" class="btn btn-sctv-primary w-100">Kirim Masukan</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Daftar Feedback (READ) -->
        <div class="col-lg-7">
            <div class="card shadow border-0 rounded-3">
                <div class="card-header bg-secondary text-white fw-bold">
                    Daftar Masukan Terbaru (READ)
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nama</th>
                                    <th>Masukan Singkat</th>
                                    <th>Aksi (U/D)</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Looping data feedback dari Controller --}}
                                @forelse($feedbacks as $feedback)
                                <tr>
                                    <td>{{ $feedback->id }}</td>
                                    <td>{{ $feedback->nama }}</td>
                                    <td>{{ Str::limit($feedback->masukan, 50) }}</td>
                                    <td>
                                        <!-- Tombol Edit (UPDATE) -->
                                        <a href="{{ route('feedback.edit', $feedback->id) }}" class="btn btn-sm btn-outline-warning me-2">Edit (U)</a>

                                        <!-- Tombol Hapus (DELETE) -->
                                        <form action="{{ route('feedback.destroy', $feedback->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus masukan dari {{ $feedback->nama }}?')">Hapus (D)</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada masukan yang tersedia.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <p class="text-center mt-3 text-muted small">Total: {{ count($feedbacks) }} Masukan. (Data ini dari Controller)</p>
                </div>
            </div>
        </div>
    </div>

@endsection
