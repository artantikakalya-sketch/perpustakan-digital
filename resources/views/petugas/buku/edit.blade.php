@extends('layouts.petugas')

@section('content')

<div class="mt-6">

{{-- ERROR VALIDASI --}}
@if ($errors->any())
<div class="bg-red-200 p-3 mb-4 rounded">
    {{ implode('', $errors->all(':message ')) }}
</div>
@endif

{{-- NOTIF --}}
@if(session('success'))
<div id="notif"
     class="fixed top-6 left-1/2 -translate-x-1/2 bg-white px-8 py-3 rounded-full shadow-xl font-semibold text-[#493129] z-50">
    {{ session('success') }}
</div>

<script>
setTimeout(()=>{ document.getElementById('notif').remove(); },2000);
</script>
@endif

<h1 class="text-2xl font-bold text-[#493129]">Edit Data Buku</h1>
<p class="text-[#7a6a5f] mb-6">Edit Data Buku</p>

<div class="bg-white rounded-xl shadow p-8 w-full max-w-4xl">

<form action="{{ route('petugas.buku.update',$buku->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="grid grid-cols-2 gap-8">

    <!-- COVER -->
    <div>
        <img src="{{ asset('storage/'.$buku->cover) }}"
             class="w-48 h-60 object-cover rounded shadow mb-3">

        <input type="file" name="cover"
               class="w-full border rounded px-3 py-2 bg-gray-100">
    </div>

    <!-- FORM -->
    <div class="space-y-4">

        <input type="text" name="judul"
            value="{{ $buku->judul }}"
            placeholder="Judul Buku"
            class="w-full bg-[#8b5c7a] text-white px-4 py-2 rounded">

        <input type="text" name="pengarang"
            value="{{ $buku->pengarang }}"
            placeholder="Penulis"
            class="w-full bg-[#8b5c7a] text-white px-4 py-2 rounded">

        <input type="text" name="penerbit"
            value="{{ $buku->penerbit }}"
            placeholder="Penerbit"
            class="w-full bg-[#8b5c7a] text-white px-4 py-2 rounded">

        <!-- KATEGORI (FIX UTAMA DI SINI) -->
        <select name="kategori_id"
            class="w-full bg-[#8b5c7a] text-white px-4 py-2 rounded">

            @foreach($kategori as $k)
                <option value="{{ $k->id }}"
                {{ $buku->kategoris->first()?->id == $k->id ? 'selected' : '' }}>
                    {{ $k->nama }}
                </option>
            @endforeach

        </select>

        <input type="text" name="tahun"
            value="{{ $buku->tahun }}"
            placeholder="Tahun Terbit"
            class="w-full bg-[#8b5c7a] text-white px-4 py-2 rounded">

        <input type="number" name="stok"
            value="{{ $buku->stok }}"
            placeholder="Stok"
            class="w-full bg-[#8b5c7a] text-white px-4 py-2 rounded">

        <textarea name="deskripsi" rows="5"
            placeholder="Deskripsi buku..."
            class="w-full bg-[#8b5c7a] text-white px-4 py-2 rounded">{{ $buku->deskripsi }}</textarea>

        <div class="flex gap-3 pt-3">
            <a href="{{ route('petugas.buku.index') }}"
               class="bg-red-300 px-6 py-2 rounded-full">
               Cancel
            </a>

            <button type="submit"
                class="bg-yellow-400 px-6 py-2 rounded-full font-semibold">
               Confirm
            </button>
        </div>

    </div>

</div>
</form>
</div>
</div>
@endsection