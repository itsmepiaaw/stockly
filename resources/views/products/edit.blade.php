@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Produk</h4>
        <p class="text-muted mb-0">Perbarui informasi barang inventaris STOCKLY.</p>
    </div>

    <div class="card shadow-sm p-4" style="max-width: 850px;">

        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">

                <!-- Nama Produk -->
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label fw-semibold">
                        Nama Produk <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $product->name) }}">

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- SKU -->
                <div class="col-md-6 mb-3">
                    <label for="sku" class="form-label fw-semibold">
                        Kode Produk (SKU) <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="sku"
                           id="sku"
                           class="form-control @error('sku') is-invalid @enderror"
                           value="{{ old('sku', $product->sku) }}">

                    @error('sku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kategori -->
                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label fw-semibold">
                        Kategori <span class="text-danger">*</span>
                    </label>

                    <select name="category_id"
                            id="category_id"
                            class="form-select @error('category_id') is-invalid @enderror">

                        <option value="">-- Pilih Kategori --</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Harga -->
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label fw-semibold">
                        Harga <span class="text-danger">*</span>
                    </label>

                    <input type="number"
                           name="price"
                           id="price"
                           class="form-control @error('price') is-invalid @enderror"
                           min="0"
                           step="0.01"
                           value="{{ old('price', $product->price) }}">

                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Stok -->
                <div class="col-md-6 mb-3">
                    <label for="stock" class="form-label fw-semibold">
                        Stok <span class="text-danger">*</span>
                    </label>

                    <input type="number"
                           name="stock"
                           id="stock"
                           class="form-control @error('stock') is-invalid @enderror"
                           min="0"
                           value="{{ old('stock', $product->stock) }}">

                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Stok Minimum -->
                <div class="col-md-6 mb-3">
                    <label for="minimum_stock" class="form-label fw-semibold">
                        Stok Minimum <span class="text-danger">*</span>
                    </label>

                    <input type="number"
                           name="minimum_stock"
                           id="minimum_stock"
                           class="form-control @error('minimum_stock') is-invalid @enderror"
                           min="0"
                           value="{{ old('minimum_stock', $product->minimum_stock) }}">

                    @error('minimum_stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div class="col-12 mb-4">
                    <label for="description" class="form-label fw-semibold">
                        Deskripsi
                    </label>

                    <textarea name="description"
                              id="description"
                              class="form-control @error('description') is-invalid @enderror"
                              rows="3">{{ old('description', $product->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('products.index') }}"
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