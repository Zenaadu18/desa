<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanan'; // Menegaskan nama tabel karena bukan jamak (layanans)

    protected $fillable = [
        'nama_layanan',
        'slug',
        'kategori',
        'deskripsi',
        'persyaratan',
        'alur_proses',
        'icon',
        'is_active'
    ];
}