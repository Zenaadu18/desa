<?php

namespace App\Services;

use App\Models\Pengajuan;
use App\Models\Layanan;
use App\Models\User;
use App\Enums\StatusPengajuan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewPengajuanNotification;

class PengajuanService
{
    /**
     * Submit a new Pengajuan securely using Database Transaction.
     */
    public function submitPengajuan(array $pengajuanData, array $isiForm, ?string $tandaTangan, ?array $lampiranFiles): Pengajuan
    {
        return DB::transaction(function () use ($pengajuanData, $isiForm, $tandaTangan, $lampiranFiles) {
            
            $pengajuan = Pengajuan::create([
                'user_id'       => Auth::id(),
                'layanan_id'    => $pengajuanData['layanan_id'],
                'no_hp'         => $pengajuanData['no_hp'] ?? null,
                'kode_tracking' => 'REG-' . date('Ymd') . strtoupper(Str::random(5)),
            ]);

            $pengajuan->status = StatusPengajuan::PENDING;
            $pengajuan->save();

            // Tanda Tangan
            if ($tandaTangan) {
                $this->processTandaTangan($pengajuan, $tandaTangan);
            }

            // Detail (Isi Form dinamis)
            $pengajuan->detail()->create([
                'data_form' => json_encode($isiForm)
            ]);

            // Lampiran
            if ($lampiranFiles) {
                foreach ($lampiranFiles as $key => $file) {
                    $folderName = $pengajuan->kode_tracking;
                    $path = $file->store('pengajuan/' . $folderName, 'public');
                    
                    $pengajuan->lampiran()->create([
                        'judul_file' => strtoupper($key),
                        'path_file' => $path
                    ]);
                }
            }

            // Notifikasi ke Admin
            $admins = User::whereIn('role', ['admin', 'super_admin'])->get();
            Notification::send($admins, new NewPengajuanNotification($pengajuan));

            return $pengajuan;
        });
    }

    private function processTandaTangan(Pengajuan $pengajuan, string $image64): void
    {
        try {
            $extension = explode('/', explode(':', substr($image64, 0, strpos($image64, ';')))[1])[1];   
            $replace = substr($image64, 0, strpos($image64, ',')+1); 
            $image = str_replace($replace, '', $image64); 
            $image = str_replace(' ', '+', $image); 
            
            $ttdName = 'ttd_' . $pengajuan->kode_tracking . '_' . Str::random(5) . '.' . $extension;
            Storage::disk('public')->put('ttd/' . $ttdName, base64_decode($image));
            
            $pengajuan->update(['ttd_path' => 'ttd/' . $ttdName]);
        } catch (\Exception $e) {
            // Throw exception to trigger DB::transaction rollback
            throw new \Exception('Format tanda tangan tidak valid.');
        }
    }
}
