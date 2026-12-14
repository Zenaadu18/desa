<?php

namespace App\Enums;

enum StatusPengajuan: string
{
    case PENDING = 'pending';
    case PROSES = 'diproses';
    case SELESAI = 'selesai';
    case DITOLAK = 'ditolak';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Menunggu Antrean',
            self::PROSES => 'Sedang Diproses',
            self::SELESAI => 'Selesai',
            self::DITOLAK => 'Ditolak',
        };
    }
}
