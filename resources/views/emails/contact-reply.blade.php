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
        .original-message {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 15px;
            border-radius: 8px;
        }
        .reply-message {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 16px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .email-footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <img src="https://res.cloudinary.com/du5vfgqlo/image/upload/v1767265662/logo_zvd6qt.png" alt="MindFit Logo" class="logo">
        </div>

        <div class="email-body">
            <div class="content-title">Balasan dari Tim MindFit</div>
            <p>Halo {{ $contact->name }},</p>
            <p>Terima kasih telah menghubungi MindFit. Berikut adalah balasan dari tim kami:</p>

            <div class="reply-message">
                <p style="margin: 0; white-space: pre-line;">{{ $reply }}</p>
            </div>

            <hr style="border: none; border-top: 1px solid #dee2e6; margin: 25px 0;">

            <p style="font-size: 13px; color: #6c757d;"><strong>Pesan Asli Anda:</strong></p>
            <div class="original-message">
                <p style="margin: 0; font-size: 13px;"><strong>Subjek:</strong> {{ $contact->subject }}</p>
                <p style="margin: 10px 0 0 0; font-size: 13px; white-space: pre-line;">{{ $contact->message }}</p>
            </div>

            <p style="margin-top: 25px;">
                Jika Anda memiliki pertanyaan lebih lanjut, silakan balas email ini atau hubungi kami melalui:
            </p>

            <ul style="list-style: none; padding: 0;">
                <li>📧 Email: support@mindfit.id</li>
                <li>📱 Telepon: +62 812-3456-7890</li>
                <li>🌐 Website: <a href="{{ url('/') }}">www.mindfit.id</a></li>
            </ul>

            <p>Salam hangat,<br><strong>Tim MindFit</strong></p>
        </div>

        <div class="email-footer">
            <p>MindFit - Platform Kesehatan Mental & Fisik</p>
            <p>Jl. Sehat No. 9, Bandung, Jawa Barat, Indonesia</p>
        </div>
    </div>
</body>
</html>
