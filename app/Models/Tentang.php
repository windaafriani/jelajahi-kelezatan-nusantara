<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tentang extends Model
{
    protected $table = 'tentangs';

    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
        'gambar_2',
        'visi',
        'visi_gambar',
        'visi_gambar_2',
        'misi',
        'misi_gambar',
    ];
}