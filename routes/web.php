<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Employee\Task\TaskController;
use App\Http\Controllers\Employee\Todo\TodoController;
use App\Http\Controllers\ForgotPasswordController;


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

Route::get('/', function() {
    return redirect()->to('/login');
});

Route::get('/forgot-password', [ForgotPasswordController::class, 'index']);

// Halaman Login, Logout

Route::get('/login', [App\Http\Controllers\LoginController::class, 'index']);
Route::post('/login/submit', [App\Http\Controllers\LoginController::class, 'submit']);
Route::get('/logout', function() {
    Auth::logout();
    return redirect()->to('/login');
});





// Halaman Administrator
Route::group(['middleware' => 'AuthWithRole:Admin','prefix' => 'admin'], function() {

    Route::get('/beranda', [App\Http\Controllers\Admin\Home\AdHomeController::class, 'index']);

});

// Halaman Karyawan
Route::group(['middleware' => 'AuthWithRole:Karyawan','prefix' => 'karyawan'], function() {

    // Halaman Beranda
    Route::get('/beranda', [App\Http\Controllers\Employee\Home\HomeController::class, 'index']);
    Route::get('/absensiinfo', [App\Http\Controllers\Employee\Home\ViewController::class, 'index']);

    // Halaman aktifitas
    Route::get('/aktivitas', [TodoController::class, 'index']);
    Route::get('/aktivitas/hapus/{id}', [TodoController::class, 'destroy']);
    Route::get('/aktivitas/{hari}/{bulan}/{tahun}', [TodoController::class, 'index']);
    Route::post('/tambah-aktivitas', [TodoController::class, 'store']);
    Route::post('/edit-aktivitas', [TodoController::class, 'update']);
    Route::get('/aktivitas/{id}/pindah-status/pekerjaan', [TodoController::class, 'pekerjaan']);
    Route::get('/aktivitas/{id}/pindah-status/dikerjakan', [TodoController::class, 'dikerjakan']);
    Route::get('/aktivitas/{id}/pindah-status/pending', [TodoController::class, 'pending']);
    Route::get('/aktivitas/{id}/pindah-status/selesai', [TodoController::class, 'selesai']);
    
    //Halamn catatan
    Route::get('/beranda/{id}/status-catatan/belum-dikerjakan', [App\Http\Controllers\Employee\Home\HomeController::class, 'belumdikerjakan']);
    Route::get('/riwayat-catatan/{id}/status-catatan/selesai', [App\Http\Controllers\Employee\Home\HomeController::class, 'selesai']);
    Route::post('/tambah-aktivitass', [App\Http\Controllers\Employee\Home\HomeController::class, 'store']);
    Route::post('/absensi', [App\Http\Controllers\Employee\Home\HomeController::class, 'attendance']);  
    Route::post('/edit-catatan', [App\Http\Controllers\Employee\Home\HomeController::class, 'update']);
    Route::post('/edit-riwayat-catatan', [App\Http\Controllers\Employee\Profile\NotesHistoryController::class, 'update']);
    Route::get('/riwayat-catatan', [App\Http\Controllers\Employee\Profile\NotesHistoryController::class, 'index']);
    Route::post('/tambah-catatan', [App\Http\Controllers\Employee\Note\NoteController::class, 'store']);
    Route::get('/beranda/hapus-catatann/{id}', [App\Http\Controllers\Employee\Home\HomeController::class, 'destroy']);
    Route::get('/riwayat-catatan/hapus-catatan/{id}', [App\Http\Controllers\Employee\Profile\NotesHistoryController::class, 'destroy']);
    

    // Halaman Absensi karyawan
    Route::get('/absensi', [App\Http\Controllers\Employee\Attendance\AttendanceController::class, 'index']);
    Route::get('/rekap', [App\Http\Controllers\Employee\AttendanceTables\AttendanceTablesController::class, 'index']);
    Route::get('/unduh-data-absensi', [App\Http\Controllers\Employee\AttendanceTables\AttendanceTablesController::class, 'download']);

    // Halaman Gaji karyawan
    Route::get('/gaji', [App\Http\Controllers\Employee\Salary\SalaryController::class, 'index']);
    Route::get('/detail', [App\Http\Controllers\Employee\Salary\SalaryController::class, 'show']);
    Route::get('/details', [App\Http\Controllers\Employee\Salary\SalaryController::class, 'store']);

    // Halaman Profilkaryawan
    Route::get('/profil', [App\Http\Controllers\Employee\Profile\ProfileController::class, 'index']);
    Route::get('/informasi', [App\Http\Controllers\Employee\Profile\ViewController::class, 'index']);
    Route::post('/edit-profil', [App\Http\Controllers\Employee\Profile\ViewController::class, 'update']);

    // Halaman Pengajuan
    Route::get('/pengajuan-riwayat/hapus-pengajuan/{id}', [App\Http\Controllers\Employee\Application\ApplicationController::class, 'destroy']);
    Route::get('/pengajuan-riwayat', [App\Http\Controllers\Employee\Application\ApplicationController::class, 'index']);
    Route::post('/pengajuan', [App\Http\Controllers\Employee\Application\ApplicationController::class, 'store']);
    Route::get('/unduh-data-izin', [App\Http\Controllers\Employee\Application\ApplicationController::class, 'download']);
 


    

    // Route::get('/riwayat-catatan', [App\Http\Controllers\Employee\Note\NoteController::class, 'index']);
    // Route::post('/catatan', [App\Http\Controllers\Employee\Note\NoteController::class, 'store']);
    // Route::resource('/task', \App\Http\Controllers\Employee\Task\TaskController::class);
});



