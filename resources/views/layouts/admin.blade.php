<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - BookHub</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-[#f6eadb]">

<div class="p-8">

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
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard')
                        ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                        : 'text-[#493129]' }}">
                    Dashboard
                </a>

                <!-- 🔥 DATA PEMINJAM -->
                <a href="{{ route('admin.peminjam') }}"
                   class="{{ request()->routeIs('admin.peminjam')
                        ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                        : 'text-[#493129]' }}">
                    Data Peminjam
                </a>

                <!-- PETUGAS -->
                <a href="{{ route('admin.petugas.index') }}"
                   class="{{ request()->routeIs('admin.petugas.*')
                        ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                        : 'text-[#493129]' }}">
                    Data Petugas
                </a>

                <!-- PETUGAS -->
                <a href="{{ route('admin.buku.index') }}"
                   class="{{ request()->routeIs('admin.buku.index*')
                        ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                        : 'text-[#493129]' }}">
                    Data Buku
                </a>

                 <!-- KATEGORI -->
                <a href="{{ route('admin.kategori.index') }}"
                   class="{{ request()->routeIs('admin.kategori.index*')
                        ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                        : 'text-[#493129]' }}">
                    Data Kategori
                </a>

                 <!-- Validasi -->
                <a href="{{ route('admin.validasi.index') }}"
                   class="{{ request()->routeIs('admin.validasi.index*')
                        ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                        : 'text-[#493129]' }}">
                    Validasi
                </a>

                <!-- Riwayat -->
                <a href="{{ route('admin.riwayat.index') }}"
                   class="{{ request()->routeIs('admin.riwayat.index*')
                        ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                        : 'text-[#493129]' }}">
                    Riwayat
                </a>

                 <!-- Ulasan -->
                <a href="{{ route('admin.ulasan.index') }}"
                   class="{{ request()->routeIs('admin.ulasan.index*')
                        ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                        : 'text-[#493129]' }}">
                    Ulasan
                </a>
            

            


            </div>
        </div>

        <!-- KANAN -->
        <div class="flex items-center gap-4 text-xl">

    <!-- PROFILE -->
    <a href="{{ route('admin.profile.index') }}"
       class="hover:scale-110 transition cursor-pointer">
        👤
    </a>

    <!-- LOGOUT -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="hover:scale-110 transition">
            🚪
        </button>
    </form>

</div>
    </div>

    @yield('content')

</div>

</body>
</html>
