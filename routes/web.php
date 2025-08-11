<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AbsenController,
    AsroController,
    RegisterController,
    LoginController,
    HomeController,
    GuruController,
    JadpelController,
    KelasController,
    MapelController,
    NilaiController,
    SantriController,
    UserController,
    LaporanController,
    ProfileController,
    TelegramWebhookController,
    WaliSantriController,
    WaliKelasController,
    WaliKelasSiswaController,
    DashboardController,
};

// ========== AUTH ==========
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'actionlogin'])->name('actionlogin');
Route::get('/logout', [LoginController::class, 'actionlogout'])->name('actionlogout');

// ========== ROUTE TANPA LOGIN ==========
Route::get('/telegram/register-webhook', [TelegramWebhookController::class, 'registerWebhook']);
Route::get('/{id}/download', [JadpelController::class, 'download'])->name('jadpel.download');

// ========== ROUTE DENGAN LOGIN ==========
Route::middleware(['auth'])->group(function () {

    // ===== Dashboard =====
    Route::get('/', fn() => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ===== Profile =====
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/foto', [ProfileController::class, 'deleteFoto'])->name('profile.delete-foto');

    Route::get('/profile-anak', [ProfileController::class, 'anakWali'])->name('profile_anak');

    // ===== Import Santri (letakkan di atas resource santri) =====
    Route::get('/santri/import', [SantriController::class, 'showImportForm'])->name('santri.import.form');
    Route::post('/santri/import', [SantriController::class, 'import'])->name('santri.import');

    // ===== Import Guru (letakkan di atas resource guru) =====
    Route::get('/guru/import', [GuruController::class, 'showImportForm'])->name('guru.import.form');
    Route::post('/guru/import', [GuruController::class, 'import'])->name('guru.import');

    // ===== Notifikasi & Absen =====
    Route::post('/santri/{id}/notifikasi', [AbsenController::class, 'kirimNotifikasi'])->name('santri.notifikasi');
    Route::post('/absen/toggle', [AbsenController::class, 'toggleAbsen'])->name('absen.toggle');
    Route::post('/absen/toggle-kehadiran', [AbsenController::class, 'toggleKehadiran'])->name('absen.toggle-kehadiran');

    // ===== Laporan =====
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.gabungan');
    Route::get('/laporan/export/nilai', [LaporanController::class, 'exportNilaiPDF'])->name('laporan.export.nilai');
    Route::get('/laporan/export/absensi', [LaporanController::class, 'exportAbsensiPDF'])->name('laporan.export.absensi');

    // ===== AJAX/Helper =====
    Route::get('/get-santri-by-kelas/{kelasId}', [NilaiController::class, 'getSantriByKelas'])->name('nilai.getSantriByKelas');

    // ===== Resource Utama =====
    Route::resource('user', UserController::class);
    Route::resource('santri', SantriController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('wali', WaliSantriController::class);
    Route::resource('mapel', MapelController::class);
    Route::resource('jadpel', JadpelController::class);
    Route::resource('nilai', NilaiController::class);
    Route::resource('absen', AbsenController::class);
    Route::resource('guru', GuruController::class); // TETAP DI SINI, TIDAK DI PREFIX

    // ===== ADMIN =====
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('user', UserController::class);
        Route::resource('santri', SantriController::class);
        Route::resource('guru', GuruController::class);
        Route::resource('kelas', KelasController::class);
        Route::resource('wali', WaliSantriController::class);
        Route::resource('mapel', MapelController::class);
        Route::resource('jadpel', JadpelController::class);
        Route::resource('wali_kelas', WaliKelasController::class);

        // Show Jadpel by id (khusus admin)
        Route::get('/jadpel/{id}', [JadpelController::class, 'show'])->name('jadpel.show');
    });

    // ===== WALI KELAS =====
    Route::prefix('wali_kelas')->name('wali_kelas.')->group(function () {
        Route::resource('nilai', NilaiController::class);
        Route::resource('absen', AbsenController::class);

        // Siswa management (non-resource)
        Route::get('/siswa', [WaliKelasSiswaController::class, 'index'])->name('siswa');
        Route::post('/siswa/update', [WaliKelasSiswaController::class, 'updateKelas'])->name('siswa.update');
        Route::post('/siswa/bulk-update', [WaliKelasSiswaController::class, 'bulkUpdateKelas'])->name('siswa.bulk_update');
        Route::post('/siswa/update-absensi', [WaliKelasSiswaController::class, 'updateAbsensi'])->name('absensi.update');
        Route::post('/siswa/bulk-update-absensi', [WaliKelasSiswaController::class, 'bulkUpdateAbsensi'])->name('absensi.bulk_update');
        Route::post('/siswa/update-nilai', [WaliKelasSiswaController::class, 'updateNilai'])->name('nilai.update');
        Route::get('/siswa/rekap-absensi', [WaliKelasSiswaController::class, 'rekapAbsensi'])->name('absensi.rekap');
        Route::get('/siswa/stats-absensi', [WaliKelasSiswaController::class, 'getAbsensiStats'])->name('absensi.stats');
        Route::get('/siswa/export-absensi', [WaliKelasSiswaController::class, 'exportAbsensi'])->name('absensi.export');
    });

    // ===== Guru Absen Index Khusus =====
    Route::get('absen-guru', [AbsenController::class, 'guruIndex'])->name('absen.guru-index');
});

// ========== END ROUTE ==========
