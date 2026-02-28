<?php

namespace App\Http\Controllers\Admin;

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
        return view('admin.buku.index', compact('buku'));
    }

public function create()
{
    $kategori = \App\Models\KategoriBuku::all();
    return view('admin.buku.create', compact('kategori'));
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'=>'required',
            'pengarang'=>'required',
            'penerbit'=>'required',
            'tahun'=>'required',
            'stok'=>'required|numeric',
            'deskripsi'=>'nullable',
            'cover'=>'nullable|image',
            'kategori_id'=>'required'
        ]);

        if($request->hasFile('cover')){
            $data['cover']=$request->file('cover')->store('buku','public');
        }

        $buku = Buku::create($data);

        // simpan kategori
        $buku->kategoris()->attach($request->kategori_id);

        return redirect()->route('admin.buku.index')
            ->with('success','Buku berhasil ditambah');
    }

    public function edit($id)
    {
        $buku = Buku::with('kategoris')->findOrFail($id);
        $kategori = KategoriBuku::all();

        return view('admin.buku.edit', compact('buku','kategori'));
    }

    public function update(Request $request,$id)
    {
        $buku = Buku::findOrFail($id);

        $data = $request->validate([
            'judul'=>'required',
            'pengarang'=>'required',
            'penerbit'=>'required',
            'tahun'=>'required',
            'stok'=>'required|numeric',
            'deskripsi'=>'nullable',
            'cover'=>'nullable|image',
            'kategori_id'=>'required'
        ]);

        if($request->hasFile('cover')){
            if($buku->cover && Storage::disk('public')->exists($buku->cover)){
                Storage::disk('public')->delete($buku->cover);
            }
            $data['cover']=$request->file('cover')->store('buku','public');
        }

        $buku->update($data);

        // update kategori
        $buku->kategoris()->sync($request->kategori_id);

        return redirect()->route('admin.buku.index')
            ->with('success','Buku berhasil diupdate');
    }

    public function delete($id)
    {
        $buku = Buku::findOrFail($id);

        if($buku->cover && Storage::disk('public')->exists($buku->cover)){
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return back()->with('success','Buku dihapus');
    }


  public function validasi()
{
    $buku = Buku::where('status','pending')->latest()->get();
    return view('admin.validasi.index', compact('buku'));
}

public function validasiDetail($id)
{
    $buku = \App\Models\Buku::with('kategoris')
                ->findOrFail($id);

    return view('admin.validasi.detail', compact('buku'));
}

public function setujui($id)
{
    $buku = Buku::findOrFail($id);
    $buku->status = 'tersedia'; // atau disetujui
    $buku->save();

    return redirect()->route('admin.validasi.index')
        ->with('success','Buku disetujui');
}

public function tolak($id)
{
    $buku = Buku::findOrFail($id);
    $buku->status = 'ditolak';
    $buku->save();

    return back()->with('success','Buku ditolak');
}


public function riwayat()
{
    $buku = \App\Models\Peminjaman::with('user','buku')
            ->whereIn('status',['dipinjam','dikembalikan','ditolak'])
            ->latest()
            ->get();

    return view('admin.riwayat.index', compact('buku'));
}
public function cetakPdf()
{
    $buku = \App\Models\Peminjaman::with('user','buku')
        ->whereIn('status',['dipinjam','dikembalikan','ditolak'])
        ->latest()
        ->get();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.riwayat.pdf', compact('buku'));
    return $pdf->download('riwayat-buku.pdf');
}
}
