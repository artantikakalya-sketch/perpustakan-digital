<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class PeminjamanAdminController extends Controller
{
    // LIST VALIDASI
    public function index()
    {
        $data = Peminjaman::where('status','menunggu')->latest()->get();
        return view('admin.peminjaman.validasi', compact('data'));
    }

    // SETUJUI
public function setujui($id)
{
    $pinjam = \App\Models\Peminjaman::findOrFail($id);

    // status setelah disetujui harus sama dengan yang dibaca user
    $pinjam->status = 'dipinjam';
    $pinjam->save();

    return back()->with('success','Peminjaman disetujui');
}

    // TOLAK
    public function tolak($id)
    {
        $p = Peminjaman::findOrFail($id);
        $p->status = 'ditolak';
        $p->save();

        return back()->with('success','Peminjaman ditolak');
    }

    public function store(Request $request)
{
    Peminjaman::create([
        'user_id' => auth()->id(),
        'buku_id' => $request->buku_id,
        'tanggal_pinjam' => now(),
        'status' => 'pending'
    ]);

    return back()->with('success','Pengajuan berhasil dikirim');
}

}