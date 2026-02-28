<?php

namespace App\Http\Controllers;

use App\Models\Buku;

class PeminjamController extends Controller
{
    public function dashboard()
    {
        // ambil buku best seller (sementara ambil terbaru)
        $bestSeller = Buku::latest()->take(4)->get();

        return view('peminjam.dashboard', compact('bestSeller'));
    }

    public function tambahFavorit($id)
{
    \App\Models\KoleksiPribadi::firstOrCreate([
        'user_id' => auth()->id(),
        'buku_id' => $id
    ]);

    return back()->with('success','Buku masuk favorit');
}

public function hapusFavorit($id)
{
    \App\Models\KoleksiPribadi::where('id',$id)
        ->where('user_id',auth()->id())
        ->delete();

    return back()->with('success','Dihapus dari favorit');
}
}
