<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    // Sesuaikan dengan kolom migration kamu
    protected $fillable = ['pelanggan_id', 'produk_id', 'jumlah_beli', 'total_harga', 'tanggal_transaksi'];

    public function pelanggan() {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function produk() {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}