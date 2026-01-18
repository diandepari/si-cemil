<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokBahan extends Model
{
    use HasFactory;

    protected $table = 'stok_bahans';
    protected $fillable = ['nama_bahan', 'jumlah', 'satuan', 'harga_beli', 'tanggal_update'];
}