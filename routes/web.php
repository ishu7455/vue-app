<?php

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
use Inertia\Inertia;

// Route::get('/', function () {
//     return Inertia::render('Home');
// });

Route::get('/', [App\Http\Controllers\UserController::class, 'index'])->name('dashboard');

Route::get('/create/{id?}', [App\Http\Controllers\UserController::class, 'create'])->name('user.create');
Route::post('/create', [App\Http\Controllers\UserController::class, 'store'])->name('user.store');
Route::delete('/delete/{id}', [App\Http\Controllers\UserController::class, 'delete'])->name('user.delete');
