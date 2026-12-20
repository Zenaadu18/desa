<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class BmkgController extends Controller
{
    public function getCuaca()
    {
        $adm4 = '53.01.10.2008';
        $url = 'https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=' . $adm4;

        $data = Cache::remember('bmkg_cuaca_latest', 600, function () use ($url) {
            try {
                $response = Http::timeout(5)->get($url);
                if ($response->successful()) {
                    return $response->json();
                }
            } catch (\Throwable $e) {
                return null;
            }

            return null;
        });

        if (!$data) {
            return response()->json(['error' => 'BMKG tidak merespon'], 502);
        }

        return response()->json($data);
    }
}
