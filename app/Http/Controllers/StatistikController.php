<?php

namespace App\Http\Controllers;

use App\Models\Penduduks;
use Illuminate\Support\Facades\DB;

class StatistikController extends Controller
{
    public function kependudukan()
    {
        $data['totalPenduduk'] = Penduduks::hidup()->count();
        $data['gender'] = Penduduks::hidup()->select('jenis_kelamin', DB::raw('count(*) as total'))
            ->groupBy('jenis_kelamin')->get();

        $data['agama'] = Penduduks::hidup()->select('agama', DB::raw('count(*) as total'))
            ->groupBy('agama')->orderBy('total', 'desc')->get();

        $data['pendidikan'] = Penduduks::hidup()->select('pendidikan', DB::raw('count(*) as total'))
            ->groupBy('pendidikan')->get();

        $data['etnis'] = Penduduks::hidup()->select('etnis', DB::raw('count(*) as total'))
            ->groupBy('etnis')->orderBy('total', 'desc')->get();

        return view('statistik.kependudukan.index', $data);
    }

    public function ekonomi()
    {
        $data['pekerjaan'] = Penduduks::hidup()->select('pekerjaan', DB::raw('count(*) as total'))
            ->groupBy('pekerjaan')->orderBy('total', 'desc')->get();

        $data['total_jiwa'] = Penduduks::hidup()->count();
        $data['total_miskin'] = Penduduks::hidup()->where('is_miskin', 1)->count();

        return view('statistik.ekonomi.index', $data);
    }

    public function kesehatan()
    {
        $agg = Penduduks::hidup()->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN punya_bpjs = 1 THEN 1 ELSE 0 END) as punya_bpjs,
            SUM(CASE WHEN is_stunting = 1 THEN 1 ELSE 0 END) as stunting,
            SUM(CASE WHEN is_gizi_buruk = 1 THEN 1 ELSE 0 END) as gizi_buruk
        ")->first();

        $totalPenduduk = (int) ($agg->total ?? 0);
        $kesehatan = [
            'Peserta BPJS Kesehatan' => (int) ($agg->punya_bpjs ?? 0),
            'Kasus Stunting'         => (int) ($agg->stunting ?? 0),
            'Kasus Gizi Buruk'       => (int) ($agg->gizi_buruk ?? 0),
        ];

        return view('statistik.kesehatan.index', compact('kesehatan', 'totalPenduduk'));
    }

    public function bansos()
    {
        $agg = Penduduks::hidup()->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN penerima_pkh = 1 THEN 1 ELSE 0 END) as pkh,
            SUM(CASE WHEN penerima_bpnt = 1 THEN 1 ELSE 0 END) as bpnt,
            SUM(CASE WHEN penerima_blt_dd = 1 THEN 1 ELSE 0 END) as blt_dd,
            SUM(CASE WHEN is_miskin = 1 THEN 1 ELSE 0 END) as miskin
        ")->first();

        $totalPenduduk = (int) ($agg->total ?? 0);
        $bansos = [
            'Penerima PKH'          => (int) ($agg->pkh ?? 0),
            'Penerima BPNT'         => (int) ($agg->bpnt ?? 0),
            'Penerima BLT Dana Desa'=> (int) ($agg->blt_dd ?? 0),
            'Keluarga Kurang Mampu' => (int) ($agg->miskin ?? 0),
        ];

        return view('statistik.bansos.index', compact('bansos', 'totalPenduduk'));
    }

    public function getSummaryBeranda(): array
    {
        $agg = Penduduks::hidup()->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN jenis_kelamin = 'L' THEN 1 ELSE 0 END) as laki_laki,
            SUM(CASE WHEN jenis_kelamin = 'P' THEN 1 ELSE 0 END) as perempuan,
            SUM(CASE WHEN pendidikan IS NOT NULL AND pendidikan != 'TIDAK / BELUM SEKOLAH' THEN 1 ELSE 0 END) as sudah_sekolah,
            SUM(CASE WHEN pekerjaan IS NOT NULL AND pekerjaan != 'BELUM / TIDAK BEKERJA' THEN 1 ELSE 0 END) as sudah_bekerja
        ")->first();

        $total = (int) ($agg->total ?? 0);
        $lakiLaki = (int) ($agg->laki_laki ?? 0);
        $perempuan = (int) ($agg->perempuan ?? 0);
        $sudahSekolah = (int) ($agg->sudah_sekolah ?? 0);
        $sudahBekerja = (int) ($agg->sudah_bekerja ?? 0);

        return [
            'total'               => $total,
            'laki_laki'           => $lakiLaki,
            'perempuan'           => $perempuan,
            'persen_pendidikan'   => $total > 0 ? round(($sudahSekolah / $total) * 100) : 0,
            'persen_pekerjaan'    => $total > 0 ? round(($sudahBekerja / $total) * 100) : 0,
            'kelahiran_bulan_ini' => 0,
            'kematian_bulan_ini'  => 0,
        ];
    }
}
