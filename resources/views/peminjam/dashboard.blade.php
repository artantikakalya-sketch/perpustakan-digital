@extends('layouts.app')

@section('content')

<div class="bg-[#f6eadb] min-h-screen">

    {{-- HERO --}}
    <div class="text-center mt-10">
        <h2 class="text-2xl font-bold">WELCOME TO BOOKSHUB</h2>
        <p class="text-gray-600 italic mt-2">
            “Reading gives us someplace to go when we have to stay where we are.”
        </p>
    </div>

    {{-- ABOUT --}}
    <div class="bg-[#cdb7a7] mt-8 mx-10 rounded-xl p-8 grid grid-cols-2 items-center">

        <div>
            <h3 class="text-xl font-bold mb-2">About Us</h3>
            <p>
                BooksHub adalah website perpustakaan umum yang membantu masyarakat menemukan buku,
                melihat ketersediaan, dan mendukung budaya membaca.
                Kami menyediakan akses informasi yang mudah dan koleksi buku terorganisir.
            </p>
        </div>

        <div class="flex justify-center">
            <img src="/images/peminjam.png" class="w-72">
        </div>

    </div>

    {{-- BEST SELLER --}}
    <div class="mt-12 mx-10">
        <h3 class="text-center text-xl font-bold mb-6">BEST SELLER</h3>

     <div class="flex justify-center mt-10">
    <div class="grid grid-cols-3 gap-12 max-w-5xl">
        @foreach($bestSeller as $b)
        <div class="bg-[#efefef] rounded-2xl p-6 shadow text-center">

            <div class="bg-white p-3 rounded-lg shadow mb-4">
                <img src="{{ asset('storage/'.$b->cover) }}"
                     class="w-full h-64 object-cover rounded">
            </div>

            <h3 class="font-semibold text-lg">
                {{ $b->judul }}
            </h3>

            <p class="text-gray-500 text-sm">
                {{ $b->pengarang }}
            </p>

        </div>
        @endforeach
    </div>
</div>

    {{-- FOOTER --}}
    <div class="bg-[#a88c7d] mt-14 p-10 grid grid-cols-3 text-sm">

        <div>
            <h4 class="font-bold text-lg mb-2">BooksHub</h4>
            <p>
                Website perpustakaan umum yang membantu pengguna mencari buku
                dan melihat ketersediaan dengan mudah.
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
