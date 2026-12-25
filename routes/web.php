<?php

use App\Http\Controllers\Admin\{AuditLogController, DashboardController, DestinasiController, KategoriController,
    PembayaranController, PenggunaController, PromosiController, UlasanController as AdminUlasan};
use App\Http\Controllers\{AuthController, BerandaController, PaymentWebhookController};
use App\Http\Controllers\Pengelola\TiketController;
use App\Http\Controllers\Wisatawan\{PemesananController, UlasanController};
use Illuminate\Support\Facades\Route;

/* ---------- Pengunjung Web (publik) ---------- */
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/destinasi/{destinasi}', [BerandaController::class, 'show'])->name('destinasi.show');
Route::get('/api/populer', [BerandaController::class, 'populerJson'])->name('populer.json');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/* ---------- Webhook Payment Gateway (tanpa CSRF & auth, dilindungi signature) ---------- */
Route::post('/webhook/pembayaran', [PaymentWebhookController::class, 'handle'])->name('webhook.pembayaran');

/* ---------- Wisatawan ---------- */
Route::middleware(['auth', 'role:wisatawan'])->group(function () {
    Route::get('/destinasi/{destinasi}/pesan', [PemesananController::class, 'create'])->name('pemesanan.create');
    Route::post('/destinasi/{destinasi}/pesan', [PemesananController::class, 'store'])->name('pemesanan.store');
    Route::get('/pemesanan', [PemesananController::class, 'index'])->name('pemesanan.index');
    Route::get('/pemesanan/{pemesanan}', [PemesananController::class, 'show'])->name('pemesanan.show');
    Route::post('/pemesanan/{pemesanan}/simulasi-bayar', [PemesananController::class, 'simulasiBayar'])->name('pemesanan.simulasi');
    Route::post('/pemesanan/{pemesanan}/batal', [PemesananController::class, 'batalkan'])->name('pemesanan.batal');
    Route::get('/pemesanan/{pemesanan}/etiket', [PemesananController::class, 'cetakEtiket'])->name('pemesanan.etiket');

    Route::get('/destinasi/{destinasi}/ulasan', [UlasanController::class, 'create'])->name('ulasan.create');
    Route::post('/destinasi/{destinasi}/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
});

/* ---------- Admin / Dinas Pariwisata & Pengelola Wisata ---------- */
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,pengelola'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard')->middleware('izin:laporan.lihat,konten.input');

    // Destinasi: admin (destinasi.kelola) & pengelola (konten.input)
    Route::middleware('izin:destinasi.kelola,konten.input')->group(function () {
        Route::resource('destinasi', DestinasiController::class)->parameters(['destinasi' => 'destinasi'])->except('show');
    });
    Route::post('destinasi/{destinasi}/verifikasi', [DestinasiController::class, 'verifikasi'])
        ->middleware('izin:destinasi.verifikasi')->name('destinasi.verifikasi');

    Route::middleware('izin:kategori.kelola')->resource('kategori', KategoriController::class)->parameters(['kategori' => 'kategori'])->only(['index', 'store', 'update', 'destroy']);

    Route::get('ulasan', [AdminUlasan::class, 'index'])->middleware('izin:ulasan.moderasi,ulasan.rekap')->name('ulasan.index');
    Route::patch('ulasan/{ulasan}', [AdminUlasan::class, 'moderasi'])->middleware('izin:ulasan.moderasi')->name('ulasan.moderasi');

    Route::middleware('izin:pembayaran.verifikasi')->group(function () {
        Route::get('pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::post('pembayaran/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
    });

    Route::middleware('izin:pengguna.kelola')->group(function () {
        Route::get('pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
        Route::post('pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
        Route::put('pengguna/{user}', [PenggunaController::class, 'update'])->name('pengguna.update');
        Route::delete('pengguna/{user}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');
    });
    Route::middleware('izin:izin.atur')->group(function () {
        Route::get('izin', [PenggunaController::class, 'izin'])->name('izin.index');
        Route::put('izin/{role}', [PenggunaController::class, 'simpanIzin'])->name('izin.update');
    });

    Route::middleware('izin:promosi.kelola')->group(function () {
        Route::get('promosi', [PromosiController::class, 'index'])->name('promosi.index');
        Route::post('promosi', [PromosiController::class, 'store'])->name('promosi.store');
        Route::post('promosi/{promosi}/terbitkan', [PromosiController::class, 'terbitkan'])->name('promosi.terbitkan');
        Route::post('promosi/{promosi}/akhiri', [PromosiController::class, 'akhiri'])->name('promosi.akhiri');
        Route::delete('promosi/{promosi}', [PromosiController::class, 'destroy'])->name('promosi.destroy');
    });

    Route::middleware('izin:laporan.cetak')->group(function () {
        Route::get('laporan/pdf', [DashboardController::class, 'pdf'])->name('laporan.pdf');
        Route::get('laporan/excel', [DashboardController::class, 'excel'])->name('laporan.excel');
    });

    Route::get('auditlog', [AuditLogController::class, 'index'])->middleware('izin:auditlog.lihat')->name('auditlog.index');

    Route::middleware('izin:tiket.validasi')->group(function () {
        Route::get('tiket/validasi', [TiketController::class, 'form'])->name('tiket.form');
        Route::post('tiket/validasi', [TiketController::class, 'validasi'])->name('tiket.validasi');
    });
});
