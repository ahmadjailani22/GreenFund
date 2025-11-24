<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donasi Disetujui</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            background-color: #28a745;
            color: #ffffff;
            padding: 20px;
            border-radius: 8px 8px 0 0;
        }
        .content {
            padding: 20px;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #666666;
            font-size: 12px;
        }
        .button {
            display: inline-block;
            background-color: #28a745;
            color: #ffffff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Selamat! Donasi Anda Telah Disetujui</h1>
        </div>
        <div class="content">
            <p>Halo {{ $donation->donor_name }},</p>
            <p>Kami senang memberitahu bahwa donasi Anda telah disetujui oleh admin. Pohon yang Anda donasikan akan segera ditanam.</p>
            <p><strong>Detail Donasi:</strong></p>
            <ul>
                <li>Jumlah: Rp {{ number_format($donation->amount, 0, ',', '.') }}</li>
                <li>Jenis Pohon: {{ ucfirst($donation->tree_type) }}</li>
                <li>Status: Disetujui</li>
            </ul>
            <p>Terima kasih atas kontribusi Anda untuk penghijauan Indonesia!</p>
            <a href="{{ url('/dashboard') }}" class="button">Lihat Dashboard</a>
        </div>
        <div class="footer">
            <p>&copy; 2025 GreenFund. Semua hak dilindungi.</p>
        </div>
    </div>
</body>
</html>
