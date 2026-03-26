<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TitikLayanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_tempat',
        'jenis',
        'alamat',
        'jam_operasional',
        'map_url'
    ];
}