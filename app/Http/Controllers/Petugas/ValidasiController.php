<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;

class ValidasiController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('user','buku')
                        ->where('status','menunggu')
                        ->latest()
                        ->get();
        return view('petugas.validasi.index', compact('peminjaman'));
    }

    // public function detail($id)
    // {
    //     $buku = Buku::findOrFail($id);
    //     return view('petugas.validasi.detail', compact('buku'));
    // }

    public function setujui($id)
    {
        try {
            $p = Peminjaman::findOrFail($id);
            $p->status = 'dipinjam';
            $p->save();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function tolak($id)
    {
        try {
            $p = Peminjaman::findOrFail($id);
            $p->status = 'ditolak';
            $p->save();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}