@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="container-fluid">
    <h2>Riwayat Transaksi</h2>
    <p>Daftar seluruh transaksi barang masuk dan barang keluar.</p>

    <div class="card shadow-sm p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
			<th>Pengguna</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksis as $transaksi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $transaksi->barang->kode_barang ?? '-' }}</td>
                            <td>{{ $transaksi->barang->nama_barang ?? '-' }}</td>
			    <td>{{ $transaksi->user->name ?? '-' }}</td>

                            <td>
                                @if($transaksi->jenis == 'masuk')
                                    <span class="badge bg-success">Barang Masuk</span>
                                @else
                                    <span class="badge bg-danger">Barang Keluar</span>
                                @endif
                            </td>

                            <td>{{ $transaksi->jumlah }}</td>
                            <td>{{ $transaksi->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection