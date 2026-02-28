<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\PeminjamController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UlasanController;  
use App\Http\Controllers\Admin\ValidasiPeminjamanController;
use App\Http\Controllers\Peminjam\DashboardController as UserDashboardController;
use App\Http\Controllers\Peminjam\KatalogController;
use App\Http\Controllers\Peminjam\KoleksiController;
use App\Http\Controllers\Peminjam\PeminjamanController;



Route::get('/', function () {
    return view('welcome');
});

    Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

    Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ==========================
// ADMIN AREA
// ==========================
Route::middleware(['auth','role:admin'])
->prefix('admin')
->group(function () {

    Route::get('/dashboard', [DashboardController::class,'index'])
    ->name('admin.dashboard');
    Route::get('/admin/buku/pdf', [App\Http\Controllers\Admin\BukuController::class, 'cetakPdf'])
    ->name('admin.buku.pdf');


    // PETUGAS
    Route::get('/petugas', [PetugasController::class,'index'])
        ->name('admin.petugas.index');
    Route::get('/petugas/create', [PetugasController::class,'create'])
        ->name('admin.petugas.create');
    Route::post('/petugas', [PetugasController::class,'store'])
        ->name('admin.petugas.store');
    Route::delete('/petugas/{id}', [PetugasController::class,'delete'])
        ->name('admin.petugas.delete');
    Route::patch('/petugas/status/{id}', [PetugasController::class,'status'])
        ->name('admin.petugas.status');
    Route::get('/petugas/edit/{id}', [PetugasController::class,'edit'])
        ->name('admin.petugas.edit');
    Route::put('/petugas/{id}', [PetugasController::class,'update'])
        ->name('admin.petugas.update');

    // PEMINJAM
    Route::get('/peminjam', [PeminjamController::class,'index'])->name('admin.peminjam');
    Route::delete('/peminjam/{id}', [PeminjamController::class,'delete'])->name('admin.peminjam.delete');

    // BUKU
    Route::get('/buku', [BukuController::class,'index'])->name('admin.buku.index');
    Route::get('/buku/create', [BukuController::class,'create'])->name('admin.buku.create');
    Route::post('/buku', [BukuController::class,'store'])->name('admin.buku.store');
    Route::get('/buku/edit/{id}', [BukuController::class,'edit'])->name('admin.buku.edit');
    Route::put('/buku/{id}', [BukuController::class,'update'])
        ->name('admin.buku.update');   // 🔥 WAJIB
    Route::delete('/buku/{id}', [BukuController::class,'delete'])->name('admin.buku.delete');

    Route::get('/kategori', [KategoriController::class,'index'])->name('admin.kategori.index');
    Route::get('/kategori/create', [KategoriController::class,'create'])->name('admin.kategori.create');
    Route::post('/kategori', [KategoriController::class,'store'])->name('admin.kategori.store');
    Route::delete('/kategori/{id}', [KategoriController::class,'delete'])->name('admin.kategori.delete');

    // VALIDASI BUKU //
   Route::get('/validasi', [ValidasiPeminjamanController::class, 'index'])
    ->name('admin.validasi.index');

    Route::post('/validasi/setujui/{id}', [ValidasiPeminjamanController::class, 'setujui'])
    ->name('admin.validasi.setujui');

    Route::post('/validasi/tolak/{id}', [ValidasiPeminjamanController::class, 'tolak'])
    ->name('admin.validasi.tolak');

    //  RIWAYAT BUKU //
    Route::get('/riwayat', [BukuController::class,'riwayat'])->name('admin.riwayat.index');
    Route::get('/admin/riwayat/pdf',[BukuController::class,'cetakPdf'])
    ->name('admin.riwayat.pdf');

    // ULASAN //
    Route::get('/ulasan', [UlasanController::class,'index'])
    ->name('admin.ulasan.index');

    //PROFILE
    Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class,'index'])
    ->name('admin.profile.index');

    Route::put('/profile/update', [App\Http\Controllers\Admin\ProfileController::class,'update'])
    ->name('admin.profile.update');

    
});






// ==========================
// PETUGAS AREA
// ==========================
Route::middleware(['auth','role:petugas'])
->prefix('petugas')
->name('petugas.')
->group(function () {

    // DASHBOARD PETUGAS (WAJIB ADA)
    Route::get('/dashboard', [App\Http\Controllers\Petugas\PetugasController::class,'dashboard'])
        ->name('dashboard');

    Route::delete('/peminjam/{id}', [App\Http\Controllers\Petugas\PetugasController::class,'hapusPeminjam'])
        ->name('peminjam.delete');

    Route::get('/validasi', [ValidasiPeminjamanController::class,'index'])
        ->name('validasi.index');

    Route::get('/validasi/{id}', [ValidasiPeminjamanController::class,'detail'])
        ->name('validasi.detail');

    Route::post('/validasi/setujui/{id}', [ValidasiPeminjamanController::class,'setujui'])
        ->name('validasi.setujui');

    Route::post('/validasi/tolak/{id}', [ValidasiPeminjamanController::class,'tolak'])
        ->name('validasi.tolak');

    Route::get('/kategori', [App\Http\Controllers\Petugas\KategoriController::class,'index'])
    ->name('kategori.index');

Route::get('/kategori/create', [App\Http\Controllers\Petugas\KategoriController::class,'create'])
    ->name('kategori.create');

Route::post('/kategori/store', [App\Http\Controllers\Petugas\KategoriController::class,'store'])
    ->name('kategori.store');

Route::delete('/kategori/delete/{id}', [App\Http\Controllers\Petugas\KategoriController::class,'delete'])
    ->name('kategori.delete');

    Route::get('/riwayat', [App\Http\Controllers\Petugas\RiwayatController::class,'index'])
        ->name('riwayat.index');

    Route::get('/riwayat/pdf', [App\Http\Controllers\Petugas\RiwayatController::class,'pdf'])
        ->name('riwayat.pdf');

    Route::get('/buku', [App\Http\Controllers\Petugas\BukuController::class,'index'])
    ->name('buku.index');

Route::get('/buku/create', [App\Http\Controllers\Petugas\BukuController::class,'create'])
    ->name('buku.create');

Route::post('/buku/store', [App\Http\Controllers\Petugas\BukuController::class,'store'])
    ->name('buku.store');

Route::get('/buku/edit/{id}', [App\Http\Controllers\Petugas\BukuController::class,'edit'])
    ->name('buku.edit');

Route::put('/buku/update/{id}', [App\Http\Controllers\Petugas\BukuController::class,'update'])
    ->name('buku.update');

Route::delete('/buku/delete/{id}', [App\Http\Controllers\Petugas\BukuController::class,'delete'])
    ->name('buku.delete');

     Route::get('/peminjam', [App\Http\Controllers\Petugas\PetugasController::class,'peminjam'])
        ->name('peminjam');

    Route::delete('/peminjam/{id}', [App\Http\Controllers\Petugas\PetugasController::class,'hapusPeminjam'])
        ->name('peminjam.delete');

    Route::get('/ulasan', [App\Http\Controllers\Petugas\UlasanController::class,'index'])
        ->name('ulasan.index');

 // PROFILE
    Route::get('/profile', [App\Http\Controllers\Petugas\ProfileController::class,'index'])
        ->name('profile.index');

    Route::put('/profile/update', [App\Http\Controllers\Petugas\ProfileController::class,'update'])
        ->name('profile.update');

});










// ==========================
// PEMINJAM AREA
// ==========================

Route::middleware(['auth','role:peminjam'])
->prefix('user')
->group(function () {

    Route::get('/dashboard', [UserDashboardController::class,'index'])
        ->name('user.dashboard');

    Route::get('/kategori', [KatalogController::class,'index'])
        ->name('user.kategori');

    Route::get('/koleksi', [KoleksiController::class,'index'])
        ->name('user.koleksi');

     Route::get('/peminjam-favorit',
    [PeminjamController::class,'peminjamFavorit'])
    ->name('user.peminjam.favorit');

    Route::post('/favorit/{id}', 
    [KoleksiController::class,'tambah'])
    ->name('user.favorit.tambah');

Route::delete('/favorit/{id}',
    [KoleksiController::class,'hapus'])
    ->name('user.favorit.hapus');

    

    // ======================
    // FORM PINJAM
    // ======================
    Route::get('/pinjam/{id}', [PeminjamanController::class,'form'])
        ->name('user.pinjam.form');

    Route::post('/pinjam/{id}', [PeminjamanController::class,'store'])
        ->name('user.pinjam.store');

        // DETAIL BUKU (klik kartu kuning)
Route::get('/kategori/{id}', [KatalogController::class,'show'])
    ->name('user.kategori.show');

    Route::get('/buku/{id}', [KatalogController::class,'show'])
    ->name('user.buku.detail');

    // ======================
    // RIWAYAT
    // ======================
    Route::get('/riwayat', [PeminjamanController::class,'riwayat'])
        ->name('user.riwayat');

    // ======================
    // KEMBALIKAN
    // ======================
    Route::post('/kembalikan/{id}', [PeminjamanController::class,'kembalikan'])
        ->name('user.kembalikan');

    // ======================
    // RATING
    // ======================
    Route::get('/rating/{id}', [PeminjamanController::class,'ratingForm'])
        ->name('user.rating.form');

    Route::post('/rating/{id}', [PeminjamanController::class,'ratingStore'])
        ->name('user.rating.store');


        //PROFILE
    Route::get('/profile', [App\Http\Controllers\Peminjam\ProfileController::class,'index'])
    ->name('user.profile');

    Route::put('/profile/update', [App\Http\Controllers\Peminjam\ProfileController::class,'update'])
    ->name('user.profile.update');
});

// Route::middleware(['auth','role:admin,petugas'])
//     ->prefix('validasi')
//     ->group(function(){

//     Route::get('/', [ValidasiPeminjamanController::class,'index'])
//         ->name('validasi.index');

//     Route::post('/setujui/{id}', [ValidasiPeminjamanController::class,'setujui'])
//         ->name('validasi.setujui');

//     Route::post('/tolak/{id}', [ValidasiPeminjamanController::class,'tolak'])
//         ->name('validasi.tolak');
// });

require __DIR__.'/auth.php';
