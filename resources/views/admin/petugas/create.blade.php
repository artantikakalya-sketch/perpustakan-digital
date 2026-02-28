@extends('layouts.admin')

@section('content')

<div class="mt-6">

    {{-- 🔥 NOTIF SUKSES --}}
    @if(session('success'))
    <div class="flex justify-center mb-6">
        <div class="bg-white px-8 py-3 rounded-full shadow-xl flex items-center gap-2 text-[#493129] font-semibold">
            🧑‍💼✨ Petugas berhasil ditambahkan 🎉
        </div>
    </div>
    @endif


    <h1 class="text-2xl font-bold text-[#493129] mb-4">Tambah Data Petugas</h1>

    <div class="bg-white rounded-xl p-8 w-full max-w-md shadow">

        <form action="{{ route('admin.petugas.store') }}" method="POST">
            @csrf

            <div class="space-y-4">

                <input type="text" name="name" placeholder="Nama Petugas"
                    class="w-full bg-white text-black px-4 py-2 rounded"
                    required>

                <input type="email" name="email" placeholder="Email"
                    class="w-full bg-white text-black px-4 py-2 rounded"
                    required>

                <input type="password" name="password" placeholder="Password"
                    class="w-full bg-white text-black px-4 py-2 rounded"
                    required>

      <select name="status" class="w-full bg-[#8b5c7a] text-white px-4 py-2 rounded">
    <option value="1">Aktif</option>
    <option value="0">Tidak Aktif</option>
</select>




            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('admin.petugas.index') }}"
                   class="bg-red-300 px-6 py-2 rounded-full">
                   Cancel
                </a>

                <button type="submit"
                    class="bg-yellow-400 px-6 py-2 rounded-full font-semibold">
                    Confirm
                </button>
            </div>

        </form>
    </div>

</div>

@endsection
