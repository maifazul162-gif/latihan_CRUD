<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistem CRUD</title>

    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
        rel="stylesheet">

    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #a8c0ff, #3f2b96);
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
        }

        .glass-card {
            width: 360px;
            padding: 35px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.3);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #fff;
        }

        .glass-card h4 {
            font-weight: 700;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.25);
            color: white;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.4);
        }

        .form-control::placeholder {
            color: #e9e9e9;
        }

        .form-control:focus {
            color: white;
            background: rgba(255,255,255,0.35);
            backdrop-filter: blur(12px);
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.45);
            border: none;
            padding: 10px;
            border-radius: 12px;
            font-weight: bold;
            color: #3f2b96;
            transition: 0.3s;
        }

        .btn-glass:hover {
            background: rgba(255, 255, 255, 0.75);
        }

        .alert-glass {
            background: rgba(255,0,0,0.25);
            color: white;
            border-radius: 10px;
            border: 1px solid rgba(255,0,0,0.4);
        }
    </style>
</head>

<body>

<div class="glass-card">
    <h4 class="text-center mb-4">Login Admin</h4>

    @if(session('error'))
    <div class="alert alert-glass text-center py-2">
        {{ session('error') }}
    </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn btn-glass w-100 mt-2">Login</button>
    </form>

</div>

</body>
</html>
