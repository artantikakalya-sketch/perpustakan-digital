@extends('layouts.admin')

@section('content')

<div class="mt-6">

    {{-- NOTIF SUKSES --}}
    @if(session('success'))
    <div id="notif"
         class="fixed top-6 left-1/2 -translate-x-1/2 bg-white px-8 py-3 rounded-full shadow-xl font-semibold text-[#493129] z-50">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(()=>{
            document.getElementById('notif').remove();
        },2000);
    </script>
    @endif


    <!-- JUDUL -->
    <h1 class="text-2xl font-bold text-[#493129]">Data Buku</h1>
    <p class="text-[#7a6a5f] mb-6">Kelola Data Buku BooksHub</p>

    <!-- TOMBOL TAMBAH -->
    <a href="{{ route('admin.buku.create') }}"
       class="inline-flex items-center gap-2 bg-gray-200 px-4 py-2 rounded shadow hover:bg-gray-300 mb-6">
        <span class="text-xl">＋</span> Tambah Buku
    </a>

    

    <!-- TABLE -->
    <div class="bg-white rounded-xl overflow-hidden shadow">

        <!-- HEADER -->
        <div class="bg-yellow-300 px-6 py-3">
            <div class="grid grid-cols-[50px_90px_180px_150px_150px_120px_1fr_80px_80px_100px] font-semibold text-[#493129]">
                <div>No</div>
                <div>Cover</div>
                <div>Judul</div>
                <div>Pengarang</div>
                <div>Penerbit</div>
                <div>Kategori</div>
                <div>Deskripsi</div>
                <div>Tahun</div>
                <div>Stok</div>
                <div class="text-center">Aksi</div>
            </div>
        </div>

        <!-- DATA -->
        <div class="divide-y">

            @foreach($buku as $b)
            <div class="grid grid-cols-[50px_90px_180px_150px_150px_120px_1fr_80px_80px_100px] px-6 py-4 items-center bg-[#f3f3f3]">

                <div>{{ $loop->iteration }}</div>

                <!-- COVER -->
                <div>
                    <img src="{{ asset('storage/'.$b->cover) }}"
                         class="w-14 h-20 object-cover rounded shadow">
                </div>

                <!-- JUDUL -->
                <div class="font-semibold">{{ $b->judul }}</div>

                <div>{{ $b->pengarang }}</div>
                <div>{{ $b->penerbit }}</div>
                <div>
    @foreach($b->kategoris as $k)
        <span class="bg-gray-200 px-2 py-1 rounded text-sm">
            {{ $k->nama }}
        </span>
    @endforeach
</div>

                <!-- DESKRIPSI -->
                <div class="line-clamp-2 text-sm text-gray-600">
                    {{ $b->deskripsi }}
                </div>

                <div>{{ $b->tahun }}</div>
                <div class="font-semibold">{{ $b->stok }}</div>

                <!-- AKSI -->
                <div class="flex justify-center gap-4 text-lg">

                    <!-- EDIT -->
                    <a href="{{ route('admin.buku.edit',$b->id) }}"
                       class="hover:scale-125 transition">
                        ✏️
                    </a>

                    <!-- DELETE -->
                    <form action="{{ route('admin.buku.delete',$b->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="hover:scale-125 transition">
                            🗑️
                        </button>
                    </form>

                </div>

            </div>
            @endforeach

        </div>

    </div>

</div>

@endsection