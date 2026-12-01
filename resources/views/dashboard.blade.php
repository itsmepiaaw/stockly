
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid px-0">

    <!-- Welcome -->
    <div class="mb-4">
        <h4 class="fw-bold">Selamat Datang di STOCKLY!</h4>
        <p class="text-muted">Berikut ringkasan inventaris barang kamu hari ini.</p>
    </div>

    <!-- Statistik -->
    <div class="row g-3 mb-4">

        <!-- Total Produk -->
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Produk</p>
                        <h3 class="fw-bold mb-0">{{ $totalProducts }}</h3>
                    </div>
                    <i class="bi bi-box-seam fs-2 text-success"></i>
                </div>
            </div>
        </div>

        <!-- Total Kategori -->
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Kategori</p>
                        <h3 class="fw-bold mb-0">{{ $totalCategories }}</h3>
                    </div>
                    <i class="bi bi-tags fs-2 text-primary"></i>
                </div>
            </div>
        </div>

        <!-- Total Stok -->
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Stok Barang</p>
                        <h3 class="fw-bold mb-0">{{ number_format($totalStock) }}</h3>
                    </div>
                    <i class="bi bi-boxes fs-2 text-info"></i>
                </div>
            </div>
        </div>

        <!-- Stok Menipis -->
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Stok Menipis</p>
                        <h3 class="fw-bold mb-0">{{ $lowStockProducts }}</h3>
                    </div>
                    <i class="bi bi-exclamation-triangle fs-2 text-warning"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Produk Terbaru -->
    <div class="card shadow-sm p-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="fw-bold mb-0">Produk Terbaru</h5>

            <a href="{{ route('products.index') }}" class="btn btn-outline-success btn-sm">
                Lihat Semua Produk
            </a>
        </div>

        @if($recentProducts->count() > 0)

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>SKU</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($recentProducts as $product)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $product->name }}</td>
                                <td>{{ $product->sku }}</td>
                                <td>{{ $product->category->name }}</td>
                                <td>{{ $product->stock }}</td>
                                <td>
                                    @if($product->stock <= $product->minimum_stock)
                                        <span class="badge bg-danger">Stok Menipis</span>
                                    @else
                                        <span class="badge bg-success">Stok Aman</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else
            <div class="text-center py-5">
                <i class="bi bi-box-seam fs-1 text-muted"></i>
                <p class="text-muted mt-3 mb-2">Belum ada produk yang ditambahkan.</p>
                <a href="{{ route('products.create') }}" class="btn btn-success btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Produk
                </a>
            </div>
        @endif

    </div>

</div>

@endsection
