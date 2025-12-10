<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\JwtAuthController;
use App\Http\Controllers\UserController;

Route::get('/ping', function () {return response()->json(['message' => 'API works!'], 200);});

// A Sanctum-tól eltérően itt nem kell használni a sanctum middleware-t,
// elegendő a konfigurált api guardra hivatkozni.

// --- 1. AUTHENTIKÁCIÓS (TOKEN KEZELÉSI) VÉGPONTOK ---
// Ezek mind api/auth/... alá kerülnek
Route::group([
    'middleware' => 'api',
    'prefix' => 'auth' 
], function ($router) {
    Route::post('register', [JwtAuthController::class, 'register']);
    Route::post('login', [JwtAuthController::class, 'login']);

    // Ezek a tokenekkel kapcsolatos funkciók, de már hitelesítést igényelnek
    Route::post('logout', [JwtAuthController::class, 'logout'])->middleware('auth:api');
    Route::post('refresh', [JwtAuthController::class, 'refresh'])->middleware('auth:api');
});


// --- 2. FELHASZNÁLÓI (USER DATA) ERŐFORRÁSOK ---
// Ezek mind api/users/... alá kerülnek, és minden benne lévő útvonal védett
Route::group([
    'middleware' => ['api', 'auth:api'], // Két middleware alkalmazása: api + auth:api
    'prefix' => 'users' 
], function ($router) {
    
    // Saját adatok elérése: URL: api/users/me
    Route::get('/me', [UserController::class, 'me']); 
    Route::put('/me', [UserController::class, 'updateMe']);

    // Admin végpontok (URL: api/users, api/users/{id})
    // Feltételezve, hogy a UserController végzi az admin jogosultság ellenőrzését
    Route::get('/', [UserController::class, 'index']); 
    Route::get('/{id}', [UserController::class, 'show']);
    Route::delete('/{id}', [UserController::class, 'destroy']);
});

// Példa egy általános, védett API végpontra
/*Route::get('my-protected-resource', function () {
    return ['data' => 'Ez egy védett erőforrás'];
})->middleware('auth:api');
*/