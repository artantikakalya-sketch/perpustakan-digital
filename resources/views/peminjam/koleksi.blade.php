@extends('layouts.app')

@section('content')

<div class="bg-gradient-to-b from-[#f6eadb] to-[#efe1cf] min-h-screen pb-24">

{{-- NOTIF TENGAH --}}
@if(session('success'))
<div id="alert"
     class="fixed top-6 left-1/2 -translate-x-1/2 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
    {{ session('success') }}
</div>

<script>
setTimeout(()=>{
    document.getElementById('alert')?.remove()
},2500)
</script>
@endif


<div class="mt-14 mx-12 grid grid-cols-4 gap-10">

{{-- KOSONG --}}
@if($koleksi->isEmpty())
<p class="col-span-4 text-center text-gray-500 text-lg mt-20">
Belum ada buku di koleksi kamu 📚
</p>
@endif


@foreach($koleksi as $k)

<div class="bg-white rounded-2xl p-5 shadow-md hover:shadow-xl transition duration-300 relative group">

    {{-- TOMBOL HAPUS --}}
    <form action="{{ route('user.favorit.hapus', $k->buku->id) }}" 
          method="POST"
          class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition">
        @csrf
        @method('DELETE')

        <button type="submit"
            onclick="return confirm('Hapus dari koleksi?')"
            class="bg-red-500 text-white w-7 h-7 rounded-full flex items-center justify-center hover:bg-red-600">
            ✕
        </button>
    </form>


    {{-- COVER --}}
  <a href="{{ route('user.buku.detail',$k->buku->id) }}">
    <img src="{{ asset('storage/'.$k->buku->cover) }}"
         class="h-64 w-full object-cover rounded-lg hover:scale-105 transition duration-300 cursor-pointer">
</a>

    {{-- JUDUL --}}
    <h3 class="font-semibold text-lg">
        {{ $k->buku->judul }}
    </h3>


    {{-- PENULIS --}}
    <p class="text-gray-500 text-sm">
        {{ $k->buku->pengarang }}
    </p>


    {{-- BUTTON PINJAM --}}
    <a href="{{ route('user.pinjam.form',$k->buku->id) }}"
       class="mt-4 inline-block bg-yellow-400 px-5 py-2 rounded-lg hover:bg-yellow-500 transition font-semibold">
       Pinjam
    </a>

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