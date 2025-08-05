<?php

use Illuminate\Support\Facades\Route;

// Import semua controller yang dibutuhkan dengan alias untuk menghindari konflik
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\WorkflowController as AdminWorkflowController;
// routes/web.php
// Di dalam grup admin
use App\Http\Controllers\Admin\DocumentController;
// andraachmad/pet-care-clinic.fe/pet-care-clinic.FE-24823bafeabba62c236bc778e3759f21845d08c5/routes/web.php

// ✅ Admin Area (with auth + admin middleware)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // TAMBAHKAN BARIS INI UNTUK REDIRECT
    Route::get('/', fn() => redirect()->route('admin.dashboard'));

    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
    Route::get('/analytics', fn() => view('admin.analytics'))->name('admin.analytics');
    Route::get('/profile', fn() => view('admin.profile'))->name('admin.profile');
});
Route::post('projects/{project}/documents', [DocumentController::class, 'store'])->name('documents.store');
Route::delete('documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
/*
|--------------------------------------------------------------------------
| Rute Halaman Publik (Untuk Semua Pengunjung)
|
| Rute ini tidak memerlukan login sama sekali.
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/services', [PublicController::class, 'services'])->name('services');


/*
|--------------------------------------------------------------------------
| Rute Untuk User yang Sudah Login
|
| Semua rute di dalam grup ini dijaga oleh middleware 'auth'.
| Pengguna harus login untuk mengaksesnya.
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Arahkan /dashboard ke halaman tracking untuk user biasa
    Route::get('/dashboard', function() {
        return redirect()->route('tracking');
    })->name('dashboard');

    // Rute untuk halaman profil user
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute untuk halaman pelacakan proyek
    Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking');
    Route::get('/tracking/{project}', [TrackingController::class, 'show'])->name('tracking.show');
});


/*
|--------------------------------------------------------------------------
| Rute Panel Admin
|
| Semua rute di sini dijaga oleh middleware 'auth' dan 'admin'.
| Hanya admin yang bisa mengaksesnya. Prefix 'admin' dan nama 'admin.'
| ditambahkan secara otomatis.
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin -> admin/dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // CRUD Proyek -> admin/projects, admin/projects/create, dll.
    Route::resource('projects', AdminProjectController::class);

    // Rute untuk mengelola alur kerja (workflow)
    Route::post('projects/{project}/workflows', [AdminWorkflowController::class, 'store'])->name('workflows.store');
    Route::delete('workflows/{workflow}', [AdminWorkflowController::class, 'destroy'])->name('workflows.destroy');
});


/*
|--------------------------------------------------------------------------
| Rute Autentikasi Bawaan
|
| File ini menangani semua logika login, register, logout, dll.
| Biarkan ini di bagian paling bawah.
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';