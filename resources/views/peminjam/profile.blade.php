@extends('layouts.app')

@section('content')

<div class="bg-gradient-to-b from-[#f6eadb] to-[#efe1cf] min-h-screen py-16">

<div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-lg p-10">

{{-- NOTIF --}}
@if(session('success'))
<div class="mb-6 bg-green-500 text-white px-4 py-2 rounded">
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-3 gap-10">

{{-- PROFILE INFO --}}
<div class="col-span-1 text-center border-r pr-6">

    <div class="w-28 h-28 bg-purple-200 rounded-full mx-auto flex items-center justify-center text-3xl font-bold text-purple-700">
        {{ strtoupper(substr($user->name,0,1)) }}
    </div>

    <h2 class="mt-4 text-xl font-semibold">{{ $user->name }}</h2>
    <p class="text-gray-500">{{ $user->email }}</p>

    <div class="mt-6 space-y-3 text-sm">
        <div class="bg-gray-100 p-3 rounded-lg">
            📚 Koleksi: <strong>{{ $totalKoleksi }}</strong>
        </div>

        <div class="bg-gray-100 p-3 rounded-lg">
            📖 Total Pinjam: <strong>{{ $totalPinjam }}</strong>
        </div>
    </div>

</div>


{{-- EDIT FORM --}}
<div class="col-span-2">

<h3 class="text-lg font-semibold mb-6">Edit Profile</h3>

<form action="{{ route('user.profile.update') }}" method="POST" class="space-y-5">
@csrf
@method('PUT')

<div>
    <label class="text-sm">Nama</label>
    <input type="text" name="name" value="{{ $user->name }}"
        class="w-full mt-1 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-300 outline-none">
</div>

<div>
    <label class="text-sm">Email</label>
    <input type="email" name="email" value="{{ $user->email }}"
        class="w-full mt-1 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-300 outline-none">
</div>

<div>
    <label class="text-sm">Password Baru (Opsional)</label>
    <input type="password" name="password"
        class="w-full mt-1 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-300 outline-none">
</div>

<button class="mt-4 bg-purple-500 text-white px-6 py-2 rounded-lg hover:bg-purple-600 transition">
    Simpan Perubahan
</button>

</form>

</div>

</div>
</div>
</div>

@endsection