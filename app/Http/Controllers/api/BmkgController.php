<?php

/// app/Http/Controllers/Api/BmkgController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class BmkgController extends Controller
{
   // app/Http/Controllers/Api/BmkgController.php

public function getCuaca()
{
    // Menggunakan kode wilayah dari URL yang Anda berikan
    $adm4 = "53.01.10.2008"; 
    $url = "https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=" . $adm4;

    try {
        $response = \Illuminate\Support\Facades\Http::timeout(10)->get($url);
        
        if ($response->successful()) {
            return response()->json($response->json());
        }
        
        return response()->json(['error' => 'BMKG tidak merespon'], 502);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

}