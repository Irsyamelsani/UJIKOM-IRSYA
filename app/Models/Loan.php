<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    // Nama kolom ini harus sama persis dengan yang ada di migration dan view
    protected $fillable = ['peminjam', 'buku', 'tgl_pinjam', 'status'];
}