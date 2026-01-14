<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\WorkflowController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\PortalComplaintController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\AdminNewsController;
use App\Http\Controllers\PortalFeedbackController;
use App\Http\Controllers\PortalNewsController;
use App\Http\Controllers\PortalAccountController;
use App\Http\Controllers\PortalAvatarController;
use App\Http\Controllers\DirekturController;





// =====================================================
// 🌐 Redirect awal ke portal pelanggan (guest boleh akses)
// =====================================================
Route::redirect('/', '/portal-app')->name('landing');

// =====================================================
// 🔹 Dashboard (user login)
// =====================================================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/donut', [DashboardController::class, 'donut'])->name('dashboard.donut');

    // Cetak & Export komposisi kategori (card donat)
    Route::get(
        '/dashboard/kategori/print',
        [DashboardController::class, 'kategoriPrint']
    )->name('dashboard.kategori.print');

    Route::get(
        '/dashboard/kategori/export',
        [DashboardController::class, 'kategoriExport']
    )->name('dashboard.kategori.export');

    // ✅ Cetak & Export rekap 6 bulan (khusus Direktur)
    Route::get(
        '/dashboard/rekap6bulan/print',
        [DashboardController::class, 'rekap6BulanPrint']
    )->middleware('role:Direktur')->name('dashboard.rekap6bulan.print');

    Route::get(
        '/dashboard/rekap6bulan/export',
        [DashboardController::class, 'rekap6BulanExport']
    )->middleware('role:Direktur')->name('dashboard.rekap6bulan.export');
});

// =====================================================
// 🔹 Tracking Pengaduan (global / luar portal)
// =====================================================
Route::get('/tracking', [PengaduanController::class, 'trackForm'])->name('tracking.form');
Route::get('/tracking/{id}', [PengaduanController::class, 'trackShow'])->name('tracking.show');

// =====================================================
// 🔹 Group route untuk user login (dashboard internal)
// =====================================================
Route::middleware(['auth'])->group(function () {

    // 🔸 Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Avatar
    Route::get('/profile/avatar', [ProfileController::class, 'avatar'])->name('profile.avatar');
    Route::post('/profile/avatar', [ProfileController::class, 'avatarUpdate'])->name('profile.avatar.update');

    // 🔸 Pengaduan (CRUD dashboard internal)
    Route::resource('pengaduan', PengaduanController::class)->except(['show', 'update']);

    // List ringkas
    Route::get('daftar-pengaduan', [PengaduanController::class, 'index'])->name('daftar.pengaduan');

    // 🔸 Foto sebelum/sesudah
    Route::get('/pengaduan/{pengaduan}/foto', [PengaduanController::class, 'fotoForm'])->name('pengaduan.foto');
    Route::post('/pengaduan/{pengaduan}/foto', [PengaduanController::class, 'fotoUpdate'])->name('pengaduan.foto.update');
    Route::delete('/pengaduan/{pengaduan}/foto/{photo}', [PengaduanController::class, 'fotoDelete'])->name('pengaduan.foto.delete');

    // 🔸 Update Status Pengaduan (Admin/Trandis via policy, dipakai di show.blade)
    Route::post('/pengaduan/{pengaduan}/status', [PengaduanController::class, 'updateStatus'])
        ->name('pengaduan.update-status');

    // 🔸 Workflow Transisi Status (assign ke Trandis) — hanya Admin
    Route::post('/wf/{pengaduan}/assign', [WorkflowController::class, 'assignToTrandis'])
        ->middleware('role:Admin')
        ->name('wf.assign');

    // ...lanjutan route kamu tetap
});


// =====================================================
// 🔒 Show Pengaduan (Admin | Trandis | Direktur)
// =====================================================
Route::middleware(['auth', 'role:Admin|Trandis|Direktur'])->group(function () {
    Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])->name('pengaduan.show');
});

// =====================================================
// 🔒 Update Pengaduan (Admin | Trandis) - Direktur TIDAK boleh
// =====================================================
Route::middleware(['auth', 'role:Admin|Trandis'])->group(function () {
    Route::put('/pengaduan/{pengaduan}', [PengaduanController::class, 'update'])->name('pengaduan.update');
});


// =====================================================
// 🔹 Log Aktivitas / Notifikasi
// =====================================================
Route::middleware(['auth'])->group(function () {
    Route::get('/logs', [NotificationsController::class, 'index'])->name('logs.index');

    // ✅ AJAX: tandai 1 notifikasi dibaca (balikkan redirect url)
    Route::post('/logs/{id}/read', [NotificationsController::class, 'markRead'])->name('logs.read');

    // ✅ AJAX: tandai semua dibaca
    Route::post('/logs/read-all', [NotificationsController::class, 'markAllRead'])->name('logs.readAll');

    // (opsional) tetap dipakai untuk klik dari riwayat / fallback tanpa JS
    Route::get('/logs/open/{id}', [NotificationsController::class, 'open'])->name('logs.open');

    Route::post('/logs/read-all', [NotificationsController::class, 'readAll'])
        ->name('logs.readAll');

});


// =====================================================
// 💬 Feedback Pengaduan (DASHBOARD BACKOFFICE)
// =====================================================
Route::middleware(['auth'])->group(function () {
    Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
    Route::post('/pengaduan/{pengaduan}/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
});

// =====================================================
// 👥 Manajemen Pelanggan (Admin saja)
// =====================================================
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
    Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');

    Route::get('/pelanggan/{user}/edit', [PelangganController::class, 'edit'])->name('pelanggan.edit');
    Route::put('/pelanggan/{user}', [PelangganController::class, 'update'])->name('pelanggan.update');
    Route::delete('/pelanggan/{user}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

    // Tombol Cetak
    Route::get('/pelanggan/print', [PelangganController::class, 'print'])->name('pelanggan.print');

    // 🔸 Export Pelanggan (Excel/CSV)
    Route::get('/pelanggan/export', [PelangganController::class, 'export'])->name('pelanggan.export');



    // =========================
    // ✅ Manajemen Trandis/Petugas (Admin saja)
    // =========================
    Route::get('/trandis', [\App\Http\Controllers\TrandisController::class, 'index'])->name('trandis.index');
    Route::get('/trandis/create', [\App\Http\Controllers\TrandisController::class, 'create'])->name('trandis.create');
    Route::post('/trandis', [\App\Http\Controllers\TrandisController::class, 'store'])->name('trandis.store');
    Route::get('/trandis/{user}/edit', [\App\Http\Controllers\TrandisController::class, 'edit'])->name('trandis.edit');
    Route::put('/trandis/{user}', [\App\Http\Controllers\TrandisController::class, 'update'])->name('trandis.update');
    Route::delete('/trandis/{user}', [\App\Http\Controllers\TrandisController::class, 'destroy'])->name('trandis.destroy');
});

// =====================================================
// 📰 Kelola Berita (Admin saja)
// =====================================================
Route::middleware(['auth', 'role:Admin|Super Admin'])->group(function () {
    Route::prefix('admin')->as('admin.')->group(function () {
        Route::get('/news', [AdminNewsController::class, 'index'])->name('news.index');
        Route::get('/news/create', [AdminNewsController::class, 'create'])->name('news.create');
        Route::post('/news', [AdminNewsController::class, 'store'])->name('news.store');
        Route::get('/news/{news}/edit', [AdminNewsController::class, 'edit'])->name('news.edit');
        Route::put('/news/{news}', [AdminNewsController::class, 'update'])->name('news.update');
        Route::delete('/news/{news}', [AdminNewsController::class, 'destroy'])->name('news.destroy');
    });

    // 👔 Manajemen Direktur (Admin saja)
    Route::get('/direktur', [DirekturController::class, 'index'])->name('direktur.index');
    Route::get('/direktur/create', [DirekturController::class, 'create'])->name('direktur.create');
    Route::post('/direktur', [DirekturController::class, 'store'])->name('direktur.store');

    Route::get('/direktur/{user}/edit', [DirekturController::class, 'edit'])->name('direktur.edit');
    Route::put('/direktur/{user}', [DirekturController::class, 'update'])->name('direktur.update');
    Route::delete('/direktur/{user}', [DirekturController::class, 'destroy'])->name('direktur.destroy');

});


// =====================================================
// 🌐 Portal Pelanggan (Frontend App) – PUBLIK
// =====================================================
Route::prefix('portal-app')
    ->as('portal.')
    ->group(function () {

        // Halaman utama portal (tidak pakai auth)
        Route::get('/', [PortalController::class, 'home'])->name('home');
        Route::get('/tentang', [PortalController::class, 'about'])->name('about');
        Route::get('/berita', [PortalController::class, 'news'])->name('news');

        // 🔹 Detail berita portal (id dummy / nanti bisa slug)
        Route::get('/berita/{id}', [PortalNewsController::class, 'show'])->name('news.show');

        // Tracking pengaduan (berdasarkan nomor_tiket) – bisa guest kalau mau
        Route::get('/pengaduan/tracking', [PortalComplaintController::class, 'tracking'])->name('pengaduan.tracking');
        Route::get('/ticket/{nomor_tiket}', [PortalComplaintController::class, 'showTicket'])
            ->name('ticket.show');

        // 👤 Akun Saya (Portal)
        Route::get('/akun-saya', [PortalAccountController::class, 'edit'])->name('account');
        Route::put('/akun-saya', [PortalAccountController::class, 'update'])->name('account.update');

    });

// =====================================================
// 🌐 Portal Pelanggan – AKSI YANG BUTUH LOGIN
// =====================================================
Route::middleware(['auth'])
    ->prefix('portal-app')
    ->as('portal.')
    ->group(function () {

        Route::get('/pengaduan/buat', [PortalComplaintController::class, 'create'])->name('pengaduan.create');
        Route::post('/pengaduan', [PortalComplaintController::class, 'store'])->name('pengaduan.store');
        Route::get('/pengaduan/saya', [PortalComplaintController::class, 'mine'])->name('pengaduan.mine');

        // 💬 Simpan feedback dari halaman tiket portal
        Route::post('/ticket/{nomor_tiket}/feedback', [PortalFeedbackController::class, 'store'])
            ->name('ticket.feedback.store');   // hasil: portal.ticket.feedback.store
    
        // ✅ BARU: klik notifikasi di bell PORTAL → buka detail ticket portal
        Route::get('/notif/open/{id}', [NotificationsController::class, 'openPortal'])
            ->name('notif.open');

        // 🖼️ Foto profil portal
        Route::get('/akun-saya/avatar', [PortalAvatarController::class, 'edit'])->name('avatar');
        Route::put('/akun-saya/avatar', [PortalAvatarController::class, 'update'])->name('avatar.update');

    });

// =====================================================
// 🔐 Auth default Laravel Breeze
// =====================================================
require __DIR__ . '/auth.php';

// =====================================================
// 🧩 OPSIONAL: Versi tanpa login (testing tampilan portal)
// =====================================================
Route::get('/portal-test', fn() => view('portal.home'))->name('portal.test');
Route::view('/portal-about', 'portal.home')->name('portal.about.demo');
Route::view('/portal-news', 'portal.home')->name('portal.news.demo');
Route::view('/portal-pengaduan-create', 'portal.home')->name('portal.pengaduan.create.demo');
Route::view('/portal-pengaduan-mine', 'portal.home')->name('portal.pengaduan.mine.demo');
Route::view('/portal-pengaduan-tracking', 'portal.home')->name('portal.pengaduan.tracking.demo');
