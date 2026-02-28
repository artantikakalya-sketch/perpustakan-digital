@extends('layouts.admin')

@section('content')

<div class="p-6">
    <h2 class="text-xl font-bold mb-5">Data Ulasan Buku</h2>

    @forelse($ulasan as $u)
    <div class="bg-white p-4 mb-3 rounded shadow">
        <p class="font-bold">{{ $u->buku->judul ?? '-' }}</p>
        <p class="text-sm text-gray-500">User: {{ $u->user->name ?? '-' }}</p>
        <p>Rating: ⭐ {{ $u->rating }}</p>
        <p class="text-gray-700 mt-1">{{ $u->ulasan }}</p>
    </div>
    @empty
    <p class="text-gray-400">Belum ada ulasan.</p>
    @endforelse

</div>

@endsection