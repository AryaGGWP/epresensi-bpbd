<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\PresenceController;

// 1. Landing Page (Halaman Utama)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// 2. Route Login
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 3. Route Admin
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Route Manajemen Pegawai
    Route::get('/admin/pegawai', [AdminController::class, 'index'])->name('admin.pegawai');
    Route::get('/admin/pegawai/create', [AdminController::class, 'create'])->name('admin.pegawai.create');
    Route::post('/admin/pegawai', [AdminController::class, 'store'])->name('admin.pegawai.store');
    
    // Route Edit & Hapus Pegawai
    Route::get('/admin/pegawai/{id}/edit', [AdminController::class, 'edit'])->name('admin.pegawai.edit');
    Route::put('/admin/pegawai/{id}', [AdminController::class, 'update'])->name('admin.pegawai.update');
    Route::delete('/admin/pegawai/{id}', [AdminController::class, 'destroy'])->name('admin.pegawai.destroy');

    // Route Matrix Jadwal
    Route::get('/admin/schedules', [ScheduleController::class, 'index'])->name('admin.schedules.index');
    Route::post('/admin/schedules', [ScheduleController::class, 'store'])->name('admin.schedules.store');
    Route::post('/admin/schedules/reset', [ScheduleController::class, 'reset'])->name('admin.schedules.reset');
    Route::get('/admin/schedules/cetak', [ScheduleController::class, 'cetak'])->name('admin.schedules.cetak');

    // --- FITUR BARU: LOKASI ABSEN (GEOFENCING) ---
    Route::get('/admin/locations', [LocationController::class, 'index'])->name('admin.locations.index');
    Route::post('/admin/locations/store', [LocationController::class, 'store'])->name('admin.locations.store');
    
    // INI YANG BENER BUAT UPDATE (Pakai PUT):
    Route::put('/admin/locations/{id}', [LocationController::class, 'update'])->name('admin.locations.update');
    
    // INI BUAT HAPUS (Pakai DELETE):
    Route::delete('/admin/locations/{id}', [LocationController::class, 'destroy'])->name('admin.locations.destroy');

    Route::resource('shifts', ShiftController::class)->names('admin.shifts');

    Route::get('presences', [PresenceController::class, 'index'])->name('admin.presences.index');
    Route::put('presences/update-status', [PresenceController::class, 'updateStatus'])->name('admin.presences.update-status');
    Route::get('presences/{id}/detail', [PresenceController::class, 'show'])->name('admin.presences.show');

    Route::get('/admin/presences/rekap', [App\Http\Controllers\PresenceController::class, 'rekap'])->name('admin.presences.rekap');
    Route::post('/admin/pejabats', [App\Http\Controllers\PresenceController::class, 'storePejabat'])->name('admin.pejabats.store');
    Route::delete('/admin/pejabats/{id}', [App\Http\Controllers\PresenceController::class, 'destroyPejabat'])->name('admin.pejabats.destroy');

    // CRUD Kelola Pengumuman
    Route::get('/admin/announcements', [App\Http\Controllers\AnnouncementController::class, 'index'])->name('admin.announcements.index');
    Route::post('/admin/announcements', [App\Http\Controllers\AnnouncementController::class, 'store'])->name('admin.announcements.store');
    Route::put('/admin/announcements/{id}', [App\Http\Controllers\AnnouncementController::class, 'update'])->name('admin.announcements.update');
    Route::delete('/admin/announcements/{id}', [App\Http\Controllers\AnnouncementController::class, 'destroy'])->name('admin.announcements.destroy');


    Route::get('/admin/faq', function () {return view('admin.faq');})->name('admin.faq');});

// 4. Route Pegawai
Route::middleware(['auth:pegawai'])->group(function () {
    Route::get('/pegawai/dashboard', function () {
        return "Halo Pegawai";
    })->name('pegawai.dashboard');
});