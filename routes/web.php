<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\UsulanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PrioritasController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/up', function () {
    return response('OK', 200);
});

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // ================= PRIORITAS SAW =================
    Route::get('/prioritas/data-usulan', [UsulanController::class, 'dataUsulanPrioritas'])
        ->name('prioritas.data-usulan');
    Route::get('/prioritas/data-kriteria', [KriteriaController::class, 'index'])
        ->name('prioritas.data-kriteria');
    Route::get('/prioritas/penilaian-alternatif',[PrioritasController::class, 'penilaianAlternatif']
        )->name('prioritas.penilaian-alternatif');
    Route::get('/prioritas/normalisasi',[PrioritasController::class, 'normalisasi']
        )->name('prioritas.normalisasi');
    Route::get('/prioritas/hasil-prioritas',[PrioritasController::class, 'hasilPrioritas']
        )->name('prioritas.hasil-prioritas');
    Route::get('/prioritas/cetak/{id}',[PrioritasController::class, 'cetakPrioritas'])
        ->name('prioritas.cetak');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- ADMIN ---
    Route::middleware(['role:Superadmin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
    });
    
    // --- USULAN WORKFLOW ---
    Route::get('/usulan', [UsulanController::class, 'index'])->name('usulan.index');
    Route::get('/usulan/create', [UsulanController::class, 'create'])->name('usulan.create');
    Route::post('/usulan', [UsulanController::class, 'store'])->name('usulan.store');
    Route::get('/usulan/{usulan}', [UsulanController::class, 'show'])->name('usulan.show');
    Route::get('/usulan/gis/{id}', [UsulanController::class, 'lihatGis'])->name('usulan.gis');
    Route::get('/usulan/{usulan}/edit', [UsulanController::class, 'edit'])->name('usulan.edit');
    Route::put('/usulan/{usulan}', [UsulanController::class, 'update'])->name('usulan.update');
    Route::delete('/usulan/{usulan}', [UsulanController::class, 'destroy'])->name('usulan.destroy');

    Route::post('/usulan/check-location', [UsulanController::class, 'checkLocation'])->name('usulan.checkLocation');
    Route::get('/usulan/export/excel', [UsulanController::class, 'exportExcel'])->name('usulan.export.excel');
    // Workflow Actions
    Route::post('/usulan/{usulan}/verifikasi-ulp', [UsulanController::class, 'verifikasiUlp'])->name('usulan.verifikasiUlp');
    Route::post('/usulan/{usulan}/proses-perencanaan', [UsulanController::class, 'prosesPerencanaan'])->name('usulan.prosesPerencanaan');
    Route::post('/usulan/{usulan}/resubmit', [UsulanController::class, 'resubmit'])->name('usulan.resubmit');

    // --- NOTIFICATIONS ---
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/{notification}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('markAsRead');
        Route::post('/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('markAllAsRead');
        Route::delete('/{notification}', [NotificationController::class, 'destroy'])->name('destroy');
    });

});

require __DIR__.'/auth.php';