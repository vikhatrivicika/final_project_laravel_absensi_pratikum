<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/', function () {
    if (request()->session()->has('id_tmu')) {
        return redirect('home');
    }
    return view('index');
})->name('index');

Route::post('login', [AuthController::class, 'actionLogin']);

Route::group(['middleware' => 'admin:ADMIN'], function () {
    Route::get('/home', [AdminController::class, 'home']);
    Route::post('/password', [AdminController::class, 'ganti_password']);

    Route::get('/absensi', [AdminController::class, 'absensi']);

    Route::get('/user', [AdminController::class, 'user']);
    Route::post('/tambah_user', [AdminController::class, 'tambah_user']);
    Route::get('/delete_user/{id}', [AdminController::class, 'delete_user']);
    Route::get('/reset_password/{id}', [AdminController::class, 'reset_password']);
    Route::get('/active/{id}', [AdminController::class, 'AktifivasiUser']);
    Route::get('/deactive/{id}', [AdminController::class, 'NonAktifivasiUser']);


    Route::get('/lab', [AdminController::class, 'lab']);
    Route::post('/tambah_lab', [AdminController::class, 'tambah_lab']);
    Route::get('/hapus_lab/{id}', [AdminController::class, 'hapus_lab']);
    Route::post('/edit_lab/{id}', [AdminController::class, 'edit_lab']);
    Route::get('/download/{id}', [AdminController::class, 'download_qr']);

    Route::get('/matkul', [AdminController::class, 'matkul']);
    Route::post('/tambah_matkul', [AdminController::class, 'tambah_matkul']);
    Route::post('/edit_matkul/{id}', [AdminController::class, 'edit_matkul']);
    Route::get('/hapus_matkul/{id}', [AdminController::class, 'hapus_matkul']);

    Route::get('/jadwal', [AdminController::class, 'jadwal']);
    Route::post('/tambah_jadwal', [AdminController::class, 'tambah_jadwal']);
    Route::post('/edit_jadwal/{id}', [AdminController::class, 'edit_jadwal']);
    Route::get('/hapus_jadwal/{id}', [AdminController::class, 'hapus_jadwal']);
    Route::get('/active-jadwal/{id}', [AdminController::class, 'AktifivasiJadwal']);
    Route::get('/deactive-jadwal/{id}', [AdminController::class, 'NonAktifivasiJadwal']);

    Route::get('/csv_dosen/{id}/{user}', [AdminController::class, 'csv_dosen']);
    Route::get('/csv_mahasiswa/{id}', [AdminController::class, 'csv_mahasiswa']);
    Route::post('/csv_mahasiswa_custom/{id}', [AdminController::class, 'csv_mahasiswa_custom']);

    Route::get('/lokasi', [AdminController::class, 'lokasi']);
    Route::post('/tambah_lokasi', [AdminController::class, 'tambah_lokasi']);
    Route::get('/hapus_lokasi', [AdminController::class, 'hapus_lokasi']);
    Route::get('/terapkan_lokasi', [AdminController::class, 'terapkan_lokasi']);

    Route::get('/logout', [AdminController::class, 'logout']);
});

Route::fallback(function () {
    // Menangani respons 404 di sini
    return response()->view('errors.404', [], 404);
});