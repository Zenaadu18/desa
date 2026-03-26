<?php

use Illuminate\Support\Facades\Route;

// Import Controller Utama
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\PeraturanController;
use App\Http\Controllers\Auth\LoginController;

// Import Controller Admin & User dengan Alias
use App\Http\Controllers\BeritaController as UserBeritaController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;

use App\Http\Controllers\GaleriController as UserGaleriController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController; 

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PeraturanController as AdminPeraturanController;

// Pastikan penulisan Admin (A besar) dan UserController sesuai nama file
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PageController;

use App\Http\Controllers\PkbController;


/*
|--------------------------------------------------------------------------
| 1. AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/
// Route untuk menampilkan halaman login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

// Route untuk memproses form login (POST)
Route::post('/login', [LoginController::class, 'login']);

// Route untuk logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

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
    Route::get('/tujuan', function () { return view('profil.tujuan'); })->name('tujuan');
    Route::get('/tugas-fungsi', function () { return view('profil.tugas-fungsi'); })->name('tugas-fungsi');
    Route::get('/struktur', function () { return view('profil.struktur'); })->name('struktur');
    Route::get('/struktur-uptd', function () { return view('profil.struktur-uptd'); })->name('struktur-uptd');
    Route::get('/uptd', function () { return view('profil.uptd'); })->name('uptd');
    Route::get('/penerimaan', function () { return view('profil.penerimaan'); })->name('penerimaan');
});

// Route Layanan (Menyesuaikan Navbar Anda)
Route::prefix('layanan')->name('layanan.')->group(function () {
    Route::get('/pap', [LayananController::class, 'pap'])->name('pap');
    Route::get('/pbbkb', [LayananController::class, 'pbbkb'])->name('pbbkb');
    Route::get('/pab', [LayananController::class, 'pab'])->name('pab');
    Route::get('/bayar-online', [LayananController::class, 'bayarOnline'])->name('bayar-online');

    // Sub-route PKB (Prosedur Layanan)
    Route::prefix('pkb')->name('pkb.')->group(function () {
        Route::get('/bayar-pajak-1-tahun', [LayananController::class, 'pkb1Tahun'])->name('bayar-pajak-1-tahun');
        Route::get('/bayar-pajak-5-tahun', [LayananController::class, 'pkb5Tahun'])->name('bayar-pajak-5-tahun');
        Route::get('/kendaraan-baru', [LayananController::class, 'kendaraanBaru'])->name('kendaraan-baru');
        Route::get('/stnk-duplikat', [LayananController::class, 'stnkDuplikat'])->name('stnk-duplikat');
        Route::get('/mutasi-keluar', [LayananController::class, 'mutasiKeluar'])->name('mutasi-keluar');
        Route::get('/bea-balik-nama', [LayananController::class, 'bbn'])->name('bea-balik-nama');
        Route::get('/pindah-alamat', [LayananController::class, 'pindahAlamat'])->name('pindah-alamat');
    });
});

// Route Info (Menyesuaikan Navbar Anda)
Route::prefix('info')->name('info.')->group(function () {
    Route::get('/pkb', [InfoController::class, 'infoPKB'])->name('pkb');
    Route::get('/njkb', [InfoController::class, 'infoNJKB'])->name('njkb');
    Route::get('/pad', [InfoController::class, 'infoPAD'])->name('pad');
    Route::get('/aset', [InfoController::class, 'infoAset'])->name('aset');
    Route::get('/lokasi-samsat', [InfoController::class, 'lokasiSamsat'])->name('lokasi-samsat');
});



// Rute Publik
Route::get('/berita', [UserBeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [UserBeritaController::class, 'show'])->name('berita.show');

// Baris pertama sudah benar (Daftar Galeri)
Route::get('/galeri', [UserGaleriController::class, 'index'])->name('galeri.index');

// Baris kedua harusnya mengarah ke 'show' (Detail Galeri)
Route::get('/galeri/{id}', [UserGaleriController::class, 'show'])->name('galeri.show');
Route::get('/peraturan', [PeraturanController::class, 'index'])->name('peraturan.index');

/*
|--------------------------------------------------------------------------
| 3. ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,super_admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('berita', \App\Http\Controllers\Admin\BeritaController::class);
    Route::resource('galeri', AdminGaleriController::class);
    Route::resource('peraturan', AdminPeraturanController::class);
    
    Route::get('/struktur', function() { return view('admin.struktur.index'); })->name('struktur');
    Route::get('/visi-misi', function() { return view('admin.visi_misi.index'); })->name('visi-misi');

    // Route Manajemen User & Log
    Route::resource('users', UserController::class);

    //route untuk menu builder

    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::get('/menu/create', [MenuController::class, 'create'])->name('menu.create');
    Route::post('/menu/store', [MenuController::class, 'store'])->name('menu.store');
    
    // Tambahkan 3 baris ini:
    Route::get('/menu/{id}/edit', [MenuController::class, 'edit'])->name('menu.edit');
    Route::put('/menu/{id}', [MenuController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');

    Route::post('/menu/deploy', [MenuController::class, 'deploy'])->name('menu.deploy'); // Tombol Sakti

    Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
    Route::get('/pages/create', [PageController::class, 'create'])->name('pages.create');
    Route::post('/pages/store', [PageController::class, 'store'])->name('pages.store');


});

    // Route untuk menangkap menu dinamis (Letakkan paling bawah)
Route::get('/{slug}', [App\Http\Controllers\FrontendController::class, 'showPage'])->name('page.show');

Route::post('info/pkb', [PkbController::class, 'cekPajak'])->name('pkb.cek');