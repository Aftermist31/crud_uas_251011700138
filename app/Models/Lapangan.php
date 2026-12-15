<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lapangan extends Model
{
    use HasFactory;

    protected $table = 'lapangans';

    protected $primaryKey = 'id_lapangan';

    protected $fillable = [
        'gambar',
        'nama_lapangan',
        'jenis',
        'lokasi',
        'kondisi',
        'deskripsi',
    ];
}
