<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\UlasanBuku;

class UlasanController extends Controller
{
    public function index()
    {
        $ulasan = UlasanBuku::with(['buku','user'])
                        ->latest()
                        ->get();

        return view('petugas.ulasan.index', compact('ulasan'));
    }
}