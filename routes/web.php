<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Konveksi\DashboardController as KonveksiDashboardController;
use App\Http\Controllers\Konveksi\KainController as KonveksiKainController;
use App\Http\Controllers\Konveksi\PengajuanController as KonveksiPengajuanController;
use App\Http\Controllers\Konveksi\PenyaluranController as KonveksiPenyaluranController;
use App\Http\Controllers\Konveksi\LeaderboardController as KonveksiLeaderboardController;
use App\Http\Controllers\Konveksi\StoryController as KonveksiStoryController;
use App\Http\Controllers\Konveksi\ProfilController as KonveksiProfilController;
use App\Http\Controllers\Umkm\DashboardController as UmkmDashboardController;
use App\Http\Controllers\Umkm\KatalogController as UmkmKatalogController;
use App\Http\Controllers\Umkm\PengajuanController as UmkmPengajuanController;
use App\Http\Controllers\Umkm\MitraController as UmkmMitraController;
use App\Http\Controllers\Umkm\StoryController as UmkmStoryController;
use App\Http\Controllers\Umkm\ProfilController as UmkmProfilController;
use App\Http\Controllers\Umkm\FavoritController as UmkmFavoritController;
use App\Http\Controllers\Umkm\ChatAiController as UmkmChatAiController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KonveksiController as AdminKonveksiController;
use App\Http\Controllers\Admin\UmkmController as AdminUmkmController;
use App\Http\Controllers\Admin\PenyaluranController as AdminPenyaluranController;
use App\Http\Controllers\Admin\StoryController as AdminStoryController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\PengaturanController as AdminPengaturanController;

// ===================== PUBLIC SITE =====================
Route::get('/', [LandingController::class, 'index'])->name('home');

// Tentang: gabungan masalah + solusi + dampak
Route::get('/tentang', [LandingController::class, 'tentang'])->name('tentang');

// Redirect lama ke tentang (agar link lama tidak 404)
Route::get('/masalah', [LandingController::class, 'masalah'])->name('masalah');
Route::get('/solusi',  [LandingController::class, 'solusi'])->name('solusi');
Route::get('/dampak',  [LandingController::class, 'dampak'])->name('dampak');

Route::get('/cerita-dampak', [LandingController::class, 'ceritaDampak'])->name('cerita-dampak');
Route::get('/kontak',        [LandingController::class, 'kontak'])->name('kontak');
Route::post('/kontak',       [LandingController::class, 'kirimPesan'])->name('kontak.kirim');

// ===================== AUTH =====================
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/notifikasi',              [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/baca-semua', [\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifikasi.baca-semua');
});

// ===================== DASHBOARD KONVEKSI =====================
Route::middleware(['auth', 'role:konveksi'])->prefix('konveksi')->name('konveksi.')->group(function () {
    Route::get('/', [KonveksiDashboardController::class, 'index'])->name('dashboard');

    Route::get('/kain',               [KonveksiKainController::class, 'index'])->name('kain.index');
    Route::get('/kain/upload',        [KonveksiKainController::class, 'create'])->name('kain.create');
    Route::post('/kain',              [KonveksiKainController::class, 'store'])->name('kain.store');
    Route::get('/kain/{kain}/edit',   [KonveksiKainController::class, 'edit'])->name('kain.edit');
    Route::put('/kain/{kain}',        [KonveksiKainController::class, 'update'])->name('kain.update');
    Route::delete('/kain/{kain}',     [KonveksiKainController::class, 'destroy'])->name('kain.destroy');

    Route::get('/pengajuan',                             [KonveksiPengajuanController::class, 'index'])->name('pengajuan.index');
    Route::post('/pengajuan/{pengajuan}/setujui',        [KonveksiPengajuanController::class, 'approve'])->name('pengajuan.approve');
    Route::post('/pengajuan/{pengajuan}/tolak',          [KonveksiPengajuanController::class, 'reject'])->name('pengajuan.reject');

    Route::get('/penyaluran',                            [KonveksiPenyaluranController::class, 'index'])->name('penyaluran.index');
    Route::get('/penyaluran/{penyaluran}',               [KonveksiPenyaluranController::class, 'show'])->name('penyaluran.show');
    Route::post('/penyaluran/{penyaluran}/selesai',      [KonveksiPenyaluranController::class, 'markSelesai'])->name('penyaluran.selesai');

    Route::get('/leaderboard',   [KonveksiLeaderboardController::class, 'index'])->name('leaderboard');
    Route::get('/profil',        [KonveksiProfilController::class, 'edit'])->name('profil');
    Route::put('/profil',        [KonveksiProfilController::class, 'update'])->name('profil.update');

    // Impact stories konveksi dihapus dari sidebar tapi route dipertahankan
    // agar tidak error jika ada link lama
    Route::get('/impact-stories', [KonveksiStoryController::class, 'index'])->name('stories');
});

// ===================== DASHBOARD UMKM =====================
Route::middleware(['auth', 'role:umkm'])->prefix('umkm')->name('umkm.')->group(function () {
    Route::get('/', [UmkmDashboardController::class, 'index'])->name('dashboard');

    // Katalog: support ?favorit=1
    Route::get('/katalog', [UmkmKatalogController::class, 'index'])->name('katalog');

    // Favorit toggle (dipanggil via fetch/ajax)
    Route::post('/favorit/{kain}', [UmkmFavoritController::class, 'toggle'])->name('favorit.toggle');

    Route::get('/pengajuan',  [UmkmPengajuanController::class, 'index'])->name('pengajuan.index');
    Route::post('/pengajuan', [UmkmPengajuanController::class, 'store'])->name('pengajuan.store');

    Route::get('/mitra', [UmkmMitraController::class, 'index'])->name('mitra');

    // Chat AI
    Route::get('/chat-ai',        [UmkmChatAiController::class, 'index'])->name('chat-ai');
    Route::post('/chat-ai/kirim', [UmkmChatAiController::class, 'kirim'])->name('chat-ai.kirim');
    Route::delete('/chat-ai/hapus', [UmkmChatAiController::class, 'hapus'])->name('chat-ai.hapus');

    // Stories: route dipertahankan meski Impact Stories dihapus dari sidebar
    Route::get('/impact-stories',  [UmkmStoryController::class, 'index'])->name('stories.index');
    Route::post('/impact-stories', [UmkmStoryController::class, 'store'])->name('stories.store');

    Route::get('/profil',  [UmkmProfilController::class, 'edit'])->name('profil');
    Route::put('/profil',  [UmkmProfilController::class, 'update'])->name('profil.update');
});

// ===================== DASHBOARD ADMIN =====================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/konveksi',                         [AdminKonveksiController::class, 'index'])->name('konveksi.index');
    Route::post('/konveksi/{konveksi}/verifikasi',  [AdminKonveksiController::class, 'verify'])->name('konveksi.verify');
    Route::post('/konveksi/{konveksi}/tolak',       [AdminKonveksiController::class, 'reject'])->name('konveksi.reject');

    Route::get('/umkm',                      [AdminUmkmController::class, 'index'])->name('umkm.index');
    Route::post('/umkm/{umkm}/verifikasi',   [AdminUmkmController::class, 'verify'])->name('umkm.verify');
    Route::post('/umkm/{umkm}/tolak',        [AdminUmkmController::class, 'reject'])->name('umkm.reject');

    // Penyaluran: hapus route show (detail pengajuan dihapus)
    Route::get('/penyaluran', [AdminPenyaluranController::class, 'index'])->name('penyaluran.index');

    Route::get('/limbah', [\App\Http\Controllers\Admin\KainController::class, 'index'])->name('limbah.index');

    // Impact stories admin dipertahankan di backend tapi dihapus dari sidebar
    Route::get('/impact-stories',                        [AdminStoryController::class, 'index'])->name('stories.index');
    Route::post('/impact-stories/{story}/tayangkan',     [AdminStoryController::class, 'publish'])->name('stories.publish');
    Route::post('/impact-stories/{story}/tolak',         [AdminStoryController::class, 'reject'])->name('stories.reject');

    Route::get('/laporan',          [AdminLaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/export',   [AdminLaporanController::class, 'export'])->name('laporan.export');

    Route::get('/pesan-kontak', [\App\Http\Controllers\Admin\PesanKontakController::class, 'index'])->name('pesan-kontak.index');

    Route::get('/pengaturan',  [AdminPengaturanController::class, 'edit'])->name('pengaturan');
    Route::put('/pengaturan',  [AdminPengaturanController::class, 'update'])->name('pengaturan.update');
});
