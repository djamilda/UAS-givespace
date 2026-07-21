<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

// Dashboard User
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index']);

// Halaman User
Route::view('/campaign', 'campaign')->name('campaign');
Route::view('/cerita', 'cerita')->name('cerita');
Route::view('/donasi', 'donasi')->name('donasi');
Route::view('/donatur', 'donatur')->name('donatur');
Route::view('/pengaturan', 'pengaturan')->name('pengaturan');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::view('/campaign', 'admin.campaign')->name('campaign');

    Route::view('/cerita', 'admin.cerita')->name('cerita');

    Route::view('/donasi', 'admin.donasi')->name('donasi');

    Route::view('/donatur', 'admin.donatur')->name('donatur');

    Route::view('/laporan', 'admin.laporan')->name('laporan');

    Route::view('/user', 'admin.user')->name('user');

    Route::view('/pengaturan', 'admin.pengaturan')->name('pengaturan');

});