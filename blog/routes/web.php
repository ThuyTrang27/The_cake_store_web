<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SongController;
use App\Http\Controllers\UserController;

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

// Route::get('/trangchu', function () {
//     return view('welcome');
// });


Route::get('/products', [DemoController::class, 'showProducts'])
    ->name('products.showProducts');

Route::get('/products/create', [DemoController::class, 'create'])
    ->name('products.create');

Route::post('/products', [DemoController::class, 'store'])
    ->name('products.store');

Route::get('/clear', function () {
    session()->forget('products');
    return "Đã xoá session";
});
Route::get('/trangchu', [PageController::class, 'getIndex']);
Route::get('/type/{id}', [PageController::class, 'getLoaiSp']);
Route::get('/detail/{id}', [PageController::class, 'getDetail']);
Route::get('/about', [PageController::class, 'getAbout']);
Route::get('/lienhe', [PageController::class, 'getContact']);
Route::get('/admin-add-form', [PageController::class, 'getAdminAdd'])->name('add-product');
Route::post('/admin-add-form', [PageController::class, 'postAdminAdd']);
Route::get('/admin', [PageController::class, 'getIndexAdmin']);
Route::post('/admin-delete/{id}', [PageController::class, 'postAdminDelete']);
Route::get('/admin-edit-form/{id}', [PageController::class, 'getAdminEdit']);
Route::post('/admin-edit', [PageController::class, 'postAdminEdit']);
//------------------------- Login, Logout, Register ---------------------------------//
Route::get('/login', function () {
    return view('users.login');
});

Route::post('/login', [UserController::class, 'Login']);

Route::get('/logout', [UserController::class, 'Logout']);

Route::get('/register', [UserController::class, 'GetUser']);

Route::post('/register', [UserController::class, 'Register']);

Route::get('add-to-cart/{id}', [PageController::class, 'getAddToCart'])->name('themgiohang');

Route::get('del-cart/{id}', [PageController::class, 'getDelItemCart'])->name('xoagiohang');

// ------------------ CHECKOUT ------------------
Route::get('/check-out', [PageController::class, 'getCheckout'])->name('dathang');
Route::post('/check-out', [PageController::class, 'postCheckout'])->name('dathang');

// ------------------ DELETE CART ------------------
Route::get('del-cart/{id}', [PageController::class, 'getDelItemCart'])->name('xoagiohang');

// Mock API - song
Route::get('/songs', [SongController::class, 'getSongs'])->name('Song.showSong');
// Hiển thị form thêm
Route::get('/songs/create', [SongController::class, 'create'])->name('Song.create');

// Xử lý thêm (submit form)
Route::post('/songs', [SongController::class, 'store'])->name('Song.store');

// Hiển thị form sửa
Route::get('/songs/{id}/edit', [SongController::class, 'edit'])->name('Song.edit');

// Xử lý update
Route::put('/songs/{id}', [SongController::class, 'update'])->name('Song.update');

// Xóa
Route::delete('/songs/{id}', [SongController::class, 'destroy'])->name('Song.destroy');