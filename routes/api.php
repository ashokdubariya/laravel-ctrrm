<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\CommitmentController;
use App\Http\Controllers\Api\InteractionController;
use App\Http\Controllers\Api\HealthScoreController;
use App\Http\Controllers\Api\AlertController;

// Public API routes
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toIso8601String(),
        'version' => '1.0.0'
    ]);
})->middleware('throttle:60,1');

Route::middleware(['auth:sanctum', 'tenant', 'throttle:api'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // Clients API
    Route::apiResource('clients', ClientController::class);
    Route::get('clients/{client}/health-history', [HealthScoreController::class, 'history']);
    Route::post('clients/{client}/calculate-health', [HealthScoreController::class, 'calculate']);
    
    // Commitments API
    Route::apiResource('commitments', CommitmentController::class);
    Route::post('commitments/{commitment}/complete', [CommitmentController::class, 'complete']);
    Route::post('commitments/{commitment}/miss', [CommitmentController::class, 'miss']);
    Route::get('commitments/overdue', [CommitmentController::class, 'overdue']);
    Route::get('commitments/due-soon', [CommitmentController::class, 'dueSoon']);
    
    // Interactions API
    Route::apiResource('interactions', InteractionController::class);
    
    // Alerts API
    Route::get('alerts', [AlertController::class, 'index']);
    Route::post('alerts/{alert}/acknowledge', [AlertController::class, 'acknowledge']);
    Route::post('alerts/mark-all-read', [AlertController::class, 'markAllRead']);
});
