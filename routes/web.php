<?php

use App\Livewire\Admin\AdminPanel;
use App\Livewire\JadwalHarian;
use App\Livewire\ReservasiForm;
use App\Livewire\ReservasiSaya;
use App\Livewire\RuanganFilter;
use Illuminate\Support\Facades\Route;

// Landing lorong 3D (publik)
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    // Halaman user
    Route::get('/dashboard', RuanganFilter::class)->name('dashboard');
    Route::get('/reservasi', ReservasiForm::class)->name('reservasi');
    Route::get('/reservasi-saya', ReservasiSaya::class)->name('reservasi-saya');
    Route::get('/jadwal', JadwalHarian::class)->name('jadwal');

    // Ruang reservasi interaktif (laptop = dashboard, papan = jadwal)
    Route::get('/reservasi-stage', function () {
        if (auth()->user() && auth()->user()->role === 'admin') {
            return redirect()->route('admin');
        }
        return view('reservasi-stage');
    })->name('reservasi-stage');

    // Khusus admin
    Route::middleware('admin')->group(function () {
        Route::get('/admin', AdminPanel::class)->name('admin');
        Route::get('/admin-stage', function () {
            return redirect()->route('admin');
        })->name('admin-stage');
    });
});

require __DIR__.'/auth.php';
