<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function barangMasuk()
    {
        $barangs = Barang::all();

        return view('transaksi.barang_masuk', compact('barangs'));
    }

    public function barangKeluar()
    {
        $barangs = Barang::all();

        return view('transaksi.barang_keluar', compact('barangs'));
    }

    public function riwayat()
    {
        $transaksis = Transaksi::with(['barang', 'user'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('transaksi.riwayat', compact('transaksis'));
    }

    public function storeBarangMasuk(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $barang = Barang::lockForUpdate()
                ->findOrFail($request->barang_id);

            $barang->increment('stok', $request->jumlah);

            Transaksi::create([
                'barang_id' => $barang->id,
        'user_id' => Auth::id(),
                'jenis' => 'masuk',
                'jumlah' => $request->jumlah,
                'tanggal' => $request->tanggal,
                'keterangan' => $request->keterangan,
            ]);
        });

        return redirect('/barang-masuk')
            ->with('success', 'Barang masuk berhasil disimpan!');
    }

    public function storeBarangKeluar(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $berhasil = DB::transaction(function () use ($request) {
            $barang = Barang::lockForUpdate()
                ->findOrFail($request->barang_id);

            if ($barang->stok < $request->jumlah) {
                return false;
            }

            $barang->decrement('stok', $request->jumlah);

            Transaksi::create([
                'barang_id' => $barang->id,
        'user_id' => Auth::id(),
                'jenis' => 'keluar',
                'jumlah' => $request->jumlah,
                'tanggal' => $request->tanggal,
                'keterangan' => $request->keterangan,
            ]);

            return true;
        });

        if (!$berhasil) {
            return back()
                ->withErrors(['jumlah' => 'Stok barang tidak mencukupi!'])
                ->withInput();
        }

        return redirect('/barang-keluar')
            ->with('success', 'Barang keluar berhasil disimpan!');
    }
}
