@extends('layouts.petugas')

@section('content')

<div class="bg-[#e7d6c6] min-h-screen p-10">

<div class="flex justify-center">
<div class="bg-white rounded-xl p-10 w-[600px]">

<h2 class="text-xl font-semibold mb-6 text-center">Edit Profile</h2>

<form action="{{ route('petugas.profile.update') }}" method="POST">
@csrf
@method('PUT')

<label>Nama</label>
<input type="text" name="name" value="{{ $user->name }}"
       class="w-full border px-3 py-2 mb-4">

<label>Email</label>
<input type="email" name="email" value="{{ $user->email }}"
       class="w-full border px-3 py-2 mb-4">

<label>Password Baru</label>
<input type="password" name="password"
       class="w-full border px-3 py-2 mb-4">

<button class="bg-yellow-400 px-6 py-2 rounded">Update</button>

</form>
</div>
</div>
</div>

@endsection