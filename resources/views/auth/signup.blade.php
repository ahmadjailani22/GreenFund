<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - GreenFund</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;

            /* Background hutan */
            background: url('https://images.unsplash.com/photo-1566780857657-115d3fef5448?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8aHV0YW4lMjBwaW51c3xlbnwwfHwwfHx8MA%3D%3D')
                no-repeat center center/cover;

            display: flex;
            justify-content: center;
            align-items: center;

            font-family: 'Segoe UI', sans-serif;
        }

        /* Layer gelap tipis */
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.45);
        }

        .signup-card {
            position: relative;
            z-index: 5;

            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);

            padding: 35px;
            border-radius: 15px;
            width: 420px;

            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.4);
        }

        .signup-card h3 {
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
            color: #ffffff;
            text-shadow: 0px 1px 4px rgba(0,0,0,0.8);
        }

        label {
            font-weight: 600;
            color: white;
            text-shadow: 0px 1px 4px rgba(0,0,0,0.8);
        }

        .form-control {
            background: rgba(255,255,255,0.75);
            border: none;
            border-radius: 8px;
        }

        .form-control:focus {
            background: rgba(255,255,255,0.9);
            box-shadow: none;
        }

        .btn-signup {
            background: #2e7d32;
            color: white;
            font-weight: 600;
        }

        .btn-signup:hover {
            background: #256628;
        }

        .link-login a {
            text-decoration: none;
            color: #fff;
            font-weight: 600;
            text-shadow: 0px 1px 4px rgba(0,0,0,0.8);
        }

        .link-login a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="overlay"></div>

<div class="signup-card">
    <h3>Daftar Akun</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali input Anda:</strong>
            <ul class="mt-2 mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/signup') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <div class="mb-3">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirm" class="form-control" placeholder="Ulangi password" required>
        </div>

        <button type="submit" class="btn btn-signup w-100">Sign Up</button>

        <p class="text-center mt-3 link-login">
            Sudah punya akun? <a href="{{ url('/login') }}">Login</a>
        </p>
    </form>
</div>

</body>
</html>
