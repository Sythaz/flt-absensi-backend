<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('pages.auth.auth-login', [
        'type_menu' => 'dashboard'
    ]);
});

Route::middleware(['auth'])->group(function () {
    Route::get('home', function () {
        return view('pages.dashboard', ['type_menu' => 'home']);
    })->name('home');

    // Resource ini digunakan untuk mengatur data yang terdaftar di dalam aplikasi
    // Jadi langsung mendapatkan routing CRUD (Create, Read, Update, Delete)
    // Fungsi-fungsi yang tersedia adalah:
    // - index: Menampilkan daftar data
    // - create: Menampilkan form untuk membuat data baru
    // - store: Menyimpan data baru
    // - edit: Menampilkan form untuk mengedit data yang sudah ada
    // - update: Menyimpan perubahan pada data yang sudah ada
    // - destroy: Menghapus data
    Route::resource('users', UserController::class);
    Route::resource('companies', CompanyController::class);
    Route::resource('attendances', AttendanceController::class);
    Route::resource('permissions', PermissionController::class);
});
