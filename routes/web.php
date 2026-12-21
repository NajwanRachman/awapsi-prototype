<?php

use App\Http\Controllers\ArsipController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanKhususController;
use App\Http\Controllers\MatchSummaryController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SuratTugasController;
use App\Http\Controllers\VerifikasiSuratController;
use App\Http\Controllers\WasitController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware(['auth', 'role:ketua,manager,wasit'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data Master Wasit (BR-03: Ketua & Manager lihat, hanya Ketua kelola)
    Route::middleware('role:ketua,manager')->group(function () {
        Route::get('/wasit', [WasitController::class, 'index'])->name('wasit.index');
        Route::get('/wasit/create', [WasitController::class, 'create'])->middleware('role:ketua')->name('wasit.create');
        Route::post('/wasit', [WasitController::class, 'store'])->middleware('role:ketua')->name('wasit.store');
        Route::get('/wasit/{wasit}', [WasitController::class, 'show'])->name('wasit.show');
        Route::get('/wasit/{wasit}/edit', [WasitController::class, 'edit'])->middleware('role:ketua')->name('wasit.edit');
        Route::put('/wasit/{wasit}', [WasitController::class, 'update'])->middleware('role:ketua')->name('wasit.update');
        Route::patch('/wasit/{wasit}/ketersediaan', [WasitController::class, 'updateKetersediaan'])->middleware('role:ketua')->name('wasit.ketersediaan');
        Route::patch('/wasit/{wasit}/toggle-status', [WasitController::class, 'toggleStatusAkun'])->middleware('role:ketua')->name('wasit.toggle-status');
        Route::delete('/wasit/{wasit}', [WasitController::class, 'destroy'])->middleware('role:ketua')->name('wasit.destroy');
    });

    // Surat Tugas (Manager kelola, Wasit lihat miliknya, semua berwenang unduh PDF Terbit)
    Route::middleware('role:manager')->group(function () {
        Route::get('/surat-tugas', [SuratTugasController::class, 'index'])->name('surat-tugas.index');
        Route::get('/surat-tugas/cek-ketersediaan', [SuratTugasController::class, 'cekKetersediaan'])->name('surat-tugas.cek-ketersediaan');
        Route::get('/surat-tugas/create', [SuratTugasController::class, 'create'])->name('surat-tugas.create');
        Route::post('/surat-tugas', [SuratTugasController::class, 'store'])->name('surat-tugas.store');
        Route::get('/surat-tugas/{suratTugas}/edit', [SuratTugasController::class, 'edit'])->name('surat-tugas.edit');
        Route::put('/surat-tugas/{suratTugas}', [SuratTugasController::class, 'update'])->name('surat-tugas.update');
        Route::post('/surat-tugas/{suratTugas}/ajukan', [SuratTugasController::class, 'ajukan'])->name('surat-tugas.ajukan');
        Route::post('/surat-tugas/{suratTugas}/terbitkan', [SuratTugasController::class, 'terbitkan'])->name('surat-tugas.terbitkan');
        Route::delete('/surat-tugas/{suratTugas}', [SuratTugasController::class, 'destroy'])->name('surat-tugas.destroy');
    });

    Route::get('/surat-tugas-saya', [SuratTugasController::class, 'saya'])->middleware('role:wasit')->name('surat-tugas.saya');
    Route::get('/surat-tugas/{suratTugas}', [SuratTugasController::class, 'show'])->name('surat-tugas.show');
    Route::get('/surat-tugas/{suratTugas}/pdf', [SuratTugasController::class, 'downloadPdf'])->name('surat-tugas.pdf');
    Route::get('/surat-tugas/{suratTugas}/pdf/preview', [SuratTugasController::class, 'previewPdf'])->name('surat-tugas.pdf.preview');

    // Verifikasi Surat oleh Ketua
    Route::middleware('role:ketua')->prefix('verifikasi')->name('verifikasi.')->group(function () {
        Route::get('/', [VerifikasiSuratController::class, 'index'])->name('index');
        Route::get('/{suratTugas}', [VerifikasiSuratController::class, 'show'])->name('show');
        Route::post('/{suratTugas}/proses', [VerifikasiSuratController::class, 'proses'])->name('proses');
    });

    // Match Summary
    Route::prefix('match-summary')->name('match-summary.')->group(function () {
        Route::get('/', [MatchSummaryController::class, 'index'])->name('index');
        Route::get('/create', [MatchSummaryController::class, 'create'])->middleware('role:wasit')->name('create');
        Route::post('/', [MatchSummaryController::class, 'store'])->middleware('role:wasit')->name('store');
        Route::get('/{matchSummary}', [MatchSummaryController::class, 'show'])->name('show');
        Route::get('/{matchSummary}/edit', [MatchSummaryController::class, 'edit'])->middleware('role:wasit')->name('edit');
        Route::put('/{matchSummary}', [MatchSummaryController::class, 'update'])->middleware('role:wasit')->name('update');
        Route::post('/{matchSummary}/review', [MatchSummaryController::class, 'review'])->middleware('role:manager')->name('review');
        Route::get('/{matchSummary}/pdf', [MatchSummaryController::class, 'downloadPdf'])->name('pdf');
        Route::get('/{matchSummary}/pdf/preview', [MatchSummaryController::class, 'previewPdf'])->name('pdf.preview');
        Route::get('/foto/{foto}', [MatchSummaryController::class, 'lihatFoto'])->name('foto.show');
        Route::delete('/foto/{foto}', [MatchSummaryController::class, 'hapusFoto'])->middleware('role:wasit')->name('foto.destroy');
    });

    // Laporan Khusus Pertandingan
    Route::prefix('laporan-khusus')->name('laporan-khusus.')->group(function () {
        Route::get('/', [LaporanKhususController::class, 'index'])->name('index');
        Route::get('/create', [LaporanKhususController::class, 'create'])->middleware('role:wasit,manager')->name('create');
        Route::post('/', [LaporanKhususController::class, 'store'])->middleware('role:wasit,manager')->name('store');
        Route::get('/{laporanKhusus}', [LaporanKhususController::class, 'show'])->name('show');
        Route::patch('/{laporanKhusus}/status', [LaporanKhususController::class, 'updateStatus'])->middleware('role:ketua,manager')->name('status');
        Route::get('/lampiran/{lampiran}/download', [LaporanKhususController::class, 'downloadLampiran'])->name('lampiran');
    });

    // Arsip & Riwayat
    Route::middleware('role:ketua,manager')->prefix('arsip')->name('arsip.')->group(function () {
        Route::get('/surat', [ArsipController::class, 'surat'])->name('surat');
        Route::get('/match-summary', [ArsipController::class, 'matchSummary'])->name('match-summary');
    });
    Route::get('/riwayat-penugasan', [ArsipController::class, 'riwayatPenugasan'])->name('riwayat-penugasan.index');

    // Notifikasi
    Route::prefix('notifikasi')->name('notifikasi.')->group(function () {
        Route::get('/', [NotifikasiController::class, 'index'])->name('index');
        Route::post('/{id}/read', [NotifikasiController::class, 'markRead'])->name('read');
        Route::post('/read-all', [NotifikasiController::class, 'markAllRead'])->name('read-all');
    });

    // Report & Export PDF
    Route::prefix('report')->name('report.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/penugasan', [ReportController::class, 'penugasan'])->name('penugasan');
        Route::get('/penugasan/pdf', [ReportController::class, 'exportPenugasanPdf'])->name('penugasan.pdf');
        Route::get('/match-summary', [ReportController::class, 'matchSummary'])->name('match-summary');
        Route::get('/match-summary/pdf', [ReportController::class, 'exportMatchSummaryPdf'])->name('match-summary.pdf');
        Route::get('/laporan-khusus', [ReportController::class, 'laporanKhusus'])->name('laporan-khusus');
        Route::get('/laporan-khusus/pdf', [ReportController::class, 'exportLaporanKhususPdf'])->name('laporan-khusus.pdf');
    });
});
