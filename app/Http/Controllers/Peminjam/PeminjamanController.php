<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\UlasanBuku;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{

    /*
    =========================
    FORM PINJAM
    =========================
    */
    public function form($id)
    {
        $buku = Buku::findOrFail($id);
        return view('peminjam.pinjam', compact('buku'));
    }

    /*
    =========================
    SIMPAN PINJAM
    =========================
    */
    public function store(Request $request, $id)
{
    $request->validate([
        'tgl_pinjam' => 'required',
        'tgl_kembali' => 'required'
    ]);

    Peminjaman::create([
        'user_id' => auth()->id(),
        'buku_id' => $id,

        // SESUAIKAN DENGAN NAMA KOLOM DB
        'tanggal_peminjaman' => $request->tgl_pinjam,
        'tanggal_pengembalian' => $request->tgl_kembali,

        'status' => 'menunggu'
    ]);

    return redirect()->route('user.riwayat')
        ->with('success','Buku berhasil dipinjam');
}
    /*
    =========================
    RIWAYAT
    =========================
    */
    public function riwayat()
{
    $data = Peminjaman::with('buku')
        ->where('user_id',auth()->id())
        ->latest()
        ->get();

    return view('peminjam.riwayat',compact('data'));
}

    /*
    =========================
    KEMBALIKAN
    =========================
    */
    public function kembalikan($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $pinjam->status = 'dikembalikan';
        $pinjam->save();

        return redirect()->route('user.rating.form',$id);
    }

    /*
    =========================
    FORM RATING
    =========================
    */
    public function ratingForm($id)
    {
        $pinjam = Peminjaman::with('buku')->findOrFail($id);
        return view('peminjam.rating', compact('pinjam'));
    }

    /*
    =========================
    SIMPAN RATING
    =========================
    */
   public function ratingStore(Request $request, $id)
{
    UlasanBuku::create([
        'user_id' => Auth::id(),
        'buku_id' => Peminjaman::find($id)->buku_id,
        'rating' => $request->rating,
        'ulasan' => $request->ulasan
    ]);

    return redirect()->route('user.dashboard')
        ->with('success','Terima kasih sudah memberi ulasan');
}
}