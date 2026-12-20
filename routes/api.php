<?php

use App\Http\Controllers\Api\BmkgController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:30,1')->group(function () {
    Route::get('/bmkg-gempa', function () {
        $data = Cache::remember('bmkg_gempa_latest', 600, function () {
            try {
                $response = Http::timeout(5)->get('https://data.bmkg.go.id/DataMKG/TEWS/autogempa.json');
                if ($response->successful()) {
                    return $response->json('Infogempa.gempa');
                }
            } catch (\Throwable $e) {
                return null;
            }

            return null;
        });

        if (!$data) {
            return response()->json(['error' => 'Data gempa BMKG tidak tersedia'], 502);
        }

        return response()->json($data);
    });

    Route::get('/bmkg-cuaca', [BmkgController::class, 'getCuaca']);
});
