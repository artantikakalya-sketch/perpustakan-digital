<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ulasan;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    // tampilkan form rating
    public function form($peminjaman_id)
    {
        $pinjam = Peminjaman::with('buku')->findOrFail($peminjaman_id);
        return view('peminjam.ulasan', compact('pinjam'));
    }

    // simpan ulasan
    public function store(Request $request, $peminjaman_id)
    {
        $request->validate([
            'rating' => 'required',
            'ulasan' => 'required'
        ]);

        $pinjam = Peminjaman::findOrFail($peminjaman_id);

        Ulasan::create([
            'user_id' => Auth::id(),
            'buku_id' => $pinjam->buku_id,
            'rating' => $request->rating,
            'ulasan' => $request->ulasan
        ]);

        return redirect()->route('user.riwayat')
            ->with('success','Ulasan berhasil dikirim');
    }
}