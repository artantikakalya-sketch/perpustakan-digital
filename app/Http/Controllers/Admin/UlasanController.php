<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UlasanBuku; // ← INI YANG BENAR

class UlasanController extends Controller
{
    public function index()
    {
        $ulasan = UlasanBuku::with('user','buku')->latest()->get();
        return view('admin.ulasan.index', compact('ulasan'));
    }
}