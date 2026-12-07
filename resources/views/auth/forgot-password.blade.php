@extends('layouts.default')

@section('content')
<main class="main">
    <section class="section mt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5">
                                                        <div class="text-center mb-5">
                                <img src="{{ asset('assets/img/logo.png') }}" alt="MindFit Logo" class="img-fluid mb-4" style="height: 150px; max-width: 100%;">
                                <h2 class="h3 mb-2">Lupa Password?</h2>
                                <p class="text-muted">Masukkan email Anda untuk reset password</p>
                            </div>

                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if(session('info'))
                                <div class="alert alert-info alert-dismissible fade show" role="alert">
                                    {{ session('info') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('password.email') }}" class="needs-validation" novalidate>
                                @csrf

                                <div class="form-floating mb-4">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                                    <label for="email">Email</label>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="invalid-feedback">Masukkan email Anda</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-3 mb-4">
                                    <i class="bi bi-envelope me-2"></i>Kirim Link Reset Password
                                </button>

                                <p class="text-center mb-0">
                                    Ingat password Anda?
                                    <a href="{{ url('login') }}" class="text-primary text-decoration-none">Kembali ke Login</a>
                                </p>
                            </form>
                        </div>
                    </div>

                    <!-- Info Card -->
                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3">
                                <i class="bi bi-info-circle me-2 text-primary"></i>
                                Petunjuk Reset Password
                            </h5>
                            <ol class="mb-0">
                                <li>Masukkan email Anda yang terdaftar</li>
                                <li>Kami akan mengirim link reset password ke email tersebut</li>
                                <li>Klik link di email untuk membuat password baru</li>
                                <li>Gunakan password baru untuk login</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
