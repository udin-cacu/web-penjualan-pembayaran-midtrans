<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\UsersController;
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
Route::get('/', [HomeController::class, 'index'])->name("home");

Auth::routes();
Route::group(['middleware' => 'auth'], function(){

	Route::get('/home', [HomeController::class, 'index'])->name("home.index");

	/*ROUTE ADMIN*/
	Route::middleware(['auth', 'role:1'])->group(function () {

		Route::get('/dataproducts', [ProductsController::class, 'index'])->name("dataproducts.index");
		Route::get('/dataproducts/data', [ProductsController::class, 'data'])->name("dataproducts.data");
		Route::post('/products/store', [ProductsController::class, 'store'])->name('products.store');
		Route::post('/products/edit', [ProductsController::class, 'edit'])->name('products.edit');
		Route::post('/products/update', [ProductsController::class, 'update'])->name('products.update');
		Route::post('/products/delete', [ProductsController::class, 'delete'])->name('products.delete');
		Route::post('/products/upload', [ProductsController::class, 'upload'])->name('products.upload');
		Route::post('/products/upload2', [ProductsController::class, 'upload2'])->name('products.upload2');
		Route::post('/products/view', [ProductsController::class, 'view'])->name('products.view');

		Route::get('/datatransactions', [TransactionController::class, 'index2'])->name("datatransactions.index2");
		Route::get('/datatransactions/data', [TransactionController::class, 'data'])->name("datatransactions.data");

		Route::get('/users', [UsersController::class, 'index'])->name("users.index");
		Route::get('/users/data', [UsersController::class, 'data'])->name("users.data");

	});

	/*ROUTE PELANGGAN*/
	Route::middleware(['auth', 'role:2'])->group(function () {

		Route::get('/product/{id}', [HomeController::class, 'show'])->name("product");

		Route::post('/checkout', [CheckoutController::class, 'process'])->name("checkout-process");
		Route::get('/checkout/{transaction}', [CheckoutController::class, 'checkout'])->name('checkout');

		Route::get('/checkout/success/{transaction}', [CheckoutController::class, 'success'])->name('success');

		Route::get('/transactions', [TransactionController::class, 'index'])->name("transactions");

		Route::get('/profile', [UsersController::class, 'profile'])->name("profile");
		Route::post('/profile/update', [UsersController::class, 'update'])->name('profile.update');

	});

});
