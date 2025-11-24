<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GreenFund</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;

            /* Background Hutan */
            background: url('https://images.unsplash.com/photo-1566780857657-115d3fef5448?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8aHV0YW4lMjBwaW51c3xlbnwwfHwwfHx8MA%3D%3D')
                no-repeat center center/cover;

            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Lapisan gelap tipis */
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.45);
        }

        .login-card {
            position: relative;
            z-index: 5;

            /* Latar belakang transparan + blur */
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px); /* Blur lebih kuat */
            -webkit-backdrop-filter: blur(10px);

            padding: 35px;
            border-radius: 15px;
            width: 400px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .login-card h3 {
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
            color: #ffffff;
            text-shadow: 0px 1px 4px rgba(0,0,0,0.8);
        }

        .login-card label {
            color: white;
            font-weight: 600;
            text-shadow: 0 1px 3px rgba(0,0,0,0.6);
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

        .btn-login {
            background: #2e7d32;
            color: white;
            font-weight: 600;
            border-radius: 8px;
        }

        .btn-login:hover {
            background: #256628;
        }

        .link-signup a {
            text-decoration: none;
            color: #ffffff;
            font-weight: 600;
            text-shadow: 0px 1px 4px rgba(0,0,0,0.8);
        }

        .link-signup a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="overlay"></div>

<div class="login-card">
    <h3>Login</h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn btn-login w-100 mt-2">Login</button>

        <p class="text-center mt-3 link-signup">
            Belum punya akun? <a href="{{ url('/signup') }}">Daftar</a>
        </p>
    </form>
</div>

</body>
</html>
