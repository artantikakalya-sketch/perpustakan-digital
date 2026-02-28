<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $totalPeminjam = User::where('role','peminjam')->count();
        $totalBuku = Buku::count();
        $dipinjam = Peminjaman::where('status','dipinjam')->count();
        $terlambat = Peminjaman::where('status','terlambat')->count();

        $aktivitas = Peminjaman::with(['user','buku'])
                        ->latest()
                        ->take(5)
                        ->get();

        $bukuPopuler = Buku::whereIn('judul', [
        'Dia Angkasa',
        'Asavella',
        'Di Tanah Lada'
    ])
    ->take(3)
    ->get();

        return view('petugas.dashboard', compact(
            'totalPeminjam',
            'totalBuku',
            'dipinjam',
            'terlambat',
            'aktivitas',
            'bukuPopuler'
        ));
    }

    public function peminjam()
    {
        $peminjam = User::where('role','peminjam')->get();
        return view('petugas.peminjam.index', compact('peminjam'));
    }

    public function hapusPeminjam($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success','Peminjam dihapus');
    }
}