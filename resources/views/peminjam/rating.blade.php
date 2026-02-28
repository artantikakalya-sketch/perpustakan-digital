@extends('layouts.app')

@section('content')

<div class="bg-[#f6eadb] min-h-screen px-10 py-10">

    <h2 class="text-2xl font-bold text-[#493129] mb-6">Beri Rating Buku</h2>

    <!-- CARD INFO BUKU -->
    <div class="bg-white rounded-xl shadow p-6 flex items-center gap-6 mb-8">
        <img src="{{ asset('storage/'.$pinjam->buku->cover) }}"
             class="w-20 h-28 object-cover rounded shadow">
        <div>
            <h3 class="text-lg font-bold text-[#493129]">{{ $pinjam->buku->judul }}</h3>
            <p class="text-gray-500 text-sm">{{ $pinjam->buku->pengarang }}</p>
            <span class="mt-2 inline-block bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full font-semibold">
                Sudah Dikembalikan
            </span>
        </div>
    </div>

    <!-- FORM RATING -->
    <div class="bg-white rounded-xl shadow p-6">

        <form method="POST" action="{{ route('user.rating.store', $pinjam->id) }}">
        @csrf

            <!-- PILIH RATING -->
            <p class="font-semibold text-[#493129] mb-3">Pilih Rating</p>
            <div class="flex gap-3 mb-6">
                @foreach([5,4,3,2,1] as $r)
                <label class="cursor-pointer">
                    <input type="radio" name="rating" value="{{ $r }}" class="hidden peer"
                           {{ $r == 5 ? 'checked' : '' }}>
                    <div class="peer-checked:bg-yellow-400 peer-checked:text-white
                                bg-gray-100 text-gray-600 px-4 py-2 rounded-full
                                font-semibold text-sm transition hover:bg-yellow-300">
                        {{ str_repeat('⭐', $r) }}
                    </div>
                </label>
                @endforeach
            </div>

            <!-- ULASAN -->
            <p class="font-semibold text-[#493129] mb-2">Tulis Ulasan</p>
            <textarea name="ulasan"
                      rows="4"
                      placeholder="Bagaimana pendapatmu tentang buku ini?"
                      class="w-full border border-gray-200 rounded-xl p-4 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 mb-6"></textarea>

            <button class="bg-yellow-400 hover:bg-yellow-500 text-white font-bold px-8 py-3 rounded-full transition">
                Kirim Rating
            </button>

        </form>
    </div>

</div>

@endsection