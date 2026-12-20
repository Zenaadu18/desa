<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'title',
        'slug',
        'content',
    ];

    /**
     * Relasi Balik ke Menu
     * Satu halaman dimiliki oleh satu menu
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}