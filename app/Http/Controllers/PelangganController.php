<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    public function index() {
        $pelanggans = Pelanggan::all();
        return view('pelanggan.index', compact('pelanggans'));
    }

    public function store(Request $request) {
        Pelanggan::create($request->all());
        return redirect()->back()->with('sukses', 'Pelanggan baru berhasil ditambah!');
    }

    public function update(Request $request, $id) {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($request->all());
        return redirect()->back()->with('sukses', 'Data pelanggan berhasil diubah!');
    }

    public function destroy($id) {
        Pelanggan::destroy($id);
        return redirect()->back()->with('sukses', 'Pelanggan berhasil dihapus!');
    }
}