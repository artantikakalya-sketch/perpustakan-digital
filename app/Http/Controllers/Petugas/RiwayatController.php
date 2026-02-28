<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;

class RiwayatController extends Controller
{
    public function index()
    {
        $riwayat = Peminjaman::with(['user','buku'])
                    ->latest()
                    ->get();

        return view('petugas.riwayat.index', compact('riwayat'));
    }

    public function pdf()
    {
        $riwayat = Peminjaman::with(['user','buku'])
                    ->latest()
                    ->get();

        $pdf = Pdf::loadView('petugas.riwayat.cetak', compact('riwayat'));

        return $pdf->download('riwayat-buku.pdf');
    }
}