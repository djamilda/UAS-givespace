<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;
<<<<<<< HEAD
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\StoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TransactionController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
// Halaman Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.store');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

=======

/*
|--------------------------------------------------------------------------
| AUTH USER
|--------------------------------------------------------------------------
*/

// Halaman Login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

// Halaman Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| AUTH ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.store');


/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

// Dashboard User
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Halaman User
>>>>>>> origin/main
Route::view('/campaign', 'campaign')->name('campaign');
Route::view('/cerita', 'cerita')->name('cerita');
Route::view('/donasi', 'donasi')->name('donasi');
Route::view('/donatur', 'donatur')->name('donatur');
Route::view('/pengaturan', 'pengaturan')->name('pengaturan');

<<<<<<< HEAD
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('campaign', CampaignController::class);
    Route::resource('cerita', StoryController::class);
    Route::resource('user', UserController::class);
    Route::resource('donasi', TransactionController::class)->except(['create', 'store']);
    Route::view('/donatur', 'admin.donatur')->name('donatur');
    Route::view('/laporan', 'admin.laporan')->name('laporan');
    Route::view('/pengaturan', 'admin.pengaturan')->name('pengaturan');
=======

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

>>>>>>> origin/main
});