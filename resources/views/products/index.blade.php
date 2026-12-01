@extends('layouts.app')

@section('title', 'Produk')

@section('content')

<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Produk</h4>
            <p class="text-muted mb-0">Kelola barang inventaris STOCKLY.</p>
        </div>

        <a href="{{ route('products.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm p-4">

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="fw-bold mb-0">Daftar Produk</h5>

            <div style="max-width: 280px; width: 100%;">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" id="searchProduct"
                           class="form-control"
                           placeholder="Cari produk...">
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="productTable">
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $product->kode_barang }}</td>

                            <td class="fw-semibold">{{ $product->nama_barang }}</td>

                            <td>{{ $product->category->nama_kategori ?? '-' }}</td>

                            <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>

                            <td>
                                @if($product->stok <= 5)
                                    <span class="badge bg-danger">
                                        {{ $product->stok }}
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        {{ $product->stok }}
                                    </span>
                                @endif
                            </td>

                            <td>{{ $product->satuan }}</td>

                            <td class="text-center">
                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Edit produk">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus produk">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-box-seam fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-1">Belum ada produk.</p>
                                <small>Silakan tambahkan produk pertama kamu.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-muted small">
            Total produk: {{ $products->count() }}
        </div>

    </div>
</div>

<script>
    document.getElementById('searchProduct').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#productTable tr');

        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
</script>

@endsection