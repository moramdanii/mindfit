@extends('layouts.default')

@section('content')
<main class="main">
    <section class="section mt-5 pt-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="display-5 mb-5 text-center">Kebijakan Privasi</h1>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <div class="alert alert-primary mb-4">
                                <i class="bi bi-shield-check me-2"></i>
                                <strong>Komitmen Kami:</strong> MindFit berkomitmen melindungi privasi dan keamanan data pengguna dengan standar tertinggi.
                            </div>

                            <h2 class="h4 mb-3">1. Informasi yang Kami Kumpulkan</h2>
                            <p>MindFit mengumpulkan beberapa jenis informasi untuk memberikan layanan terbaik:</p>
                            <ul class="mb-4">
                                <li><strong>Data Profil:</strong> Nama, email, tanggal lahir, gender</li>
                                <li><strong>Hasil Tes:</strong> MBTI, zodiak, BMI, body fat percentage</li>
                                <li><strong>Data Kesehatan:</strong> Siklus menstruasi untuk prediksi haid</li>
                                <li><strong>Informasi Token:</strong> Riwayat penggunaan dan pembelian token</li>
                                <li><strong>Data Penggunaan:</strong> Log aktivitas dan preferensi pengguna</li>
                            </ul>

                            <h2 class="h4 mb-3">2. Penggunaan Informasi</h2>
                            <p>Informasi yang dikumpulkan digunakan untuk:</p>
                            <ul class="mb-4">
                                <li>Menyediakan layanan personal dan akurat</li>
                                <li>Meningkatkan akurasi prediksi dan rekomendasi</li>
                                <li>Mengelola sistem token dan transaksi</li>
                                <li>Mengembangkan fitur baru yang lebih baik</li>
                                <li>Mengirim notifikasi penting terkait akun dan layanan</li>
                                <li>Memberikan dukungan pelanggan</li>
                            </ul>

                            <h2 class="h4 mb-3">3. Sistem Token</h2>
                            <p>Informasi terkait penggunaan token:</p>
                            <ul class="mb-4">
                                <li>Setiap pengguna baru mendapat <strong>3 token gratis</strong> saat pendaftaran</li>
                                <li>Pembelian token memberikan <strong>100 token</strong> untuk akses fitur premium</li>
                                <li>Riwayat penggunaan token tersimpan dan dapat dilihat kapan saja</li>
                                <li>Data transaksi pembelian token dilindungi dengan enkripsi</li>
                                <li>Token tidak dapat ditransfer antar akun</li>
                            </ul>

                            <h2 class="h4 mb-3">4. Perlindungan Data</h2>
                            <p>Kami menerapkan langkah-langkah keamanan berlapis:</p>
                            <ul class="mb-4">
                                <li><strong>Enkripsi:</strong> Data sensitif disimpan dengan enkripsi SSL/TLS</li>
                                <li><strong>Akses Terbatas:</strong> Hanya staf yang berwenang dapat mengakses data</li>
                                <li><strong>Backup Rutin:</strong> Data di-backup secara berkala untuk mencegah kehilangan</li>
                                <li><strong>Monitoring:</strong> Sistem keamanan dipantau 24/7</li>
                                <li><strong>Compliance:</strong> Sesuai dengan standar perlindungan data internasional</li>
                            </ul>

                            <h2 class="h4 mb-3">5. Hak Pengguna</h2>
                            <p>Sebagai pengguna MindFit, Anda memiliki hak untuk:</p>
                            <ul class="mb-4">
                                <li><strong>Akses Data:</strong> Melihat dan mengunduh data pribadi Anda</li>
                                <li><strong>Perbarui Informasi:</strong> Mengubah atau memperbarui data profil</li>
                                <li><strong>Hapus Data:</strong> Menghapus informasi tertentu atau seluruh akun</li>
                                <li><strong>Opt-out Email:</strong> Berhenti berlangganan email notifikasi</li>
                                <li><strong>Portabilitas:</strong> Ekspor data dalam format yang dapat dibaca</li>
                            </ul>

                            <h2 class="h4 mb-3">6. Cookies dan Tracking</h2>
                            <p>Kami menggunakan cookies dan teknologi serupa untuk:</p>
                            <ul class="mb-4">
                                <li>Menjaga sesi login tetap aktif dan aman</li>
                                <li>Menganalisis penggunaan platform untuk peningkatan layanan</li>
                                <li>Menyimpan preferensi dan pengaturan pengguna</li>
                                <li>Memberikan pengalaman yang dipersonalisasi</li>
                            </ul>

                            <h2 class="h4 mb-3">7. Berbagi Informasi</h2>
                            <p>MindFit <strong>tidak akan</strong> membagikan data pribadi Anda kepada pihak ketiga, kecuali:</p>
                            <ul class="mb-4">
                                <li>Dengan persetujuan eksplisit dari Anda</li>
                                <li>Untuk memenuhi kewajiban hukum</li>
                                <li>Kepada penyedia layanan yang membantu operasional (dengan perjanjian kerahasiaan)</li>
                            </ul>

                            <h2 class="h4 mb-3">8. Hubungi Kami</h2>
                            <p>Jika Anda memiliki pertanyaan tentang kebijakan privasi ini, silakan hubungi:</p>
                            <div class="alert alert-light border">
                                <p class="mb-1"><i class="bi bi-envelope me-2"></i> Email: privacy@mindfit.com</p>
                                <p class="mb-0"><i class="bi bi-geo-alt me-2"></i> Universitas Teknologi Digital, Bandung, Indonesia</p>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Terakhir diperbarui:</strong> Desember 2025
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
