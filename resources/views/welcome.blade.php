<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Sistem CRUD</title>

    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
        rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #3f2b96, #a8c0ff);
            padding-top: 50px;
            backdrop-filter: blur(5px);
        }

        .glass-nav {
            background: rgba(255,255,255,0.15);
            border-bottom: 1px solid rgba(255,255,255,0.3);
            backdrop-filter: blur(12px);
        }

        .glass-card {
            background: rgba(255,255,255,0.18);
            border-radius: 20px;
            padding: 30px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.3);
            border: 1px solid rgba(255,255,255,0.25);
            color: white;
            backdrop-filter: blur(12px);
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.45);
            border: none;
            padding: 12px 18px;
            border-radius: 12px;
            font-weight: bold;
            color: #3f2b96;
        }

        .btn-glass:hover {
            background: rgba(255,255,255,0.75);
        }
    </style>
</head>

<body>

<nav class="navbar glass-nav shadow-sm px-4">
    <span class="navbar-brand text-white fw-bold">Sistem CRUD</span>
    <a class="btn btn-danger rounded-3 fw-semibold" href="{{ route('logout') }}">
        Logout
    </a>
</nav>

<div class="container py-5 text-center">
    <div class="glass-card">

        <h2 class="fw-bold">Selamat Datang, {{ session('user') }}</h2>

        <p class="mt-3">
            Anda berhasil login ke sistem CRUD sederhana berbasis Laravel tanpa database.
        </p>

        <a href="{{ route('crud.index') }}" class="btn-glass mt-3">
            Masuk ke Halaman CRUD
        </a>

    </div>
</div>

</body>
</html>
