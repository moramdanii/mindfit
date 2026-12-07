@extends('layouts.default')

@section('title', 'Hasil Zodiak: ' . $zodiac->name . ' - MindFit')

@section('content')
<main class="main">
    <!-- Judul Halaman -->
    <div class="page-title light-background">
        <div class="container">
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ route('zodiac.index') }}">Zodiak & Kepribadian</a></li>
                    <li class="current">Hasil: {{ $zodiac->name }}</li>
                </ol>
            </nav>
            <h1>Hasil Zodiak Kamu</h1>
        </div>
    </div>
    <!-- Akhir Judul Halaman -->

    <!-- Bagian Hasil Zodiak -->
    <section id="zodiac-result" class="zodiac-result section">
        <div class="container">
            <!-- Tombol Kembali -->
            <div class="mb-4">
                <a href="{{ route('zodiac.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Cek Lagi
                </a>
            </div>

            <!-- Card Hasil Utama -->
            <div class="card bg-primary text-white mb-4 shadow-lg border-0">
                <div class="card-body text-center py-5">
                    <div class="display-1 mb-3">{{ $zodiac->symbol }}</div>
                    <h1 class="display-3 fw-bold mb-3">{{ $zodiac->name }}</h1>
                    <p class="lead mb-3">
                        <i class="bi bi-calendar-check me-2"></i>{{ $birth_date }}
                    </p>
                    <span class="badge bg-light text-primary px-4 py-2 fs-6">
                        <i class="bi bi-fire me-2"></i>Elemen: {{ $zodiac->element }}
                    </span>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="h4 mb-3">
                        <i class="bi bi-book text-primary me-2"></i>Tentang {{ $zodiac->name }}
                    </h2>
                    <p class="text-muted mb-0">{{ $zodiac->description }}</p>
                </div>
            </div>

            <!-- Grid Karakteristik -->
            <div class="row g-4 mb-4">
                <!-- Karakteristik -->
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h3 class="h5 mb-3">
                                <span class="me-2">🌟</span>Karakteristik
                            </h3>
                            <p class="text-muted mb-0">{{ $zodiac->characteristics }}</p>
                        </div>
                    </div>
                </div>

                <!-- Kekuatan -->
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h3 class="h5 mb-3">
                                <span class="me-2">💪</span>Kekuatan
                            </h3>
                            <p class="text-muted mb-0">{{ $zodiac->strengths }}</p>
                        </div>
                    </div>
                </div>

                <!-- Kelemahan -->
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h3 class="h5 mb-3">
                                <span class="me-2">⚠️</span>Kelemahan
                            </h3>
                            <p class="text-muted mb-0">{{ $zodiac->weaknesses }}</p>
                        </div>
                    </div>
                </div>

                <!-- Keberuntungan -->
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h3 class="h5 mb-3">
                                <span class="me-2">🍀</span>Keberuntungan
                            </h3>
                            <div class="mb-2">
                                <i class="bi bi-palette-fill text-primary me-2"></i>
                                <strong>Warna:</strong> {{ $zodiac->lucky_color }}
                            </div>
                            <div>
                                <i class="bi bi-123 text-primary me-2"></i>
                                <strong>Angka:</strong> {{ $zodiac->lucky_number }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Rentang Tanggal -->
            <div class="alert alert-info text-center">
                <i class="bi bi-calendar-range me-2"></i>
                <strong>Periode Zodiak {{ $zodiac->name }}:</strong><br>
                {{ \Carbon\Carbon::create(null, $zodiac->start_month, $zodiac->start_day)->format('d F') }} -
                {{ \Carbon\Carbon::create(null, $zodiac->end_month, $zodiac->end_day)->format('d F') }}
            </div>

            <!-- Tombol Aksi -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <a
                        href="{{ route('zodiac.index') }}"
                        class="btn btn-primary btn-lg w-100"
                    >
                        <i class="bi bi-stars me-2"></i>Cek Zodiak Lagi
                    </a>
                </div>
                <div class="col-md-6">
                    <a
                        href="{{ route('zodiac.all') }}"
                        class="btn btn-outline-primary btn-lg w-100"
                    >
                        <i class="bi bi-book me-2"></i>Lihat Semua Zodiak
                    </a>
                </div>
            </div>

            <!-- Bagian Share -->
            <div class="card border-0 bg-light">
                <div class="card-body text-center py-4">
                    <p class="mb-3 fw-semibold">
                        <i class="bi bi-share me-2"></i>Bagikan hasil zodiak kamu!
                    </p>

                    <!-- Canvas tersembunyi untuk generate gambar -->
                    <div id="share-content" style="position: fixed; left: -9999px; top: 0; width: 1080px; height: 1920px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 80px;">
                        <div style="text-align: center; color: white; font-family: Arial, sans-serif;">
                            <!-- Simbol & Nama Zodiak -->
                            <div style="margin-bottom: 50px;">
                                <div style="font-size: 120px; margin-bottom: 20px;">{{ $zodiac->symbol }}</div>
                                <h1 style="font-size: 70px; font-weight: bold; margin: 0 0 15px 0; color: white;">{{ $zodiac->name }}</h1>
                                <p style="font-size: 32px; margin: 0; opacity: 0.9;">{{ $birth_date }}</p>
                            </div>

                            <!-- Deskripsi -->
                            <div style="background: rgba(255,255,255,0.2); border-radius: 20px; padding: 35px; margin-bottom: 30px; text-align: left;">
                                <h3 style="font-size: 32px; color: white; margin: 0 0 15px 0; font-weight: bold;">📖 Tentang {{ $zodiac->name }}</h3>
                                <p style="font-size: 26px; line-height: 1.5; margin: 0; color: white;">{{ $zodiac->description }}</p>
                            </div>

                            <!-- Karakteristik -->
                            <div style="background: rgba(255,255,255,0.95); border-radius: 20px; padding: 35px; margin-bottom: 25px; text-align: left;">
                                <h3 style="font-size: 30px; color: #333; margin: 0 0 15px 0; font-weight: bold;">🌟 Karakteristik</h3>
                                <p style="font-size: 24px; color: #555; margin: 0; line-height: 1.5;">{{ $zodiac->characteristics }}</p>
                            </div>

                            <!-- Kekuatan -->
                            <div style="background: rgba(255,255,255,0.95); border-radius: 20px; padding: 35px; margin-bottom: 25px; text-align: left;">
                                <h3 style="font-size: 30px; color: #333; margin: 0 0 15px 0; font-weight: bold;">💪 Kekuatan</h3>
                                <p style="font-size: 24px; color: #555; margin: 0; line-height: 1.5;">{{ $zodiac->strengths }}</p>
                            </div>

                            <!-- Kelemahan -->
                            <div style="background: rgba(255,255,255,0.95); border-radius: 20px; padding: 35px; margin-bottom: 25px; text-align: left;">
                                <h3 style="font-size: 30px; color: #333; margin: 0 0 15px 0; font-weight: bold;">⚠️ Kelemahan</h3>
                                <p style="font-size: 24px; color: #555; margin: 0; line-height: 1.5;">{{ $zodiac->weaknesses }}</p>
                            </div>

                            <!-- Warna & Angka Keberuntungan -->
                            <div style="background: rgba(255,255,255,0.95); border-radius: 20px; padding: 35px; margin-bottom: 40px; text-align: left;">
                                <h3 style="font-size: 30px; color: #333; margin: 0 0 20px 0; font-weight: bold;">🍀 Keberuntungan</h3>
                                <p style="font-size: 24px; color: #555; margin: 0 0 12px 0;">
                                    <strong>🎨 Warna:</strong> {{ $zodiac->lucky_color }}
                                </p>
                                <p style="font-size: 24px; color: #555; margin: 0;">
                                    <strong>🔢 Angka:</strong> {{ $zodiac->lucky_number }}
                                </p>
                            </div>

                            <!-- Footer -->
                            <div style="text-align: center; margin-top: 30px;">
                                <p style="font-size: 28px; margin: 0; color: white; opacity: 0.8;">✨ MINDFIT ✨</p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <button onclick="shareToWhatsApp()" class="btn btn-success btn-lg">
                            <i class="bi bi-whatsapp me-2"></i>Bagikan ke WhatsApp
                        </button>
                        <button onclick="downloadImage()" class="btn btn-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                            <i class="bi bi-download me-2"></i>Download untuk Story
                        </button>
                    </div>
                    <p class="text-muted mt-3 mb-0" style="font-size: 12px;">
                        <i class="bi bi-info-circle me-1"></i>Download gambar lalu upload ke Instagram/WhatsApp Story kamu!
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- Akhir Bagian Hasil Zodiak -->
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
function shareToWhatsApp() {
    const zodiacName = '{{ $zodiac->name }}';
    const zodiacSymbol = '{{ $zodiac->symbol }}';
    const description = '{{ addslashes($zodiac->description) }}';
    const strengths = '{{ addslashes($zodiac->strengths) }}';

    const text = `*Hasil Tes Zodiak Saya!*\n\n` +
                 `${zodiacSymbol} *${zodiacName}*\n\n` +
                 `Tentang: ${description}\n\n` +
                 `Kekuatan: ${strengths}\n\n` +
                 `Cek zodiak kamu juga di MindFit!\n${window.location.origin}`;

    const shareUrl = `https://wa.me/?text=${encodeURIComponent(text)}`;
    window.open(shareUrl, '_blank', 'width=600,height=400');
}

async function shareToStory(platform) {
    // Tampilkan loading
    const btn = event.target.closest('button');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Membuat gambar...';
    btn.disabled = true;

    try {
        // Ambil element
        const element = document.getElementById('share-content');

        // Generate gambar dengan opsi lebih baik
        const canvas = await html2canvas(element, {
            scale: 2,
            useCORS: true,
            allowTaint: true,
            backgroundColor: '#667eea',
            logging: false,
            width: 1080,
            height: 1920,
            windowWidth: 1080,
            windowHeight: 1920
        });

        // Konversi ke blob
        canvas.toBlob(async function(blob) {
            const file = new File([blob], 'zodiak-{{ $zodiac->name }}.png', { type: 'image/png' });

            // Coba Web Share API dulu (untuk mobile)
            if (navigator.share && navigator.canShare && navigator.canShare({ files: [file] })) {
                try {
                    await navigator.share({
                        files: [file],
                        title: 'Zodiak {{ $zodiac->name }}',
                        text: 'Zodiak saya adalah {{ $zodiac->name }} {{ $zodiac->symbol }}! ✨'
                    });
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                    return;
                } catch (err) {
                    console.log('Share cancelled or failed:', err);
                }
            }

            // Fallback: Download gambar dengan instruksi
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'zodiak-{{ $zodiac->name }}.png';
            a.click();
            URL.revokeObjectURL(url);

            // Tampilkan SweetAlert dengan instruksi
            const platformName = platform === 'instagram' ? 'Instagram' : 'WhatsApp';
            Swal.fire({
                icon: 'success',
                title: 'Gambar Berhasil Didownload!',
                html: `
                    <p class="mb-3">Cara upload ke <strong>${platformName} Story:</strong></p>
                    <ol class="text-start">
                        <li>Buka aplikasi ${platformName}</li>
                        <li>Buka Story/Status</li>
                        <li>Pilih gambar yang baru didownload</li>
                        <li>Share! 🎉</li>
                    </ol>
                `,
                confirmButtonColor: '#667eea',
                confirmButtonText: 'OK'
            });

            btn.innerHTML = originalText;
            btn.disabled = false;
        }, 'image/png');

    } catch (error) {
        console.error('Error generating image:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal Membuat Gambar',
            text: 'Terjadi kesalahan. Silakan coba lagi.',
            confirmButtonColor: '#667eea'
        });
        btn.innerHTML = originalText;
        btn.disabled = false;
    }
}

async function downloadImage() {
    const btn = event.target.closest('button');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Membuat gambar...';
    btn.disabled = true;

    try {
        const element = document.getElementById('share-content');

        // Generate canvas langsung tanpa tampilkan element
        const canvas = await html2canvas(element, {
            scale: 2,
            backgroundColor: '#667eea',
            logging: false,
            width: 1080,
            height: 1920
        });

        // Download gambar
        canvas.toBlob(function(blob) {
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'zodiak-{{ $zodiac->name }}-mindfit.png';
            a.click();
            URL.revokeObjectURL(url);

            btn.innerHTML = originalText;
            btn.disabled = false;

            Swal.fire({
                icon: 'success',
                title: 'Berhasil Didownload!',
                html: `
                    <p class="mb-3">Gambar zodiak kamu sudah siap! 🎉</p>
                    <div class="text-start" style="background: #f8f9fa; padding: 15px; border-radius: 10px;">
                        <p class="mb-2"><strong>Cara upload ke Story:</strong></p>
                        <ol class="mb-0">
                            <li>Buka Instagram atau WhatsApp</li>
                            <li>Pilih Story/Status</li>
                            <li>Pilih gambar yang baru didownload</li>
                            <li>Share! ✨</li>
                        </ol>
                    </div>
                `,
                confirmButtonColor: '#667eea',
                confirmButtonText: 'OK, Siap!',
                width: '500px'
            });
        }, 'image/png');

    } catch (error) {
        console.error('Error:', error);

        Swal.fire({
            icon: 'error',
            title: 'Gagal Membuat Gambar',
            text: 'Terjadi kesalahan. Silakan coba lagi.',
            confirmButtonColor: '#667eea'
        });
        btn.innerHTML = originalText;
        btn.disabled = false;
    }
}
</script>
@endsection
