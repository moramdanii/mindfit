<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - MindFit</title>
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
        .warning {
            background: #6fa8ff;
            padding: 20px;
            margin: 25px 0;
            border-radius: 8px;
        }
        .warning h3 {
            margin: 0 0 10px 0;
            color: #000000;
        }
        .warning ul {
            margin: 10px 0;
            padding-left: 20px;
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
        .security-badge {
            display: inline-block;
            background: #d1ecf1;
            color: #0c5460;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            margin: 10px 0;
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
                <div class="content-title">Reset Password</div>
                <h2>Halo, {{ $user->username }}! 👋</h2>
                <p style="font-size: 16px; color: #555;">Kami menerima permintaan untuk mereset password akun MindFit Anda.</p>

                <div class="warning">
                    <h3>⚠️ Perhatian Keamanan</h3>
                    <ul style="margin: 10px 0; padding-left: 20px;">
                        <li>Jika Anda <strong>tidak meminta</strong> reset password, segera abaikan email ini dan hubungi tim kami</li>
                        <li>Link reset ini akan <strong>kadaluarsa dalam 5 menit</strong> untuk keamanan akun Anda</li>
                        <li><strong>Jangan bagikan</strong> link ini kepada siapapun, termasuk staf MindFit</li>
                    </ul>
                </div>

                <p style="font-size: 16px; margin-top: 25px;">Klik tombol di bawah untuk membuat password baru:</p>

                <div style="text-align: center;">
                    <a href="{{ $resetUrl }}" class="button">🔐 Reset Password Sekarang</a>
                </div>

                <div style="margin-top: 30px; padding: 20px; background: linear-gradient(135deg, #e7f3ff 0%, #f0f8ff 100%); border-radius: 8px; border-left: 4px solid #0d6efd;">
                    <h3 style="margin: 0 0 15px 0; color: #0d6efd;">🛡️ Tips Keamanan Password:</h3>
                    <ul style="margin: 0; padding-left: 20px; color: #555;">
                        <li style="margin-bottom: 8px;">Gunakan <strong>minimal 8 karakter</strong> atau lebih panjang</li>
                        <li style="margin-bottom: 8px;">Kombinasikan <strong>huruf besar & kecil</strong>, angka, dan simbol</li>
                        <li style="margin-bottom: 8px;">Hindari informasi pribadi seperti nama atau tanggal lahir</li>
                        <li>Jangan gunakan password yang <strong>sama dengan akun lain</strong></li>
                    </ul>
                </div>

                <div class="security-badge" style="margin-top: 30px;">
                    🔒 Email ini dikirim melalui sistem keamanan MindFit
                </div>

                <p style="margin-top: 30px; font-size: 16px;">
                    Salam hangat,<br>
                    <strong>Tim MindFit</strong> 💙
                </p>
            </div>
            <div class="footer">
                <p style="margin: 0 0 10px 0; font-weight: 600; color: #495057;">&copy; 2025 MindFit - Your Mental Wellness Partner</p>
                <p style="margin: 0 0 15px 0;">Platform terpercaya untuk kesehatan mental dan pengembangan diri</p>
                <p style="margin: 0;">
                    Butuh bantuan? Hubungi kami di
                    <a href="mailto:support@mindfit.com" style="color: #0d6efd; text-decoration: none;">mindfit.dev@gmail.com</a>
                </p>
                <div class="social-links">
                    <a href="https://www.instagram.com/mindfit_id/" style="color: #6c757d;">Instagram</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
