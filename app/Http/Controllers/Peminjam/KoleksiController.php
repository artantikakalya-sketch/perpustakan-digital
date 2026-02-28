<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KoleksiPribadi;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class KoleksiController extends Controller
{
    /*
    ======================
    TAMBAH FAVORIT
    ======================
    */
  public function tambah($id)
{
    $userId = auth()->id();

    // cek sudah ada belum
    $cek = KoleksiPribadi::where('user_id',$userId)
        ->where('buku_id',$id)
        ->first();

    if($cek){
        return redirect()->route('user.koleksi')
            ->with('info','Buku sudah ada di koleksi');
    }

    KoleksiPribadi::create([
        'user_id' => $userId,
        'buku_id' => $id
    ]);

    return redirect()->route('user.koleksi')
        ->with('success','Buku masuk koleksi');
}

    /*
    ======================
    HALAMAN KOLEKSI
    ======================
    */
    public function index()
    {
        $user = Auth::id();

        $koleksi = KoleksiPribadi::where('user_id',$user)
                    ->with('buku')
                    ->get();

        return view('peminjam.koleksi',compact('koleksi'));
    }

    public function hapus($id)
{
    KoleksiPribadi::where('user_id', auth()->id())
        ->where('buku_id', $id)
        ->delete();

    return redirect()->back()->with('success','Dihapus dari koleksi');
}
}
