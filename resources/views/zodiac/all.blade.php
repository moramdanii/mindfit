@extends('layouts.default')

@section('title', 'Semua Zodiak - MindFit')

@section('content')
<main class="main">
    <!-- Page Title -->
    <div class="page-title light-background">
        <div class="container">
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ route('zodiac.index') }}">Zodiak & Kepribadian</a></li>
                    <li class="current">Semua Zodiak</li>
                </ol>
            </nav>
            <h1>✨ 12 Zodiak</h1>
            <p class="lead">Temukan zodiak dan karakteristiknya</p>
        </div>
    </div>
    <!-- End Page Title -->

    <!-- All Zodiacs Section -->
    <section id="all-zodiacs" class="all-zodiacs section py-5">
        <div class="container">
            <!-- Back Button -->
            <div class="text-center mb-5">
                <a href="{{ route('zodiac.index') }}" class="btn btn-outline-primary btn-lg rounded-pill px-4">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Cek Zodiak
                </a>
            </div>

            <!-- Zodiac Grid -->
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">
                @foreach($zodiacs as $zodiac)
                <div class="col">
                    <div class="card h-100 border-0 shadow-hover rounded-4 overflow-hidden zodiac-card">
                        <!-- Zodiac Header -->
                        <div class="card-header border-0 bg-gradient-primary text-white text-center py-5 position-relative">
                            <div class="zodiac-symbol mb-3">{{ $zodiac->symbol }}</div>
                            <h2 class="h3 mb-2 fw-bold">{{ $zodiac->name }}</h2>
                            <span class="badge bg-white text-primary rounded-pill px-3 py-2">
                                <i class="bi bi-star-fill me-1"></i>{{ $zodiac->element }}
                            </span>
                            <div class="header-decoration"></div>
                        </div>

                        <!-- Zodiac Content -->
                        <div class="card-body p-4">
                            <!-- Date Range -->
                            <div class="text-center mb-4">
                                <div class="date-badge">
                                    <i class="bi bi-calendar-event text-primary me-2"></i>
                                    <span class="fw-semibold">
                                        {{ \Carbon\Carbon::create(null, $zodiac->start_month, $zodiac->start_day)->format('d M') }} -
                                        {{ \Carbon\Carbon::create(null, $zodiac->end_month, $zodiac->end_day)->format('d M') }}
                                    </span>
                                </div>
                            </div>

                            <!-- Description -->
                            <p class="text-muted small mb-4 description-text">
                                {{ $zodiac->description }}
                            </p>

                            <!-- Lucky Items -->
                            <div class="lucky-section mb-4 p-3 bg-light rounded-3">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-palette-fill text-primary me-2 fs-5"></i>
                                        <small class="text-dark"><strong>Warna:</strong> {{ $zodiac->lucky_color }}</small>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-dice-5-fill text-primary me-2 fs-5"></i>
                                        <small class="text-dark"><strong>Angka:</strong> {{ $zodiac->lucky_number }}</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Expandable Details -->
                            <div class="accordion accordion-flush" id="accordion{{ $zodiac->id }}">
                                <div class="accordion-item border-0 bg-transparent">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed px-0 py-3 bg-transparent text-primary fw-bold shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $zodiac->id }}" aria-expanded="false">
                                            <i class="bi bi-chevron-down me-2"></i>Lihat Detail Lengkap
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $zodiac->id }}" class="accordion-collapse collapse" data-bs-parent="#accordion{{ $zodiac->id }}">
                                        <div class="accordion-body px-0 pt-2">
                                            <!-- Karakteristik -->
                                            <div class="detail-section mb-3 p-3 bg-light rounded-3">
                                                <h6 class="fw-bold text-primary mb-2">
                                                    <span class="me-2">🌟</span>Karakteristik
                                                </h6>
                                                <p class="small text-muted mb-0">{{ $zodiac->characteristics }}</p>
                                            </div>

                                            <!-- Kekuatan -->
                                            <div class="detail-section mb-3 p-3 bg-light rounded-3">
                                                <h6 class="fw-bold text-success mb-2">
                                                    <span class="me-2">💪</span>Kekuatan
                                                </h6>
                                                <p class="small text-muted mb-0">{{ $zodiac->strengths }}</p>
                                            </div>

                                            <!-- Kelemahan -->
                                            <div class="detail-section p-3 bg-light rounded-3">
                                                <h6 class="fw-bold text-warning mb-2">
                                                    <span class="me-2">⚠️</span>Kelemahan
                                                </h6>
                                                <p class="small text-muted mb-0">{{ $zodiac->weaknesses }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Bottom CTA -->
            <div class="cta-section">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-body text-center py-5 px-4 bg-gradient-cta">
                        <div class="cta-icon mb-4">✨</div>
                        <h3 class="display-6 fw-bold mb-3 text-primary">Cek Zodiak Kamu Sekarang!</h3>
                        <p class="lead text-muted mb-4 mx-auto" style="max-width: 600px;">
                            Masukkan tanggal lahir untuk mengetahui zodiak dan karakteristiknya secara detail
                        </p>
                        <a
                            href="{{ route('zodiac.index') }}"
                            class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow-sm"
                        >
                            <i class="bi bi-stars me-2"></i>Cek Zodiak Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End All Zodiacs Section -->
</main>

@endsection

@section('scripts')
<style>
    /* Zodiac Card Styles */
    .zodiac-card {
        transition: all 0.3s ease;
    }

    .zodiac-card:hover {
        transform: translateY(-10px);
    }

    .shadow-hover {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        transition: box-shadow 0.3s ease;
    }

    .zodiac-card:hover .shadow-hover {
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
    }

    /* Zodiac Symbol */
    .zodiac-symbol {
        font-size: 5rem;
        line-height: 1;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    /* Gradient Background */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .header-decoration {
        position: absolute;
        bottom: -1px;
        left: 0;
        right: 0;
        height: 20px;
        background: white;
        clip-path: polygon(0 100%, 100% 100%, 100% 0, 50% 100%, 0 0);
    }

    /* Date Badge */
    .date-badge {
        display: inline-block;
        padding: 8px 16px;
        background: #f8f9fa;
        border-radius: 20px;
        border: 2px solid #e9ecef;
    }

    /* Description Text */
    .description-text {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.6;
    }

    /* Lucky Section */
    .lucky-section {
        border-left: 4px solid var(--bs-primary);
    }

    /* Accordion Button */
    .accordion-button:not(.collapsed) {
        background-color: transparent;
        color: var(--bs-primary);
    }

    .accordion-button:not(.collapsed)::after {
        transform: rotate(180deg);
    }

    .accordion-button::after {
        display: none;
    }

    .accordion-button:not(.collapsed) i {
        transform: rotate(180deg);
        transition: transform 0.3s ease;
    }

    /* Detail Sections */
    .detail-section {
        border-left: 4px solid;
        transition: all 0.2s ease;
    }

    .detail-section:hover {
        background-color: #fff !important;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }

    /* CTA Section */
    .cta-section {
        margin-top: 3rem;
    }

    .bg-gradient-cta {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }

    .cta-icon {
        font-size: 4rem;
        animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.1);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .zodiac-symbol {
            font-size: 3.5rem;
        }

        .cta-icon {
            font-size: 3rem;
        }
    }
</style>
@endsection
