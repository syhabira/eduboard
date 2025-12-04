<?php

use App\Http\Controllers\JurusanController;
use App\Http\Controllers\TahunAjarController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\DetailKelasController;
use Illuminate\Support\Facades\Route;
use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\User;
use App\Models\TahunAjar;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $stats = [
        'siswa' => Siswa::count(),
        'jurusan' => Jurusan::count(),
        'kelas' => Kelas::count(),
        'user' => User::count(),
        'tahunAjar' => TahunAjar::count(),
    ];

    $latestSiswa = Siswa::orderByDesc('created_at')->limit(5)->get();
    $latestKelas = Kelas::with(['jurusan', 'tahunAjar'])->orderByDesc('created_at')->limit(5)->get();

    return view('dashboard', compact('stats', 'latestSiswa', 'latestKelas'));
})->middleware(['auth', 'admin', 'verified'])->name('dashboard');

Route::middleware(['auth', 'admin', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

  Route::middleware(['auth', 'admin', 'verified'])->group(function () {                                                                  
      Route::resource('jurusan', JurusanController::class); 
      Route::resource('tahunajar', TahunAjarController::class); 
      Route::patch('tahunajar/{tahunajar}/activate', [TahunAjarController::class, 'setActive'])->name('tahunajar.activate');
      Route::resource('siswa', SiswaController::class); 
      Route::post('siswa/{siswa}/move-class', [SiswaController::class, 'moveClass'])->name('siswa.moveClass');
      Route::resource('kelas', KelasController::class); 
      Route::resource('detailkelas', DetailKelasController::class); 
      Route::resource('users', UserController::class)->except(['show']); 
      Route::get('admin-settings', [UserController::class, 'settings'])->name('users.settings');

  });      


require __DIR__.'/auth.php';
