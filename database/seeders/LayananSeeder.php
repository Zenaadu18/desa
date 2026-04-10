<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        // Gunakan 'layanan' sesuai nama tabel di database kamu
        DB::table('layanan')->truncate();

        $now = Carbon::now();

        $data = [
            [
                'nama_layanan' => 'Surat Pengantar SKCK',
                'slug'         => 'skck',
                'deskripsi'    => 'Layanan permohonan surat pengantar untuk pengurusan SKCK di Polsek/Polres.',
                'persyaratan'  => 'Fotocopy KTP, Fotocopy KK, Pengantar RT/RW.',
                'created_at'   => $now, 'updated_at' => $now,
            ],
            [
                'nama_layanan' => 'Akta Kelahiran',
                'slug'         => 'akta-lahir',
                'deskripsi'    => 'Penerbitan kutipan akta kelahiran baru bagi bayi atau anak.',
                'persyaratan'  => 'Surat ket. lahir, Buku Nikah Orang Tua, KK & KTP Orang Tua.',
                'created_at'   => $now, 'updated_at' => $now,
            ],
            [
                'nama_layanan' => 'Akta Kematian',
                'slug'         => 'akta-mati',
                'deskripsi'    => 'Pencatatan peristiwa kematian untuk penghapusan data di KK.',
                'persyaratan'  => 'Surat ket. kematian, KTP & KK asli yang meninggal.',
                'created_at'   => $now, 'updated_at' => $now,
            ],
            [
                'nama_layanan' => 'Akta Perkawinan',
                'slug'         => 'akta-nikah',
                'deskripsi'    => 'Pencatatan perkawinan bagi warga non-muslim untuk legalitas negara.',
                'persyaratan'  => 'Surat pemberkatan agama, KTP & KK pasangan, Akta Lahir.',
                'created_at'   => $now, 'updated_at' => $now,
            ],
            [
                'nama_layanan' => 'Akta Perceraian',
                'slug'         => 'akta-cerai',
                'deskripsi'    => 'Pencatatan putusan perceraian dari Pengadilan Negeri.',
                'persyaratan'  => 'Putusan Pengadilan (Inkracht), Akta Perkawinan asli.',
                'created_at'   => $now, 'updated_at' => $now,
            ],
            [
                'nama_layanan' => 'Akta Pengakuan Anak',
                'slug'         => 'akta-pengakuan',
                'deskripsi'    => 'Layanan pencatatan pengakuan anak yang lahir di luar perkawinan sah.',
                'persyaratan'  => 'Surat pengakuan ayah biologis, Persetujuan ibu kandung.',
                'created_at'   => $now, 'updated_at' => $now,
            ],
            [
                'nama_layanan' => 'KTP & Kartu Keluarga',
                'slug'         => 'ktp-kk',
                'deskripsi'    => 'Layanan pengurusan KTP baru, revisi data KK, atau kehilangan.',
                'persyaratan'  => 'KK Lama, Surat Kehilangan (jika hilang), Ijazah.',
                'created_at'   => $now, 'updated_at' => $now,
            ],
            [
                'nama_layanan' => 'Surat Keterangan Usaha (SKU)',
                'slug'         => 'sku',
                'deskripsi'    => 'Surat keterangan usaha sebagai syarat pengajuan modal atau legalitas.',
                'persyaratan'  => 'KTP Pemilik Usaha, Foto Lokasi Usaha.',
                'created_at'   => $now, 'updated_at' => $now,
            ],
            [
                'nama_layanan' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'slug'         => 'sktm',
                'deskripsi'    => 'Surat bantuan pendidikan atau jaminan kesehatan bagi warga kurang mampu.',
                'persyaratan'  => 'Pengantar RT/RW, Slip Gaji/Surat Pernyataan Penghasilan.',
                'created_at'   => $now, 'updated_at' => $now,
            ],
        ];

        // Pastikan di sini juga tertulis 'layanan'
        DB::table('layanan')->insert($data);
    }
}