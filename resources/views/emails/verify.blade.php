<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - MindFit</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f7fa;
        }
        .email-wrapper {
            background-color: #f4f7fa;
            padding: 40px 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .header {
            background: #ffffff;
            color: #333;
            padding: 22px 30px;
            text-align: center;
            border-bottom: 1px solid #e9ecef;
        }
        .logo {
            width: 210px;
            max-width: 85%;
            height: auto;
            margin-bottom: 0;
            display: block;
            margin-left: auto;
            margin-right: auto;
            -webkit-filter: drop-shadow(0 8px 18px rgba(0,0,0,0.12));
            filter: drop-shadow(0 8px 18px rgba(0,0,0,0.12));
        }
        .content-title {
            margin: 0 0 14px 0;
            font-size: 24px;
            font-weight: 700;
            color: #495057;
            text-align: left;
        }
        .content {
            background: white;
            padding: 40px 30px;
        }
        .content h2 {
            color: #667eea;
            margin-top: 0;
        }
        .button {
            display: inline-block;
            padding: 16px 40px;
            background: #6fa8ff;
            color: white !important;
            text-decoration: none;
            border-radius: 8px;
            margin: 25px 0;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }
        .button:hover {
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
            transform: translateY(-2px);
        }
        .bonus-box {
            background: #6fa8ff;
            padding: 20px;
            margin: 25px 0;
            border-radius: 8px;
        }
        .bonus-box h3 {
            margin: 0 0 10px 0;
            color: #000000;
        }
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 15px 0;
        }
        .feature-list li {
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .feature-list li:last-child {
            border-bottom: none;
        }
        .feature-list li::before {
            content: "✓";
            color: #28a745;
            font-weight: bold;
            margin-right: 10px;
        }
        .footer {
            text-align: center;
            padding: 30px 20px;
            color: #6c757d;
            font-size: 13px;
            background: #f8f9fa;
        }
        .link-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            word-break: break-all;
            margin: 15px 0;
            border: 1px dashed #dee2e6;
        }
        .social-links {
            margin-top: 20px;
        }
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #6c757d;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="container">
            <div class="header">
                <img src="https://res.cloudinary.com/du5vfgqlo/image/upload/v1767265662/logo_zvd6qt.png" alt="MindFit Logo" class="logo">
            </div>
            <div class="content">
                <div class="content-title">Verifikasi Email</div>
                <h2>Halo, {{ $user->name }}! 👋</h2>
                <p style="font-size: 16px;">Terima kasih telah mendaftar di <strong>MindFit</strong>. Kami sangat senang Anda bergabung dengan komunitas kami!</p>

                <div class="bonus-box">
                    <h3>🎁 Selamat Datang</h3>
                    <p style="margin: 0; font-size: 18px; font-weight: 600; color: black;">
                        Anda mendapatkan <strong>3 Token Gratis</strong>!
                    </p>
                </div>

                <p><strong>Gunakan token untuk mencoba fitur-fitur kami:</strong></p>
                <ul class="feature-list">
                    <li><strong>Tes MBTI</strong> - Kenali tipe kepribadian Anda</li>
                    <li><strong>BMI & Berat Ideal</strong> - Pantau kesehatan tubuh Anda</li>
                    <li><strong>Prediksi Haid</strong> - Lacak siklus menstruasi Anda</li>
                    <li><strong>Zodiak</strong> - Cek ramalan zodiak (GRATIS)</li>
                </ul>

                <p style="margin-top: 30px;">Untuk mulai menggunakan akun Anda, silakan verifikasi email dengan mengklik tombol di bawah ini:</p>

                <center>
                    <a href="{{ url('/verify-email/' . $token) }}" class="button">
                        ✉️ Verifikasi Email Saya
                    </a>
                </center>

                <hr style="border: none; border-top: 1px solid #e9ecef; margin: 30px 0;">

                <p style="color: #6c757d; font-size: 14px; margin-bottom: 0;">
                    ⚠️ Jika Anda tidak mendaftar di MindFit, abaikan email ini. Akun tidak akan diaktifkan tanpa verifikasi.
                </p>
            </div>
            <div class="footer">
                <p style="margin: 0 0 10px 0;"><strong>MindFit</strong></p>
                <p style="margin: 0 0 5px 0;">Platform All-in-One untuk Kesehatan Mental & Fisik</p>
                <p style="margin: 0 0 20px 0;">
                    📍 Universitas Teknologi Digital, Bandung<br>
                    📧 contact : mindfit.dev@gmail.com
                </p>
                <div class="social-links">
                    <a href="https://www.instagram.com/mindfit_id/">Instagram</a>
                </div>
                <p style="margin-top: 20px; font-size: 12px; color: #adb5bd;">
                    &copy; 2025 MindFit. All rights reserved.<br>
                    Email ini dikirim otomatis, mohon tidak membalas.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
