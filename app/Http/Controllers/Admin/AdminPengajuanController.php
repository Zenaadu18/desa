<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPengajuan;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateStatusPengajuanRequest;
use App\Models\LampiranPengajuan;
use App\Models\Layanan;
use App\Models\Pengajuan;
use App\Notifications\PengajuanStatusUpdatedNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminPengajuanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengajuan::with(['user', 'layanan'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('layanan_id')) {
            $query->where('layanan_id', $request->integer('layanan_id'));
        }

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('kode_tracking', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', '%' . $search . '%')
                            ->orWhere('nik', 'like', '%' . $search . '%');
                    });
            });
        }

        $pengajuanMasuk = $query->paginate(12)->withQueryString();
        $layanans = Layanan::orderBy('nama_layanan')->get(['id', 'nama_layanan']);

        $statusCounts = Pengajuan::selectRaw("
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
            SUM(CASE WHEN status = 'diproses' THEN 1 ELSE 0 END) as diproses_count,
            SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai_count
        ")->first();

        return view('admin.pengajuan.index', [
            'pengajuanMasuk' => $pengajuanMasuk,
            'layanans'       => $layanans,
            'pendingCount'   => (int) ($statusCounts->pending_count ?? 0),
            'diprosesCount'  => (int) ($statusCounts->diproses_count ?? 0),
            'selesaiCount'   => (int) ($statusCounts->selesai_count ?? 0),
        ]);
    }

    public function show($id)
    {
        $pengajuan = Pengajuan::with(['user', 'layanan', 'detail', 'lampiran'])->findOrFail($id);

        $dataForm = [];
        if ($pengajuan->detail && $pengajuan->detail->data_form) {
            $dataForm = is_array($pengajuan->detail->data_form)
                ? $pengajuan->detail->data_form
                : (json_decode($pengajuan->detail->data_form, true) ?? []);
        }

        return view('admin.pengajuan.show', compact('pengajuan', 'dataForm'));
    }

    public function updateStatus(UpdateStatusPengajuanRequest $request, $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        $pengajuan->status = $request->status;
        $pengajuan->catatan_admin = $request->catatan_admin;
        $pengajuan->save();

        if ($pengajuan->user) {
            $pengajuan->user->notify(new PengajuanStatusUpdatedNotification($pengajuan));
        }

        return back()->with('success', 'Status pengajuan berhasil diperbarui!');
    }

    public function downloadSurat($id)
    {
        $pengajuan = Pengajuan::with(['user', 'layanan', 'detail'])->findOrFail($id);

        $dataForm = [];
        if ($pengajuan->detail && $pengajuan->detail->data_form) {
            $dataForm = is_array($pengajuan->detail->data_form)
                ? $pengajuan->detail->data_form
                : (json_decode($pengajuan->detail->data_form, true) ?? []);
        }

        $pdf = Pdf::loadView('admin.pengajuan.cetak_pdf', compact('pengajuan', 'dataForm'));
        $pdf->setPaper('a4', 'portrait');

        $safeName = Str::slug($pengajuan->user?->name ?? 'warga');

        return $pdf->download('surat_permohonan_' . $safeName . '.pdf');
    }

    public function downloadLampiran($id)
    {
        $lampiran = LampiranPengajuan::findOrFail($id);

        foreach (['local', 'public'] as $disk) {
            if ($lampiran->path_file && Storage::disk($disk)->exists($lampiran->path_file)) {
                $fullPath = Storage::disk($disk)->path($lampiran->path_file);
                $extension = pathinfo($fullPath, PATHINFO_EXTENSION);
                $filename = Str::slug($lampiran->judul_file) . ($extension ? '.' . $extension : '');

                return response()->download($fullPath, $filename);
            }
        }

        return back()->with('error', 'File fisik tidak ditemukan di penyimpanan.');
    }
}
