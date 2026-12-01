<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'category_id',
        'kode_barang',
        'nama_barang',
        'stok',
        'satuan',
        'harga',
        'deskripsi',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}