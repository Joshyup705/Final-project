<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\ColorController;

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
    return view('welcome1');
});

Auth::routes();
Route::resource('products', ProductController::class);
Route::resource('types', TypeController::class);
Route::resource('colors', ColorController::class)->only([
    'index', 'show', 'create'
]);

Route::middleware('auth:sanctum')->group( function() {
    Route::resource('colors', ColorController::class)->only([
        'create', 'store', 'edit', 'update', 'destroy'
    ]);
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
