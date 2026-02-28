<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class ValidasiController extends Controller
{
public function index()
{
    $data = Peminjaman::with('user','buku')
            ->where('status','pending')
            ->latest()
            ->get();

    return view('admin.validasi.index',compact('data'));
}
    public function setuju($id)
    {
        $b = Buku::findOrFail($id);
        $b->status = 'disetujui';
        $b->save();

        return response()->json(['success'=>true]);
    }

    public function tolak($id)
    {
        $b = Buku::findOrFail($id);
        $b->status = 'ditolak';
        $b->save();

        return response()->json(['success'=>true]);
    }
}