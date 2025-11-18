<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .card {
            width: 350px;
            padding: 20px;
            border-radius: 20px;
            backdrop-filter: blur(12px);
            background: rgba(255,255,255,0.1);
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
            text-align: center;
        }

        .btn {
            margin-top: 20px;
            padding: 10px 20px;
            border: none;
            background: #ff4b5c;
            color: white;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: #ff2e44;
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>Selamat Datang, {{ session('user') }}!</h2>
        <p>Ini adalah halaman dashboard.</p>

        <a href="{{ route('logout') }}" class="btn">Logout</a>
    </div>

</body>
</html>
