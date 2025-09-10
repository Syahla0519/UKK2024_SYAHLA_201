<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/home/admin', [App\Http\Controllers\HomeController::class, 'admin'])->name('home.admin')->middleware('auth', 'is_admin');
Route::get('/home/petugas', [App\Http\Controllers\HomeController::class, 'petugas'])->name('home.petugas');

Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('obat/index', [App\Http\Controllers\ObatController::class, 'index'])->name('obat.index');
    Route::get('obat/create', [App\Http\Controllers\ObatController::class, 'create'])->name('obat.create');
    Route::post('obat/store', [App\Http\Controllers\ObatController::class, 'store'])->name('obat.store');
    Route::get('obat/edit/{id}', [App\Http\Controllers\ObatController::class, 'edit'])->name('obat.edit');
    Route::put('obat/update/{id}', [App\Http\Controllers\ObatController::class, 'update'])->name('obat.update');
    Route::delete('obat/destroy/{id}', [App\Http\Controllers\ObatController::class, 'destroy'])->name('obat.destroy');
});


Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('kategori/index', [App\Http\Controllers\KategoriController::class, 'index'])->name('kategori.index');
    Route::get('kategori/create', [App\Http\Controllers\KategoriController::class, 'create'])->name('kategori.create');
    Route::post('kategori/store', [App\Http\Controllers\KategoriController::class, 'store'])->name('kategori.store');
    Route::get('kategori/edit/{id}', [App\Http\Controllers\KategoriController::class, 'edit'])->name('kategori.edit');
    Route::put('kategori/update/{id}', [App\Http\Controllers\KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('kategori/destroy/{id}', [App\Http\Controllers\KategoriController::class, 'destroy'])->name('kategori.destroy');
});
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('penjualan/index', [App\Http\Controllers\penjualanController::class, 'index'])->name('penjualan.index');
    Route::get('penjualan/create', [App\Http\Controllers\penjualanController::class, 'create'])->name('penjualan.create');
    Route::post('penjualan/store', [App\Http\Controllers\penjualanController::class, 'store'])->name('penjualan.store');
    Route::get('penjualan/show/{id}', [App\Http\Controllers\penjualanController::class, 'show'])->name('penjualan.show');
    Route::get('penjualan/cetaksiswa', [App\Http\Controllers\penjualanController::class, 'cetaksiswa'])->name('penjualan.cetaksiswa');
    Route::get('penjualan/struk/{penjualan}', [App\Http\Controllers\penjualanController::class, 'struk'])->name('penjualan.struk');
    // Route::delete('penjualan/destroy/{id}', [App\Http\Controllers\penjualanController::class, 'destroy'])->name('penjualan.destroy');
});


Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('pelanggan/index', [App\Http\Controllers\PelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('pelanggan/create', [App\Http\Controllers\PelangganController::class, 'create'])->name('pelanggan.create');
    Route::post('pelanggan/store', [App\Http\Controllers\PelangganController::class, 'store'])->name('pelanggan.store');
    Route::get('pelanggan/edit/{id}', [App\Http\Controllers\PelangganController::class, 'edit'])->name('pelanggan.edit');
    Route::put('pelanggan/update/{id}', [App\Http\Controllers\PelangganController::class, 'update'])->name('pelanggan.update');
    Route::delete('pelanggan/destroy/{id}', [App\Http\Controllers\PelangganController::class, 'destroy'])->name('pelanggan.destroy');
});

Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('pembayaran/index', [App\Http\Controllers\PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('pembayaran/create', [App\Http\Controllers\PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('pembayaran/store', [App\Http\Controllers\PembayaranController::class, 'store'])->name('pembayaran.store');
});


Route::middleware(['auth',])->group(function () {
    Route::get('beli/index', [App\Http\Controllers\PenjualanPelangganController::class, 'index'])->name('beli.pelanggan');
    Route::post('beli/store', [App\Http\Controllers\PenjualanPelangganController::class, 'store'])->name('beli.store');
    Route::get('beli/history', [App\Http\Controllers\PenjualanPelangganController::class, 'show'])->name('history.pelanggan');
});
Route::get('beli/tumbas', [App\Http\Controllers\PenjualanPelangganController::class, 'tumbas'])->name('beli.petugas');
Route::get('beli/tuku', [App\Http\Controllers\PenjualanPelangganController::class, 'tuku'])->name('history.petugas');
