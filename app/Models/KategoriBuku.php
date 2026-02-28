<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriBuku extends Model
{
    protected $table = 'kategoribukus'; // ← WAJIB sesuai nama tabel

    protected $fillable = ['nama'];

    //
   public function bukus()
{
    return $this->belongsToMany(
        \App\Models\Buku::class,
        'kategori_buku_relasi', // HARUS SAMA
        'kategori_id',
        'buku_id'
    );

    }
}
