<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// API Documentation
Route::get('/api-docs', function () {
    return response()->json([
        'message' => 'Estate API v1',
        'base_url' => '/api/v1',
        'documentation' => 'See API_DOCUMENTATION.md for details',
        'quick_start' => 'See QUICK_START.md for setup',
        'endpoints' => [
            'estates' => '/api/v1/estates',
            'schools' => '/api/v1/schools',
            'amenities' => '/api/v1/amenities',
        ]
    ]);
});
