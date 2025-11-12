<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <title>Login | Sistem CRUD</title>
 <link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height:100vh;">
<div class="container">
 <div class="row justify-content-center">
 <div class="col-md-4">
 <div class="card shadow-lg border-0 rounded-4">
 <div class="card-body p-4">
 <h4 class="text-center mb-3">Login Admin</h4>
 @if(session('error'))
 <div class="alert alert-danger text-center py-2">{{ session('error') 
}}</div>
 @endif
 <form action="{{ route('login.post') }}" method="POST">
 @csrf
 <div class="mb-3">
 <label class="form-label">Username</label>
 <li class="nav-item"><a class="nav-link text-warning fw-bold" href="{{ 
route('logout') }}">Logout</a></li>
 </ul>
 </div>
 </div>
</nav>
<div class="container py-5 text-center">
 <div class="card shadow-lg border-0 rounded-4 p-4">
 <h2 class="mb-3">Selamat Datang, {{ session('user') }}</h2>
 <p class="text-muted">Anda berhasil login ke sistem CRUD sederhana 
berbasis Laravel tanpa database.</p>
 <a href="{{ route('crud.index') }}" class="btn btn-success mt-3">Masuk ke 
Halaman CRUD</a>
 </div>
</div>
</body>
</html>