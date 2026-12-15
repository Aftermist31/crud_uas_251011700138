<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'beritas';
    protected $fillable = ['gambar', 'judul', 'penulis', 'tanggal', 'isi'];

    protected $casts = ['tanggal' => 'date'];
}
