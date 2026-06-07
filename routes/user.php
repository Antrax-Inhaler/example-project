<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicApi\RegisterController;
use App\Http\Controllers\User\UserFinancesController;
use App\Http\Controllers\User\UserProfilesController;

Route::post('verify-account', [RegisterController::class, 'verify']);
Route::post('new-account-verification-email', [RegisterController::class, 'newVerificationEmail']);


// Social Media Login
Route::group(['middleware' => ['auth:sanctum']], function () {
    // User Finances
    Route::get('user-finances/by-current-user', [UserFinancesController::class, 'getByCurrentUser']);

    // User Profile
    Route::get('profile', [UserProfilesController::class, 'getProfile']);
    Route::patch('profile', [UserProfilesController::class, 'updateProfile']);
});
