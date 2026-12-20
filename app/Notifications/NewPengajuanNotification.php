<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewPengajuanNotification extends Notification
{
    use Queueable;

    public $pengajuan;

    /**
     * Create a new notification instance.
     */
    public function __construct($pengajuan)
    {
        $this->pengajuan = $pengajuan;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', \App\Channels\FirebaseChannel::class];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Pengajuan Baru',
            'pengajuan_id' => (string) $this->pengajuan->id,
            'kode_tracking' => (string) $this->pengajuan->kode_tracking,
            'message' => 'Ada pengajuan baru dari ' . ($this->pengajuan->user->name ?? 'warga'),
            'type' => 'new_pengajuan',
            'url' => route('admin.pengajuan.show', $this->pengajuan->id),
        ];
    }
}
