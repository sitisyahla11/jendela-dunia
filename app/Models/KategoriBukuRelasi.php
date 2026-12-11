<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBukuRelasi extends Model
{
    protected $table = 'kategori_buku_relasis';
    protected $fillable = ['buku_id', 'kategori_id'];
}