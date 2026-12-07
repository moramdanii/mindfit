@extends('admin.layout.default')

@section('title', 'SMTP Settings')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 15px 15px 0 0; padding: 20px;">
                <h4 class="mb-0 text-white"><i data-feather="mail"></i> Pengaturan SMTP Email</h4>
            </div>
            <div class="card-body p-4">
                <!-- Info Alert -->
                <div class="alert alert-info" style="border-radius: 10px; border: none; background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: white;">
                    <h6 class="alert-heading mb-2"><i data-feather="info" style="width: 20px; height: 20px;"></i> Informasi SMTP</h6>
                    <p class="mb-1"><strong>SMTP (Simple Mail Transfer Protocol)</strong> adalah protokol untuk mengirim email dari aplikasi Anda.</p>
                    <p class="mb-1">Pengaturan ini digunakan untuk:</p>
                    <ul class="mb-0">
                        <li>Mengirim email verifikasi ke pengguna baru</li>
                        <li>Mengirim kode reset password</li>
                        <li>Mengirim notifikasi dan newsletter</li>
                    </ul>
                </div>

                <!-- Flow Configuration Alert -->
                <div class="alert alert-success" style="border-radius: 10px; border: none; background: linear-gradient(135deg, #10b981, #059669); color: white;">
                    <h6 class="alert-heading mb-2"><i data-feather="zap" style="width: 20px; height: 20px;"></i> Flow Konfigurasi SMTP</h6>
                    <p class="mb-2"><strong>Ada 2 cara untuk konfigurasi SMTP:</strong></p>

                    <div class="mb-2">
                        <strong>1️⃣ Konfigurasi saat Clone Repository:</strong>
                        <ul class="mb-0 mt-1">
                            <li>File <code style="background: rgba(255,255,255,0.2); padding: 2px 6px; border-radius: 4px;">.env.example</code> sudah berisi template SMTP</li>
                            <li>Copy ke <code style="background: rgba(255,255,255,0.2); padding: 2px 6px; border-radius: 4px;">.env</code> dan langsung isi nilai SMTP</li>
                            <li>Cocok untuk developer yang sudah punya kredensial SMTP</li>
                        </ul>
                    </div>

                    <div class="mb-0">
                        <strong>2️⃣ Konfigurasi via Admin Panel (Halaman Ini) - Rekomendasi:</strong>
                        <ul class="mb-0 mt-1">
                            <li>Lewati konfigurasi di file <code style="background: rgba(255,255,255,0.2); padding: 2px 6px; border-radius: 4px;">.env</code></li>
                            <li>Login sebagai admin dan buka halaman ini</li>
                            <li>Isi form di bawah dengan kredensial SMTP</li>
                            <li>Sistem akan <strong>otomatis update file .env</strong></li>
                            <li>Tidak perlu edit file manual! ✨</li>
                        </ul>
                    </div>
                </div>

                <form action="{{ route('admin.smtp.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Mail Mailer -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Mail Mailer <span class="text-danger">*</span></label>
                            <input type="text" name="MAIL_MAILER" class="form-control @error('MAIL_MAILER') is-invalid @enderror"
                                   value="{{ old('MAIL_MAILER', $env['MAIL_MAILER']) }}" required>
                            <small class="text-muted">Biasanya: smtp</small>
                            @error('MAIL_MAILER')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Mail Host -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">SMTP Host <span class="text-danger">*</span></label>
                            <input type="text" name="MAIL_HOST" class="form-control @error('MAIL_HOST') is-invalid @enderror"
                                   value="{{ old('MAIL_HOST', $env['MAIL_HOST']) }}" required>
                            <small class="text-muted">Contoh: smtp.gmail.com, smtp.mailtrap.io</small>
                            @error('MAIL_HOST')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Mail Port -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">SMTP Port <span class="text-danger">*</span></label>
                            <input type="number" name="MAIL_PORT" class="form-control @error('MAIL_PORT') is-invalid @enderror"
                                   value="{{ old('MAIL_PORT', $env['MAIL_PORT']) }}" required>
                            <small class="text-muted">Biasanya: 587 (TLS) atau 465 (SSL)</small>
                            @error('MAIL_PORT')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Mail Encryption -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Enkripsi <span class="text-danger">*</span></label>
                            <select name="MAIL_ENCRYPTION" class="form-select @error('MAIL_ENCRYPTION') is-invalid @enderror" required>
                                <option value="tls" {{ old('MAIL_ENCRYPTION', $env['MAIL_ENCRYPTION']) == 'tls' ? 'selected' : '' }}>TLS</option>
                                <option value="ssl" {{ old('MAIL_ENCRYPTION', $env['MAIL_ENCRYPTION']) == 'ssl' ? 'selected' : '' }}>SSL</option>
                                <option value="null" {{ old('MAIL_ENCRYPTION', $env['MAIL_ENCRYPTION']) == 'null' ? 'selected' : '' }}>None</option>
                            </select>
                            <small class="text-muted">Pilih TLS untuk port 587, SSL untuk port 465</small>
                            @error('MAIL_ENCRYPTION')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Mail Username -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Username / Email <span class="text-danger">*</span></label>
                            <input type="email" name="MAIL_USERNAME" class="form-control @error('MAIL_USERNAME') is-invalid @enderror"
                                   value="{{ old('MAIL_USERNAME', $env['MAIL_USERNAME']) }}" required>
                            <small class="text-muted">Email akun SMTP Anda</small>
                            @error('MAIL_USERNAME')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Mail Password -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Password / App Password <span class="text-danger">*</span></label>
                            <input type="text" name="MAIL_PASSWORD" class="form-control @error('MAIL_PASSWORD') is-invalid @enderror"
                                   value="{{ old('MAIL_PASSWORD', $env['MAIL_PASSWORD']) }}" required>
                            <small class="text-muted">Untuk Gmail: gunakan App Password, bukan password akun</small>
                            @error('MAIL_PASSWORD')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Mail From Address -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">From Address <span class="text-danger">*</span></label>
                            <input type="email" name="MAIL_FROM_ADDRESS" class="form-control @error('MAIL_FROM_ADDRESS') is-invalid @enderror"
                                   value="{{ old('MAIL_FROM_ADDRESS', $env['MAIL_FROM_ADDRESS']) }}" required>
                            <small class="text-muted">Email pengirim yang akan muncul</small>
                            @error('MAIL_FROM_ADDRESS')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Mail From Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">From Name <span class="text-danger">*</span></label>
                            <input type="text" name="MAIL_FROM_NAME" class="form-control @error('MAIL_FROM_NAME') is-invalid @enderror"
                                   value="{{ old('MAIL_FROM_NAME', $env['MAIL_FROM_NAME']) }}" required>
                            <small class="text-muted">Nama pengirim yang akan muncul</small>
                            @error('MAIL_FROM_NAME')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Gmail App Password Guide -->
                    <div class="alert alert-warning" style="border-radius: 10px; border: none;">
                        <h6 class="alert-heading"><i data-feather="alert-triangle" style="width: 18px; height: 18px;"></i> Cara Membuat App Password Gmail</h6>
                        <ol class="mb-0">
                            <li>Buka <a href="https://myaccount.google.com/security" target="_blank">Google Account Security</a></li>
                            <li>Aktifkan 2-Step Verification jika belum aktif</li>
                            <li>Cari "App passwords" dan klik</li>
                            <li>Pilih "Mail" dan "Other (Custom name)", beri nama "MindFit"</li>
                            <li>Copy password 16 digit yang muncul dan paste ke field Password di atas</li>
                        </ol>
                    </div>

                    <div class="card-footer bg-transparent border-0 p-0 mt-4">
                        <button type="submit" class="btn btn-primary" style="border-radius: 10px;">
                            <i data-feather="save"></i> Simpan Pengaturan
                        </button>
                        <button type="button" class="btn btn-secondary" style="border-radius: 10px;" onclick="location.reload()">
                            <i data-feather="refresh-cw"></i> Reset
                        </button>
                        <button type="button" class="btn btn-info" style="border-radius: 10px;" onclick="testEmail()">
                            <i data-feather="mail"></i> Test Kirim Email
                        </button>
                    </div>
                </form>

                <!-- Test Email Section -->
                <div class="card mt-4" style="border: 2px dashed #667eea; border-radius: 12px;">
                    <div class="card-body">
                        <h6 class="mb-3"><i data-feather="send" style="width: 18px; height: 18px;"></i> Test SMTP Connection</h6>
                        <p class="text-muted mb-3">Kirim test email untuk memastikan konfigurasi SMTP sudah benar.</p>
                        <div class="row">
                            <div class="col-md-8">
                                <input type="email" id="testEmailAddress" class="form-control" placeholder="Masukkan email tujuan test" value="{{ Auth::user()->email }}">
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn btn-outline-primary w-100" onclick="sendTestEmail()">
                                    <i data-feather="send"></i> Kirim Test Email
                                </button>
                            </div>
                        </div>
                        <div id="testEmailResult" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function sendTestEmail() {
    const emailAddress = document.getElementById('testEmailAddress').value;
    const resultDiv = document.getElementById('testEmailResult');

    if (!emailAddress) {
        resultDiv.innerHTML = '<div class="alert alert-warning">Masukkan alamat email tujuan.</div>';
        return;
    }

    resultDiv.innerHTML = '<div class="alert alert-info"><i data-feather="loader"></i> Mengirim email...</div>';
    feather.replace();

    fetch('{{ route("admin.smtp.test") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ email: emailAddress })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            resultDiv.innerHTML = `<div class="alert alert-success"><i data-feather="check-circle"></i> ${data.message}</div>`;
        } else {
            resultDiv.innerHTML = `<div class="alert alert-danger"><i data-feather="x-circle"></i> ${data.message}</div>`;
        }
        feather.replace();
    })
    .catch(error => {
        resultDiv.innerHTML = `<div class="alert alert-danger"><i data-feather="alert-triangle"></i> Error: ${error.message}</div>`;
        feather.replace();
    });
}
</script>
@endsection
