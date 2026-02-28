<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\KoleksiPribadi;
use App\Models\Peminjaman;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalKoleksi = KoleksiPribadi::where('user_id',$user->id)->count();
        $totalPinjam = Peminjaman::where('user_id',$user->id)->count();

        return view('peminjam.profile', compact('user','totalKoleksi','totalPinjam'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'nullable|min:6'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if($request->password){
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success','Profile berhasil diperbarui');
    }
}