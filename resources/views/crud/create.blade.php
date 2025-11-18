<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #8ec5fc 0%, #e0c3fc 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }

        .glass-card {
            width: 450px;
            background: rgba(255, 255, 255, 0.20);
            border-radius: 20px;
            padding: 35px;
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.3);
        }

        h3 {
            font-weight: 700;
            letter-spacing: 1px;
        }

        label {
            color: #fff;
            font-weight: 600;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.4);
            border: none;
            padding: 12px 18px;
            border-radius: 50px;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.6);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, .4);
        }

        .btn-custom {
            border-radius: 50px;
            font-weight: 600;
            padding: 10px;
        }
    </style>
</head>

<body>

<div class="glass-card">
    <h3 class="text-center text-white mb-4">Tambah Data</h3>

    <form action="{{ route('crud.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Keahlian</label>
            <input type="text" name="keahlian" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <button class="btn btn-success w-100 btn-custom mt-2">Simpan</button>
        <a href="{{ route('crud.index') }}" class="btn btn-light w-100 btn-custom mt-2">Kembali</a>
    </form>
</div>

</body>
</html>
