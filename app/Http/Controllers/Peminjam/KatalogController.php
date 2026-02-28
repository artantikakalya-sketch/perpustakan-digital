<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\KategoriBuku;
use App\Models\Buku;

class KatalogController extends Controller
{
    public function index()
    {
        $kategori = KategoriBuku::all();
        $buku = Buku::latest()->take(6)->get();

        return view('peminjam.kategori', compact('kategori','buku'));
    }

    public function show($id)
{
    $buku = Buku::findOrFail($id);

    return view('peminjam.detail', compact('buku'));
}

}
