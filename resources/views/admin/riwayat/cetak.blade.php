<!DOCTYPE html>
<html>
<head>
<title>Riwayat Buku</title>
<style>
body { font-family: sans-serif; }
table { width: 100%; border-collapse: collapse; margin-top:20px; }
th, td { border: 1px solid #000; padding: 8px; font-size: 12px; }
th { background: #f2c94c; }
h2 { text-align:center; }
</style>
</head>
<body>

<h2>RIWAYAT BUKU BOOKSHUB</h2>


<table>
<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>Judul</th>
<th>Tgl Pinjam</th>
<th>Tgl Kembali</th>
<th>Status</th>
</tr>
</thead>
<tbody>
@foreach($riwayat as $r)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $r->user->name ?? '-' }}</td>
<td>{{ $r->buku->judul }}</td>
<td>{{ $r->tanggal_pinjam }}</td>
<td>{{ $r->tanggal_kembali }}</td>
<td>{{ $r->status }}</td>
</tr>
@endforeach
</tbody>
</table>

</body>
</html>