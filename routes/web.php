<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminOrderController;

/*
|--------------------------------------------------------------------------
| LANDING
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing.landing');// menampilkan halaman landing
});

/*
|--------------------------------------------------------------------------
| AUTH USER
|--------------------------------------------------------------------------
*/
Route::get('/login_user', function () {
    return view('login.login_user');//menampilkan halaman login user
})->name('login');

Route::post('/login_user', [AuthController::class, 'login']);//untuk menjalankan login user, lempar ke controller

Route::get('/register', [AuthController::class, 'create'])->name('register');// menampilkan halaman register user
Route::post('/register', [AuthController::class, 'store'])->name('register.store');   //register user
/*
|--------------------------------------------------------------------------
| AUTH ADMIN
|--------------------------------------------------------------------------
*/
Route::get('/login_admin', function () {
    return view('login.login_admin');//halaman login admin
});

Route::post('/login_admin', [AuthController::class, 'admins']);//untuk login admin

/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/
Route::get('/dashboard_user', function () {
    return view('user.dashboard_user');//dashboard user
})->middleware('auth');

Route::get('/makan_user', [ProdukController::class, 'makanan_user'])->middleware('auth');//untuk user melihat makanan
Route::get('/minum_user', [ProdukController::class, 'minuman_user'])->middleware('auth');//untuk user melihat minuman

Route::post('/keranjang/add/{id}', [KeranjangController::class, 'add'])->middleware('auth');//untuk menambah produk ke keranjang
Route::get('/keranjang', [KeranjangController::class, 'index'])->middleware('auth');    //untuk melihat isi keranjang

Route::post('/checkout', [OrderController::class, 'checkout'])->middleware('auth');//untuk checkout

Route::get('/my-orders', [OrderController::class, 'myOrders'])
    ->middleware('auth');//untuk user melihat riwayat orderannya


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::get('/dashboard_admin', function () {
    return view('admin.dashboard_admin');//dashboard admin
})->middleware('auth:admins');

Route::get('/makan_admin', [ProdukController::class, 'makanan'])->middleware('auth:admins');//untuk admin melihat makanan
Route::get('/minum_admin', [ProdukController::class, 'minuman'])->middleware('auth:admins');//untuk admin melihat minuman

Route::get('/admin/orders', [AdminOrderController::class, 'index'])// untuk admin melihat semua orderan
    ->middleware('auth:admins');

Route::put('/admin/orders/{order}/status', 
    [AdminOrderController::class, 'updateStatus'])->middleware('auth:admins');//untuk ganti status oleh admin

Route::get('/tambah', [ProdukController::class, 'create']);//form tambah produk

Route::post('/produk', [ProdukController::class, 'store']);//untuk simpan produk

Route::delete('/produk/{id}', [ProdukController::class, 'destroy']);//untuk hapus produkt

Route::get('/produk/{id}/edit', [ProdukController::class, 'edit']);//form edit produk

Route::put('/produk/{id}', [ProdukController::class, 'update']);//untuk update produk
/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AuthController::class, 'logout']);//logout admin & user
