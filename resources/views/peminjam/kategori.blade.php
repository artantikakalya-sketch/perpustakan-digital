@extends('layouts.app')

@section('content')

<div class="bg-[#f6eadb] min-h-screen pb-32">

    {{-- GRID BUKU --}}
   <div class="mt-12 max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

@foreach($buku as $b)

<div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition duration-300 relative group p-5">

    {{-- BOOKMARK --}}
    <form action="{{ route('user.favorit.tambah',$b->id) }}" 
          method="POST"
          class="absolute top-3 right-3">
        @csrf
        <button class="bg-yellow-400 p-2 rounded-full hover:bg-yellow-500 transition">
            <svg xmlns="http://www.w3.org/2000/svg" 
                 width="18" height="18" 
                 fill="white" 
                 viewBox="0 0 16 16">
              <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.777.416L8 13.101l-5.223 2.815A.5.5 0 0 1 2 15.5zm2-1a1 1 0 0 0-1 1v12.566l4.723-2.482a.5.5 0 0 1 .554 0L13 14.566V2a1 1 0 0 0-1-1z"/>
            </svg>
        </button>
    </form>

    {{-- COVER --}}
    <a href="{{ route('user.kategori.show',$b->id) }}">
        <img src="{{ asset('storage/'.$b->cover) }}"
             class="h-64 w-full object-cover rounded-xl mb-4 hover:scale-105 transition duration-300">
    </a>

    {{-- JUDUL --}}
    <h3 class="font-semibold text-lg text-center">
        {{ $b->judul }}
    </h3>

    {{-- PENULIS --}}
    <p class="text-gray-500 text-sm text-center mb-3">
        {{ $b->pengarang }}
    </p>

    {{-- PINJAM --}}
    <div class="text-center">
        <a href="{{ route('user.pinjam.form',$b->id) }}"
           class="bg-yellow-400 px-6 py-2 rounded-lg font-semibold hover:bg-yellow-500 transition">
           Pinjam
        </a>
    </div>

</div>

@endforeach
</div>

    </div>


    {{-- FOOTER --}}
    <div class="bg-[#a88c7d] mt-20 p-10 grid grid-cols-3 text-sm">
        <div>
            <h4 class="font-bold text-lg mb-2">BooksHub</h4>
            <p>
                BooksHub adalah website perpustakaan umum yang membantu pengguna
                mencari buku dan melihat ketersediaan dengan mudah.
            </p>
        </div>

        <div>
            <h4 class="font-bold mb-2">Help</h4>
            <p>FAQ</p>
            <p>Store Location</p>
            <p>Offers</p>
        </div>

        <div>
            <h4 class="font-bold mb-2">Contact</h4>
            <p>WhatsApp: +62 585-13424-6789</p>
            <p>bookshub@gmail.com</p>
        </div>
    </div>

    <div class="bg-[#5b4035] text-white text-center py-3">
        © 2026 BooksHub — All Rights Reserved
    </div>

</div>

@endsection
