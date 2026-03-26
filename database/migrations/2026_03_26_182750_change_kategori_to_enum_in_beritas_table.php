<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Kita gunakan DB Statement agar lebih stabil saat mengubah tipe kolom
        $kategori = "'" . implode("','", [
            'Kantor Badan (Provinsi)', 'Kota Kupang', 'Kab. Kupang', 'TTS', 'TTU', 
            'Belu', 'Malaka', 'Sabu Raijua', 'Rote Ndao', 'Alor', 'Lembata', 
            'Flores Timur', 'Sikka', 'Ende', 'Nagekeo', 'Ngada', 'Manggarai', 
            'Manggarai Barat', 'Manggarai Timur', 'Sumba Timur', 'Sumba Barat', 
            'Sumba Tengah', 'Sumba Barat Daya'
        ]) . "'";

        DB::statement("ALTER TABLE beritas MODIFY COLUMN kategori ENUM($kategori) NOT NULL");
    }

    public function down()
    {
        // Jika ingin membatalkan, kita kembalikan ke VARCHAR
        Schema::table('beritas', function (Blueprint $table) {
            $table->fullText('kategori', 255)->change();
        });
    }
};