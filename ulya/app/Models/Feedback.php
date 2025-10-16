<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika berbeda dari nama Model (di sini: feedback)
    protected $table = 'feedback';

    // Kolom yang dapat diisi secara massal
    protected $fillable = [
        'nama',
        'email',
        'masukan',
    ];
}
