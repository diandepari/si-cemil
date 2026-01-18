<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StokBahan;

class StokBahanController extends Controller
{
    public function index() {
        $bahans = StokBahan::latest()->get();
        return view('stok_bahan.index', compact('bahans'));
    }

    public function store(Request $request) {
        StokBahan::create($request->all());
        return redirect()->back()->with('sukses', 'Bahan berhasil ditambah!');
    }

    public function update(Request $request, $id) {
        $bahan = StokBahan::findOrFail($id);
        $bahan->update($request->all());
        return redirect()->back()->with('sukses', 'Data bahan diperbarui!');
    }

    public function destroy($id) {
        StokBahan::destroy($id);
        return redirect()->back()->with('sukses', 'Bahan berhasil dihapus!');
    }
}