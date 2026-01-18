<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Produk;
use App\Models\Pelanggan;

class TransaksiController extends Controller
{
    /**
     * Menampilkan data transaksi (Sudah ditambahkan Fitur Filter)
     */
    public function index(Request $request)
    {
        // Mengambil data untuk pilihan dropdown
        $pelanggans = Pelanggan::all();
        $produks = Produk::all();

        // LOGIKA FILTER UNTUK HALAMAN INDEX
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $query = Transaksi::with(['pelanggan', 'produk']);

        if ($start_date && $end_date) {
            $query->whereBetween('tanggal_transaksi', [$start_date, $end_date]);
        }

        $transaksis = $query->latest()->get();

        return view('transaksi.index', compact('transaksis', 'pelanggans', 'produks'));
    }

    /**
     * Menyimpan transaksi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required',
            'produk_id' => 'required',
            'jumlah_beli' => 'required|integer|min:1',
            'tanggal_transaksi' => 'required|date',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if ($produk->stok < $request->jumlah_beli) {
            return redirect()->back()->with('error', 'Gagal! Stok ' . $produk->nama_produk . ' tidak mencukupi.');
        }

        $total_harga = $produk->harga * $request->jumlah_beli;

        Transaksi::create([
            'pelanggan_id'      => $request->pelanggan_id,
            'produk_id'         => $request->produk_id,
            'jumlah_beli'       => $request->jumlah_beli,
            'total_harga'       => $total_harga,
            'tanggal_transaksi' => $request->tanggal_transaksi,
        ]);

        $produk->decrement('stok', $request->jumlah_beli);

        return redirect()->back()->with('sukses', 'Transaksi Berhasil Disimpan!');
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        
        $produkLama = Produk::find($transaksi->produk_id);
        $produkLama->increment('stok', $transaksi->jumlah_beli);

        $produkBaru = Produk::findOrFail($request->produk_id);
        if ($produkBaru->stok < $request->jumlah_beli) {
            $produkLama->decrement('stok', $transaksi->jumlah_beli);
            return redirect()->back()->with('error', 'Stok tidak mencukupi!');
        }

        $total_harga = $produkBaru->harga * $request->jumlah_beli;

        $transaksi->update([
            'pelanggan_id' => $request->pelanggan_id,
            'produk_id' => $request->produk_id,
            'jumlah_beli' => $request->jumlah_beli,
            'total_harga' => $total_harga,
            'tanggal_transaksi' => $request->tanggal_transaksi,
        ]);

        $produkBaru->decrement('stok', $request->jumlah_beli);

        return redirect()->back()->with('sukses', 'Transaksi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $produk = Produk::find($transaksi->produk_id);
        
        if ($produk) {
            $produk->increment('stok', $transaksi->jumlah_beli);
        }

        $transaksi->delete();
        return redirect()->back()->with('sukses', 'Transaksi dihapus!');
    }

    /**
     * FITUR CETAK SEMUA / FILTERED (SUDAH PERBAIKAN FOLDER)
     */
    public function cetakSemua(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $query = Transaksi::with(['pelanggan', 'produk']);

        if ($start_date && $end_date) {
            $query->whereBetween('tanggal_transaksi', [$start_date, $end_date]);
        }

        $transaksis = $query->get();

        // PERBAIKAN: Ditambah 'transaksi.' supaya mengarah ke folder yang benar
        return view('transaksi.transaksi_cetak', compact('transaksis'));
    }

    public function cetakSatuan($id)
    {
        $t = Transaksi::with(['pelanggan', 'produk'])->findOrFail($id);
        
        return view('transaksi.transaksi_struk', compact('t'));
    }
}