@extends('layouts.default')

@section('title', 'Cek Zodiak & Kepribadian - MindFit')

@section('content')
<main class="main">
    <!-- Page Title -->
    <div class="page-title light-background">
        <div class="container">
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li class="current">Zodiak & Kepribadian</li>
                </ol>
            </nav>
            <h1>Cek Zodiak & Kepribadian</h1>
            <p class="lead">Temukan zodiak dan kepribadian kamu berdasarkan tanggal lahir</p>
        </div>
    </div>
    <!-- End Page Title -->

    <!-- Zodiac Check Section -->
    <section id="zodiac-check" class="zodiac-check section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <!-- Header -->
                    <div class="text-center mb-5">
                        <div class="zodiac-icon mb-4">✨</div>
                        <h2 class="display-5 fw-bold mb-3">Cek Zodiak Kamu</h2>
                        <p class="lead text-muted">Masukkan tanggal lahir untuk mengetahui zodiak dan karakteristiknya</p>
                    </div>

                    <!-- Form Card -->
                    <div class="card shadow-lg border-0 rounded-4 mb-5">
                        <div class="card-body p-5">
                            @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <form action="{{ route('zodiac.check') }}" method="POST" class="needs-validation" novalidate>
                                @csrf
                                <div class="mb-4">
                                    <label for="birth_date" class="form-label fw-bold fs-5 text-dark">
                                        <i class="bi bi-calendar-heart text-primary me-2"></i>Tanggal Lahir
                                    </label>
                                    <input
                                        type="date"
                                        name="birth_date"
                                        id="birth_date"
                                        max="{{ date('Y-m-d') }}"
                                        class="form-control form-control-lg py-3 px-4 rounded-3 @error('birth_date') is-invalid @enderror"
                                        placeholder="Pilih tanggal lahir"
                                        required
                                        value="{{ old('birth_date') }}"
                                    >
                                    @error('birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted mt-2 d-block">
                                        <i class="bi bi-info-circle me-1"></i>Pilih tanggal lahir kamu untuk mengetahui zodiak
                                    </small>
                                </div>

                                <button
                                    type="submit"
                                    class="btn btn-primary btn-lg w-100 py-3 rounded-pill shadow-sm btn-hover"
                                >
                                    <i class="bi bi-stars me-2"></i>Cek Zodiak Sekarang
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Info Section -->
                    <div class="card border-0 bg-gradient-info mb-5 rounded-4 shadow-sm">
                        <div class="card-body text-center py-4">
                            <span class="badge bg-success rounded-pill px-3 py-2 mb-3 pulse-badge">
                                <i class="bi bi-gift-fill me-1"></i>Gratis untuk Semua!
                            </span>
                            <p class="text-muted mb-3">Tidak perlu login untuk cek zodiak kamu</p>
                            <a
                                href="{{ route('zodiac.all') }}"
                                class="btn btn-outline-primary rounded-pill px-4 py-2"
                            >
                                <i class="bi bi-book me-2"></i>Lihat Semua Zodiak
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features Section -->
            <div class="row g-4 mt-4">
                <div class="col-md-4">
                    <div class="feature-card card h-100 text-center border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="feature-icon mb-3">🌟</div>
                            <h5 class="card-title fw-bold">Karakteristik</h5>
                            <p class="card-text text-muted">Ketahui sifat dan kepribadian unik kamu</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card card h-100 text-center border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="feature-icon mb-3">💪</div>
                            <h5 class="card-title fw-bold">Kekuatan</h5>
                            <p class="card-text text-muted">Temukan potensi terbaik dalam diri kamu</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card card h-100 text-center border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="feature-icon mb-3">🍀</div>
                            <h5 class="card-title fw-bold">Keberuntungan</h5>
                            <p class="card-text text-muted">Warna & angka keberuntungan kamu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Zodiac Check Section -->
</main>

@endsection

@section('scripts')
<style>
    /* Zodiac Icon Animation */
    .zodiac-icon {
        font-size: 5rem;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-15px);
        }
    }

    /* Button Hover Effect */
    .btn-hover {
        transition: all 0.3s ease;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .btn-hover:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }

    /* Feature Card Hover */
    .feature-card {
        transition: all 0.3s ease;
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.1) !important;
    }

    .feature-icon {
        font-size: 3.5rem;
        transition: transform 0.3s ease;
    }

    .feature-card:hover .feature-icon {
        transform: scale(1.2) rotate(10deg);
    }

    /* Pulse Badge Animation */
    .pulse-badge {
        animation: pulse-grow 2s ease-in-out infinite;
    }

    @keyframes pulse-grow {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }

    /* Gradient Background */
    .bg-gradient-info {
        background: linear-gradient(135deg, #f8f9fa 0%, #e3f2fd 100%);
    }

    /* Form Input Focus */
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .zodiac-icon {
            font-size: 3.5rem;
        }

        .feature-icon {
            font-size: 2.5rem;
        }
    }
</style>
@endsection
