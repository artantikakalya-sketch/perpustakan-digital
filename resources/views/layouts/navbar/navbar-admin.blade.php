<div class="bg-[#e7d6c6] rounded-full px-8 py-4 flex items-center justify-between shadow mb-8">

    <!-- LEFT -->
    <div class="flex items-center gap-8">

        <!-- LOGO -->
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" class="w-12">
            <span class="font-bold text-lg text-[#493129]">BOOKSHUB</span>
        </div>

        <!-- MENU -->
        <div class="flex gap-6 text-sm">

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard')
                    ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                    : 'text-[#493129]' }}">
                Dashboard
            </a>

            <a href="{{ route('admin.peminjam') }}"
               class="{{ request()->routeIs('admin.peminjam')
                    ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                    : 'text-[#493129]' }}">
                Data Peminjam
            </a>

            <a href="{{ route('admin.petugas.index') }}"
               class="{{ request()->routeIs('admin.petugas.*')
                    ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                    : 'text-[#493129]' }}">
                Data Petugas
            </a>

            <a href="{{ route('admin.buku.index') }}"
               class="{{ request()->routeIs('admin.buku.*')
                    ? 'bg-yellow-300 px-4 py-2 rounded-lg font-semibold'
                    : 'text-[#493129]' }}">
                Data Buku
            </a>

        </div>
    </div>

    <!-- RIGHT -->
    <div class="flex items-center gap-4 text-xl">
        👤
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button>🚪</button>
        </form>
    </div>

</div>
