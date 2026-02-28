<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

    class Buku extends Model
{
    protected $table = 'bukus';

    protected $fillable = [
        'judul',
        'pengarang',
        'penerbit',
        'tahun',
        'stok',
        'cover',
        'deskripsi'
    ];

    // 🔥 RELASI WAJIB
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function ulasanbukus()
    {
        return $this->hasMany(UlasanBuku::class);
    }

    public function koleksipribadis()
    {
        return $this->hasMany(KoleksiPribadi::class);
    }

    public function kategoris()
{
    return $this->belongsToMany(
        \App\Models\KategoriBuku::class,
        'kategori_buku_relasi', // WAJIB PAKAI UNDERSCORE
        'buku_id',
        'kategori_id'
    );
}
}
