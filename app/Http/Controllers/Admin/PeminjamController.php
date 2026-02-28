<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class PeminjamController extends Controller
{
    public function index()
    {
        $users = User::where('role','peminjam')->get();
        return view('admin.peminjam.index', compact('users'));
    }

    public function delete($id)
    {
        User::find($id)->delete();
        return back();
    }

    public function tambahFavorit($id)
{
    Favorit::firstOrCreate([
        'user_id' => Auth::id(),
        'buku_id' => $id
    ]);

    return redirect()->back()->with('success', 'Ditambahkan ke koleksi');
}

}
