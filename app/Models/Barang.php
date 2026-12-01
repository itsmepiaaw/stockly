<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'kategori_id',
        'supplier_id',
        'kode_barang',
        'nama_barang',
        'stok',
        'satuan',
        'harga',
        'deskripsi',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'kategori_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'barang_id');
    }
}