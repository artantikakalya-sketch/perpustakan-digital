<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class ValidasiPeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('user','buku')
                        ->where('status','menunggu')
                        ->latest()
                        ->get();

         if(auth()->user()->role == 'admin'){
            return view('admin.validasi.index', compact('peminjaman'));
        }

        return view('petugas.validasi.index', compact('peminjaman'));
    }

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