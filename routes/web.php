<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\RegistrasiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
//utama
Route::get('/', function () {
    return view('home');
});
Route::get('/home', function(){
    return view('home', [
        "title" => "Home"
    ]);
});
Route::get('/about', function(){
    return view('about', [
        "title" => "About"
    ]);
});
Route::get('/galeri', function(){
    return view('galeri', [
        "title" => "Galeri"
    ]);
});
Route::get('/kontak', function(){
    return view('kontak', [
        "title" => "Contact"
    ]);
});

Route::get('/error', function () {
    return response()->view('errors.error', [], 403);
})->name('error');

Route::resource('kamar', KamarController::class);

Route::middleware('auth')->group(function () {
    Route::get('/admin/profil', [AdminController::class, 'profil'])->name('admin.profil');
    Route::get('/admin/profil/edit', [AdminController::class, 'editProfil'])->name('admin.edit'); // Route untuk Edit Profil
    Route::put('/admin/profil/update', [AdminController::class, 'updateProfil'])->name('admin.update');
});


//bayar admin
Route::get('/admin/pembayaran', [PembayaranController::class, 'adminIndex'])->name('admin.pembayaran.index');
Route::patch('/admin/pembayaran/konfirmasi/{id}', [PembayaranController::class, 'konfirmasi'])->name('admin.pembayaran.konfirmasi');
Route::patch('/admin/pembayaran/batal/{id}', [PembayaranController::class, 'batal'])->name('admin.pembayaran.batal');
//kamar admin
Route::get('/admin/kamar/index', [KamarController::class, 'index'])->name('admin.kamar.index');
Route::get('/admin/kamar/tambah', [KamarController::class, 'create'])->name('admin.kamar.tambah');
Route::get('/admin/kamar/edit', [KamarController::class, 'index'])->name('admin.kamar.edit');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    // Rute khusus admin lainnya
});
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/reservasi', [ReservasiController::class, 'index'])->name('admin.reservasi.index');
    Route::post('/admin/reservasi/konfirmasi/{id}', [ReservasiController::class, 'konfirmasi'])->name('admin.reservasi.konfirmasi');
    Route::post('/admin/reservasi/batal/{id}', [ReservasiController::class, 'batal'])->name('admin.reservasi.batal');
});
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/pesan', [PesanController::class, 'index'])->name('admin.pesan.index');
    Route::get('/admin/pesan/{id}', [PesanController::class, 'show'])->name('admin.pesan.show');
    Route::post('/admin/pesan/{id}/tanggapan', [PesanController::class, 'tanggapan'])->name('admin.pesan.tanggapan');
});

//user admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/user/admin/index', [UserController::class, 'indexAdmin'])->name('admin.user.admin.index');
    Route::get('/user/admin/create', [UserController::class, 'createAdmin'])->name('admin.user.admin.create');
    Route::post('/user/admin', [UserController::class, 'storeAdmin'])->name('admin.user.admin.store');
    Route::get('/user/admin/{id}/edit', [UserController::class, 'editAdmin'])->name('admin.user.admin.edit');
    Route::put('/user/admin/{id}', [UserController::class, 'updateAdmin'])->name('admin.user.admin.update');
    Route::delete('/user/admin/{id}', [UserController::class, 'destroyAdmin'])->name('admin.user.admin.destroy');
    Route::get('/admin/user/customer', [UserController::class, 'indexCustomer'])->name('admin.user.customer.index');
    Route::delete('/admin/user/customer/{id}', [UserController::class, 'destroyCustomer'])->name('admin.user.customer.destroy');
});

//laporan user
Route::get('/laporan/user/index', [LaporanController::class, 'LaporanUser'])->name('admin.laporan.user.index');
Route::post('/laporan/user/cetak', [LaporanController::class, 'cetakUser'])->name('admin.laporan.user.cetakuser');
//laporan kamar
Route::get('/laporan/kamar/index', [LaporanController::class, 'LaporanKamar'])->name('admin.laporan.kamar.index');
Route::post('/laporan/kamar/cetak', [LaporanController::class, 'cetakKamar'])->name('admin.laporan.kamar.cetakkamar');
//laporan reservasi
Route::get('/laporan/reservasi/index', [LaporanController::class, 'LaporanReservasi'])->name('admin.laporan.reservasi.index');
Route::post('/laporan/reservasi/cetak', [LaporanController::class, 'cetakReservasi'])->name('admin.laporan.reservasi.cetakreservasi');
//laporan pembayaran
Route::get('/laporan/pembayaran/index', [LaporanController::class, 'LaporanPembayaran'])->name('admin.laporan.pembayaran.index');
Route::post('/laporan/pembayaran/cetak', [LaporanController::class, 'cetakPembayaran'])->name('admin.laporan.pembayaran.cetakbayar');
// laporan pesan
Route::get('/laporan/pesan/index', [LaporanController::class, 'laporanPesan'])->name('admin.laporan.pesan.index');
Route::post('/laporan/pesan/cetak', [LaporanController::class, 'cetakPesan'])->name('admin.laporan.pesan.cetakpesan');

Route::get('/customer/profil', [CustomerController::class, 'profil'])->name('customer.profil.index');
Route::middleware('auth')->group(function () {
    Route::get('/profil/edit', [CustomerController::class, 'editProfil'])->name('customer.profil.edit');
    Route::put('/profil/update', [CustomerController::class, 'updateProfil'])->name('customer.update');
});

// pembayaran customer 
Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('customer.pembayaran.index');
Route::get('/pembayaran/bayar/{id_reservasi}', [PembayaranController::class, 'bayar'])->name('pembayaran.bayar');
Route::post('/pembayaran/store', [PembayaranController::class, 'store'])->name('customer.pembayaran.store');

Route::resource('pembayaran', PembayaranController::class);

//kamar customer
Route::get('/customer/kamar', [KamarController::class, 'lihatkamar'])->name('customer.kamar.index');

//reservasi customer
Route::resource('reservasi', ReservasiController::class);
// Form reservasi untuk customer
Route::get('reservasi/{id}/batalreservasi', [ReservasiController::class, 'batalreservasi'])->name('reservasi.batalreservasi');
// Rute untuk customer menghapus reservasi
Route::delete('/customer/reservasi/{id}', [ReservasiController::class, 'destroy'])->name('customer.reservasi.destroy');


Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/reservasi/index', [ReservasiController::class, 'index'])->name('customer.reservasi.index');
    Route::get('/reservasi/create/{id_kamar}', [ReservasiController::class, 'create'])->name('customer.reservasi.create');
});

Route::get('/customer/pembayaran/index', [PembayaranController::class, 'index'])->name('customer.pembayaran.index');
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/dashboard', [CustomerController::class, 'index'])->name('customer.dashboard');
    // Rute khusus customer lainnya
});

Route::post('/pesan', [PesanController::class, 'store'])->name('customer.pesan.store');
Route::get('/ulasan', [PesanController::class, 'listTanggapan'])->name('ulasan');


//login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'Login']);
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login')->with('success', 'Anda berhasil logout!');
})->name('logout');

//REGISTRASI
Route::get('/register', [RegistrasiController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegistrasiController::class, 'register']);
