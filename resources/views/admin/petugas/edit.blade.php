@extends('layouts.admin')

@section('content')

<div class="mt-6">

    <h1 class="text-2xl font-bold text-[#493129] mb-4">
        Edit Petugas
    </h1>

    <div class="bg-white rounded-xl p-8 w-full max-w-md shadow">

        <form action="{{ route('admin.petugas.update',$petugas->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-4">

                <input type="text" name="name"
                    value="{{ $petugas->name }}"
                    class="w-full bg-gray-100 px-4 py-2 rounded"
                    required>

                <input type="email" name="email"
                    value="{{ $petugas->email }}"
                    class="w-full bg-gray-100 px-4 py-2 rounded"
                    required>

                <input type="password" name="password"
                    placeholder="Password baru (opsional)"
                    class="w-full bg-gray-100 px-4 py-2 rounded">

                <select name="status"
                    class="w-full bg-[#8b5c7a] text-white px-4 py-2 rounded">

                    <option value="1" {{ $petugas->status == 1 ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0" {{ $petugas->status == 0 ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>

                </select>

            </div>

            <div class="flex justify-end gap-3 mt-6">

                <a href="{{ route('admin.petugas.index') }}"
                   class="bg-red-300 px-6 py-2 rounded-full">
                   Cancel
                </a>

                <button type="submit"
                    class="bg-yellow-400 px-6 py-2 rounded-full font-semibold">
                    Update
                </button>

            </div>

        </form>
    </div>

</div>

@endsection
