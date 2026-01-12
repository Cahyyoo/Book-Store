<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController;
use GuzzleHttp\RedirectMiddleware;
use Illuminate\Routing\RouteGroup;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('login');
});


Route::get('/login', [LoginController::class, 'index'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'proses'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');


Route::get('/home', [LoginController::class, 'home']);
Route::get('/about', [LoginController::class, 'about']);
Route::get('/contact', [LoginController::class, 'contack']);


Route::get('/product-list', [ProductController::class, 'index'])->middleware('auth');
Route::get('/product-single/{id}', [ProductController::class, 'single'])->middleware('auth');
Route::post('/pesan/{id}', [ProductController::class, 'pesan'])->middleware('auth');
Route::get('/product-list/search', [ProductController::class, 'search'])->middleware('auth');


Route::get('/cart', [CartController::class, 'index'])->middleware('auth');
Route::post('/hapus/{id}', [CartController::class, 'hapus'])->middleware('auth');


Route::post('/beli/{id}', [CheckoutController::class, 'index'])->middleware('auth');
Route::get('/checkout-single/{id}', [CheckoutController::class, 'checkout_single'])->middleware('auth');
Route::get('/checkout-single-dua', [CheckoutController::class, 'checkout_single_dua'])->middleware('auth');
Route::get('/confirm-single', [CheckoutController::class, 'confirm_single'])->middleware('auth');
Route::get('/checkout', [CheckoutController::class, 'checkout'])->middleware('auth');
Route::get('/checkout-dua', [CheckoutController::class, 'checkout_dua'])->middleware('auth');
Route::get('/confirm-all', [CheckoutController::class, 'confirm_all'])->middleware('auth');


Route::get('/admin-home', [AdminController::class, 'index'])->middleware('auth');
Route::get('/admin-create', [AdminController::class, 'create'])->middleware('auth');
Route::post('/admin-store', [AdminController::class, 'store'])->middleware('auth');
Route::get('/admin-edit/{id}', [AdminController::class, 'edit'])->middleware('auth');
Route::post('/admin-update', [AdminController::class, 'update'])->middleware('auth');
Route::get('/admin-delete/{id}', [AdminController::class, 'delete'])->middleware('auth');
