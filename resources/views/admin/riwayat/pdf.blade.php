<!DOCTYPE html>
<html>
<head>
<title>Riwayat Buku</title>
<style>
body { font-family: sans-serif; font-size: 12px; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border: 1px solid #000; padding: 8px; }
th { background: #f2c94c; }
h2 { text-align: center; }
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
@foreach($buku as $b)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $b->user->name ?? '-' }}</td>
    <td>{{ $b->buku->judul }}</td>
    <td>{{ $b->tanggal_peminjaman ? \Carbon\Carbon::parse($b->tanggal_peminjaman)->format('d/m/Y') : '-' }}</td>
    <td>{{ $b->tanggal_pengembalian ? \Carbon\Carbon::parse($b->tanggal_pengembalian)->format('d/m/Y') : '-' }}</td>
    <td>{{ ucfirst($b->status) }}</td>
</tr>
@endforeach
</tbody>
</table>

</body>
</html>