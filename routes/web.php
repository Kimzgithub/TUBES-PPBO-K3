<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Beragam RESTful API (Kelompok 3) berjalan. Gunakan prefix /api/v1 melalui API Client seperti Postman.',
        'data' => [
            'version' => 'v1',
            'base_url' => url('/api/v1'),
        ],
    ]);
});
