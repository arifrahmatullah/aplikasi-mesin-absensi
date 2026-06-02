<?php

use App\Http\Controllers\IclockController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ── Protokol iClock ZKTeco — tanpa auth & tanpa CSRF (diakses mesin absen) ──
Route::prefix('iclock')->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])->group(function () {
    Route::get('cdata',      [IclockController::class, 'handshake']);
    Route::post('cdata',     [IclockController::class, 'receiveRecords']);
    Route::get('getrequest', [IclockController::class, 'getrequest']);
    Route::post('devicecmd', [IclockController::class, 'devicecmd']);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
