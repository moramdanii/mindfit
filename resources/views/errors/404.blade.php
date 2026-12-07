@extends('layouts.default')

@section('content')
<main class="main">
    <!-- Error 404 Section -->
    <section id="error-404" class="error-404 section mt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="error-number display-1 fw-bold text-primary mb-4">
                        404
                    </div>

                    <h1 class="error-title h2 mb-4">
                        Halaman Tidak Ditemukan
                    </h1>

                    <p class="error-description mb-3">
                        {{ $error_description ?? 'Maaf, halaman yang Anda cari tidak dapat ditemukan. Halaman mungkin telah dipindahkan, dihapus, atau sedang dalam perbaikan.' }}
                    </p>

                    @if(isset($requested_url))
                    <div class="alert alert-warning d-inline-block mb-4">
                        <small>
                            URL yang Anda akses: <strong>{{ $requested_url }}</strong>
                        </small>
                    </div>
                    @endif

                    <div class="error-actions d-flex gap-3 justify-content-center mb-5">
                        <a href="/" class="btn btn-primary">
                            <i class="bi bi-house me-2"></i>
                            Kembali ke Beranda
                        </a>
                        <a href="javascript:history.back()" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left me-2"></i>
                            Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center mt-4">
                <div class="col-lg-10">
                    <div class="helpful-links">
                        <h3 class="h5 text-center mb-4">Mungkin Anda mencari:</h3>
                        <div class="row row-cols-1 row-cols-md-3 g-4 text-center">
                            <div class="col">
                                <a href="{{ route('zodiac.index') }}" class="text-decoration-none">
                                    <div class="card h-100 border-0 shadow-sm">
                                        <div class="card-body">
                                            <i class="bi bi-stars fs-2 text-primary mb-3"></i>
                                            <h5 class="card-title">Zodiak</h5>
                                            <p class="card-text text-muted">Cek ramalan zodiak Anda</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="bi bi-person-check fs-2 text-primary mb-3"></i>
                                        <h5 class="card-title">MBTI Test</h5>
                                        <p class="card-text text-muted">Kenali kepribadian Anda</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="bi bi-heart-pulse fs-2 text-primary mb-3"></i>
                                        <h5 class="card-title">BMI & Lemak</h5>
                                        <p class="card-text text-muted">Hitung indeks massa tubuh</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
