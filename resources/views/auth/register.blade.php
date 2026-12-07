@extends('layouts.default')

@section('content')
<main class="main">
    <section class="section mt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5">
                            <div class="text-center mb-5">
                                <img src="{{ asset('assets/img/logo.png') }}" alt="MindFit Logo" class="img-fluid mb-4" style="height: 150px; max-width: 100%;">
                                <h2 class="h3 mb-2">Buat Akun Baru</h2>
                                <p class="text-muted">Bergabung dengan MindFit untuk akses fitur lengkap</p>
                            </div>

                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('register.submit') }}" class="needs-validation" novalidate>
                                @csrf

                                <div class="row g-3">
                                    <div class="col-12">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
                                            <label for="name">Nama Lengkap</label>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Masukkan nama lengkap Anda</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" placeholder="Username" value="{{ old('username') }}" required>
                                            <label for="username">Username</label>
                                            @error('username')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Masukkan username yang unik</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                                            <label for="email">Email</label>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Masukkan email yang valid</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                                                <option value="" {{ old('gender') == '' ? 'selected' : '' }} disabled>Pilih Gender</option>
                                                <option value="M" {{ old('gender') == 'M' ? 'selected' : '' }}>Laki-laki</option>
                                                <option value="F" {{ old('gender') == 'F' ? 'selected' : '' }}>Perempuan</option>
                                            </select>
                                            <label for="gender">Gender</label>
                                            @error('gender')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Pilih gender Anda</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="date" class="form-control @error('birthdate') is-invalid @enderror" id="birthdate" name="birthdate" value="{{ old('birthdate') }}" required>
                                            <label for="birthdate">Tanggal Lahir</label>
                                            @error('birthdate')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Masukkan tanggal lahir Anda</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Password" required>
                                            <label for="password">Password</label>
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @else
                                                <div class="invalid-feedback">Password minimal 8 karakter</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Konfirmasi Password" required>
                                            <label for="password_confirmation">Konfirmasi Password</label>
                                            <div class="invalid-feedback">
                                                Password tidak cocok
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-info mb-4">
                                    <i class="bi bi-gift me-2"></i>
                                    <strong>Bonus:</strong> Dapatkan 3 token gratis saat mendaftar!
                                </div>

                                <div class="form-check mb-4">
                                    <input type="checkbox" class="form-check-input @error('terms') is-invalid @enderror" id="terms" name="terms" value="1" required>
                                    <label class="form-check-label" for="terms">
                                        Saya setuju dengan <a href="{{ route('terms') }}" target="_blank" class="text-primary">Syarat & Ketentuan</a> dan <a href="{{ route('privacy') }}" target="_blank" class="text-primary">Kebijakan Privasi</a>
                                    </label>
                                    @error('terms')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @else
                                        <div class="invalid-feedback">Anda harus menyetujui syarat & ketentuan</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-3 mb-4">
                                    <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                                </button>

                                <p class="text-center mb-0">
                                    Sudah punya akun?
                                    <a href="{{ url('login') }}" class="text-primary text-decoration-none">Masuk di sini</a>
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
