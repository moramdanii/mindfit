@extends('layouts.default')

@section('content')
<main class="main">
    <section class="section mt-5 pt-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="display-5 mb-5 text-center">Syarat & Ketentuan</h1>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h2 class="h4 mb-3">1. Ketentuan Umum</h2>
                            <p>Dengan menggunakan layanan MindFit, Anda menyetujui syarat dan ketentuan berikut:</p>
                            <ul class="mb-4">
                                <li>Anda harus berusia minimal 13 tahun untuk menggunakan layanan ini</li>
                                <li>Informasi akun yang Anda berikan harus akurat dan lengkap</li>
                                <li>Anda bertanggung jawab untuk menjaga kerahasiaan akun Anda</li>
                                <li>MindFit berhak menonaktifkan akun yang melanggar ketentuan</li>
                            </ul>

                            <h2 class="h4 mb-3">2. Sistem Token</h2>
                            <p>MindFit menggunakan sistem token untuk mengakses fitur:</p>
                            <ul class="mb-4">
                                <li><strong>Token Gratis:</strong> Setiap pengguna baru mendapat 3 token gratis saat pendaftaran</li>
                                <li><strong>Paket Token:</strong> Pembelian token memberikan 100 token untuk akses penuh fitur</li>
                                <li>Token digunakan setiap kali mengakses fitur tertentu (MBTI, Body Fat Test, dll)</li>
                                <li>Token yang sudah digunakan tidak dapat dikembalikan</li>
                                <li>Token tidak memiliki masa kadaluarsa</li>
                                <li>Token tidak dapat ditransfer ke akun lain</li>
                            </ul>

                            <h2 class="h4 mb-3">3. Layanan Premium & Pembayaran</h2>
                            <p>Untuk layanan berbayar atau premium:</p>
                            <ul class="mb-4">
                                <li>Pembayaran dilakukan di muka untuk pembelian token</li>
                                <li>Token yang sudah dibeli tidak dapat dikembalikan atau diuangkan</li>
                                <li>Harga dan paket dapat berubah sewaktu-waktu dengan pemberitahuan sebelumnya</li>
                                <li>Pembayaran diproses melalui gateway pembayaran yang aman</li>
                            </ul>

                            <h2 class="h4 mb-3">4. Penggunaan Layanan</h2>
                            <ul class="mb-4">
                                <li>Hasil tes bersifat indikatif dan tidak menggantikan konsultasi profesional</li>
                                <li>Pengguna dilarang menyalahgunakan atau memanipulasi sistem</li>
                                <li>Data yang diinput harus akurat untuk hasil yang tepat</li>
                            </ul>

                            <h2 class="h4 mb-3">5. Batasan Tanggung Jawab</h2>
                            <ul class="mb-4">
                                <li>MindFit tidak bertanggung jawab atas keputusan yang diambil berdasarkan hasil tes</li>
                                <li>Ketersediaan layanan dapat berubah sewaktu-waktu</li>
                                <li>Hasil tes disimpan sesuai kebijakan privasi</li>
                            </ul>

                            <h2 class="h4 mb-3">6. Perubahan Ketentuan</h2>
                            <p>MindFit berhak mengubah syarat dan ketentuan ini sewaktu-waktu. Perubahan akan diumumkan melalui platform atau email.</p>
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
