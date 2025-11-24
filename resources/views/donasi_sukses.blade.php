<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donasi </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f7f9fb;
        }
        .success-card {
            max-width: 500px;
            margin: 100px auto;
            padding: 40px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            text-align: center;
        }
        .success-card h2 {
            color: #28a745;
        }
        .btn-home {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="success-card">
    <h2>Terimakasih!!</h2>
    @if(session('success'))
        <p class="mt-3">{{ session('success') }}</p>
    @endif
    <a href="{{ route('dashboard') }}" class="btn btn-success btn-home">Kembali ke Dashboard</a>
</div>

</body>
</html>
