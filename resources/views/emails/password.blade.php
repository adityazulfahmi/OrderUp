<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sandi baru Anda — OrderUp</title>
    <style>
        body { margin: 0; padding: 0; background: #fbf6ee; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1a1410; }
        .shell { max-width: 560px; margin: 40px auto; padding: 0 24px; }
        .card { background: #ffffff; border: 1px solid #e8d9c4; border-radius: 16px; padding: 40px; }
        .eyebrow { font-size: 11px; font-weight: 600; letter-spacing: 0.22em; text-transform: uppercase; color: #b23a1b; }
        h1 { font-family: Georgia, 'Times New Roman', serif; font-size: 32px; letter-spacing: -0.02em; margin: 12px 0 16px; line-height: 1.1; }
        .italic { font-style: italic; color: #b23a1b; }
        p { font-size: 15px; line-height: 1.6; color: #3d302a; }
        .pass-box { margin: 24px 0; padding: 20px 24px; background: #f4ebd9; border: 1px dashed #c48a5a; border-radius: 10px; font-family: 'Menlo', monospace; font-size: 22px; letter-spacing: 4px; text-align: center; color: #1a1410; }
        .footnote { margin-top: 24px; font-size: 12px; color: #6b5a50; }
        .brand { margin-bottom: 24px; font-family: Georgia, serif; font-weight: 600; letter-spacing: -0.01em; color: #1a1410; }
    </style>
</head>
<body>
    <div class="shell">
        <div class="brand">OrderUp · Restaurant OS</div>
        <div class="card">
            <div class="eyebrow">— Pemulihan Akun</div>
            <h1>Sandi baru Anda <span class="italic">siap digunakan.</span></h1>
            <p>Sesuai permintaan Anda, kami telah men-reset kata sandi untuk akun Anda. Gunakan kredensial berikut untuk masuk kembali:</p>
            <div class="pass-box">{{ $newPassword }}</div>
            <p>Disarankan mengubah sandi ini pada menu <strong>Profil &rarr; Ubah sandi</strong> setelah berhasil masuk.</p>
            <p class="footnote">Jika Anda tidak meminta pemulihan ini, abaikan email ini dan hubungi manajer restoran.</p>
        </div>
    </div>
</body>
</html>
