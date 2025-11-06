<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;

// Authentication Routes
Route::controller(AuthController::class)->group(function () {
    Route::post('/login', 'login')->name('login');

    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', 'logout');
        Route::get('/me', 'me');
        Route::post('/refresh', 'refresh');
    });
});


// non admin
Route::middleware('auth:api')->group(function () {
    Route::get('/customers', [CustomerController::class, 'index']);
    Route::get('/customers/{customer}', [CustomerController::class, 'show']);
    Route::get('/packages', [PackageController::class, 'index']);
    Route::get('/packages/{package}', [PackageController::class, 'show']);

    // Ticket routes
    Route::post('/tickets/{ticket}/assign', [TicketController::class, 'assignTicket']);
    Route::post('/tickets/{ticket}/evidence', [TicketController::class, 'updateEvidence']);

    Route::middleware('role:admin,noc')->group(function () {
        Route::post('/tickets/{ticket}/change-status', [TicketController::class, 'changeStatus']);
    });

    Route::middleware('role:admin,cs')->group(function () {
        Route::get('/tickets/customer-packages', [TicketController::class, 'getCustomerPackages']);
    });

    Route::apiResource('tickets', TicketController::class);

});

// route lainnya hanya untuk admin
Route::middleware(['auth:api', 'role:admin'])->group(function () {
    Route::apiResource('customers', CustomerController::class)->except(['index', 'show']);
    Route::apiResource('packages', PackageController::class)->except(['index', 'show']);
    Route::apiResource('users', UserController::class);
});




// Fallback route untuk menangani endpoint yang tidak ditemukan
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Endpoint tidak ditemukan.'
    ], 404);
});
