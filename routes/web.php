<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChemicalController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\StationController;
use App\Http\Controllers\ToolController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/forgot-password', [AuthController::class, 'forgot']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('demo.auth')->group(function () {
    Route::get('/dashboard', [StationController::class, 'dashboard']);
    Route::get('/stations', [StationController::class, 'index']);
    Route::get('/stations/{code}', [StationController::class, 'show']);
    Route::get('/approvals', fn () => app(StationController::class)->notInDemo('approvals'));
    Route::get('/manuals', fn () => app(StationController::class)->notInDemo('manuals'));
    Route::get('/stations/{code}/staff', fn (string $code) => app(StationController::class)->notInDemo('staff'));

    Route::get('/stations/{code}/activity', [ActivityController::class, 'index']);
    Route::get('/stations/{code}/activity/export', [ActivityController::class, 'export']);
    Route::get('/stations/{code}/activity/create', [ActivityController::class, 'create']);
    Route::post('/stations/{code}/activity', [ActivityController::class, 'store']);
    Route::get('/stations/{code}/activity/{activity}/edit', [ActivityController::class, 'edit']);
    Route::put('/stations/{code}/activity/{activity}', [ActivityController::class, 'update']);
    Route::delete('/stations/{code}/activity/{activity}', [ActivityController::class, 'destroy']);

    Route::get('/stations/{code}/tools', [ToolController::class, 'index']);
    Route::get('/stations/{code}/tools/create', [ToolController::class, 'create']);
    Route::post('/stations/{code}/tools', [ToolController::class, 'store']);
    Route::get('/stations/{code}/tools/{tool}/edit', [ToolController::class, 'edit']);
    Route::put('/stations/{code}/tools/{tool}', [ToolController::class, 'update']);
    Route::delete('/stations/{code}/tools/{tool}', [ToolController::class, 'destroy']);

    Route::get('/stations/{code}/chemicals', [ChemicalController::class, 'index']);
    Route::get('/stations/{code}/chemicals/create', [ChemicalController::class, 'create']);
    Route::post('/stations/{code}/chemicals', [ChemicalController::class, 'store']);
    Route::get('/stations/{code}/chemicals/{chemical}/edit', [ChemicalController::class, 'edit']);
    Route::put('/stations/{code}/chemicals/{chemical}', [ChemicalController::class, 'update']);
    Route::delete('/stations/{code}/chemicals/{chemical}', [ChemicalController::class, 'destroy']);

    Route::get('/stations/{code}/parts', [PartController::class, 'index']);
    Route::get('/stations/{code}/parts/create', [PartController::class, 'create']);
    Route::post('/stations/{code}/parts', [PartController::class, 'store']);
    Route::get('/stations/{code}/parts/{part}/edit', [PartController::class, 'edit']);
    Route::put('/stations/{code}/parts/{part}', [PartController::class, 'update']);
    Route::delete('/stations/{code}/parts/{part}', [PartController::class, 'destroy']);
});
