<?php

use Illuminate\Support\Facades\Route;
use App\Enums\socailmediaPlatforms;
use App\Http\Controllers\Api\PlatformConnectionController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome', ['platforms' => socailmediaPlatforms::cases()]);
});
Route::middleware('platform')->group(function () {
    Route::get('/auth/{platform}/redirect', [PlatformConnectionController::class, 'connect']);
    Route::get('/auth/{platform}/callback', [PlatformConnectionController::class, 'saveConnection']);
});
Route::get('/auth/disconnect/{platformConnection}', [PlatformConnectionController::class, 'disconnect']);
Route::get('/dashboard', [DashboardController::class, 'index']);

Route::post('/logout', function () {
    auth()->logout();
    return redirect('/')->with('success', 'Logged out successfully');
})->name('logout');
