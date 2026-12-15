<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';
    protected $fillable = ['gambar', 'nama_event', 'jenis_olahraga', 'lokasi', 'tanggal', 'deskripsi'];

    protected $casts = ['tanggal' => 'date'];
}
