@extends('layouts.app')

@section('content')

<div class="bg-[#f6eadb] min-h-screen px-20 py-10">

    <h2 class="text-2xl font-bold mb-8">Riwayat Peminjaman</h2>

    <div class="space-y-6">

        @foreach($data as $d)
        <div class="bg-white rounded-xl shadow p-6 flex items-center justify-between">

            {{-- KIRI --}}
            <div class="flex items-center gap-6">

                {{-- COVER --}}
                <img src="{{ asset('storage/'.$d->buku->cover) }}"
                     class="w-20 h-28 object-cover rounded shadow">

                {{-- INFO --}}
                <div>
                    <h3 class="font-bold text-lg">
                        {{ $d->buku->judul }}
                    </h3>

                    <p class="text-gray-600 text-sm">
                        {{ $d->buku->pengarang }}
                    </p>

                    <p class="mt-2">
                        Status:
                        <span class="px-3 py-1 rounded-full text-white
                        @if($d->status=='dipinjam') bg-yellow-500
                        @elseif($d->status=='menunggu') bg-gray-500
                        @elseif($d->status=='ditolak') bg-red-500
                        @elseif($d->status=='dikembalikan') bg-green-600
                        @endif">
                            {{ $d->status }}
                        </span>
                    </p>
                </div>
            </div>

            {{-- KANAN BUTTON --}}
            <div class="flex gap-3">

                {{-- kalau masih dipinjam --}}
                @if($d->status=='dipinjam' || $d->status=='dipinjam')
                <form method="POST" action="{{ route('user.kembalikan',$d->id) }}">
                    @csrf
                    <button class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-full">
                        Kembalikan
                    </button>
                </form>
                @endif

                {{-- kalau sudah kembali --}}
                @if($d->status=='dikembalikan')
                <a href="{{ route('user.rating.form',$d->id) }}"
                   class="bg-purple-500 hover:bg-purple-600 text-white px-5 py-2 rounded-full">
                    Beri Rating
                </a>
                @endif

            </div>

        </div>
        @endforeach

    </div>

</div>

@endsection