@extends('layouts.petugas')

@section('content')

<div class="bg-[#f6eadb] min-h-screen p-8">

    <!-- CARD ATAS -->
    <div class="bg-[#9b748c] rounded-2xl p-8 shadow mb-8">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

            <!-- TOTAL PEMINJAM -->
            <div class="bg-white rounded-xl p-6 shadow text-center">
                <div class="text-3xl mb-2">👥</div>
                <h3 class="text-3xl font-bold">
                    {{ $totalPeminjam }}
                </h3>
                <p class="text-sm text-gray-500">Total Peminjam</p>
            </div>

            <!-- TOTAL BUKU -->
            <div class="bg-white rounded-xl p-6 shadow text-center">
                <div class="text-3xl mb-2">📚</div>
                <h3 class="text-3xl font-bold">
                    {{ $totalBuku }}
                </h3>
                <p class="text-sm text-gray-500">Total Buku</p>
            </div>

            <!-- SEDANG DIPINJAM -->
            <div class="bg-white rounded-xl p-6 shadow text-center">
                <div class="text-3xl mb-2">✔</div>
                <h3 class="text-3xl font-bold">
                    {{ $dipinjam }}
                </h3>
                <p class="text-sm text-gray-500">Sedang Dipinjam</p>
            </div>

            <!-- TERLAMBAT -->
            <div class="bg-white rounded-xl p-6 shadow text-center">
                <div class="text-3xl mb-2">⚠</div>
                <h3 class="text-3xl font-bold">
                    {{ $terlambat }}
                </h3>
                <p class="text-sm text-gray-500">Terlambat</p>
            </div>

        </div>
    </div>


    <!-- BAWAH -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <!-- KEGIATAN TERBARU -->
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-semibold mb-4">Kegiatan Terbaru</h2>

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

        <!-- BUKU POPULER -->
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-semibold mb-4">Buku Terpopuler</h2>

            <div class="space-y-4 text-sm">

                @forelse($bukuPopuler as $buku)
                    <div>
                        <p class="font-medium">
                            {{ $loop->iteration }}. {{ $buku->judul }}
                        </p>
                        <p class="text-xs text-gray-400">
                            {{ $buku->penulis }}
                        </p>
                        <div class="text-yellow-400">★★★★★</div>
                    </div>
                @empty
                    <p class="text-gray-400">Belum ada data</p>
                @endforelse

            </div>
        </div>

    </div>

</div>
@endsection