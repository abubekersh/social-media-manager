<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostController;


Route::prefix('test')->group(function () {
    // Route::post('/publish', fn() => response()->json(['name' => 'kebe']));
    Route::post('/publish', [PostController::class, 'publish']);
    Route::get('/platforms', [PostController::class, 'getPlatforms']);
});



// Route::middleware('auth:sanctum')->group(function () {
//     Route::get('/user', function (Request $request) {
//         return $request->user();
//     });

//     Route::post('/posts', [PostController::class, 'store']);
//     Route::post('/posts/publish', [PostController::class, 'publish']);

//     Route::get('/platforms', [PostController::class, 'getPlatforms']);
//     Route::post('/platforms/{platform}/connect', [PostController::class, 'connectPlatform']);
//     Route::delete('/platforms/{platform}/disconnect', [PostController::class, 'disconnectPlatform']);
// });
