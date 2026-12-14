<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';
    protected $fillable = [
        'nama_layanan', 
        'slug', 
        'deskripsi', 
        'persyaratan'
    ];
    protected $casts = ['persyaratan' => 'array'];

    public function daftar_pengajuan() {
        return $this->hasMany(Pengajuan::class, 'layanan_id');
    }
}
