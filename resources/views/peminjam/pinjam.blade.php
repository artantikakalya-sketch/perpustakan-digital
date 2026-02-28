@extends('layouts.app')

@section('content')

<div class="bg-[#f6eadb] min-h-screen flex items-center justify-center">

    <div class="bg-[#d98f8f] w-full max-w-xl rounded-xl p-10 shadow-lg">

        <h2 class="text-2xl font-bold text-center mb-8">
            Form Peminjaman
        </h2>

        <form action="{{ route('user.pinjam.store',$buku->id) }}" method="POST">
            @csrf

            {{-- NAMA --}}
            <div class="mb-5">
                <label class="block mb-2 font-semibold">Nama</label>
                <input type="text"
                       value="{{ auth()->user()->name }}"
                       readonly
                       class="w-full px-4 py-2 rounded-lg bg-gray-200 cursor-not-allowed">
            </div>

            {{-- JUDUL BUKU --}}
            <div class="mb-5">
                <label class="block mb-2 font-semibold">Judul Buku</label>
                <input type="text"
                       value="{{ $buku->judul }}"
                       readonly
                       class="w-full px-4 py-2 rounded-lg bg-gray-200 cursor-not-allowed">
            </div>

            {{-- TANGGAL PINJAM --}}
            <div class="mb-5">
                <label class="block mb-2 font-semibold">Tanggal Peminjaman</label>
                <input type="date"
                       name="tgl_pinjam"
                       required
                       class="w-full px-4 py-2 rounded-lg bg-white">
            </div>

            {{-- TANGGAL PENGEMBALIAN --}}
            <div class="mb-8">
                <label class="block mb-2 font-semibold">Tanggal Pengembalian</label>
                <input type="date"
                       name="tgl_kembali"
                       required
                       class="w-full px-4 py-2 rounded-lg bg-white">
            </div>

            {{-- BUTTON --}}
            <div class="flex justify-end gap-4">
                <a href="{{ route('user.kategori') }}"
                   class="px-6 py-2 bg-gray-300 rounded-full hover:bg-gray-400">
                    Cancel
                </a>

                <button type="submit"
                        class="px-6 py-2 bg-yellow-400 rounded-full hover:bg-yellow-500 font-semibold">
                    Confirm
                </button>
            </div>

        </form>

    </div>

</div>

@endsection