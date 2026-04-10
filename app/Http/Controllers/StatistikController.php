<?php

namespace App\Http\Controllers;

use App\Models\Penduduks;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatistikController extends Controller
{
    // 1. KEPENDUDUKAN (Gender, Agama, Pendidikan, Etnis) - SUDAH SESUAI
    public function kependudukan()
    {
        $data['gender'] = Penduduks::select('jenis_kelamin', DB::raw('count(*) as total'))
                            ->groupBy('jenis_kelamin')->get();

        $data['agama'] = Penduduks::select('agama', DB::raw('count(*) as total'))
                            ->groupBy('agama')->orderBy('total', 'desc')->get();

        $data['pendidikan'] = Penduduks::select('pendidikan', DB::raw('count(*) as total'))
                                ->groupBy('pendidikan')->get();

        $data['etnis'] = Penduduks::select('etnis', DB::raw('count(*) as total'))
                            ->groupBy('etnis')->orderBy('total', 'desc')->get();

        return view('statistik.kependudukan.index', $data);
    }

    // 2. EKONOMI (Pekerjaan & is_miskin) - SUDAH SESUAI
    public function ekonomi()
    {
        $data['pekerjaan'] = Penduduks::select('pekerjaan', DB::raw('count(*) as total'))
                                ->groupBy('pekerjaan')->orderBy('total', 'desc')->get();
        
        $data['total_jiwa'] = Penduduks::count();
        $data['total_miskin'] = Penduduks::where('is_miskin', 1)->count();

        return view('statistik.ekonomi.index', $data);
    }

    /** * PERHATIAN: 
     * Karena tabel Anda tidak memiliki kolom is_stunting, punya_bpjs, pkh, dll, 
     * maka untuk sementara kita arahkan ke data ekonomi atau tampilkan pesan 'Data Belum Tersedia'.
     * Atau kita bisa menggunakan is_miskin sebagai indikator sementara.
     */

    public function kesehatan()
    {
        // Karena kolom spesifik kesehatan tidak ada di tabel penduduks Anda:
        $data['kesehatan'] = [
            'Data Stunting' => 'Belum Ada Kolom di DB',
            'Data BPJS' => 'Belum Ada Kolom di DB',
        ];

        return view('statistik.kesehatan.index', $data);
    }

    public function bansos()
    {
        // Karena kolom spesifik bansos tidak ada di tabel penduduks Anda:
        $data['bansos'] = [
            'Penerima Bantuan (Estimasi Miskin)' => Penduduks::where('is_miskin', 1)->count(),
        ];

        return view('statistik.bansos.index', $data);
    }

    // Method Tambahan untuk mensuplai data ke Beranda
    public function getSummaryBeranda()
    {
        $total = Penduduks::count();
        
        // Hitung Gender (Asumsi kolom 'jenis_kelamin' isinya 'L' dan 'P')
        $lakiLaki = Penduduks::where('jenis_kelamin', 'L')->count();
        $perempuan = Penduduks::where('jenis_kelamin', 'P')->count();

        // Hitung Persentase Pendidikan (Penduduk yang kolom pendidikannya tidak null/tidak kosong)
        $sudahSekolah = Penduduks::whereNotNull('pendidikan')
                        ->where('pendidikan', '!=', 'TIDAK / BELUM SEKOLAH') // Sesuaikan string ini dengan isi DB Anda
                        ->count();
        
        // Hitung Persentase Pekerjaan (Penduduk yang sudah bekerja)
        $sudahBekerja = Penduduks::whereNotNull('pekerjaan')
                        ->where('pekerjaan', '!=', 'BELUM / TIDAK BEKERJA') // Sesuaikan string ini dengan isi DB Anda
                        ->count();

        return [
            'total' => $total,
            'laki_laki' => $lakiLaki,
            'perempuan' => $perempuan,
            'persen_pendidikan' => $total > 0 ? round(($sudahSekolah / $total) * 100) : 0,
            'persen_pekerjaan' => $total > 0 ? round(($sudahBekerja / $total) * 100) : 0,
            // Data dummy karena tabel belum mendukung tracking bulan ini
            'kelahiran_bulan_ini' => 0, 
            'kematian_bulan_ini' => 0,
        ];
    }
}