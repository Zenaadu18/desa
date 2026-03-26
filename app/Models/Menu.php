<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'url', 
        'icon', 
        'parent_id', 
        'order', 
        'is_active', 
        'target'
    ];

    /**
     * Relasi ke Menu Induk (Parent)
     */
    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    /**
     * Relasi ke Sub-Menu (Children) - Level 2
     */
    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('order', 'asc');
    }

    /**
     * Relasi Rekursif untuk tingkatan yang lebih dalam (Level 3, dst)
     */
    public function allChildren()
    {
        return $this->children()->with('allChildren');
    }

    // Tambahkan ini di dalam class Menu
public function page()
{
    return $this->hasOne(Page::class);
}
}