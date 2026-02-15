<?php

use App\Http\Controllers\KRSController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\PengampuController;
use App\Http\Controllers\PresensiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\AuthController::class, 'login'])->name('login');
// loginaction
Route::post('/login', [App\Http\Controllers\AuthController::class, 'loginaction'])->name('loginaction');

// Dashboard dosen



// 404 langsung view

Route::get('/404', function () {
    return view('404');
})->name('404');

// logout
Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
//get golongan


// admin aja
Route::middleware(['auth', 'admin'])->group(function () {
    // dashboard admin
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'dashboard_admin'])->name('dashboard');
    Route::get('/getgolongan', [App\Http\Controllers\GolonganController::class, 'getgolongan'])->name('getgolongan');
    // tambah golongan
    Route::post('/tambahgolongan', [App\Http\Controllers\GolonganController::class, 'tambahgolongan'])->name('tambahgolongan');
    // update golongan
    Route::post('/updategolongan', [App\Http\Controllers\GolonganController::class, 'updategolongan'])->name('updategolongan');
    // delete golongan
    Route::get('/deletegolongan/{id_gol}', [App\Http\Controllers\GolonganController::class, 'deletegolongan'])->name('deletegolongan');
    //get ruangan
    Route::get('/getruangan', [App\Http\Controllers\RuanganController::class, 'getruangan'])->name('getruangan');

    Route::post('/tambahruangan', [App\Http\Controllers\RuanganController::class, 'tambahruangan'])->name('tambahruangan');
    Route::post('/updateruangan', [App\Http\Controllers\RuanganController::class, 'updateruangan'])->name('updateruangan');
    Route::get('/deleteruangan/{id_ruang}', [App\Http\Controllers\RuanganController::class, 'deleteruangan'])->name('deleteruangan');
    // dosen
    // Route::get('/getdosen', [App\Http\Controllers\DosenController::class, 'index'])->name('getdosen');
    // mahasiswa
    Route::resource('mahasiswa', App\Http\Controllers\MahasiswaController::class);
    Route::resource('dosen', App\Http\Controllers\DosenController::class);
    Route::resource('matakuliah', MatakuliahController::class);
    Route::resource('jadwal', App\Http\Controllers\JadwalkuliahController::class);
    Route::resource('pengampu', PengampuController::class);
    Route::get('/krs', [App\Http\Controllers\KRSController::class, 'index'])
        ->name('krs.index');
    Route::get('/admin/krs/{nim}', [KRSController::class, 'show'])
        ->name('admin.krs.show');

    Route::post('/admin/krs/{nim}/store', [KRSController::class, 'store'])
        ->name('admin.krs.store');

    Route::delete('/admin/krs/{id}', [KRSController::class, 'destroy'])
        ->name('admin.krs.destroy');

    Route::get(
        '/admin/krs/{nim}/detail',
        [KRSController::class, 'detail']
    )
        ->name('admin.krs.detail');


    Route::get(
        '/admin/presensi',
        [PresensiController::class, 'adminIndex']
    )
        ->name('admin.presensi.index');

    Route::get(
        '/admin/presensi/create',
        [PresensiController::class, 'adminCreate']
    )
        ->name('admin.presensi.create');

    Route::post(
        '/admin/presensi/store',
        [PresensiController::class, 'adminStore']
    )
        ->name('admin.presensi.store');

    Route::get(
        '/admin/presensi/edit/{id}',
        [PresensiController::class, 'adminEdit']
    )
        ->name('admin.presensi.edit');

    Route::put(
        '/admin/presensi/update/{id}',
        [PresensiController::class, 'adminUpdate']
    )
        ->name('admin.presensi.update');

    Route::delete(
        '/admin/presensi/{id}',
        [PresensiController::class, 'destroy']
    )
        ->name('admin.presensi.destroy');

    Route::get(
        '/admin/presensi/{nim}',
        [PresensiController::class, 'adminDetail']
    )
        ->name('admin.presensi.detail');
});

// dosen middleware

Route::middleware(['auth', 'dosen'])->group(function () {
    Route::get('/dashboard_dosen', [App\Http\Controllers\DashboardController::class, 'dashboard_dosen'])->name('dashboard_dosen');
    // jadwal dosen
    Route::get('/jadwal_dosen', [App\Http\Controllers\DosenController::class, 'jadwal_dosen'])->name('jadwal_dosen');
    // matakuliah di ampu
    Route::get('/matakuliah_dosen', [App\Http\Controllers\DosenController::class, 'matakuliah_dosen'])->name('matakuliah_dosen');

    // Rekap presensi
    Route::get('/presensi', [PresensiController::class, 'index'])
        ->name('presensi.index');

    // Pilih matkul
    Route::get('/presensi/pilih', [PresensiController::class, 'pilihMatkul'])
        ->name('presensi.pilih');

    // Form input presensi
    Route::get('/presensi/input/{kode_mk}', [PresensiController::class, 'create'])
        ->name('presensi.create');

    // Simpan presensi
    Route::post('/presensi/store', [PresensiController::class, 'store'])
        ->name('presensi.store');

    // Edit presensi
    Route::get('/presensi/edit/{id}', [PresensiController::class, 'edit'])
        ->name('presensi.edit');

    // Update presensi
    Route::put('/presensi/update/{id}', [PresensiController::class, 'update'])
        ->name('presensi.update');
});


// dashboard
// mahasiswa
Route::middleware(['auth', 'mahasiswa'])->group(function () {

    Route::get('/dashboard_mahasiswa', [App\Http\Controllers\DashboardController::class, 'dashboard_mahasiswa'])->name('dashboard_mahasiswa');
    // get krs

    // jadwal mahasiswa
    Route::get('/jadwal_mhs', [App\Http\Controllers\MahasiswaController::class, 'jadwal_mhs'])->name('jadwal_mhs');

    Route::get(
        '/presensi-mahasiswa',
        [PresensiController::class, 'presensiMahasiswa']
    )
        ->name('presensi.mhs');

    Route::post(
        '/presensi-mahasiswa/store/{id_jadwal}',
        [PresensiController::class, 'presensiMahasiswaStore']
    )->name('presensi.mhs.store');



    //melihat krs   yang diambil
    Route::get('/krs_mhs', [App\Http\Controllers\KRSController::class, 'krs_mhs'])->name('krs_mhs');

    // presensiMahasiswaRekap
    Route::get('/presensi-mahasiswa/rekap', [PresensiController::class, 'presensiMahasiswaRekap'])->name('presensi.mhs.rekap');
});
