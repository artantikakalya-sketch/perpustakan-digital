@extends('layouts.admin')

@section('content')

<div class="mt-6">

    {{-- NOTIF --}}
   @if(session('success'))
<div id="notif"
     class="fixed top-6 left-1/2 -translate-x-1/2 bg-white px-8 py-3 rounded-full shadow-xl font-semibold text-[#493129] z-50 transition">
    {{ session('success') }}
</div>

<script>
    setTimeout(() => {
        const notif = document.getElementById('notif');
        if(notif){
            notif.style.opacity = '0';
            notif.style.transform = 'translate(-50%, -20px)';
            setTimeout(()=> notif.remove(), 500);
        }
    }, 2500); // 2.5 detik hilang
</script>
@endif



    <!-- JUDUL -->
    <h1 class="text-2xl font-bold text-[#493129]">Data Petugas</h1>
    <p class="text-[#7a6a5f] mb-6">Kelola Data Petugas BooksHub</p>

    <!-- TOMBOL TAMBAH -->
    <a href="{{ route('admin.petugas.create') }}"
       class="inline-flex items-center gap-2 bg-gray-200 px-4 py-2 rounded shadow mb-6 hover:bg-gray-300">
        <span class="text-xl">＋</span> Tambah Petugas
    </a>

    <!-- TABLE -->
    <div class="bg-white rounded-xl overflow-hidden shadow">

        <!-- HEADER -->
        <div class="bg-yellow-300 px-6 py-3">
            <div class="grid grid-cols-5 font-semibold text-[#493129]">
                <div>ID</div>
                <div>Nama Petugas</div>
                <div>Email</div>
                <div>Status</div>
                <div class="text-center">Aksi</div>
            </div>
        </div>

        <!-- DATA -->
        @forelse($petugas as $p)
        <div class="grid grid-cols-5 px-6 py-4 items-center border-b">

            <div>{{ $loop->iteration }}</div>

            <div class="font-semibold">
                {{ $p->name }}
            </div>

            <div>
                {{ $p->email }}
            </div>

            <!-- STATUS -->
            <div>
                @if($p->status == 1)
                    <span class="text-green-600 font-bold">Aktif</span>
                @else
                    <span class="text-red-500 font-bold">Tidak Aktif</span>
                @endif
            </div>

            <!-- AKSI -->
            <div class="flex justify-center gap-4 text-lg">

                <a href="{{ route('admin.petugas.edit',$p->id) }}">
                    ✏️
                </a>

                <form action="{{ route('admin.petugas.delete',$p->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button>🗑️</button>
                </form>

            </div>

        </div>
        @empty
        <div class="p-6 text-center text-gray-400">
            Belum ada data petugas
        </div>
        @endforelse

    </div>

</div>

@endsection
