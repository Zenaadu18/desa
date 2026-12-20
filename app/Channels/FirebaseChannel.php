<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Log;

class FirebaseChannel
{
    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function send($notifiable, Notification $notification)
    {
        if (empty($notifiable->fcm_token)) {
            return;
        }

        // We assume the notification has a toFirebase method, or we use toArray
        if (method_exists($notification, 'toFirebase')) {
            $data = $notification->toFirebase($notifiable);
        } else {
            $data = $notification->toArray($notifiable);
        }

        $title = (string) ($data['title'] ?? 'Pemberitahuan Baru');
        $body = (string) ($data['message'] ?? 'Anda memiliki pemberitahuan baru.');

        unset($data['title']);

        $result = $this->firebase->sendPushNotification((string) $notifiable->fcm_token, $title, $body, $data);

        if ($result === 'unregistered' && method_exists($notifiable, 'saveQuietly')) {
            $notifiable->fcm_token = null;
            $notifiable->saveQuietly();
        }
    }
}
