<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\LineupController;
use App\Http\Controllers\Api\V1\LineupSlotController;
use App\Http\Controllers\Api\V1\PlayerController;
use App\Http\Controllers\Api\V1\TeamController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::prefix('auth')->group(function (): void {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
    });

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::prefix('auth')->group(function (): void {
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::get('/me', [AuthController::class, 'me']);
        });

        Route::apiResource('teams', TeamController::class);

        Route::get('/teams/{team}/players', [PlayerController::class, 'index']);
        Route::post('/teams/{team}/players', [PlayerController::class, 'store']);
        Route::apiResource('players', PlayerController::class)->except(['index', 'store']);

        Route::get('/teams/{team}/lineups', [LineupController::class, 'index']);
        Route::post('/teams/{team}/lineups', [LineupController::class, 'store']);
        Route::apiResource('lineups', LineupController::class)->except(['index', 'store']);
        Route::patch('/lineups/{lineup}/slots/batch', [LineupController::class, 'batchUpdateSlots']);

        Route::patch('/lineup-slots/{slot}/role', [LineupSlotController::class, 'updateRole']);
        Route::post('/lineup-slots/{slot}/players', [LineupSlotController::class, 'assignPlayer']);
        Route::delete('/lineup-slots/{slot}/players/{player}', [LineupSlotController::class, 'removePlayer']);
        Route::put('/lineup-slots/{slot}/players/reorder', [LineupSlotController::class, 'reorderPlayers']);
        Route::post('/lineup-slots/{slot}/quick-add-player', [PlayerController::class, 'quickAdd']);
    });
});
