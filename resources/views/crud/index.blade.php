<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #8ec5fc 0%, #e0c3fc 100%);
            backdrop-filter: blur(10px);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.25);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        th {
            background: rgba(255, 255, 255, 0.3) !important;
        }

        table, td, th {
            color: #640eefff !important;
        }

        .btn-custom {
            border-radius: 50px;
            font-weight: 600;
        }

        img {
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="glass-card p-4">
                <h3 class="text-center text-white mb-4">Data CRUD</h3>

                <div class="text-end mb-3">
                    <a href="{{ route('crud.create') }}" class="btn btn-success btn-custom px-4">
                        + Tambah Data
                    </a>
                    <a href="{{ route('logout') }}" class="btn btn-danger btn-custom px-4">
                        Logout
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr class="text-center">
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Keahlian</th>
                                <th>Foto</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $item)
                                <tr>
                                    <td class="text-center">{{ $item['id'] }}</td>
                                    <td>{{ $item['nama'] }}</td>
                                    <td>{{ $item['keahlian'] }}</td>

                                    <!-- FOTO -->
                                    <td class="text-center">
                                        @if(isset($item['foto']) && $item['foto'] != '')
                                            <img src="{{ asset('uploads/' . $item['foto']) }}" 
                                                 width="80" height="80" alt="Foto">
                                        @else
                                            <span class="text-light">Tidak ada foto</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('crud.edit', $item['id']) }}" class="btn btn-warning btn-sm btn-custom px-3">
                                            Edit
                                        </a>
                                        <a href="{{ route('crud.delete', $item['id']) }}"
                                            class="btn btn-danger btn-sm btn-custom px-3"
                                            onclick="return confirm('Yakin?')">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-white py-4">
                                        Belum ada data
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>
