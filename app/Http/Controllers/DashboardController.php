<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\StokBahan;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_produk' => Produk::count(),
            'total_pelanggan' => Pelanggan::count(),
            'total_transaksi' => Transaksi::count(),
            'total_stok' => StokBahan::count(),
        ];
        
        return view('dashboard', $data);
    }
}