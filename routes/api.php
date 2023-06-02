<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware(['mahasiswa.api'])->prefix('mahasiswa')->group(function () {
    Route::get('profil', [MahasiswaController::class, 'profile']);

    Route::put('set-profile', [MahasiswaController::class, 'set_profile']);

    Route::post('set-password', [MahasiswaController::class, 'set_password']);

    Route::get('history-absen', [MahasiswaController::class, 'history_absen']);

    Route::get('before-absensi/{id}', [MahasiswaController::class, 'before_absen']);

    Route::post('absensi', [MahasiswaController::class, 'absen']);

});

Route::middleware(['dosen.api'])->prefix('dosen')->group(function () {
    Route::get('profil', [DosenController::class, 'profile']);

    Route::put('set-profile', [DosenController::class, 'set_profile']);

    Route::post('set-password', [DosenController::class, 'set_password']);

    Route::get('history-absen', [DosenController::class, 'history_absen']);

    Route::get('history-absen-mahasiswa/{id}/{day}', [DosenController::class, 'history_absen_mahasiswa']);

    Route::get('before-absensi/{id}', [DosenController::class, 'before_absen']);

    Route::post('absensi', [DosenController::class, 'absen']);

    Route::get('history-jadwal', [DosenController::class, 'history_jadwal']);

    Route::get('csv/{id}', [DosenController::class, 'csv_mahasiswa']);
});

// Route::middleware(['cors'])->group(function () {
//     Route::get('/finalproject.vikhatrivicika', 'Controller@finalproject.vikhatrivicika');
// });
// Route::group(['prefix' => 'api', 'middleware' => 'cors'], function () {
//     Route::get('dosen/csv/{id}', [DosenController::class, 'csv_mahasiswa']);
// });