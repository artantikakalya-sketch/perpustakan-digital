@extends('layouts.petugas')

@section('content')

<div class="mt-6">

    <h1 class="text-2xl font-bold text-[#493129]">Tambah Buku</h1>
    <p class="text-[#7a6a5f] mb-6">Tambah data buku baru</p>

    <div class="bg-white rounded-xl shadow p-8 w-full max-w-3xl">

        <form action="{{ route('petugas.buku.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-2 gap-6">

                <!-- JUDUL -->
                <div class="col-span-2">
                    <label class="block mb-2 font-semibold text-[#493129]">Judul Buku</label>
                    <input type="text" name="judul" required
                        class="w-full border rounded px-3 py-2 bg-gray-100">
                </div>

                <!-- PENULIS -->
                <div>
                    <label class="block mb-2 font-semibold text-[#493129]">Penulis</label>
                    <input type="text" name="pengarang" required
                        class="w-full border rounded px-3 py-2 bg-gray-100">
                </div>

                <!-- PENERBIT -->
                <div>
                    <label class="block mb-2 font-semibold text-[#493129]">Penerbit</label>
                    <input type="text" name="penerbit" required
                        class="w-full border rounded px-3 py-2 bg-gray-100">
                </div>

                <!-- KATEGORI -->
                <div class="col-span-2">
                    <label class="block mb-2 font-semibold text-[#493129]">Kategori</label>
                    <select name="kategori_id" required
                     class="w-full border rounded px-3 py-2 bg-gray-100">
                       <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $k)
                    <option value="{{ $k->id }}">{{ $k->nama }}</option>
                 @endforeach
                 </select>
                </div>

                <!-- TAHUN -->
                <div>
                    <label class="block mb-2 font-semibold text-[#493129]">Tahun Terbit</label>
                    <input type="text" name="tahun" required
                        class="w-full border rounded px-3 py-2 bg-gray-100">
                </div>

                <!-- STOK -->
                <div>
                    <label class="block mb-2 font-semibold text-[#493129]">Stok</label>
                    <input type="number" name="stok" required
                        class="w-full border rounded px-3 py-2 bg-gray-100">
                </div>

                <!-- COVER -->
                <div class="col-span-2">
                    <label class="block mb-2 font-semibold text-[#493129]">Cover Buku</label>
                    <input type="file" name="cover"
                        class="w-full border rounded px-3 py-2 bg-gray-100">
                </div>

                <!-- DESKRIPSI -->
                <div class="col-span-2">
                    <label class="block mb-2 font-semibold text-[#493129]">Deskripsi Buku</label>
                    <textarea name="deskripsi" rows="5"
                        class="w-full border rounded px-3 py-2 bg-gray-100"
                        placeholder="Masukkan deskripsi buku..."></textarea>
                </div>

            </div>

            <button class="mt-6 bg-yellow-300 px-6 py-2 rounded font-semibold hover:bg-yellow-400">
                Simpan Buku
            </button>

        </form>
    </div>

</div>

@endsection