<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\KhsController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\UnitKerjaController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\AuthController;

// Debug Routes (untuk testing login)
Route::get('/debug/users', function () {
    return User::all();
});

Route::get('/debug/check-guru', function () {
    $guru = User::where('email', 'guru@example.com')->first();
    if ($guru) {
        $passwordCheck = Hash::check('password', $guru->password);
        return [
            'guru_found' => true,
            'guru' => $guru->only(['id', 'name', 'email', 'role']),
            'password_check_with_password' => $passwordCheck,
            'password_check_with_guru123' => Hash::check('guru123', $guru->password),
        ];
    }
    return ['guru_found' => false];
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes - Memerlukan login
Route::middleware('auth')->group(function () {
    Route::get('/', [KhsController::class, 'index'])->name('home');

    // Routes untuk KHS Management
    Route::prefix('khs')->group(function () {
        Route::get('/', [KhsController::class, 'index'])->name('khs.index');
        Route::get('create', [KhsController::class, 'create'])->name('khs.create')->middleware('role:admin');
        Route::post('/', [KhsController::class, 'store'])->name('khs.store')->middleware('role:admin');
        Route::get('{kh}/edit', [KhsController::class, 'edit'])->name('khs.edit')->middleware('role:admin');
        Route::put('{kh}', [KhsController::class, 'update'])->name('khs.update')->middleware('role:admin');
        Route::delete('{kh}', [KhsController::class, 'destroy'])->name('khs.destroy')->middleware('role:admin');
        Route::get('cetak', [KhsController::class, 'cetak'])->name('khs.cetak');
    });

    // Routes untuk Guru Management
    Route::get('guru', [GuruController::class, 'index'])->name('guru.index');
    Route::get('guru/create', [GuruController::class, 'create'])->name('guru.create')->middleware('role:admin');
    Route::post('guru', [GuruController::class, 'store'])->name('guru.store')->middleware('role:admin');
    Route::get('guru/{guru}', [GuruController::class, 'show'])->name('guru.show');
    Route::get('guru/{guru}/edit', [GuruController::class, 'edit'])->name('guru.edit')->middleware('role:admin');
    Route::put('guru/{guru}', [GuruController::class, 'update'])->name('guru.update')->middleware('role:admin');
    Route::delete('guru/{guru}', [GuruController::class, 'destroy'])->name('guru.destroy')->middleware('role:admin');

    // Routes untuk Jabatan Management
    Route::get('jabatan', [JabatanController::class, 'index'])->name('jabatan.index');
    Route::get('jabatan/create', [JabatanController::class, 'create'])->name('jabatan.create')->middleware('role:admin');
    Route::post('jabatan', [JabatanController::class, 'store'])->name('jabatan.store')->middleware('role:admin');
    Route::get('jabatan/{jabatan}', [JabatanController::class, 'show'])->name('jabatan.show');
    Route::get('jabatan/{jabatan}/edit', [JabatanController::class, 'edit'])->name('jabatan.edit')->middleware('role:admin');
    Route::put('jabatan/{jabatan}', [JabatanController::class, 'update'])->name('jabatan.update')->middleware('role:admin');
    Route::delete('jabatan/{jabatan}', [JabatanController::class, 'destroy'])->name('jabatan.destroy')->middleware('role:admin');

    // Routes untuk Unit Kerja Management
    Route::get('unit-kerja', [UnitKerjaController::class, 'index'])->name('unit-kerja.index');
    Route::get('unit-kerja/create', [UnitKerjaController::class, 'create'])->name('unit-kerja.create')->middleware('role:admin');
    Route::post('unit-kerja', [UnitKerjaController::class, 'store'])->name('unit-kerja.store')->middleware('role:admin');
    Route::get('unit-kerja/{unitKerja}', [UnitKerjaController::class, 'show'])->name('unit-kerja.show');
    Route::get('unit-kerja/{unitKerja}/edit', [UnitKerjaController::class, 'edit'])->name('unit-kerja.edit')->middleware('role:admin');
    Route::put('unit-kerja/{unitKerja}', [UnitKerjaController::class, 'update'])->name('unit-kerja.update')->middleware('role:admin');
    Route::delete('unit-kerja/{unitKerja}', [UnitKerjaController::class, 'destroy'])->name('unit-kerja.destroy')->middleware('role:admin');

    // Routes untuk Mata Pelajaran Management
    Route::get('mata-pelajaran', [MataPelajaranController::class, 'index'])->name('mata-pelajaran.index');
    Route::get('mata-pelajaran/create', [MataPelajaranController::class, 'create'])->name('mata-pelajaran.create')->middleware('role:admin');
    Route::post('mata-pelajaran', [MataPelajaranController::class, 'store'])->name('mata-pelajaran.store')->middleware('role:admin');
    Route::get('mata-pelajaran/{mataPelajaran}', [MataPelajaranController::class, 'show'])->name('mata-pelajaran.show');
    Route::get('mata-pelajaran/{mataPelajaran}/edit', [MataPelajaranController::class, 'edit'])->name('mata-pelajaran.edit')->middleware('role:admin');
    Route::put('mata-pelajaran/{mataPelajaran}', [MataPelajaranController::class, 'update'])->name('mata-pelajaran.update')->middleware('role:admin');
    Route::delete('mata-pelajaran/{mataPelajaran}', [MataPelajaranController::class, 'destroy'])->name('mata-pelajaran.destroy')->middleware('role:admin');
});



