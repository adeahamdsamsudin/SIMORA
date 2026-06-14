<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auditor\AuditorController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Petugas\DokumenController as PetugasDokumenController;
use App\Http\Controllers\Sekretariat\DokumenController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// ==================== ROUTE UMUM ====================
Route::get('/', function () {
    return view('welcome');
});

// ==================== ROUTE AUTH ====================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==================== DASHBOARD REDIRECT ====================
Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user && $user->role == 'admin') {
        return redirect('/dashboard/admin');
    } elseif ($user && $user->role == 'sekretaris') {
        return redirect('/dashboard/sekretariat');
    } elseif ($user && $user->role == 'auditor') {
        return redirect('/dashboard/auditor');
    } elseif ($user && $user->role == 'user') {
        return redirect('/dashboard/user');
    }
    return redirect('/login');
})->middleware(['auth'])->name('dashboard');

// ==================== ROUTE ADMIN ====================
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard Admin
    Route::get('/dashboard/admin', function () {
        return view('admin.dashboard.index');
    })->name('dashboard.admin');

    // Manajemen User
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users/store', [UserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
});

// ==================== ROUTE SEKRETARIAT ====================
Route::middleware(['auth', 'role:sekretaris'])->group(function () {
    // Dashboard Sekretariat
    Route::get('/dashboard/sekretariat', function () {
        return view('sekretariat.dashboard.index');
    })->name('dashboard.sekretariat');

    // Data Internal (CRUD Dokumen)
    Route::get('/sekretariat/data-internal', [DokumenController::class, 'index'])->name('sekretariat.data-internal');
    Route::get('/sekretariat/data-internal/create', [DokumenController::class, 'create'])->name('sekretariat.data-internal.create');
    Route::post('/sekretariat/data-internal/store', [DokumenController::class, 'store'])->name('sekretariat.data-internal.store');
    Route::get('/sekretariat/data-internal/{id}', [DokumenController::class, 'show'])->name('sekretariat.data-internal.show');
    Route::get('/sekretariat/data-internal/{id}/edit', [DokumenController::class, 'edit'])->name('sekretariat.data-internal.edit');
    Route::put('/sekretariat/data-internal/{id}', [DokumenController::class, 'update'])->name('sekretariat.data-internal.update');
    Route::delete('/sekretariat/data-internal/{id}', [DokumenController::class, 'destroy'])->name('sekretariat.data-internal.destroy');

    // Verifikasi ke Auditor
    Route::post('/sekretariat/data-internal/{id}/verifikasi', [DokumenController::class, 'verifikasi'])->name('sekretariat.data-internal.verifikasi');

    // Pengajuan
    Route::get('/sekretariat/pengajuan', [DokumenController::class, 'pengajuanIndex'])->name('sekretariat.pengajuan');
    Route::get('/sekretariat/pengajuan/{id}/form', [DokumenController::class, 'formPengajuan'])->name('sekretariat.pengajuan.form');
    Route::post('/sekretariat/pengajuan/{id}/store', [DokumenController::class, 'storePengajuan'])->name('sekretariat.pengajuan.store');
    Route::get('/sekretariat/pengajuan/{id}/show', [DokumenController::class, 'showPengajuan'])->name('sekretariat.pengajuan.show');
    Route::get('/sekretariat/pengajuan/{id}/edit', [DokumenController::class, 'editPengajuan'])->name('sekretariat.pengajuan.edit');
    Route::put('/sekretariat/pengajuan/{id}/update', [DokumenController::class, 'updatePengajuan'])->name('sekretariat.pengajuan.update');
});

// ==================== ROUTE PETUGAS (USER) ====================
Route::middleware(['auth', 'role:user'])->group(function () {
    // Dashboard Petugas
    Route::get('/dashboard/user', function () {
        return view('petugas.dashboard.index');
    })->name('dashboard.user');

    // Dokumen Petugas
    Route::get('/petugas/dokumen', [PetugasDokumenController::class, 'index'])->name('petugas.dokumen');
    Route::get('/petugas/dokumen/{id}/upload', [PetugasDokumenController::class, 'upload'])->name('petugas.dokumen.upload');
    Route::post('/petugas/dokumen/{id}/upload', [PetugasDokumenController::class, 'storeUpload'])->name('petugas.dokumen.store-upload');
    Route::get('/petugas/dokumen/{id}', [PetugasDokumenController::class, 'show'])->name('petugas.dokumen.show');
});


// ==================== ROUTE AUDITOR ====================
Route::middleware(['auth', 'role:auditor'])->group(function () {
    // Dashboard Auditor
    Route::get('/dashboard/auditor', function () {
        return view('auditor.dashboard.index');
    })->name('dashboard.auditor');

    // Dokumen Audit
    Route::get('/auditor/dokumen-audit', [AuditorController::class, 'dokumenAudit'])->name('auditor.dokumen-audit');
    Route::get('/auditor/dokumen-audit/{id}/show', [AuditorController::class, 'showDokumenAudit'])->name('auditor.dokumen-audit.show');
    Route::post('/auditor/dokumen-audit/{id}/close', [AuditorController::class, 'closeDokumen'])->name('auditor.dokumen-audit.close');
});
