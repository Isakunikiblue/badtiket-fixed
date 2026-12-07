<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GasBridgeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/robots.txt', function () {
    return response("User-agent: *\nDisallow: /\n", 200, ['Content-Type' => 'text/plain']);
});

Route::get('/sitemap.xml', function () {
    return response('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>', 200, ['Content-Type' => 'application/xml']);
});

Route::get('/js/{file}', function ($file) {
    $path = public_path('js/' . $file);
    if (file_exists($path)) {
        return response()->file($path, [
            'Content-Type' => 'application/javascript',
            'Cache-Control' => 'no-cache, no-store, must-revalidate, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
            'Strict-Transport-Security' => 'max-age=63072000; includeSubDomains; preload',
            'Access-Control-Allow-Origin' => 'https://dashboard-mata.vercel.app'
        ]);
    }
    abort(404);
})->where('file', '.*');

Route::get('/css/{file}', function ($file) {
    $path = public_path('css/' . $file);
    if (file_exists($path)) {
        return response()->file($path, [
            'Content-Type' => 'text/css',
            'Cache-Control' => 'no-cache, no-store, must-revalidate, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
            'Strict-Transport-Security' => 'max-age=63072000; includeSubDomains; preload',
            'Access-Control-Allow-Origin' => 'https://dashboard-mata.vercel.app'
        ]);
    }
    abort(404);
})->where('file', '.*');

Route::get('/webfonts/{file}', function ($file) {
    $path = public_path('webfonts/' . $file);
    if (file_exists($path)) {
        return response()->file($path, [
            'Content-Type' => 'font/woff2',
            'Cache-Control' => 'no-cache, no-store, must-revalidate, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
            'Strict-Transport-Security' => 'max-age=63072000; includeSubDomains; preload',
            'Access-Control-Allow-Origin' => 'https://dashboard-mata.vercel.app'
        ]);
    }
    abort(404);
})->where('file', '.*');

// Rute API & RPC dilindungi oleh Rate Limiter untuk mitigasi DDoS / Credential Flooding
Route::middleware('throttle:120,1')->group(function () {
    Route::post('/mata-api/sync-data', [DashboardController::class, 'syncData'])->name('api.sync');
    Route::get('/mata-api/dashboard-data', [DashboardController::class, 'getData'])->name('api.data');
    Route::match(['GET', 'POST'], '/mata-api/rpc', [GasBridgeController::class, 'handleRpc'])->name('api.rpc');
    Route::post('/mata-api/telegram-webhook', [GasBridgeController::class, 'handleTelegramWebhook'])->name('api.telegram.webhook');

    // Fallback aliases
    Route::post('/api/sync-data', [DashboardController::class, 'syncData']);
    Route::get('/api/dashboard-data', [DashboardController::class, 'getData']);
    Route::match(['GET', 'POST'], '/api/rpc', [GasBridgeController::class, 'handleRpc']);
    Route::post('/api/telegram-webhook', [GasBridgeController::class, 'handleTelegramWebhook']);
});
