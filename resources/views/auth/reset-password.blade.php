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
                                <h2 class="h3 mb-2">Reset Password</h2>
                                <p class="text-muted">Masukkan password baru Anda</p>
                            </div>

                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('password.update', $token) }}" class="needs-validation" novalidate>
                                @csrf

                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                           id="password" name="password" placeholder="Password Baru" required minlength="8">
                                    <label for="password">Password Baru</label>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="invalid-feedback">Password minimal 8 karakter</div>
                                    @enderror
                                    <div class="form-text">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Minimal 8 karakter
                                    </div>
                                </div>

                                <div class="form-floating mb-4">
                                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                                           id="password_confirmation" name="password_confirmation" placeholder="Konfirmasi Password" required>
                                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="invalid-feedback">Password tidak cocok</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-3 mb-4">
                                    <i class="bi bi-check-circle me-2"></i>Reset Password
                                </button>

                                <p class="text-center mb-0">
                                    Ingat password Anda?
                                    <a href="{{ route('login') }}" class="text-primary text-decoration-none">Kembali ke Login</a>
                                </p>
                            </form>
                        </div>
                    </div>

                    <!-- Security Tips -->
                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3">
                                <i class="bi bi-shield-check me-2 text-success"></i>
                                Tips Password Aman
                            </h5>
                            <ul class="mb-0 small">
                                <li>Gunakan minimal 8 karakter</li>
                                <li>Kombinasi huruf besar, kecil, angka dan simbol</li>
                                <li>Jangan gunakan informasi pribadi (tanggal lahir, nama, dll)</li>
                                <li>Jangan gunakan password yang sama dengan akun lain</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
// Client-side validation untuk password match
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const password = document.getElementById('password');
    const passwordConfirm = document.getElementById('password_confirmation');

    form.addEventListener('submit', function(e) {
        if (password.value !== passwordConfirm.value) {
            e.preventDefault();
            e.stopPropagation();

            passwordConfirm.classList.add('is-invalid');
            const feedback = passwordConfirm.nextElementSibling;
            if (feedback) {
                feedback.textContent = 'Password tidak cocok!';
            }

            // Show alert
            alert('Password dan Konfirmasi Password tidak cocok!');
            return false;
        }

        form.classList.add('was-validated');
    });

    // Real-time validation
    passwordConfirm.addEventListener('input', function() {
        if (password.value !== passwordConfirm.value) {
            passwordConfirm.classList.add('is-invalid');
            passwordConfirm.classList.remove('is-valid');
        } else {
            passwordConfirm.classList.remove('is-invalid');
            passwordConfirm.classList.add('is-valid');
        }
    });
});
</script>
@endsection
