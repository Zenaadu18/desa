<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $table = 'pengajuan';
    protected $fillable = [
        'user_id', 
        'layanan_id', 
        'judul_file',
        'kode_tracking', 
        'status', 
        'catatan_admin',
        'ttd_path'
        ];

    protected static function booted() {
        static::creating(function ($pengajuan) {
            $pengajuan->kode_tracking = 'C2-' . date('Ymd') . strtoupper(\Illuminate\Support\Str::random(4));
        });
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function layanan() {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    public function detail() {
        return $this->hasOne(DetailPengajuan::class, 'pengajuan_id');
    }

    public function lampiran() {
        return $this->hasMany(LampiranPengajuan::class, 'pengajuan_id');
    }
}
