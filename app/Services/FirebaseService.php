<?php

namespace App\Services;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FirebaseService
{
    public function sendPushNotification($fcmToken, $title, $body, $data = [])
    {
        try {
            $jsonKey = storage_path('app/firebase-service-account.json');
            
            if (!file_exists($jsonKey)) {
                Log::error("Firebase Service Account JSON not found at: {$jsonKey}");
                return false;
            }

            $scopes = ['https://www.googleapis.com/auth/firebase.messaging'];
            $credentials = new ServiceAccountCredentials($scopes, $jsonKey);
            $tokenArray = $credentials->fetchAuthToken();
            
            if (!isset($tokenArray['access_token'])) {
                Log::error("Failed to fetch Firebase access token.");
                return false;
            }
            
            $accessToken = $tokenArray['access_token'];

            // Baca projectId dari JSON
            $jsonContent = json_decode(file_get_contents($jsonKey), true);
            $projectId = $jsonContent['project_id'] ?? null;

            if (!$projectId) {
                Log::error("Project ID not found in Firebase JSON.");
                return false;
            }

            $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

            $message = [
                'message' => [
                    'token' => $fcmToken,
                    'notification' => [
                        'title' => $title,
                        'body' => $body,
                    ],
                    'data' => $data,
                ]
            ];

            $response = Http::withToken($accessToken)
                ->post($url, $message);

            if ($response->successful()) {
                Log::info("Firebase notification sent successfully to token: {$fcmToken}");
                return true;
            }

            Log::error("Firebase notification failed: " . $response->body());
            return false;

        } catch (\Exception $e) {
            Log::error("Firebase push error: " . $e->getMessage());
            return false;
        }
    }
}
