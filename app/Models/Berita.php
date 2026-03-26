<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\DB;

class Berita extends Model
{
    use HasFactory;

    // Tambahkan baris ini
   protected $fillable = [
    'judul', 
    'slug', 
    'konten', 
    'gambar', 
    'keterangan_gambar', 
    'kategori'
];

public static function getEnumValues($column)
{
    // Ambil nama tabel secara dinamis
    $table = (new self)->getTable();
    
    // Gunakan string biasa, hindari DB::raw() di dalam select jika tidak perlu
    $type = DB::select("SHOW COLUMNS FROM {$table} WHERE Field = ?", [$column])[0]->Type;
    
    preg_match('/^enum\((.*)\)$/', $type, $matches);
    
    $values = [];
    foreach (explode(',', $matches[1]) as $value) {
        $values[] = trim($value, "'");
    }
    
    return $values;
}
}
