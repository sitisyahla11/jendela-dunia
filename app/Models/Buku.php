<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'bukus';
    protected $fillable = [
    'judul',
    'penulis',
    'penerbit',
    'tahun_terbit',
    'stok',
    'cover',
    'is_validated',
];

    public function kategoris()
    {
        return $this->belongsToMany(KategoriBuku::class, 'kategori_buku_relasis', 'buku_id', 'kategori_id');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }

    public function ulasans()
    {
        return $this->hasMany(UlasanBuku::class, 'buku_id');
    }
}