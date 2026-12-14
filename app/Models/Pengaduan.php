<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengaduan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_pelapor',
        'no_hp',
        'judul',
        'kategori',
        'tanggal_kejadian',
        'isi_laporan',
        'foto_bukti',
        'status',
    ];
}
