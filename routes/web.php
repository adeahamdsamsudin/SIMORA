<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuditFisikController;
use App\Http\Controllers\Auditor\AuditorController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Petugas\DokumenController as PetugasDokumenController;
use App\Http\Controllers\Sekretariat\DokumenController;
use App\Http\Controllers\LaporanAuditController;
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
        $stats = [
            'total_user'        => \App\Models\User::count(),
            'total_sekretariat' => \App\Models\User::where('role', 'sekretaris')->count(),
            'total_petugas'     => \App\Models\User::where('role', 'user')->count(),
            'total_auditor'     => \App\Models\User::where('role', 'auditor')->count(),
            'total_dokumen'     => \App\Models\Dokumen::count(),
            'dokumen_diajukan'  => \App\Models\Dokumen::where('status', 'diajukan')->count(),
            'dokumen_terverifikasi' => \App\Models\Dokumen::where('status', 'terverifikasi')->count(),
            'dokumen_closed'    => \App\Models\Dokumen::where('status', 'closed')->count(),
        ];
        $recentUsers = \App\Models\User::latest()->take(6)->get();
        return view('admin.dashboard.index', compact('stats', 'recentUsers'));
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
        $userId = Auth::id();
        $stats = [
            'total_dokumen'     => \App\Models\Dokumen::where('pic_id', $userId)->count(),
            'dokumen_proses'    => \App\Models\Dokumen::where('pic_id', $userId)->where('status', 'proses')->count(),
            'dokumen_uploaded'  => \App\Models\Dokumen::where('pic_id', $userId)->where('status', 'uploaded')->count(),
            'dokumen_diajukan'  => \App\Models\Dokumen::where('pic_id', $userId)->where('status', 'diajukan')->count(),
            'dokumen_terverifikasi' => \App\Models\Dokumen::where('pic_id', $userId)->where('status', 'terverifikasi')->count(),
            'dokumen_closed'    => \App\Models\Dokumen::where('pic_id', $userId)->where('status', 'closed')->count(),
        ];
        $recentDokumen = \App\Models\Dokumen::where('pic_id', $userId)
            ->with(['petugas'])
            ->latest()
            ->take(5)
            ->get();
        return view('sekretariat.dashboard.index', compact('stats', 'recentDokumen'));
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

    // Perbaikan Temuan
    Route::get('/sekretariat/temuan', [DokumenController::class, 'temuanIndex'])->name('sekretariat.temuan');
    Route::get('/sekretariat/temuan/{temuanId}/perbaiki', [DokumenController::class, 'formPerbaikanTemuan'])->name('sekretariat.temuan.perbaiki');
    Route::post('/sekretariat/temuan/{temuanId}/perbaiki', [DokumenController::class, 'perbaikiTemuan'])->name('sekretariat.temuan.store-perbaikan');

    // Riwayat Dokumen
    Route::get('/sekretariat/riwayat', [DokumenController::class, 'riwayatIndex'])->name('sekretariat.riwayat');

    // Audit Fisik
    Route::get('/sekretariat/audit-fisik', [AuditFisikController::class, 'sekretariatIndex'])->name('sekretariat.audit-fisik');
    Route::post('/sekretariat/audit-fisik/{id}/selesai', [AuditFisikController::class, 'markAsDone'])->name('sekretariat.audit-fisik.selesai');

    // Laporan Hasil Audit
    Route::get('/sekretariat/laporan', [LaporanAuditController::class, 'sekretariatIndex'])->name('sekretariat.laporan');
});

// ==================== ROUTE PETUGAS (USER) ====================
Route::middleware(['auth', 'role:user'])->group(function () {
    // Dashboard Petugas
    Route::get('/dashboard/user', function () {
        $userId = Auth::id();
        $stats = [
            'total_dokumen'    => \App\Models\Dokumen::where('petugas_id', $userId)->count(),
            'belum_upload'     => \App\Models\Dokumen::where('petugas_id', $userId)->where('status', 'proses')->count(),
            'sudah_upload'     => \App\Models\Dokumen::where('petugas_id', $userId)->where('status', 'uploaded')->count(),
            'diajukan'         => \App\Models\Dokumen::where('petugas_id', $userId)->whereIn('status', ['diajukan','terverifikasi','closed'])->count(),
        ];
        $dokumenTerbaru = \App\Models\Dokumen::where('petugas_id', $userId)
            ->with(['pic'])
            ->latest()
            ->take(5)
            ->get();
        return view('petugas.dashboard.index', compact('stats', 'dokumenTerbaru'));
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
        $stats = [
            'siap_audit'    => \App\Models\Dokumen::where('status', 'terverifikasi')->count(),
            'sedang_audit'  => \App\Models\Dokumen::where('status', 'diajukan')->count(),
            'closed'        => \App\Models\Dokumen::where('status', 'closed')->count(),
            'total'         => \App\Models\Dokumen::whereIn('status', ['terverifikasi','diajukan','closed'])->count(),
        ];
        $antrian = \App\Models\Dokumen::where('status', 'terverifikasi')
            ->with(['petugas', 'pic'])
            ->latest()
            ->take(5)
            ->get();
        return view('auditor.dashboard.index', compact('stats', 'antrian'));
    })->name('dashboard.auditor');

    // Dokumen Audit
    Route::get('/auditor/dokumen-audit', [AuditorController::class, 'dokumenAudit'])->name('auditor.dokumen-audit');
    Route::get('/auditor/dokumen-audit/{id}/show', [AuditorController::class, 'showDokumenAudit'])->name('auditor.dokumen-audit.show');
    Route::post('/auditor/dokumen-audit/{id}/close', [AuditorController::class, 'closeDokumen'])->name('auditor.dokumen-audit.close');

    // Temuan
    Route::get('/auditor/dokumen-audit/{id}/temuan', [AuditorController::class, 'formTemuan'])->name('auditor.temuan.form');
    Route::post('/auditor/dokumen-audit/{id}/temuan', [AuditorController::class, 'storeTemuan'])->name('auditor.temuan.store');
    Route::get('/auditor/data-temuan', [AuditorController::class, 'dataTemuan'])->name('auditor.data-temuan');

    // Riwayat Dokumen
    Route::get('/auditor/riwayat', [AuditorController::class, 'riwayatIndex'])->name('auditor.riwayat');

    // ACC / Tolak Temuan
    Route::post('/auditor/temuan/{temuanId}/acc', [AuditorController::class, 'accTemuan'])->name('auditor.temuan.acc');
    Route::post('/auditor/temuan/{temuanId}/tolak', [AuditorController::class, 'tolakTemuan'])->name('auditor.temuan.tolak');

    // Audit Fisik
    Route::get('/auditor/audit-fisik', [AuditFisikController::class, 'auditorIndex'])->name('auditor.audit-fisik');
    Route::get('/auditor/audit-fisik/create', [AuditFisikController::class, 'create'])->name('auditor.audit-fisik.create');
    Route::post('/auditor/audit-fisik/store', [AuditFisikController::class, 'store'])->name('auditor.audit-fisik.store');
    Route::post('/auditor/audit-fisik/{id}/acc', [AuditFisikController::class, 'acc'])->name('auditor.audit-fisik.acc');
    Route::post('/auditor/audit-fisik/{id}/tolak', [AuditFisikController::class, 'tolak'])->name('auditor.audit-fisik.tolak');

    // Laporan Hasil Audit
    Route::get('/auditor/laporan', [LaporanAuditController::class, 'auditorIndex'])->name('auditor.laporan');
    Route::get('/auditor/laporan/create', [LaporanAuditController::class, 'create'])->name('auditor.laporan.create');
    Route::post('/auditor/laporan/store', [LaporanAuditController::class, 'store'])->name('auditor.laporan.store');
});
