<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class OrganizationStructure extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi (Mass Assignment)
     */
    protected $fillable = [
        'image',
        'title',
        'is_active',
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Booted method: Otomatis menghapus file gambar dari storage 
     * jika data di database dihapus (agar storage tidak penuh sampah).
     */
    protected static function booted()
    {
        static::deleting(function ($structure) {
            if ($structure->image) {
                Storage::disk('public')->delete($structure->image);
            }
        });
    }

    /**
     * Scope untuk mengambil struktur yang sedang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}