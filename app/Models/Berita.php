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
    // 27. Ambil nama tabel secara dinamis
$table = (new self)->getTable();

// 30. Jalankan query
$results = DB::select("SHOW COLUMNS FROM {$table} WHERE Field = ?", [$column]);

// CEK: Pastikan hasil query tidak kosong sebelum akses indeks [0]
if (empty($results)) {
    throw new \Exception("Kolom {$column} tidak ditemukan pada tabel {$table}");
}

$type = $results[0]->Type;

// 32. Lakukan Regex
if (preg_match('/^enum\((.*)\)$/', $type, $matches)) {
    $values = [];
    foreach (explode(',', $matches[1]) as $value) {
        // Membersihkan tanda petik dari nilai enum
        $values[] = trim($value, "'");
    }
    return $values;
}

return []; // Kembalikan array kosong jika bukan tipe ENUM
}
}
