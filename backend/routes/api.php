<?php

use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'status'   => 'ok',
        'app'      => config('app.name'),
        'time'     => now()->toIso8601String(),
        'timezone' => config('app.timezone'),
        'php'      => PHP_VERSION,
    ]);
});