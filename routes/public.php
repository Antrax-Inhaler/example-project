<?php

use App\Http\Controllers\Common\AppController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Common\GeoFunctionsController;
use App\Http\Controllers\PublicApi\RegisterController;
use App\Http\Controllers\PublicApi\LoginController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
// Init App
Route::get('initial-state', [AppController::class, 'getInitState']);

Route::get('get-countries', [GeoFunctionsController::class, 'getAllCountries']);
Route::get('timezones', [GeoFunctionsController::class, 'getTimeZones']);
Route::get('currencies', [GeoFunctionsController::class, 'getAllCurrencies']);

// Auth and Registration
Route::post('register', [RegisterController::class, 'register']);

Route::post('login', [LoginController::class, 'login'])->middleware(['throttle:5,5']);
Route::get('logout', [LoginController::class, 'logout']);
Route::post('password-reset-request', [LoginController::class, 'passResetRequest']);
Route::post('password-reset', [LoginController::class, 'passReset']);
Route::get('password-reset/{token}', [LoginController::class, 'getPasswordResetByToken']);

Route::get('csrf-cookie', function () {
    $cookie = cookie('XSRF-TOKEN', csrf_token(), 60); // 60 minutes expiration

    return response()->json(['message' => 'CSRF cookie'])->withCookie($cookie);
});

Route::get('health-check', function () {
    $health = [
        'app' => 'healthy',
    ];

    $status = collect($health)->contains('FAILED') ? 500 : 200;

    return response()->json($health, $status);
})->withoutMiddleware([
    \Illuminate\Cookie\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class
]);
