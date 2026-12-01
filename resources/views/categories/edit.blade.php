@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')

<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Kategori</h4>
        <p class="text-muted mb-0">Perbarui informasi kategori barang inventaris.</p>
    </div>

    <div class="card shadow-sm p-4" style="max-width: 700px;">

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama_kategori" class="form-label fw-semibold">
                    Nama Kategori <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="nama_kategori"
                       id="nama_kategori"
                       class="form-control @error('nama_kategori') is-invalid @enderror"
                       placeholder="Contoh: Elektronik"
                       value="{{ old('nama_kategori', $category->nama_kategori) }}">

                @error('nama_kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="deskripsi" class="form-label fw-semibold">
                    Deskripsi
                </label>

                <textarea name="deskripsi"
                          id="deskripsi"
                          class="form-control @error('deskripsi') is-invalid @enderror"
                          rows="4"
                          placeholder="Masukkan deskripsi kategori (opsional)">{{ old('deskripsi', $category->deskripsi) }}</textarea>

                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('categories.index') }}"
                   class="btn btn-outline-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection