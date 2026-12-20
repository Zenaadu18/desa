<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penduduks extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik',
        'no_kk',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'dusun',
        'rw',
        'rt',
        'agama',
        'pendidikan',
        'etnis',
        'pekerjaan',
        'is_miskin',
        'is_stunting',
        'is_gizi_buruk',
        'punya_bpjs',
        'penerima_pkh',
        'penerima_bpnt',
        'penerima_blt_dd',
        'status_dasar',
        'tanggal_peristiwa',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir'     => 'date',
            'tanggal_peristiwa' => 'date',
            'is_miskin'         => 'boolean',
            'is_stunting'       => 'boolean',
            'is_gizi_buruk'     => 'boolean',
            'punya_bpjs'        => 'boolean',
            'penerima_pkh'      => 'boolean',
            'penerima_bpnt'     => 'boolean',
            'penerima_blt_dd'   => 'boolean',
        ];
    }

    public function scopeHidup($query)
    {
        return $query->where('status_dasar', 'hidup');
    }

    public function scopeRentangUsia($query, $dari, $sampai)
    {
        return $query->whereNotNull('tanggal_lahir')
            ->whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN ? AND ?', [$dari, $sampai]);
    }

    public function user()
    {
        return $this->hasOne(User::class, 'nik', 'nik');
    }
}
