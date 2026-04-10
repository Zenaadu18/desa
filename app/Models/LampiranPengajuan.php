<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LampiranPengajuan extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara eksplisit karena Anda menggunakan nama custom
    protected $table = 'lampiran_pengajuan';

    // Mendaftarkan kolom agar bisa diisi menggunakan metode ::create()
    protected $fillable = [
        'pengajuan_id',
        'judul_file',
        'path_file',
    ];

    /**
     * Relasi Balik ke Pengajuan
     * Setiap lampiran dimiliki oleh satu pengajuan
     */
    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class, 'pengajuan_id');
    }

    /**
     * Accessor untuk mempermudah pemanggilan URL file
     * Contoh penggunaan: $lampiran->file_url
     */
    public function getFileUrlAttribute()
{
    // Cukup panggil asset('storage/' . path_file)
    // Hasilnya: http://localhost/desa/public/storage/pengajuan/ABCD123/file.jpg
    return $this->path_file ? asset('storage/' . $this->path_file) : null;
}
}