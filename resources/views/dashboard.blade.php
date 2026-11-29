
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid">
    <h4 class="mb-2">Selamat Datang di STOCKLY!</h4>
    <p class="text-muted">Kelola persediaan barang dengan mudah.</p>

    <div class="row mt-4">
        <div class="col-md-3 mb-3">
            <div class="card p-3 shadow-sm">
                <h6>Total Produk</h6>
                <h3>0</h3>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card p-3 shadow-sm">
                <h6>Barang Masuk</h6>
                <h3>0</h3>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card p-3 shadow-sm">
                <h6>Barang Keluar</h6>
                <h3>0</h3>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card p-3 shadow-sm">
                <h6>Stok Menipis</h6>
                <h3>0</h3>
            </div>
        </div>
    </div>

    <div class="card p-4 mt-3 shadow-sm">
        <h5>Ringkasan Inventaris</h5>
        <p class="text-muted mb-0">
            Data inventaris akan ditampilkan di sini.
        </p>
    </div>
</div>

@endsection
