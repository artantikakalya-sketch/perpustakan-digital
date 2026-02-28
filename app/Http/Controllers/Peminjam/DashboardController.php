<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Buku;

class DashboardController extends Controller
{
    public function index()
{
    // Ambil hanya 3 buku terbaru untuk Best Seller
    $bestSeller = \App\Models\Buku::latest()->take(3)->get();

    return view('peminjam.dashboard', compact('bestSeller'));
}
}
