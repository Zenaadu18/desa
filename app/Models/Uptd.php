<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Uptd extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_uptd',
        'wilayah',
        'kepala_uptd',
        'alamat',
        'kontak',
        'foto_struktur'
    ];
}