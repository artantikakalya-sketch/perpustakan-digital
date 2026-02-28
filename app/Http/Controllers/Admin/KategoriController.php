<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /*
    =========================
    LIST
    =========================
    */
    public function index()
    {
        $kategori = KategoriBuku::latest()->get();
        return view('admin.kategori.index', compact('kategori'));
    }

    /*
    =========================
    FORM CREATE
    =========================
    */
    public function create()
    {
        return view('admin.kategori.create');
    }

    /*
    =========================
    SIMPAN
    =========================
    */
    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required'
    ]);

    KategoriBuku::create([
        'nama' => $request->nama   // 🔥 WAJIB SAMA DENGAN NAMA KOLOM DB
    ]);

    return redirect()
        ->route('admin.kategori.index')
        ->with('success','Kategori berhasil ditambahkan');
}


    /*
    =========================
    DELETE
    =========================
    */
    public function delete($id)
    {
        KategoriBuku::findOrFail($id)->delete();

        return redirect()
            ->back()
            ->with('success','🗑️ Kategori dihapus');
    }
}
