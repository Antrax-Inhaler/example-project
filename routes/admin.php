<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\RolesController;
use App\Http\Controllers\Admin\UserFinanceController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\UserNotesController;

Route::group(['middleware' => ['auth:sanctum']], function () {

    // Auth
    Route::get('auth/create-token', [AuthController::class, 'createToken'])->middleware('permissions:Auth/createAuthTokens');

    // Roles Management
    Route::get('roles', [RolesController::class, 'getRoles'])->middleware('permissions:Roles/get');
    Route::get('roles/{id}', [RolesController::class, 'getRole'])->middleware('permissions:Roles/get');
    Route::get('roles/search/{keywords}', [RolesController::class, 'getRolesBySearch'])->middleware('permissions:Roles/get');
    Route::post('roles', [RolesController::class, 'createRole'])->middleware('permissions:Roles/create');
    Route::patch('roles/{id}', [RolesController::class, 'updateRole'])->middleware('permissions:Roles/update');
    Route::delete('roles/{id}', [RolesController::class, 'deleteRole'])->middleware('permissions:Roles/delete');

    // Users Finance
    Route::get('user-finances/{userId}/by-user-id', [UserFinanceController::class, 'getByUserId']);

    // Users Management
    Route::get('users', [UsersController::class, 'getUsers'])->middleware('permissions:Users/get');
    Route::get('users/search/{searchFor}', [UsersController::class, 'getUsersBySearch'])->middleware('permissions:Users/get');
    Route::get('users/by-email/{email}', [UsersController::class, 'getUserByEmail'])->middleware('permissions:Users/get');
    Route::get('users/{userId}', [UsersController::class, 'getUser'])->middleware('permissions:Users/get');
    Route::get('users/{userId}/withBilling', [UsersController::class, 'getUserWithBilling'])->middleware('permissions:Users/get');
    Route::post('users', [UsersController::class, 'createUser'])->middleware('permissions:Users/add');
    Route::patch('users/{userId}', [UsersController::class, 'updateUser'])->middleware('permissions:Users/update');
    Route::delete('users/{userId}', [UsersController::class, 'deleteUser'])->middleware('permissions:Users/delete');
   Route::get('user-finances/{userId}/by-user-id', [UserFinanceController::class, 'getByUserId'])->middleware('permissions:Users/get');


    // Subscriptions Management
    Route::get('subscriptions', [SubscriptionController::class, 'index'])->middleware('permissions:Subscriptions/get');
    Route::get('subscriptions/{id}', [SubscriptionController::class, 'show'])->middleware('permissions:Subscriptions/get');
    Route::get('subscriptions/search/{keywords}', [SubscriptionController::class, 'search'])->middleware('permissions:Subscriptions/get');
    Route::post('subscriptions', [SubscriptionController::class, 'store'])->middleware('permissions:Subscriptions/create');
    Route::patch('subscriptions/{id}', [SubscriptionController::class, 'update'])->middleware('permissions:Subscriptions/update');
    Route::delete('subscriptions/{id}', [SubscriptionController::class, 'destroy'])->middleware('permissions:Subscriptions/delete');


    // User Notes
    Route::get('users/{userId}/notes', [UserNotesController::class, 'getNotes'])->middleware('permissions:Users/get');
    Route::post('users/{userId}/notes', [UserNotesController::class, 'createNote'])
    ->middleware('permissions:Users/update');
    
});
