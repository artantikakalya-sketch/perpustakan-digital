@extends('layouts.admin')

@section('content')

<div class="mt-6">

<h1 class="text-2xl font-bold text-[#493129]">Riwayat Buku</h1>
<p class="text-[#7a6a5f] mb-6">Kelola Riwayat Buku BooksHub</p>

<div class="bg-white rounded-xl overflow-hidden shadow">

    <div class="p-4">
        <a href="{{ route('admin.riwayat.pdf') }}"
           class="bg-green-500 text-white px-4 py-2 rounded shadow hover:bg-green-600">
           Cetak PDF
        </a>
    </div>

    <!-- HEADER -->
    <div class="bg-yellow-300 px-6 py-3">
        <div class="grid grid-cols-9 gap-2 font-semibold text-[#493129] text-sm">
            <div>No</div>
            <div>Nama</div>
            <div>Cover</div>
            <div>Judul</div>
            <div>Tanggal Peminjaman</div>
            <div>Tanggal Pengembalian</div>
            <div>Tahun</div>
            <div>Stok</div>
            <div>Status</div>
        </div>
    </div>

    <!-- ROWS -->
    <div class="divide-y">
        @forelse($buku as $b)
        <div class="grid grid-cols-9 gap-2 px-6 py-4 items-center bg-[#f9f9f9] text-sm">

            <div>{{ $loop->iteration }}</div>

            <div class="font-medium">{{ $b->user->name ?? '-' }}</div>

            <div>
                <img src="{{ asset('storage/'.$b->buku->cover) }}"
                     class="w-12 h-16 object-cover rounded shadow">
            </div>

            <div>{{ $b->buku->judul }}</div>

            <div>{{ $b->tanggal_peminjaman ? \Carbon\Carbon::parse($b->tanggal_peminjaman)->format('d/m/Y') : '-' }}</div>

            <div>{{ $b->tanggal_pengembalian ? \Carbon\Carbon::parse($b->tanggal_pengembalian)->format('d/m/Y') : '-' }}</div>

            <div>{{ $b->buku->tahun }}</div>

            <div>{{ $b->buku->stok }}</div>

            <div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold
                @if($b->status=='dipinjam') bg-yellow-100 text-yellow-700
                @elseif($b->status=='dikembalikan') bg-green-100 text-green-700
                @elseif($b->status=='ditolak') bg-red-100 text-red-700
                @else bg-gray-100 text-gray-600
                @endif">
                    {{ ucfirst($b->status) }}
                </span>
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