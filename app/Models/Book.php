<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // INI KUNCINYA! Kalau gak ada 'penerbit' di sini, data gak bakal masuk ke DB
    protected $fillable = [
        'judul', 
        'penulis', 
        'penerbit', 
        'tahun_terbit', 
        'stok'
    ];
}