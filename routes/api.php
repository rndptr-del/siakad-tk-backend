<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PaymentController;
/*
|--------------------------------------------------------------------------
| API Routes for SIAKAD-TK
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for SIAKAD-TK application.
|
*/

// Resource routes
Route::apiResource( 'siswas',  SiswaController::class);
Route::apiResource('kelas', KelasController::class);
Route::apiResource('gurus', GuruController::class);
Route::apiResource('mapels', MapelController::class);
Route::apiResource('absensis', AbsensiController::class);
Route::apiResource('nilais', NilaiController::class);
Route::apiResource('pembayarans', PembayaranController::class);

// Contoh route custom (jika ada)
Route::post('/absensis/{id}/mark', [AbsensiController::class, 'markAttendance']);
Route::get('/siswas/{id}/nilai', [NilaiController::class, 'getNilaiSiswa']);
Route::post('/payment', [PaymentController::class, 'createTransaction']);
Route::post('/payment/callback', [PaymentController::class, 'callback']);