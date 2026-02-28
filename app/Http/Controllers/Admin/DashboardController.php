<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // TOTAL USER
        $totalUser = User::where('role','peminjam')->count();

        // TOTAL BUKU
        $totalBuku = Buku::count();

        // SEDANG DIPINJAM
        $dipinjam = Peminjaman::where('status','dipinjam')->count();

        // TERLAMBAT
        $terlambat = Peminjaman::where('status','dipinjam')
            ->whereDate('tanggal_pengembalian','<', Carbon::today())
            ->count();

            
  // 🔥 TAMBAHAN (REAL DATA KEGIATAN TERBARU)
    $aktivitas = Peminjaman::with(['user','buku'])
                    ->latest()
                    ->take(5)
                    ->get();

    // 🔥 TAMBAHAN (BUKU TERPOPULER)
    $bukuPopuler = Buku::withCount('peminjaman')
                    ->orderByDesc('peminjaman_count')
                    ->take(5)
                    ->get();

    return view('admin.dashboard', compact(
        'totalUser',
        'totalBuku',
        'dipinjam',
        'terlambat',
        'aktivitas',      // ⬅ tambahin ini
        'bukuPopuler'     // ⬅ tambahin ini
    ));
    }
}
