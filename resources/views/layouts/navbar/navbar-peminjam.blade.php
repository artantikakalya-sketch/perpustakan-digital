<div class="bg-white rounded-full mx-6 mt-4 px-8 py-4 flex justify-between items-center shadow">

    <div class="flex items-center gap-10">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" class="w-12">
                <span class="font-bold text-lg text-[#493129]">BOOKSHUB</span>
            </div>


        <a href="{{ route('user.dashboard') }}" class="font-semibold">Dashboard</a>
        <a href="{{ route('user.kategori') }}">Kategori Buku</a>
        <a href="{{ route('user.koleksi') }}">Koleksi Pribadi</a>
        <a href="{{ route('user.riwayat') }}">Riwayat Peminjaman</a>
    </div>

    <div class="flex items-center gap-4 text-xl">

    {{-- ICON PROFILE --}}
    <a href="{{ route('user.profile') }}"
       class="w-9 h-9 bg-purple-200 rounded-full flex items-center justify-center 
              text-sm font-bold text-purple-700 hover:scale-110 transition">
        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
    </a>

    {{-- LOGOUT --}}
    <form action="/logout" method="POST">
        @csrf
        <button type="submit"
            class="hover:scale-110 transition">
            🔓
        </button>
    </form>

</div>

</div>
