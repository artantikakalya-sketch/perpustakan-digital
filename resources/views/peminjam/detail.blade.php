@extends('layouts.app')

@section('content')

<div class="bg-[#e8d8c3] min-h-screen py-16">

<a href="{{ route('user.kategori') }}" class="ml-16 text-sm">
← Kembali
</a>

<div class="max-w-5xl mx-auto bg-white rounded-2xl shadow p-10 mt-4">

<div class="grid grid-cols-3 gap-10">

{{-- COVER --}}
<div>
    <img src="{{ asset('storage/'.$buku->cover) }}"
         class="rounded-xl shadow w-full">
</div>


{{-- INFO --}}
<div class="col-span-2">

<h1 class="text-2xl font-bold">
    {{ $buku->judul }}
</h1>

<div class="mt-2">
<span class="bg-purple-200 text-purple-800 px-3 py-1 rounded-full text-sm">
    {{ $buku->kategori }}
</span>
</div>

<p class="mt-3 text-gray-600">
    {{ $buku->pengarang }}
</p>


{{-- BUTTON --}}
<div class="mt-8 flex gap-4">

<form action="{{ route('user.favorit.tambah',$buku->id) }}" method="POST">
@csrf
<button class="bg-purple-500 text-white px-6 py-2 rounded-full hover:bg-purple-600">
Tambah Favorit
</button>
</form>

<a href="{{ route('user.pinjam.form',$buku->id) }}"
   class="bg-yellow-400 px-6 py-2 rounded-full hover:bg-yellow-500">
Pinjam
</a>

</div>

</div>
</div>


{{-- TAB --}}
<div class="mt-10">

<div class="border-b flex gap-8 text-sm font-semibold">
<button onclick="showTab('deskripsi')" class="tab-btn">Deskripsi</button>
<button onclick="showTab('detail')" class="tab-btn">Detail</button>
<button onclick="showTab('ulasan')" class="tab-btn">Ulasan</button>
</div>


{{-- DESKRIPSI --}}
<div id="deskripsi" class="tab-content mt-4">
<p class="text-gray-600 leading-relaxed">
{{ $buku->deskripsi ?? 'Belum ada deskripsi buku.' }}
</p>
</div>


{{-- DETAIL --}}
<div id="detail" class="tab-content mt-4 hidden">
<p>Penerbit: {{ $buku->penerbit ?? '-' }}</p>
<p>Tahun: {{ $buku->tahun ?? '-' }}</p>
<p>Stok: {{ $buku->stok ?? '-' }}</p>
</div>


{{-- ULASAN --}}
<div id="ulasan" class="tab-content mt-4 hidden">
<p class="text-gray-500">Belum ada ulasan.</p>
</div>

</div>

</div>
</div>


<script>
function showTab(tab){
document.querySelectorAll('.tab-content').forEach(e=>e.classList.add('hidden'))
document.getElementById(tab).classList.remove('hidden')
}
</script>

@endsection