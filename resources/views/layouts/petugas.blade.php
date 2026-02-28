<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Petugas - BookHub</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-[#f6eadb]">

<div class="p-8">

    <!-- NAVBAR -->
    <div class="bg-[#e7d6c6] rounded-full px-8 py-4 flex items-center justify-between shadow mb-8">

        <!-- KIRI -->
        <div class="flex items-center gap-8">

            <!-- LOGO -->
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" class="w-12">
                <span class="font-bold text-lg text-[#493129]">BOOKSHUB</span>
            </div>

            <!-- MENU -->
            <div class="flex gap-6 text-sm">

                <!-- DASHBOARD -->
                <a href="{{ route('petugas.dashboard') }}"
                   class="{{ request()->routeIs('petugas.dashboard') 
                        ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                        : 'text-[#493129]' }}">
                    Dashboard
                </a>

                <!-- PEMINJAM -->
               <a href="{{ route('petugas.peminjam') }}"
                class="{{ request()->routeIs('petugas.peminjam*') 
                        ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                        : 'text-[#493129]' }}">
                    Data Peminjam
                </a>

                <!-- BUKU -->
                <a href="{{ route('petugas.buku.index') }}"
                   class="{{ request()->routeIs('petugas.buku.*') 
                        ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                        : 'text-[#493129]' }}">
                    Data Buku
                </a>

                <!-- KATEGORI -->
                <a href="{{ route('petugas.kategori.index') }}"
                   class="{{ request()->routeIs('petugas.kategori.*') 
                        ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                        : 'text-[#493129]' }}">
                    Kategori
                </a>

                <!-- VALIDASI -->
                <a href="{{ route('petugas.validasi.index') }}"
                   class="{{ request()->routeIs('petugas.validasi*') 
                        ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                        : 'text-[#493129]' }}">
                    Validasi
                </a>

                <!-- RIWAYAT -->
                <a href="{{ route('petugas.riwayat.index') }}"
                   class="{{ request()->routeIs('petugas.riwayat.*') 
                        ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                        : 'text-[#493129]' }}">
                    Riwayat
                </a>

                <!-- ULASAN -->
                <a href="{{ route('petugas.ulasan.index') }}"
                   class="{{ request()->routeIs('petugas.ulasan.*') 
                        ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                        : 'text-[#493129]' }}">
                    Ulasan
                </a>

            </div>
        </div>

        <!-- KANAN -->
        <div class="flex items-center gap-4 text-xl">

            <!-- PROFILE -->
            <a href="{{ route('petugas.profile.index') }}" class="hover:scale-110">👤</a>

            <!-- LOGOUT -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="hover:scale-110">🚪</button>
            </form>

        </div>
    </div>

    {{-- ISI HALAMAN --}}
    @yield('content')

</div>

</body>
</html>