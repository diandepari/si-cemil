<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk; // Ini wajib ada untuk konek ke tabel produks

class ProdukController extends Controller
{
    // Fungsi untuk menampilkan halaman daftar produk
    public function index()
    {
        $produks = Produk::all(); 
        return view('produk.index', compact('produks'));
    }

    // FUNGSI INI YANG TADI HILANG/BELUM ADA
    public function store(Request $request)
    {
        // Validasi sederhana
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        // Proses simpan ke database
        Produk::create([
            'nama_produk' => $request->nama_produk,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
        ]);

        // Kembali ke halaman produk dengan pesan sukses
        return redirect()->route('produk.index')->with('sukses', 'Cemilan Wety berhasil ditambah!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        $produk = Produk::findOrFail($id);
        $produk->update([
            'nama_produk' => $request->nama_produk,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
        ]);

        return redirect()->route('produk.index')->with('sukses', 'Data cemilan berhasil diperbarui!');
    }

    // Kita siapkan fungsi hapus juga ya biar nanti nggak error lagi
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')->with('sukses', 'Cemilan berhasil dihapus!');
    }
}