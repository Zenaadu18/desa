<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penduduks extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom diisi (Mass Assignment)
    protected $guarded = [];

    // Helper untuk filter rentang usia (jika dibutuhkan di controller)
    public function scopeRentangUsia($query, $dari, $sampai)
    {
        return $query->whereRaw("TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN ? AND ?", [$dari, $sampai]);
    }
}