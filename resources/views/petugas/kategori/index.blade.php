@extends('layouts.petugas')

@section('content')

<div class="mt-6">

<h1 class="text-2xl font-bold text-[#493129]">Data Kategori</h1>
<p class="text-[#7a6a5f] mb-6">Kelola Data Kategori BooksHub</p>

<a href="{{ route('petugas.kategori.create') }}"
   class="inline-flex items-center gap-2 bg-gray-200 px-4 py-2 rounded shadow hover:bg-gray-300">
   <span class="text-xl">＋</span> Tambah Kategori
</a>

<div class="bg-white rounded-2xl overflow-hidden shadow mt-6 max-w-3xl">

<table class="w-full">

    <thead class="bg-yellow-400 text-[#493129]">
        <tr>
            <th class="px-6 py-3 text-left w-20">No</th>
            <th class="px-6 py-3 text-left">Kategori</th>
            <th class="px-6 py-3 text-center w-32">Aksi</th>
        </tr>
    </thead>

    <tbody class="bg-gray-100">

        @forelse($kategori as $k)
        <tr class="border-b">

            <td class="px-6 py-4">
                {{ $loop->iteration }}
            </td>

            <td class="px-6 py-4 font-medium">
                {{ $k->nama }}
            </td>

            <td class="px-6 py-4 text-center">
                <form action="{{ route('petugas.kategori.delete',$k->id) }}" method="POST"
                      onsubmit="return confirm('Yakin hapus kategori ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-500 hover:scale-125 transition text-xl">
                        🗑
                    </button>
                </form>
            </td>

        </tr>
        @empty
        <tr>
            <td colspan="3" class="px-6 py-8 text-center text-gray-400">
                Belum ada kategori.
            </td>
        </tr>
        @endforelse

    </tbody>

</table>

</div>
</div>

{{-- NOTIF FLOATING --}}
@if(session('success'))
<div id="notif" class="fixed top-5 left-1/2 -translate-x-1/2 bg-white px-6 py-3 rounded-full shadow-xl font-bold z-50">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div id="notif-error" class="fixed top-5 left-1/2 -translate-x-1/2 bg-red-100 text-red-700 px-6 py-3 rounded-full shadow-xl font-bold z-50">
    {{ session('error') }}
</div>
@endif

<script>
setTimeout(() => {
    const n = document.getElementById('notif');
    const e = document.getElementById('notif-error');
    if(n) n.remove();
    if(e) e.remove();
}, 3000);
</script>

@endsection