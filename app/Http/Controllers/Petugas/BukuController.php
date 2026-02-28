<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\KategoriBuku;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::with('kategoris')->latest()->get();
        return view('petugas.buku.index', compact('buku'));
    }

    public function create()
    {
        $kategori = KategoriBuku::all();
        return view('petugas.buku.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'      => 'required',
            'pengarang'  => 'required',
            'penerbit'   => 'required',
            'kategori_id'=> 'required',
            'tahun'      => 'required',
            'stok'       => 'required|numeric',
            'deskripsi'  => 'nullable',
            'cover'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('buku','public');
        }

        $buku = Buku::create($data);

        // SIMPAN RELASI KATEGORI
        $buku->kategoris()->attach($request->kategori_id);

        return redirect()->route('petugas.buku.index')
            ->with('success','Buku berhasil ditambahkan');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $kategori = KategoriBuku::all();

        return view('petugas.buku.edit', compact('buku','kategori'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $data = $request->validate([
            'judul'      => 'required',
            'pengarang'  => 'required',
            'penerbit'   => 'required',
            'kategori_id'=> 'required',
            'tahun'      => 'required',
            'stok'       => 'required|numeric',
            'deskripsi'  => 'nullable',
            'cover'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('cover')) {

            if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
                Storage::disk('public')->delete($buku->cover);
            }

            $data['cover'] = $request->file('cover')->store('buku','public');
        }

        $buku->update($data);

        // UPDATE RELASI KATEGORI
        $buku->kategoris()->sync($request->kategori_id);

        return redirect()->route('petugas.buku.index')
            ->with('success','Buku berhasil diupdate');
    }

    public function delete($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return back()->with('success','Buku berhasil dihapus');
    }
}