<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TreeController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TreeSpeciesController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will be
| assigned to the "web" middleware group, such as the session state
| and CSRF protection middleware.
|
*/

Route::get('/', [DashboardController::class, 'index'])->middleware('auth');

Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess']);
Route::get('/register', [AuthController::class, 'registerPage'])->name('register');
Route::post('/register', [AuthController::class, 'registerProcess']);
Route::get('/signup', [AuthController::class, 'registerPage'])->name('signup');
Route::post('/signup', [AuthController::class, 'registerProcess']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/upload-photo', [AuthController::class, 'uploadPhoto'])->name('upload.photo');
    Route::resource('trees', TreeController::class);
    Route::resource('donations', DonationController::class);
    Route::middleware(['role:admin'])->group(function () {
        Route::post('/donations/{id}/approve', [DonationController::class, 'approve'])->name('admin.donations.approve');
        Route::post('/donations/{id}/reject', [DonationController::class, 'reject'])->name('admin.donations.reject');
        Route::post('/donations/{id}/undo-approve', [DonationController::class, 'undoApprove'])->name('admin.donations.undoApprove');
        Route::post('/donations/{id}/undo-reject', [DonationController::class, 'undoReject'])->name('admin.donations.undoReject');
        Route::get('/admin/trees', [TreeController::class, 'adminIndex'])->name('admin.trees.index');
        Route::post('/admin/trees', [TreeController::class, 'adminStore'])->name('admin.trees.store');
        Route::get('/admin/trees/{tree}/edit', [TreeController::class, 'adminEdit'])->name('admin.trees.edit');
        Route::put('/admin/trees/{tree}', [TreeController::class, 'adminUpdate'])->name('admin.trees.update');
        Route::resource('users', UserController::class);
        Route::resource('tree-species', TreeSpeciesController::class)->parameters(['tree-species' => 'tree_species']);
    });
    Route::resource('projects', ProjectController::class);
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
});

Route::get('/donate', [DonationController::class, 'showDonateForm'])->name('donate.general');
Route::get('/donate/{tree}', [DonationController::class, 'donate'])->name('donate');
Route::get('/donate', [DonationController::class, 'donate'])->name('donate.general');
Route::post('/donate/{tree}', [DonationController::class, 'processDonation'])->name('processDonation');
Route::get('/donasi-sukses', function () {
    return view('donasi_sukses');
})->name('donasi_sukses');
