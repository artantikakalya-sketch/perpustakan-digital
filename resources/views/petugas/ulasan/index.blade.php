@extends('layouts.petugas')

@section('content')

<div class="p-6">

    <h2 class="text-xl font-bold mb-5 text-[#493129]">
        Data Ulasan Buku
    </h2>

    @forelse($ulasan as $u)
    <div class="bg-white p-4 mb-4 rounded-xl shadow border-l-4 border-yellow-400">

        <div class="font-bold text-lg">
            {{ $u->buku->judul }}
        </div>

        <div class="text-sm text-gray-600 mb-2">
    User: {{ $u->user->name ?? '-' }}
</div>

        <div class="mb-2">
            Rating:
            <span class="text-yellow-500 font-semibold">
                ⭐ {{ $u->rating }}
            </span>
        </div>

        <div class="text-gray-700">
            {{ $u->ulasan }}
        </div>

    </div>
    @empty
        <div class="bg-white p-6 rounded shadow text-center text-gray-500">
            Belum ada ulasan.
        </div>
    @endforelse

</div>

@endsection