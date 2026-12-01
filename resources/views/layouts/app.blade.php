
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
            display: flex;
            flex-direction: column;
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

        .logout-btn {
            color: #dce8df;
            background: transparent;
            border: none;
            width: 100%;
            text-align: left;
            padding: 12px 15px;
            border-radius: 10px;
        }

        .logout-btn:hover {
            background-color: #3d6b56;
            color: white;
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

        <small class="text-uppercase text-white-50 mb-2">Menu Utama</small>

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid me-2"></i> Dashboard
        </a>

        <!-- Produk -->
        <a href="{{ route('products.index') }}"
           class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box me-2"></i> Produk
        </a>

        <!-- Kategori -->
        <a href="{{ route('categories.index') }}"
           class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags me-2"></i> Kategori
        </a>

        <!-- Barang Masuk -->
        <a href="{{ url('/barang-masuk') }}"
           class="{{ request()->is('barang-masuk') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-in-down me-2"></i> Barang Masuk
        </a>

        <!-- Barang Keluar -->
        <a href="{{ url('/barang-keluar') }}"
           class="{{ request()->is('barang-keluar') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-up me-2"></i> Barang Keluar
        </a>

        <!-- Riwayat Transaksi -->
        <a href="{{ url('/riwayat-transaksi') }}"
           class="{{ request()->is('riwayat-transaksi') ? 'active' : '' }}">
            <i class="bi bi-clock-history me-2"></i> Riwayat Transaksi
        </a>

        <!-- Logout -->
        <div class="mt-auto pt-4">
            <hr class="border-light opacity-25">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-left me-2"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        <div class="topbar d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">@yield('title', 'Dashboard')</h5>
                <small class="text-muted">Manage Everything, Simply.</small>
            </div>

            <div>
                <i class="bi bi-person-circle me-2"></i>
                <span>{{ Auth::user()->name }}</span>
            </div>
        </div>

        @yield('content')

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
