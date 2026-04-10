<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPengajuan extends Model
{
    protected $table = 'detail_pengajuan';
    protected $fillable = ['pengajuan_id', 'data_form'];
    protected $casts = ['data_form' => 'array'];

    public function pengajuan()
{
    return $this->belongsTo(Pengajuan::class, 'pengajuan_id');
}
}
