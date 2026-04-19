<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Selamat bergabung — OrderUp</title>
    <style>
        body { margin: 0; padding: 0; background: #fbf6ee; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1a1410; }
        .shell { max-width: 560px; margin: 40px auto; padding: 0 24px; }
        .card { background: #ffffff; border: 1px solid #e8d9c4; border-radius: 16px; padding: 40px; }
        .eyebrow { font-size: 11px; font-weight: 600; letter-spacing: 0.22em; text-transform: uppercase; color: #b23a1b; }
        h1 { font-family: Georgia, 'Times New Roman', serif; font-size: 32px; letter-spacing: -0.02em; margin: 12px 0 16px; line-height: 1.1; }
        .italic { font-style: italic; color: #b23a1b; }
        p { font-size: 15px; line-height: 1.6; color: #3d302a; }
        .details { margin: 24px 0; padding: 20px; background: #f4ebd9; border-radius: 10px; }
        .detail-row { display: block; padding: 6px 0; border-bottom: 1px solid #e8d9c4; }
        .detail-row:last-child { border-bottom: 0; }
        .label { font-size: 10px; letter-spacing: 0.22em; text-transform: uppercase; color: #6b5a50; display: block; margin-bottom: 4px; }
        .value { font-size: 16px; font-weight: 600; color: #1a1410; }
        .pass { font-family: 'Menlo', monospace; letter-spacing: 3px; }
        .footnote { margin-top: 24px; font-size: 12px; color: #6b5a50; }
        .brand { margin-bottom: 24px; font-family: Georgia, serif; font-weight: 600; letter-spacing: -0.01em; color: #1a1410; }
    </style>
</head>
<body>
    <div class="shell">
        <div class="brand">OrderUp · Restaurant OS</div>
        <div class="card">
            <div class="eyebrow">— Selamat Bergabung</div>
            <h1>Halo {{ $name }}, <br><span class="italic">dapur menanti Anda.</span></h1>
            <p>Akun OrderUp Anda telah dibuat oleh manajer restoran. Gunakan detail berikut untuk masuk:</p>

            <div class="details">
                <div class="detail-row"><span class="label">Nama</span><span class="value">{{ $name }}</span></div>
                <div class="detail-row"><span class="label">Peran</span><span class="value">{{ $role }}</span></div>
                <div class="detail-row"><span class="label">Sandi sementara</span><span class="value pass">{{ $newPassword }}</span></div>
            </div>

            <p>Disarankan mengubah sandi ini pada menu <strong>Profil &rarr; Ubah sandi</strong> setelah masuk pertama kali.</p>
            <p class="footnote">Selamat bertugas, dan semoga setiap sajian kami membawa kebahagiaan.</p>
        </div>
    </div>
</body>
</html>
