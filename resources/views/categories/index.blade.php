
@extends('layouts.app')

@section('title', 'Kategori')

@section('content')

<div class="container-fluid px-0">

    <!-- Header halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Kategori</h4>
            <p class="text-muted mb-0">Kelola kategori barang inventaris kamu.</p>
        </div>

        <a href="{{ route('categories.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </a>
    </div>

    <!-- Notifikasi sukses -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Notifikasi error -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tabel kategori -->
    <div class="card shadow-sm p-4">

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="fw-bold mb-0">Daftar Kategori</h5>

            <div style="max-width: 280px; width: 100%;">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" id="searchCategory"
                           class="form-control"
                           placeholder="Cari kategori...">
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 70px;">No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th style="width: 160px;">Tanggal Dibuat</th>
                        <th style="width: 150px;" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="categoryTable">
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                {{ $category->name }}
                            </td>

                            <td>
                                {{ $category->description ?: '-' }}
                            </td>

                            <td>
                                {{ $category->created_at->format('d/m/Y') }}
                            </td>

                            <td class="text-center">
                                <a href="{{ route('categories.edit', $category->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Edit kategori">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('categories.destroy', $category->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori {{ $category->name }}?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus kategori">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-tags fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-1">Belum ada kategori.</p>
                                <small>Silakan tambahkan kategori pertama kamu.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-muted small">
            Total kategori: {{ $categories->count() }}
        </div>

    </div>
</div>

<!-- Pencarian kategori di tabel -->
<script>
    document.getElementById('searchCategory').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#categoryTable tr');

        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
</script>

@endsection

