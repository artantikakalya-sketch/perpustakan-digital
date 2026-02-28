@extends('layouts.admin')

@section('content')

<div class="mt-6">

    <!-- TABLE -->
    <div class="bg-white rounded-xl overflow-hidden shadow">

        <!-- HEADER TABLE -->
        <div class="bg-yellow-300 px-6 py-3">
            <div class="grid grid-cols-5 font-semibold text-[#493129]">
                <div>ID</div>
                <div>Nama</div>
                <div>Email</div>
                <div>Role</div>
                <div class="text-center">Aksi</div>
            </div>
        </div>

        <!-- LIST DATA -->
        <div class="divide-y">

            @foreach($users as $u)
            <div class="grid grid-cols-5 px-6 py-4 items-center bg-[#f3f3f3]">

                <div>{{ $loop->iteration }}.</div>

                <div class="font-medium">
                    {{ $u->name }}
                </div>

                <div>
                    {{ $u->email }}
                </div>

                <div>
                    <span class="bg-red-300 text-[#493129] px-3 py-1 rounded-full text-sm">
                        Peminjam
                    </span>
                </div>

                <div class="text-center">
                    <form action="{{ route('admin.peminjam.delete',$u->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-xl hover:text-red-600">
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
