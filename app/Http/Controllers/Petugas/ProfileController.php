<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('petugas.profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'password'=>'nullable'
        ]);

        if($request->password){
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success','Profile berhasil diupdate');
    }
}