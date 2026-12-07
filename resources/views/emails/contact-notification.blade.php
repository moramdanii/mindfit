<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f7fa;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background: #ffffff;
            color: #333333;
            padding: 22px 20px;
            text-align: center;
            border-bottom: 1px solid #e9ecef;
        }
        .logo {
            width: 210px;
            max-width: 85%;
            height: auto;
            margin: 0 auto;
            display: block;
            -webkit-filter: drop-shadow(0 8px 18px rgba(0,0,0,0.12));
            filter: drop-shadow(0 8px 18px rgba(0,0,0,0.12));
        }
        .email-body {
            padding: 24px 20px 26px;
            color: #333333;
        }
        .content-title {
            margin: 0 0 14px 0;
            font-size: 24px;
            font-weight: 700;
            color: #495057;
            text-align: left;
        }
        .message-box {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin: 18px 0;
        }
        .message-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .message-content {
            color: #212529;
            line-height: 1.6;
            margin-top: 5px;
        }
        .alert-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 12px 14px;
            border-radius: 6px;
            margin: 16px 0;
            color: #6b5e00;
            font-size: 13px;
            line-height: 1.5;
        }
        .email-footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
        }
        .btn-primary {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 600;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <img src="https://res.cloudinary.com/du5vfgqlo/image/upload/v1767265662/logo_zvd6qt.png" alt="MindFit Logo" class="logo">
        </div>

        <div class="email-body">
            <div class="content-title">Pesan Baru dari Kontak Form</div>
            <p>Halo Admin,</p>
            <p>Anda menerima pesan baru dari formulir kontak MindFit:</p>

            <div class="message-box">
                <div class="message-label">Dari</div>
                <div class="message-content"><strong>{{ $contact->name }}</strong></div>

                <div class="message-label" style="margin-top: 15px;">Email</div>
                <div class="message-content">{{ $contact->email }}</div>

                @if($contact->phone)
                <div class="message-label" style="margin-top: 15px;">Telepon</div>
                <div class="message-content">{{ $contact->phone }}</div>
                @endif

                <div class="message-label" style="margin-top: 15px;">Subjek</div>
                <div class="message-content"><strong>{{ $contact->subject }}</strong></div>

                <div class="message-label" style="margin-top: 15px;">Pesan</div>
                <div class="message-content">{{ $contact->message }}</div>
            </div>

            <div class="alert-box">
                <strong>💡 Cara Membalas:</strong><br>
                Login ke admin panel → Menu Kontak → Klik pesan ini → Ketik balasan → Kirim
            </div>

            <div style="text-align: center;">
                <a href="{{ url('/admin/contact/' . $contact->id) }}" class="btn-primary">
                    Lihat & Balas Pesan
                </a>
            </div>

            <p style="margin-top: 25px; font-size: 13px; color: #6c757d;">
                Pesan ini dikirim pada {{ $contact->created_at->format('d F Y, H:i') }} WIB
            </p>
        </div>

        <div class="email-footer">
            <p>MindFit - Platform Kesehatan Mental & Fisik</p>
            <p>📧 support@mindfit.id | 📱 +62 812-3456-7890</p>
        </div>
    </div>
</body>
</html>
