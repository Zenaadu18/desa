<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class officials extends Model
{
    protected $table = 'officials';
    
    protected $fillable = [
        'name', 
        'position', 
        'category', 
        'photo', 
        'task_function', 
        'profile', 
        'order', 
        'is_active'
    ];

    /**
     * ACCESSOR UNTUK FOTO
     * Fungsi ini akan otomatis dijalankan saat Anda memanggil $o->photo
     */
    public function getPhotoAttribute($value)
    {
        // Jika kolom photo di database ada isinya
        if ($value) {
            // Pastikan menggunakan helper asset() agar URL dimulai dari root (http://domain.com/...)
            // Bukan relative path yang mengikuti URL halaman saat ini
            return asset('storage/' . $value);
        }

        // Kembalikan gambar default jika data di database kosong
        return asset('storage/officials/default.png');
    }

    // Scope untuk mempermudah pemanggilan
    public function scopePemdes($query) {
        return $query->where('category', 'pemdes')->where('is_active', true)->orderBy('order');
    }

    public function scopeBpd($query) {
        return $query->where('category', 'bpd')->where('is_active', true)->orderBy('order');
    }
}