<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;
    
    // Izin kolom yang boleh diisi
    protected $fillable = ['nama', 'email', 'alamat'];
}