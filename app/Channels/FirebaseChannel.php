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
        if (!isset($notifiable->fcm_token)) {
            return; // No FCM token
        }

        // We assume the notification has a toFirebase method, or we use toArray
        if (method_exists($notification, 'toFirebase')) {
            $data = $notification->toFirebase($notifiable);
        } else {
            $data = $notification->toArray($notifiable);
        }

        $title = $data['title'] ?? 'Pemberitahuan Baru';
        $body = $data['message'] ?? 'Anda memiliki pemberitahuan baru.';
        
        unset($data['title']); // remove duplicate data if any

        $this->firebase->sendPushNotification($notifiable->fcm_token, $title, $body, $data);
    }
}
