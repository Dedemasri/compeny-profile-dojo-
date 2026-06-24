<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\AdminController;
use App\Models\Foto;
use App\Models\Pendaftaran; 

/*
|--------------------------------------------------------------------------
| Jalur Pengunjung (Public Routes)
|--------------------------------------------------------------------------
*/

// Halaman Beranda UTAMA (Sudah digabung & Dinamis)
Route::get('/', function () {
    $profil = \App\Models\CompanyProfile::first();
    $fotos = \App\Models\Foto::latest()->take(4)->get();
    $pelatihs = \App\Models\Pelatih::all();
    $kelas = \App\Models\Kelas::all();
    
    return view('company_profile.home_1', compact('profil', 'fotos', 'pelatihs', 'kelas'));
});

// Halaman Galeri Lengkap 
Route::get('/galeri', function () {
    $fotos = Foto::latest()->get(); 
    return view('galeri.galeri', compact('fotos'));
})->name('galeri');

// Alur Pendaftaran User (Sudah Terkunci Untuk Yang Login Saja)
Route::get('/pendaftaran', function () {
    if (!auth()->check()) {
        return redirect('/login-anggota');
    }
    return view('registrasi.pendaftaran');
});
Route::post('/proses-pendaftaran', [PendaftaranController::class, 'prosesPendaftaran']);

// Halaman Invoice 
Route::get('/invoice', function () {
    if (!session()->has('id_pendaftaran')) {
        return redirect('/'); 
    }
    $id = session('id_pendaftaran');
    $pendaftar = Pendaftaran::where('id_pendaftaran', $id)->first();
    return view('pembayaran.invoice', compact('pendaftar'));
});

// Alur Pembayaran & Sukses
Route::post('/proses-pembayaran', [PembayaranController::class, 'prosesPembayaran']);
Route::get('/sukses', function () {
    return view('pembayaran.sukses');
});


/*
|--------------------------------------------------------------------------
| Jalur Login & Register Anggota Biasa
|--------------------------------------------------------------------------
*/
Route::get('/login-anggota', function () { return view('login.login_anggota'); });
Route::get('/register-anggota', function () { return view('login.register_anggota'); });

Route::post('/proses-login-anggota', [App\Http\Controllers\LoginController::class, 'loginAnggota']);
Route::post('/proses-register-anggota', [App\Http\Controllers\LoginController::class, 'registerAnggota']);
Route::get('/logout-anggota', [App\Http\Controllers\LoginController::class, 'logoutAnggota']);


/*
|--------------------------------------------------------------------------
| Jalur Administrasi (Admin Routes)
|--------------------------------------------------------------------------
*/

// Login Admin
Route::get('/login_admin', function () { return view('admin.login_admin'); })->name('login');
Route::post('/proses-login-admin', [AdminController::class, 'login']);

// Kelompok Dashboard & Manajemen Admin (Harus ada /admin/ di depannya)
Route::prefix('admin')->group(function () {
    
    // Dashboard Utama
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Manajemen Pendaftaran & Pembayaran
    Route::get('/pendaftaran', [AdminController::class, 'pendaftaran']);
    Route::get('/pembayaran', [AdminController::class, 'pembayaran']);
    Route::get('/pembayaran/konfirmasi/{id}', [AdminController::class, 'konfirmasiPembayaran']);
    
    // Manajemen Anggota 
    Route::get('/anggota', [AdminController::class, 'anggota']);
    Route::get('/anggota/edit/{id}', [AdminController::class, 'editAnggota']);
    Route::put('/anggota/update/{id}', [AdminController::class, 'updateAnggota']);
    Route::delete('/anggota/hapus/{id}', [AdminController::class, 'hapusAnggota']);
    
    // Manajemen Galeri Foto 
    Route::get('/galeri', [AdminController::class, 'galeri']);
    Route::post('/galeri/upload', [AdminController::class, 'uploadFoto']);
    Route::delete('/galeri/hapus/{id}', [AdminController::class, 'hapusFoto']);
    
    // Manajemen Profil
    Route::get('/profile', [AdminController::class, 'profile']);
    Route::put('/profile/update', [AdminController::class, 'updateProfile']);

    // Manajemen Company Profile (Beranda)
    Route::get('/kelola-halaman', [AdminController::class, 'kelolaCompanyProfile']);
    Route::post('/kelola-halaman/simpan', [AdminController::class, 'simpanCompanyProfile']);
    
    // Manajemen Pelatih & Kelas (SUDAH AMAN DI DALAM GRUP ADMIN)
    Route::post('/pelatih/simpan', [AdminController::class, 'simpanPelatih']);
    Route::post('/pelatih/update/{id}', [AdminController::class, 'updatePelatih']); 
    Route::delete('/pelatih/hapus/{id}', [AdminController::class, 'hapusPelatih']); 
    
    Route::post('/kelas/update-default', [AdminController::class, 'updateKelasDefault']);
});

// Alias rute
Route::get('/admin-dashboard', [AdminController::class, 'index']);