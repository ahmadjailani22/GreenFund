<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\TreeController;

Route::prefix('v1')->group(function () {

    // 🌱 PROJECTS
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/{project}', [ProjectController::class, 'show']);

    // 💰 DONATION
    Route::post('/donations', [DonationController::class, 'store'])
        ->middleware('auth:sanctum'); // donor harus login

    // 🌳 TREES
    Route::get('/trees/{tree}', [TreeController::class, 'show']);

    // 📸 UPLOAD TREE PHOTO
    Route::post('/trees/{tree}/photos', [TreeController::class, 'uploadPhoto'])
        ->middleware('auth:sanctum'); // harus login
});
