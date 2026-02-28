@extends('layouts.petugas')

@section('content')

<div class="flex justify-center mt-10">

<div class="w-full max-w-4xl bg-[#e9e9e9] rounded-xl p-10 shadow relative">

    <a href="{{ route('petugas.dashboard') }}" class="absolute left-0 -top-10 text-[#493129]">
        ← Kembali
    </a>

    <h2 class="text-center text-xl font-semibold mb-8">My Profile</h2>

    @if(session('success'))
    <div class="bg-green-200 text-green-800 px-4 py-2 rounded mb-4 text-center">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('petugas.profile.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="flex gap-10">

        <!-- FOTO -->
        <div class="flex flex-col items-center gap-3">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                 class="w-32 h-32 rounded-full">

            <span class="text-sm text-gray-600">Edit</span>
        </div>

        <!-- FORM -->
        <div class="grid grid-cols-2 gap-4 flex-1">

            <div>
                <label class="text-sm">Nama</label>
                <input type="text" name="name"
                    value="{{ auth()->user()->name }}"
                    class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="text-sm">Email</label>
                <input type="email" name="email"
                    value="{{ auth()->user()->email }}"
                    class="w-full border rounded px-3 py-2">
            </div>

            <div class="col-span-2">
                <label class="text-sm">Password Baru</label>
                <input type="password" name="password"
                    placeholder="Kosongkan jika tidak ganti"
                    class="w-full border rounded px-3 py-2">
            </div>

            <div class="col-span-2 mt-4">
                <button class="bg-yellow-400 px-6 py-2 rounded font-semibold">
                    Simpan
                </button>
            </div>

        </div>

    </div>
    </form>

</div>
</div>

@endsection