
@extends('layouts.app')

@section('title', 'Barang Masuk')

@section('content')
<div class="container-fluid">
    <h2>Barang Masuk</h2>
    <p>Catat penambahan stok barang.</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card p-4 shadow-sm">
        <form action="{{ url('/barang-masuk') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Pilih Barang</label>
                <select name="barang_id" class="form-select" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach($barangs as $barang)
                        <option value="{{ $barang->id }}"
                            {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                            {{ $barang->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Barang Masuk</label>
                <input type="number" name="jumlah" class="form-control"
                    placeholder="Masukkan jumlah" min="1"
                    value="{{ old('jumlah') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control"
                    value="{{ old('tanggal') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3"
                    placeholder="Keterangan (opsional)">{{ old('keterangan') }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">
                Simpan Barang Masuk
            </button>
        </form>
    </div>
</div>
@endsection
