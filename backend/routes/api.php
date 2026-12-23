<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerImportController;
use App\Http\Controllers\OpportunityController;
use App\Http\Middleware\EnsureCrmAccess;
use Illuminate\Support\Facades\Route;

Route::pattern('customer', '[1-9][0-9]{0,17}');
Route::pattern('opportunity', '[1-9][0-9]{0,17}');
Route::pattern('import', '[1-9][0-9]{0,17}');

Route::get('/health', fn () => ['status' => 'ok']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware(['auth:sanctum', EnsureCrmAccess::class])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/customers', [CustomerController::class, 'index']);
    Route::post('/customers', [CustomerController::class, 'store']);
    Route::get('/customers/{customer}', [CustomerController::class, 'show']);
    Route::patch('/customers/{customer}', [CustomerController::class, 'update']);

    Route::get('/pipeline-stages', [OpportunityController::class, 'stages']);
    Route::get('/opportunities', [OpportunityController::class, 'index']);
    Route::post('/opportunities', [OpportunityController::class, 'store']);
    Route::get('/opportunities/{opportunity}', [OpportunityController::class, 'show']);
    Route::post('/opportunities/{opportunity}/move', [OpportunityController::class, 'move']);
    Route::post('/opportunities/{opportunity}/close', [OpportunityController::class, 'close']);

    Route::prefix('imports/customers')->middleware('can:import-customers')->group(function () {
        Route::post('/preview', [CustomerImportController::class, 'preview']);
        Route::post('/{import}/confirm', [CustomerImportController::class, 'confirm']);
    });
});
