@extends('layouts.petugas')

@section('content')

<div class="mt-6">

@if(session('success'))
<div id="notif"
     class="fixed top-6 left-1/2 -translate-x-1/2 bg-white px-8 py-3 rounded-full shadow-xl font-semibold text-[#493129] z-50">
    {{ session('success') }}
</div>

<script>
setTimeout(()=>{ document.getElementById('notif').remove(); },2000);
</script>
@endif

<h1 class="text-2xl font-bold text-[#493129]">Tambah Data Kategori</h1>
<p class="text-[#7a6a5f] mb-6">Tambah Data Kategori</p>

<div class="bg-white rounded-xl shadow p-8 w-[420px] mt-6">

<form action="{{ route('petugas.kategori.store') }}" method="POST">
@csrf

<label class="block mb-2 font-semibold text-[#493129]">Kategori</label>
<input type="text" name="nama_kategori"
    class="w-full bg-[#8b5c7a] text-white px-4 py-2 rounded mb-6"
    required>

<div class="flex justify-end gap-3">
    <a href="{{ route('petugas.kategori.index') }}"
       class="bg-red-300 px-6 py-2 rounded-full">
       Cancel
    </a>

    <button class="bg-yellow-400 px-6 py-2 rounded-full font-semibold">
        Confirm
    </button>
</div>

</form>
</div>
</div>
@endsection