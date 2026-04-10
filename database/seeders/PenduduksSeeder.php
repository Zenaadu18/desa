<?php

namespace Database\Seeders;

use App\Models\Penduduks;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenduduksSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Penduduks::truncate();

        // 1. INPUT GENDER (Total 3.627)
        $this->generate(1806, ['jenis_kelamin' => 'L']);
        $this->generate(1821, ['jenis_kelamin' => 'P']);

        // 2. DISTRIBUSI AGAMA (Tabel 1.4)
        $this->distribute('agama', [
            'Kristen' => 3435,
            'Katolik' => 184,
            'Islam' => 8
        ]);

        // 3. DISTRIBUSI ETNIS (Tabel 1.6)
        $this->distribute('etnis', [
            'Timor' => 3444,
            'Rote' => 83,
            'Sabu' => 42,
            'Alor' => 18,
            'Flores' => 16,
            'Sumba' => 16,
            'Ambon' => 15,
            'Bugis' => 9,
            'Jawa' => 4
        ]);

        // 4. DISTRIBUSI PEKERJAAN (Tabel 1.7)
        $this->distribute('pekerjaan', [
            'Petani' => 2988,
            'Peternak' => 305,
            'PNS' => 27,
            'Wiraswasta' => 26,
            'Pensiunan' => 24,
            'TNI/Polri' => 8,
            'Bidan Swasta' => 5,
            'Buruh' => 14,
            'Lainnya' => 530
        ]);

        // 5. STATUS EKONOMI (KK Miskin 423)
        Penduduks::inRandomOrder()->take(423)->update(['is_miskin' => true]);
    }

    private function generate($count, $attr) {
        for ($i=0; $i < $count; $i++) {
            Penduduks::create(array_merge([
                'nik' => '5301' . bin2hex(random_bytes(6)),
                'nama' => 'Warga Camplong',
                'agama' => 'Kristen', 'pendidikan' => 'SMA', 'etnis' => 'Timor', 'pekerjaan' => 'Lainnya'
            ], $attr));
        }
    }

    private function distribute($column, $data) {
        foreach ($data as $value => $count) {
            Penduduks::where($column, 'Kristen')->orWhere($column, 'Timor')->orWhere($column, 'Lainnya')
                     ->inRandomOrder()->take($count)->update([$column => $value]);
        }
    }
}