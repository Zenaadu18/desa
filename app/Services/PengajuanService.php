<?php

namespace App\Services;

use App\Enums\StatusPengajuan;
use App\Models\Pengajuan;
use App\Models\User;
use App\Notifications\NewPengajuanNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class PengajuanService
{
    /**
     * Submit a new Pengajuan securely using Database Transaction.
     */
    public function submitPengajuan(array $pengajuanData, array $isiForm, ?string $tandaTangan, ?array $lampiranFiles): Pengajuan
    {
        return DB::transaction(function () use ($pengajuanData, $isiForm, $tandaTangan, $lampiranFiles) {
            $pengajuan = Pengajuan::create([
                'user_id'    => Auth::id(),
                'layanan_id' => $pengajuanData['layanan_id'],
                'no_hp'      => $pengajuanData['no_hp'] ?? null,
            ]);

            $pengajuan->status = StatusPengajuan::PENDING;
            $pengajuan->save();

            // Tanda Tangan (validasi ketat format gambar)
            if ($tandaTangan) {
                $this->processTandaTangan($pengajuan, $tandaTangan);
            }

            // Detail (Isi Form dinamis)
            $pengajuan->detail()->create([
                'data_form' => json_encode($isiForm),
            ]);

            // Lampiran disimpan pada disk private ('local') agar KTP/KK warga terlindungi
            if ($lampiranFiles) {
                foreach ($lampiranFiles as $key => $file) {
                    if (!$file || !$file->isValid()) {
                        continue;
                    }
                    $folderName = $pengajuan->kode_tracking;
                    $path = $file->store('pengajuan/' . $folderName, 'local');

                    $pengajuan->lampiran()->create([
                        'judul_file' => strtoupper((string) $key),
                        'path_file'  => $path,
                    ]);
                }
            }

            // Notifikasi ke Admin
            $admins = User::whereIn('role', ['admin', 'super_admin'])->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new NewPengajuanNotification($pengajuan));
            }

            return $pengajuan;
        });
    }

    private function processTandaTangan(Pengajuan $pengajuan, string $image64): void
    {
        if (!preg_match('/^data:image\/(png|jpe?g|webp);base64,(.+)$/is', $image64, $matches)) {
            throw new \Exception('Format tanda tangan harus berupa gambar PNG, JPG, atau WEBP.');
        }

        $extension = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
        $rawBase64 = str_replace(' ', '+', $matches[2]);
        $decoded = base64_decode($rawBase64, true);

        if ($decoded === false || strlen($decoded) < 16 || strlen($decoded) > 2 * 1024 * 1024) {
            throw new \Exception('Data tanda tangan tidak valid atau melebihi batas 2 MB.');
        }

        if (@getimagesizefromstring($decoded) === false) {
            throw new \Exception('Konten tanda tangan bukan gambar yang valid.');
        }

        $ttdName = 'ttd_' . $pengajuan->kode_tracking . '_' . Str::random(5) . '.' . $extension;
        \Illuminate\Support\Facades\Storage::disk('local')->put('ttd/' . $ttdName, $decoded);

        $pengajuan->update(['ttd_path' => 'ttd/' . $ttdName]);
    }
}
