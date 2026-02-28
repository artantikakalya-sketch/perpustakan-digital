@extends('layouts.petugas')

@section('content')

<div class="mt-6">

<h1 class="text-2xl font-bold text-[#493129]">Riwayat Buku</h1>
<p class="text-[#7a6a5f] mb-6">Kelola Riwayat Buku BooksHub</p>

<a href="{{ route('petugas.riwayat.pdf') }}"
   class="bg-green-500 text-white px-4 py-2 rounded shadow hover:bg-green-600 mb-4 inline-block">
   Cetak PDF
</a>

<div class="bg-white rounded-xl overflow-hidden shadow">

<!-- HEADER -->
<div class="bg-yellow-300 px-6 py-3">
<div class="grid grid-cols-9 gap-2 font-semibold text-[#493129] text-sm">
<div>No</div>
<div>Nama</div>
<div>Cover</div>
<div>Judul</div>
<div>Tgl Pinjam</div>
<div>Tgl Kembali</div>
<div>Tahun</div>
<div>Stok</div>
<div>Status</div>
</div>
</div>

<div class="divide-y">

@forelse($riwayat as $r)
<div class="grid grid-cols-9 gap-2 px-6 py-4 items-center bg-[#f9f9f9] text-sm">

<div>{{ $loop->iteration }}</div>
<div class="font-medium">{{ $r->user->name ?? '-' }}</div>

<div>
<img src="{{ asset('storage/'.$r->buku->cover) }}"
     class="w-12 h-16 object-cover rounded shadow">
</div>

<div>{{ $r->buku->judul }}</div>

<div>{{ $r->tanggal_peminjaman ? \Carbon\Carbon::parse($r->tanggal_peminjaman)->format('d/m/Y') : '-' }}</div>

<div>{{ $r->tanggal_pengembalian ? \Carbon\Carbon::parse($r->tanggal_pengembalian)->format('d/m/Y') : '-' }}</div>

<div>{{ $r->buku->tahun }}</div>
<div>{{ $r->buku->stok }}</div>

<div>
@if($r->status == 'dipinjam')
<span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">Dipinjam</span>
@elseif($r->status == 'dikembalikan')
<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Dikembalikan</span>
@elseif($r->status == 'ditolak')
<span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">Ditolak</span>
@else
<span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-semibold">{{ ucfirst($r->status) }}</span>
@endif
</div>

</div>
@empty
<div class="px-6 py-8 text-center text-gray-400">
    Belum ada riwayat peminjaman.
</div>
@endforelse

</div>
</div>
</div>

@endsection