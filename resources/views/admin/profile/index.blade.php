@extends('layouts.admin')

@section('content')

<div class="flex justify-center mt-10">

    <div class="bg-white w-[500px] rounded-2xl shadow-xl p-8">

        <h2 class="text-2xl font-bold text-[#493129] mb-6 text-center">
            Profile Admin
        </h2>

        @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4 text-center">
            {{ session('success') }}
        </div>
        @endif

        <form method="POST" action="{{ route('admin.profile.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-semibold text-[#493129] mb-1">
                    Nama
                </label>
                <input type="text" name="name"
                    value="{{ auth()->user()->name }}"
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-300">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-[#493129] mb-1">
                    Email
                </label>
                <input type="email" name="email"
                    value="{{ auth()->user()->email }}"
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-300">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-[#493129] mb-1">
                    Password Baru (Opsional)
                </label>
                <input type="password" name="password"
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-300">
            </div>

            <button
                class="w-full bg-[#e7d6c6] hover:bg-yellow-300 text-[#493129] font-semibold py-2 rounded-full shadow transition">
                Simpan Perubahan
            </button>

        </form>

    </div>

</div>

@endsection