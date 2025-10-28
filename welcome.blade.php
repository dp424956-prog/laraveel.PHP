<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Tiket Wisata</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: linear-gradient(to right, #00b4db, #0083b0);
            color: white;
            padding: 50px;
        }
        .btn {
            display: block;
            width: 250px;
            margin: 10px auto;
            padding: 10px;
            background: white;
            color: #0083b0;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }
        .btn:hover {
            background: #e0e0e0;
        }
    </style>
</head>
<body>
    <h1>🎟️ Selamat Datang di Sistem Tiket Wisata</h1>
    <p>Silakan pilih destinasi wisata untuk melihat harga tiket:</p>

    <a href="/tiket/Papuma/20000" class="btn">Tiket Papuma (Rp 20.000)</a>
    <a href="/tiket/WatuUlo/15000" class="btn">Tiket Watu Ulo (Rp 15.000)</a>
    <a href="/tiket/PancerPuger/10000" class="btn">Tiket Pancer Puger (Rp 10.000)</a>

    <p style="margin-top: 50px;">© 2025 Sistem Tiket Wisata - Laravel Route Demo</p>
</body>
</html>
