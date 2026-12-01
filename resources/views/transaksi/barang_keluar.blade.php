@extends('layouts.app')

@section('title', 'Barang Keluar')

@section('content')
<div class="container-fluid">
    <h2>Barang Keluar</h2>
    <p>Catat pengurangan stok barang.</p>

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
        <form action="{{ url('/barang-keluar') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Pilih Barang</label>
                <select name="barang_id" class="form-select" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach($barangs as $barang)
                        <option value="{{ $barang->id }}"
                            {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                            {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Barang Keluar</label>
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

            <button type="submit" class="btn btn-danger">
                Simpan Barang Keluar
            </button>
        </form>
    </div>
</div>
@endsection