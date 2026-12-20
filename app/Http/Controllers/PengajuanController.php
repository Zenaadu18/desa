<?php

namespace App\Http\Controllers;

use App\Enums\StatusPengajuan;
use App\Http\Requests\StorePengajuanRequest;
use App\Models\LampiranPengajuan;
use App\Models\Layanan;
use App\Models\Pengajuan;
use App\Services\PengajuanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PengajuanController extends Controller
{
    public function index()
    {
        $riwayat = Pengajuan::where('user_id', Auth::id())
            ->with('layanan')
            ->latest()
            ->paginate(10);

        return view('layanan.index', compact('riwayat'));
    }

    public function create($slug)
    {
        $layanan = Layanan::where('slug', $slug)->firstOrFail();
        $viewName = 'layanan.' . $slug;

        if (!view()->exists($viewName)) {
            $viewName = 'layanan.generic';
        }

        return view($viewName, compact('layanan'));
    }

    public function pilihLayanan()
    {
        $layanans = Layanan::orderBy('nama_layanan')->get();
        return view('layanan.daftar', compact('layanans'));
    }

    public function store(StorePengajuanRequest $request, PengajuanService $service)
    {
        $pengajuanData = $request->only(['layanan_id', 'no_hp']);
        $isiForm = $request->except(['_token', 'layanan_id', 'lampiran_file', 'tanda_tangan', 'no_hp']);
        $tandaTangan = $request->tanda_tangan;
        $lampiranFiles = $request->file('lampiran_file');

        try {
            $service->submitPengajuan($pengajuanData, $isiForm, $tandaTangan, $lampiranFiles);
            return redirect()->route('pengajuan.index')->with('success', 'Permohonan berhasil dikirim!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        $pengajuan = Pengajuan::with(['layanan', 'detail', 'lampiran'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $rawDetail = $pengajuan->detail?->data_form;
        $dataForm = is_array($rawDetail)
            ? $rawDetail
            : (is_string($rawDetail) ? (json_decode($rawDetail, true) ?? []) : []);

        return view('layanan.show', compact('pengajuan', 'dataForm'));
    }

    public function downloadSurat($id)
    {
        $pengajuan = Pengajuan::with(['user', 'layanan', 'detail'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $statusValue = $pengajuan->status instanceof StatusPengajuan
            ? $pengajuan->status->value
            : (string) $pengajuan->status;

        abort_unless($statusValue === StatusPengajuan::SELESAI->value, 403, 'Surat hanya dapat diunduh setelah berstatus selesai.');

        $rawDetail = $pengajuan->detail?->data_form;
        $dataForm = is_array($rawDetail)
            ? $rawDetail
            : (is_string($rawDetail) ? (json_decode($rawDetail, true) ?? []) : []);

        $pdf = Pdf::loadView('admin.pengajuan.cetak_pdf', compact('pengajuan', 'dataForm'));
        $pdf->setPaper('a4', 'portrait');

        $safeCode = Str::slug($pengajuan->kode_tracking ?: ('surat-' . $pengajuan->id));

        return $pdf->download('surat_' . $safeCode . '.pdf');
    }

    public function previewLampiran($id)
    {
        $lampiran = LampiranPengajuan::with('pengajuan')->findOrFail($id);
        $user = Auth::user();

        $isAdmin = $user && in_array($user->role, ['admin', 'super_admin'], true);
        $isOwner = $user && $lampiran->pengajuan && (int) $lampiran->pengajuan->user_id === (int) $user->id;

        abort_unless($isAdmin || $isOwner, 403);

        foreach (['local', 'public'] as $disk) {
            if ($lampiran->path_file && Storage::disk($disk)->exists($lampiran->path_file)) {
                return response()->file(Storage::disk($disk)->path($lampiran->path_file));
            }
        }

        abort(404, 'Berkas lampiran tidak ditemukan.');
    }
}
