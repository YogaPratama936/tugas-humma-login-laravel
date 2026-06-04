<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard RS Medika</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">🏥 RS Medika Internal</a>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">Log Out</button>
        </form>
    </div>
</nav>

<div class="container mt-5">
    <div class="p-5 mb-4 bg-light rounded-3 shadow">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p class="col-md-8 fs-4">Sistem Login Session berhasil berjalan. Anda sekarang berada di dalam area aman dashboard Rumah Sakit Medika yang dilindungi oleh Middleware.</p>
        </div>
    </div>
</div>
</body>
</html>