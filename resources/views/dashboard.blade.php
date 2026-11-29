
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
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Produk</p>
                        <h3 class="fw-bold mb-0">0</h3>
                    </div>
                    <i class="bi bi-box-seam fs-2 text-success"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Kategori</p>
                        <h3 class="fw-bold mb-0">0</h3>
                    </div>
                    <i class="bi bi-tags fs-2 text-primary"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Stok Menipis</p>
                        <h3 class="fw-bold mb-0">0</h3>
                    </div>
                    <i class="bi bi-exclamation-triangle fs-2 text-warning"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Aktivitas -->
    <div class="card shadow-sm p-4">
        <h5 class="fw-bold mb-3">Informasi Inventaris</h5>
        <p class="text-muted mb-0">
            Data inventaris akan ditampilkan di sini setelah produk ditambahkan.
        </p>
    </div>

</div>

@endsection
