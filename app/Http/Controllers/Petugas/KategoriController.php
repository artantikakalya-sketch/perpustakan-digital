<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KategoriBuku;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = KategoriBuku::latest()->get();
        return view('petugas.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('petugas.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        KategoriBuku::create([
            'nama' => $request->nama_kategori   // 🔥 INI KUNCINYA
        ]);

        return redirect()->route('petugas.kategori.index')
            ->with('success','Kategori berhasil ditambah');
    }

    public function delete($id)
    {
        KategoriBuku::findOrFail($id)->delete();

        return back()->with('success','Kategori berhasil dihapus');
    }
}