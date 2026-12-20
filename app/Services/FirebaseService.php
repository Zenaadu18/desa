<?php

namespace App\Services;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FirebaseService
{
    /**
     * Send an FCM HTTP v1 push notification.
     *
     * @return string 'sent' | 'unregistered' | 'failed'
     */
    public function sendPushNotification(string $fcmToken, string $title, string $body, array $data = []): string
    {
        try {
            $jsonKey = storage_path('app/firebase-service-account.json');

            if (!file_exists($jsonKey)) {
                Log::error("Firebase Service Account JSON not found at: {$jsonKey}");
                return 'failed';
            }

            $jsonContent = json_decode(file_get_contents($jsonKey), true);
            $projectId = $jsonContent['project_id'] ?? null;

            if (!$projectId) {
                Log::error("Project ID not found in Firebase JSON.");
                return 'failed';
            }

            $accessToken = Cache::remember('fcm_oauth_access_token', now()->addMinutes(50), function () use ($jsonKey) {
                $scopes = ['https://www.googleapis.com/auth/firebase.messaging'];
                $credentials = new ServiceAccountCredentials($scopes, $jsonKey);
                $tokenArray = $credentials->fetchAuthToken();

                return $tokenArray['access_token'] ?? null;
            });

            if (!$accessToken) {
                Cache::forget('fcm_oauth_access_token');
                Log::error("Failed to fetch Firebase access token.");
                return 'failed';
            }

            // FCM HTTP v1 requires every value in `data` to be a string
            $stringData = [];
            foreach ($data as $key => $value) {
                if ($value === null) {
                    continue;
                }
                $stringData[(string) $key] = is_scalar($value)
                    ? (string) $value
                    : (string) json_encode($value);
            }

            $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

            $message = [
                'message' => [
                    'token' => $fcmToken,
                    'notification' => [
                        'title' => $title,
                        'body' => $body,
                    ],
                    'data' => $stringData,
                    'webpush' => [
                        'notification' => [
                            'icon' => url('/img/logo/logo.png'),
                        ],
                        'fcm_options' => [
                            'link' => $stringData['url'] ?? url('/'),
                        ],
                    ],
                ],
            ];

            $response = Http::timeout(10)->withToken($accessToken)->post($url, $message);

            if ($response->successful()) {
                Log::info("Firebase notification sent successfully to token: {$fcmToken}");
                return 'sent';
            }

            $responseBody = $response->body();
            if ($response->status() === 404 || str_contains($responseBody, 'UNREGISTERED')) {
                Log::warning("Firebase token unregistered/expired: {$fcmToken}");
                return 'unregistered';
            }

            if ($response->status() === 401) {
                Cache::forget('fcm_oauth_access_token');
            }

            Log::error("Firebase notification failed ({$response->status()}): " . $responseBody);
            return 'failed';
        } catch (\Throwable $e) {
            Log::error("Firebase push error: " . $e->getMessage());
            return 'failed';
        }
    }
}
