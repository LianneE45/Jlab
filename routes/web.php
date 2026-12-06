<?php

use App\Http\Controllers\AlamatIpController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InsidenController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\PerangkatController;
use App\Http\Controllers\TopologiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('perangkat', PerangkatController::class)->except(['create', 'show', 'edit']);
    Route::resource('alamat-ip', AlamatIpController::class)
    ->names('ip')
    ->parameters(['alamat-ip' => 'alamatIp'])
    ->except(['create', 'show', 'edit']);

    Route::get('/topologi', [TopologiController::class, 'index'])->name('topologi.index');
    Route::post('/topologi', [TopologiController::class, 'store'])->name('topologi.store');
    Route::patch('/topologi/{topologi}/toggle', [TopologiController::class, 'toggleStatus'])->name('topologi.toggle');
    Route::delete('/topologi/{topologi}', [TopologiController::class, 'destroy'])->name('topologi.destroy');

    Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
    Route::post('/monitoring/ping', [MonitoringController::class, 'ping'])->name('monitoring.ping');
    Route::delete('/monitoring/riwayat/bersihkan', [MonitoringController::class, 'bersihkanRiwayat'])->name('monitoring.riwayat.clear');
    Route::delete('/monitoring/riwayat/{riwayat}', [MonitoringController::class, 'destroyRiwayat'])->name('monitoring.riwayat.destroy');
    Route::resource('insiden', InsidenController::class)->except(['create', 'show', 'edit']);
});