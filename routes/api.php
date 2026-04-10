<?php

use App\Http\Controllers\Api\BmkgController;
use Illuminate\Support\Facades\Route;   
use Illuminate\Support\Facades\Http;


// routes/api.php
Route::get('/bmkg-gempa', function () {
    $xml = simplexml_load_file("https://data.bmkg.go.id/DataMKG/TEWS/autogempa.xml");
    return response()->json($xml->gempa);
});
Route::get('/bmkg-cuaca', [BmkgController::class, 'getCuaca']);