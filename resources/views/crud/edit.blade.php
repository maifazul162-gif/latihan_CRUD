<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #8ec5fc 0%, #e0c3fc 100%);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .glass-card {
            width: 450px;
            background: rgba(255, 255, 255, 0.25);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, .37);
            backdrop-filter: blur(10px);
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        label {
            font-weight: 600;
            color: #fff;
        }

        .btn-custom {
            border-radius: 50px;
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="glass-card">
    <h3 class="text-center text-white mb-4">Edit Data</h3>

    <form action="{{ route('crud.update', $item['id']) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" value="{{ $item['nama'] }}" class="form-control rounded-pill" required>
        </div>

        <div class="mb-3">
            <label>Keahlian</label>
            <input type="text" name="keahlian" value="{{ $item['keahlian'] }}" class="form-control rounded-pill" required>
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="text" name="foto" value="{{ $item['foto'] }}" class="form-control rounded-pill">
        </div>

        <button class="btn btn-warning w-100 btn-custom mt-2">Update</button>
        <a href="{{ route('crud.index') }}" class="btn btn-light w-100 btn-custom mt-2">Kembali</a>
    </form>
</div>

</body>
</html>
