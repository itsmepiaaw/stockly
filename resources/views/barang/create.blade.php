@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="container-fluid">
    <h2>Tambah Barang</h2>
    <p>Masukkan data barang baru ke dalam inventaris.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm p-4">
        <form action="{{ url('/produk') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control"
                    placeholder="Contoh: BRG001" value="{{ old('kode_barang') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control"
                    placeholder="Masukkan nama barang" value="{{ old('nama_barang') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control"
                    placeholder="Masukkan jumlah stok" min="0" value="{{ old('stok', 0) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Satuan</label>
                <input type="text" name="satuan" class="form-control"
                    placeholder="Contoh: pcs, kg, box" value="{{ old('satuan') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control"
                    placeholder="Masukkan harga barang" min="0" value="{{ old('harga') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"
                    placeholder="Deskripsi barang (opsional)">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    Simpan Barang
                </button>

                <a href="{{ url('/produk') }}" class="btn btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection