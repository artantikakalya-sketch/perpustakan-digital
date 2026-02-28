<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = User::where('role','petugas')->latest()->get();
        return view('admin.petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('admin.petugas.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'status' => 'required'
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'petugas',
        'status' => $request->status   // WAJIB INI
    ]);

    return redirect()
        ->route('admin.petugas.index')
        ->with('success','Petugas berhasil ditambahkan 🧑‍💼✨');
}


    public function delete($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success','Petugas dihapus');
    }

    /*
=========================
FORM EDIT
=========================
*/
public function edit($id)
{
    $petugas = User::findOrFail($id);
    return view('admin.petugas.edit', compact('petugas'));
}

/*
=========================
UPDATE DATA
=========================
*/
public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'status' => 'required'
    ]);

    $petugas = User::findOrFail($id);

    $petugas->name = $request->name;
    $petugas->email = $request->email;
    $petugas->status = $request->status;

    // kalau password diisi → update
    if($request->password){
        $petugas->password = Hash::make($request->password);
    }

    $petugas->save();

    return redirect()
        ->route('admin.petugas.index')
        ->with('success','Data petugas berhasil diupdate ✨');
}

}
