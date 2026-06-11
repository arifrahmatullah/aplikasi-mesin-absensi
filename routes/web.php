<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\MahasiswaApiController;
use App\Http\Controllers\PrayerAttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\IclockController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserInfoController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// ── Protokol iClock ZKTeco — tanpa auth & tanpa CSRF ──────────────────────────
Route::prefix('iclock')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->group(function () {
        Route::get('cdata',      [IclockController::class, 'handshake']);
        Route::post('cdata',     [IclockController::class, 'receiveRecords']);
        Route::get('getrequest', [IclockController::class, 'getrequest']);
        Route::post('devicecmd', [IclockController::class, 'devicecmd']);
    });

// ── Halaman yang butuh login ───────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Perangkat
    Route::get('devices/setup',  [DeviceController::class, 'setup'])->name('devices.setup');
    Route::post('devices/setup', [DeviceController::class, 'saveSetup'])->name('devices.setup.save');
    Route::resource('devices', DeviceController::class)
        ->except(['edit'])
        ->parameters(['devices' => 'sn']);
    Route::post('devices/{sn}/cmd', [DeviceController::class, 'sendCmd'])->name('devices.cmd');

    // Pegawai
    Route::resource('users', UserInfoController::class)->except(['show'])
        ->parameters(['users' => 'userid']);
    Route::post('users/{userid}/sync', [UserInfoController::class, 'sync'])->name('users.sync');
    Route::post('users/pull-device',  [UserInfoController::class, 'pullFromDevice'])->name('users.pull');
    Route::post('users/pull-sdk',     [UserInfoController::class, 'pullSdk'])->name('users.pull.sdk');
    Route::get('users/import',          [UserInfoController::class, 'importForm'])->name('users.import');
    Route::get('users/template',        [UserInfoController::class, 'downloadTemplate'])->name('users.template');
    Route::post('users/import',       [UserInfoController::class, 'import'])->name('users.import.store');

    // Kehadiran
    Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');

    // Absen Sholat
    Route::get('prayer',            [PrayerAttendanceController::class, 'index'])->name('prayer.index');
    Route::post('prayer/tolerance', [PrayerAttendanceController::class, 'saveTolerance'])->name('prayer.tolerance');

    // Data Mahasiswa (API eksternal)
    Route::get('mahasiswa',       [MahasiswaApiController::class, 'index'])->name('mahasiswa.index');
    Route::get('mahasiswa/{nim}', [MahasiswaApiController::class, 'show'])->name('mahasiswa.show');
});

// ── Profil (Breeze) ───────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
