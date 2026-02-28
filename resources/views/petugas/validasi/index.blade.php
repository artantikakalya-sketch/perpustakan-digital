@extends('layouts.petugas')

@section('content')

<h1 class="text-2xl font-bold text-[#493129] mb-6">Notifikasi Validasi Buku</h1>

<div class="space-y-4">
<p>Total: {{ $peminjaman->count() }}</p>

@foreach($peminjaman as $p)
<div id="card{{ $p->id }}" class="bg-white p-4 rounded-xl shadow flex justify-between items-center">

    <div>
        <div class="font-bold">{{ $p->user->name }}</div>
        <div class="text-sm text-gray-500">
            Meminjam: {{ $p->buku->judul }}
        </div>
    </div>

    <div class="flex gap-2">
        <button onclick="setujui({{ $p->id }})"
            class="bg-green-500 text-white px-4 py-2 rounded-full">
            Setujui
        </button>

        <button onclick="tolak({{ $p->id }})"
            class="bg-red-500 text-white px-4 py-2 rounded-full">
            Tolak
        </button>
    </div>

</div>
@endforeach
</div>

<script>
function setujui(id){
fetch(`/petugas/validasi/setujui/${id}`,{
    method:"POST",
    headers:{
        "X-CSRF-TOKEN":"{{ csrf_token() }}"
    }
})
.then(r=>r.json())
.then(()=>{
    document.getElementById("card"+id).remove();
    notif("Buku disetujui");
});
}

function tolak(id){
fetch(`/petugas/validasi/tolak/${id}`,{
    method:"POST",
    headers:{
        "X-CSRF-TOKEN":"{{ csrf_token() }}"
    }
})
.then(r=>r.json())
.then(()=>{
    document.getElementById("card"+id).remove();
    notif("Buku ditolak");
});
}

function notif(text){
let n = document.createElement("div");
n.innerHTML = text;
n.className="fixed top-5 left-1/2 -translate-x-1/2 bg-white px-6 py-3 rounded-full shadow-xl font-bold";
document.body.appendChild(n);
setTimeout(()=>n.remove(),2000);
}
</script>

@endsection