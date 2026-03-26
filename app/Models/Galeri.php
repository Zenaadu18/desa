<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    // Tambahkan baris di bawah ini
    protected $fillable = [
        'judul',
        'foto',
    ];
}