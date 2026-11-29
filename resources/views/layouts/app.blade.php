<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'STOCKLY') | Stockly</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7f5;
            font-family: Arial, sans-serif;
            color: #26352d;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #234b3c;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 20px;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #dce8df;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 8px;
            border-radius: 10px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #3d6b56;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .card {
            border: none;
            border-radius: 15px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="brand">
            <i class="bi bi-box-seam"></i> STOCKLY
        </div>

        <small class="text-uppercase text-white-50">Menu Utama</small>

        <a href="{{ url('/dashboard') }}"
            class="{{ request()->is('dashboard') || request()->is('/') ? 'active' : '' }}">
            <i class="bi bi-grid me-2"></i> Dashboard
        </a>

        <a href="{{ url('/produk') }}"
            class="{{ request()->is('produk*') ? 'active' : '' }}">
            <i class="bi bi-box me-2"></i> Produk
        </a>

        <a href="#">
            <i class="bi bi-tags me-2"></i> Kategori
        </a>

        <a href="{{ url('/barang-masuk') }}"
            class="{{ request()->is('barang-masuk') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-in-down me-2"></i> Barang Masuk
        </a>

        <a href="{{ url('/barang-keluar') }}"
            class="{{ request()->is('barang-keluar') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-up me-2"></i> Barang Keluar
        </a>

        <a href="{{ url('/riwayat-transaksi') }}"
            class="{{ request()->is('riwayat-transaksi') ? 'active' : '' }}">
            <i class="bi bi-clock-history me-2"></i> Riwayat Transaksi
        </a>
    </div>

    <!-- Main Content -->
    <div class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">@yield('title', 'Dashboard')</h5>
                <small class="text-muted">Manage Everything, Simply.</small>
            </div>

            <div>
                <i class="bi bi-person-circle me-2"></i>
                <span>Pengguna</span>
            </div>
        </div>

        @yield('content')

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>