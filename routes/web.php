<?php

use App\Http\Controllers\Admin\AdminPengajuanController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController; 
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OfficialController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PeraturanController as AdminPeraturanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BeritaController as UserBeritaController;
use App\Http\Controllers\GaleriController as UserGaleriController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\LembagaController;
use App\Http\Controllers\PemerintahController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\PeraturanController;
use App\Http\Controllers\PkbController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ApbdesaController as AdminApbdesa;
use App\Http\Controllers\Publik\ApbdesaController as PublikApbdesa;


/*
|--------------------------------------------------------------------------
| 1. AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/
// Route untuk menampilkan halaman login
Route::middleware('guest')->get('/login', [LoginController::class, 'showLoginForm'])->name('login');

// Route untuk memproses form login (POST)
// Menambahkan throttle:6,1 untuk mencegah Brute-Force Attack (maksimal 6 percobaan per menit)
Route::middleware(['guest', 'throttle:6,1'])->post('/login', [LoginController::class, 'login']);

// Route untuk logout
Route::middleware(['auth', 'throttle:6,1'])->post('/logout', [LoginController::class, 'logout'])->name('logout');

// Notification Routes
Route::middleware('auth')->group(function () {
    Route::post('/save-token', [\App\Http\Controllers\FcmController::class, 'saveToken'])->name('save-token')->middleware('throttle:10,1');
    Route::post('/notifications/mark-read/{id}', function($id) {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        
        $url = '#';
        if ($notification->type === 'App\Notifications\NewPengajuanNotification') {
            $url = route('admin.pengajuan.show', $notification->data['pengajuan_id'] ?? 0);
        } elseif ($notification->type === 'App\Notifications\PengajuanStatusUpdatedNotification') {
            $url = route('pengajuan.show', $notification->data['pengajuan_id'] ?? 0);
        }
        
        return redirect($url);
    })->name('notifications.markRead');

    Route::post('/notifications/mark-all-read', function() {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.markAllRead');
});

/*
|--------------------------------------------------------------------------
| 2. WEBSITE ROUTES (Sisi User)
|--------------------------------------------------------------------------
*/
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// Route Profil
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/sejarah', function () { return view('profil.sejarah'); })->name('sejarah');
    Route::get('/visi-misi', function () { return view('profil.visi-misi'); })->name('visi-misi');
    Route::get('/potensi', function () { return view('profil.potensi'); })->name('potensi');
    Route::get('/geografis', function () { return view('profil.geografis'); })->name('geografis');
});

// Route Lembaga (Menyesuaikan Navbar Anda)
Route::prefix('lembaga')->name('lembaga.')->group(function () {
    Route::get('/lpm', [LembagaController::class, 'lpm'])->name('lpm');
    Route::get('/bumdes', [LembagaController::class, 'bumdes'])->name('bumdes');
    Route::get('/pkk', [LembagaController::class, 'pkk'])->name('pkk');
    Route::get('/taruna', [LembagaController::class, 'taruna'])->name('taruna');
    Route::get('/adat', [LembagaController::class, 'adat'])->name('adat');
});

// Route untuk Statistik Kependudukan
Route::prefix('statistik')->name('statistik.')->group(function () {
    Route::get('/kependudukan', [App\Http\Controllers\StatistikController::class, 'kependudukan'])->name('kependudukan');
    Route::get('bansos', [App\Http\Controllers\StatistikController::class, 'bansos'])->name('bansos');
    Route::get('ekonomi', [App\Http\Controllers\StatistikController::class, 'ekonomi'])->name('ekonomi');
    Route::get('kesehatan', [App\Http\Controllers\StatistikController::class, 'kesehatan'])->name('kesehatan');
});

// Route Layanan (Menyesuaikan Navbar Anda)


// Route Pemerintah (Menyesuaikan Navbar Anda)
Route::prefix('pemerintah')->group(function () {
    Route::get('/struktur', [PemerintahController::class, 'struktur'])->name('struktur');
    Route::get('/pemerintah-desa', [PemerintahController::class, 'pemdes'])->name('pemdes');
    Route::get('/bpd', [PemerintahController::class, 'bpd'])->name('bpd');
   
});



// Rute Publik
Route::get('/berita', [UserBeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [UserBeritaController::class, 'show'])->name('berita.show');

// Baris pertama sudah benar (Daftar Galeri)
Route::get('/galeri', [UserGaleriController::class, 'index'])->name('galeri.index');

// Baris kedua harusnya mengarah ke 'show' (Detail Galeri)
Route::get('/galeri/{id}', [UserGaleriController::class, 'show'])->name('galeri.show');
Route::get('/peraturan', [PeraturanController::class, 'index'])->name('peraturan.index');

Route::prefix('apbdesa')->name('apbdesa.')->group(function () {
    Route::get('/pendapatan', [PublikApbdesa::class, 'pendapatan'])->name('pendapatan');
    Route::get('/belanja', [PublikApbdesa::class, 'belanja'])->name('belanja');
    Route::get('/infografis', [PublikApbdesa::class, 'index'])->name('infografis');
});
/*
|--------------------------------------------------------------------------
| 3. ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,super_admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('berita', AdminBeritaController::class);
    Route::resource('galeri', AdminGaleriController::class);
    Route::resource('peraturan', AdminPeraturanController::class);
   
    // Route khusus Super Admin
    Route::middleware('role:super_admin')->group(function () {
        // Route Manajemen User & Log
        Route::resource('users', UserController::class);
        Route::resource('pemerintah', OfficialController::class);
        Route::resource('apbdesa', AdminApbdesa::class);

        //route untuk menu builder
        Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
        Route::get('/menu/create', [MenuController::class, 'create'])->name('menu.create');
        Route::post('/menu/store', [MenuController::class, 'store'])->name('menu.store');
        
        Route::get('/menu/{id}/edit', [MenuController::class, 'edit'])->name('menu.edit');
        Route::put('/menu/{id}', [MenuController::class, 'update'])->name('menu.update');
        Route::delete('/menu/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');

        Route::post('/menu/deploy', [MenuController::class, 'deploy'])->name('menu.deploy'); // Tombol Sakti

        Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
        Route::get('/pages/create', [PageController::class, 'create'])->name('pages.create');
        Route::post('/pages/store', [PageController::class, 'store'])->name('pages.store');

        Route::resource('hero-banners', \App\Http\Controllers\Admin\HeroBannerController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::patch('hero-banners/{heroBanner}/toggle', [\App\Http\Controllers\Admin\HeroBannerController::class, 'toggle'])->name('hero-banners.toggle');
    });

    // Halaman Utama Admin (Dashboard) -> arahkan ke route('admin.dashboard')
    Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'));

    // Pengajuan Layanan Warga (Admin)
    Route::prefix('pengajuan')->name('pengajuan.')->group(function () {
        Route::get('/', [AdminPengajuanController::class, 'index'])->name('index');
        Route::get('/{id}', [AdminPengajuanController::class, 'show'])->name('show');
        Route::patch('/{id}/status', [AdminPengajuanController::class, 'updateStatus'])->name('updateStatus');
        Route::get('/{id}/cetak_pdf', [AdminPengajuanController::class, 'downloadSurat'])->name('cetak_pdf');
        Route::get('/lampiran/{id}/download', [AdminPengajuanController::class, 'downloadLampiran'])->name('downloadLampiran');
        Route::get('/{id}/download_surat', [AdminPengajuanController::class, 'downloadSurat'])->name('downloadSurat');
    });

    // Rute Master Layanan, Pengaduan, APBDesa
    Route::resource('layanan', \App\Http\Controllers\Admin\LayananController::class);
    Route::get('/master-layanan', fn () => redirect()->route('admin.layanan.index'));

    Route::resource('pengaduan', \App\Http\Controllers\Admin\AdminPengaduanController::class);
    Route::patch('pengaduan/{id}/status', [\App\Http\Controllers\Admin\AdminPengaduanController::class, 'updateStatus'])->name('pengaduan.updateStatus');

    Route::resource('penduduk', \App\Http\Controllers\Admin\PendudukController::class);
    Route::patch('penduduk/{id}/status', [\App\Http\Controllers\Admin\PendudukController::class, 'updateStatus'])->name('penduduk.updateStatus');
    Route::resource('warga', \App\Http\Controllers\Admin\WargaController::class)->except(['create', 'show', 'edit']);
});

// Alias lama untuk warga -> arahkan ke pengajuan.index
Route::middleware(['auth', 'role:warga'])->get('/layanan/saya', fn () => redirect()->route('pengajuan.index'));

/*
|--------------------------------------------------------------------------
| 2. WEBSITE ROUTES (Sisi Publik - Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::prefix('layanan')->name('layanan.')->group(function () {
    Route::get('/alur', [LayananController::class, 'alur'])->name('alur');
    Route::middleware('throttle:20,1')->get('/tracking', [LayananController::class, 'tracking'])->name('tracking');
    
    Route::middleware('auth')->group(function () {
        Route::get('/lapor', [LayananController::class, 'lapor'])->name('lapor');
        Route::post('/lapor', [\App\Http\Controllers\PengaduanController::class, 'store'])->name('lapor.store')->middleware('throttle:5,1');
    });
    
    // Halaman daftar layanan (Warga pilih mau urus apa di sini)
    Route::get('/daftar', [PengajuanController::class, 'pilihLayanan'])->name('daftar');
});

/*
|--------------------------------------------------------------------------
| 3. AREA WARGA (WAJIB LOGIN NIK)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:warga'])
    ->prefix('layanan-mandiri')
    ->name('pengajuan.')
    ->group(function () {
        Route::get('/saya', [PengajuanController::class, 'index'])->name('index');
        Route::get('/buat/{slug}', [PengajuanController::class, 'create'])->name('create');
        Route::post('/simpan', [PengajuanController::class, 'store'])->name('store')->middleware('throttle:5,1');
        Route::get('/detail/{id}', [PengajuanController::class, 'show'])->name('show');
        Route::get('/detail/{id}/cetak', [PengajuanController::class, 'downloadSurat'])->name('cetak_pdf');
    });

// Pratinjau lampiran pengajuan (warga pemilik atau admin)
Route::middleware('auth')->get('/pengajuan/lampiran/{id}', [PengajuanController::class, 'previewLampiran'])->name('pengajuan.lampiran.view');
