@extends('layouts.admin')

@section('content')

<div class="bg-[#f6eadb] min-h-screen p-8">

    <!-- CARD UNGU -->
    <div class="bg-[#9b748c] rounded-2xl p-8 shadow mb-8">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

            <!-- CARD -->
            <div class="bg-white rounded-xl p-6 shadow text-center">
                <div class="text-3xl mb-2">👥</div>
               <h3 class="text-3xl font-bold">
               {{ $totalUser }}
               </h3>
            <p class="text-sm text-gray-500">Data Pengguna</p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow text-center">
                <div class="text-3xl mb-2">📚</div>
               <h3 class="text-3xl font-bold">
               {{ $totalBuku }}
               </h3>
            <p class="text-sm text-gray-500">Total Buku</p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow text-center">
                <div class="text-3xl mb-2">✔</div>
                <h3 class="text-3xl font-bold">
                {{ $dipinjam }}
                </h3>
            <p class="text-sm text-gray-500">Sedang Dipinjam</p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow text-center">
                <div class="text-3xl mb-2">⚠</div>
                <h3 class="text-3xl font-bold">
                {{ $terlambat }}
                </h3>
            <p class="text-sm text-gray-500">Terlambat Pengembalian</p>
            </div>

        </div>
    </div>


    <!-- BAWAH -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <!-- KEGIATAN -->
        <div class="bg-white rounded-xl shadow p-6">
        <ul class="text-sm space-y-4">
@forelse($aktivitas as $item)
    <li>
        • {{ $item->user->name }} meminjam "{{ $item->buku->judul }}"
        <br>
        <span class="text-gray-400 text-xs">
            {{ $item->created_at->diffForHumans() }}
        </span>
    </li>
@empty
    <li class="text-gray-400">Belum ada aktivitas</li>
@endforelse
</ul>
        </div>

        
        <!-- POPULER -->
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-semibold mb-4">Buku Terpopuler</h2>

            <div class="space-y-4 text-sm">

                <div>
                    <p class="font-medium">1. Dia Angkasa</p>
                    <p class="text-xs text-gray-400">Nurwind Sari</p>
                    <div class="text-yellow-400">★★★★★</div>
                </div>

                <div>
                    <p class="font-medium">2. Asavella</p>
                    <p class="text-xs text-gray-400">Alfida Nurhidayati</p>
                    <div class="text-yellow-400">★★★★★</div>
                </div>

            </div>
        </div>

    </div>

</div>

@endsection
