@extends('layouts.admin')

@section('content')

<div class="bg-[#493129]] min-h-screen px-24 py-16">

    {{-- HEADER --}}
    <div class="mb-10">
        <h1 class="text-2xl font-semibold">Tambah Data Kategori</h1>
        <p class="text-gray-700 text-sm mt-1">Tambah Data Petugas</p>
    </div>

    {{-- CARD FORM --}}
    <div class="bg-[#ffffff] w-[620px] rounded-md p-12 shadow-sm">

        <h2 class="text-lg mb-8">Tambah Kategori</h2>

        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf

            {{-- INPUT --}}
            <div class="mb-16">
                <input
                    type="text"
                    name="nama"
                    placeholder="Kategori"
                    required
                    class="w-full bg-[#835a78] text-white px-6 py-3 rounded-sm outline-none placeholder-white text-sm"
                >
            </div>

            {{-- BUTTON --}}
            <div class="flex justify-center gap-6">

                <a href="{{ route('admin.kategori.index') }}"
                   class="bg-[#e6a5a5] px-10 py-2 rounded-full text-sm hover:opacity-90 transition">
                    Cancel
                </a>

                <button type="submit"
                        class="bg-yellow-400 px-10 py-2 rounded-full text-sm hover:bg-yellow-500 transition">
                    Confir
                </button>

            </div>

        </form>

    </div>

</div>

@endsection