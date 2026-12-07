@extends('layouts.default')

@section('content')
<main class="main">
    <section class="section mt-5 pt-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h1 class="mb-5 text-center">Tentang Kami</h1>
                            <p class="lead mb-4 text-center">
                                MindFit adalah platform all-in-one untuk membantu Anda memahami diri lebih baik melalui berbagai tes kepribadian dan kesehatan.
                            </p>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="d-flex mb-3">
                                        <div class="feature-icon me-3">
                                            <i class="bi bi-person-check fs-2 text-primary"></i>
                                        </div>
                                        <div>
                                            <h5>MBTI Test</h5>
                                            <p>Kenali tipe kepribadian Anda melalui tes MBTI yang akurat dan mendalam.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex mb-3">
                                        <div class="feature-icon me-3">
                                            <i class="bi bi-stars fs-2 text-primary"></i>
                                        </div>
                                        <div>
                                            <h5>Zodiak & Kepribadian</h5>
                                            <p>Pelajari karakteristik zodiak dan pengaruhnya dalam kehidupan Anda.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="d-flex mb-3">
                                        <div class="feature-icon me-3">
                                            <i class="bi bi-heart-pulse fs-2 text-primary"></i>
                                        </div>
                                        <div>
                                            <h5>BMI & Berat Ideal</h5>
                                            <p>Hitung dan pantau indeks massa tubuh untuk hidup lebih sehat.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex mb-3">
                                        <div class="feature-icon me-3">
                                            <i class="bi bi-calendar-heart fs-2 text-primary"></i>
                                        </div>
                                        <div>
                                            <h5>Prediksi Haid</h5>
                                            <p>Lacak dan prediksi siklus menstruasi dengan mudah dan akurat.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <h2 class="h4 mb-3 text-center">Tim Kami</h2>
                            <br>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="team-member text-center mb-4">
                                        <img src="{{ asset('assets/img/team/baden.jpeg') }}" alt="Baden Nugraha" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                                        <h5>Baden Nugraha</h5>
                                        <p class="text-muted">Backend Developer</p>
                                        <div class="social-links mt-2">
                                            <a href="https://github.com/Denngrh" target="_blank" class="btn btn-sm btn-outline-dark me-2">
                                                <i class="bi bi-github"></i>
                                            </a>
                                            <a href="https://instagram.com/denngrh_" target="_blank" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-instagram"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="team-member text-center mb-4">
                                        <img src="{{ asset('assets/img/team/fajar.jpeg') }}" alt="M Fajar Maulana" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                                        <h5>M Fajar Maulana</h5>
                                        <p class="text-muted">Frontend Developer</p>
                                        <div class="social-links mt-2">
                                            <a href="https://github.com/MuhammadFajarMaulana" target="_blank" class="btn btn-sm btn-outline-dark me-2">
                                                <i class="bi bi-github"></i>
                                            </a>
                                            <a href="https://www.instagram.com/mlnaaf_" target="_blank" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-instagram"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="team-member text-center mb-4">
                                        <img src="{{ asset('assets/img/team/ramdani.jpeg') }}" alt="Moh Ramdani" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                                        <h5>Moh Ramdani</h5>
                                        <p class="text-muted">Frontend Developer</p>
                                        <div class="social-links mt-2">
                                            <a href="https://github.com/moramdanii" target="_blank" class="btn btn-sm btn-outline-dark me-2">
                                                <i class="bi bi-github"></i>
                                            </a>
                                            <a href="https://www.instagram.com/moramdanii" target="_blank" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-instagram"></i>
                                            </a>
                                        </div>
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
