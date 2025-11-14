<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f3f4f6;
        }
        .navbar {
            background-color: #4f46e5 !important;
        }
        .navbar-brand, .nav-link, .navbar-text {
            color: white !important;
            font-weight: 500;
        }
        .card {
            border: none;
            border-radius: 1rem;
        }
        .card-title {
            font-weight: 600;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Admin Dashboard</a>
            <div class="d-flex">
                <span class="navbar-text me-3">Halo, {{ auth()->user()->username }}</span>
                <form action="{{ url('/logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container mt-4">
        <h2 class="mb-4">Dashboard</h2>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm p-3">
                    <h5 class="card-title">👥 Manajemen Petugas</h5>
                    <p class="text-muted">Kelola akun petugas/admin.</p>
                    <a href="#" class="btn btn-primary">Kelola</a>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm p-3">
                    <h5 class="card-title">🖼️ Galeri Sekolah</h5>
                    <p class="text-muted">Tambah dan atur foto galeri sekolah.</p>
                    <a href="{{ route('dashboard.gallery') }}" class="btn btn-primary">Kelola</a>

                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm p-3">
                    <h5 class="card-title">⚙️ Pengaturan</h5>
                    <p class="text-muted">Atur konfigurasi website.</p>
                    <a href="#" class="btn btn-primary">Kelola</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
