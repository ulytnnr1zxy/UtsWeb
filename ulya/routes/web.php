<?php

use App\Http\Controllers\FeedbackController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini Anda dapat mendaftarkan route web untuk aplikasi Anda.
| Route-route ini dimuat oleh RouteServiceProvider dalam grup yang
| mengandung middleware "web".
|
*/

// Halaman 1: Beranda SCTV
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Halaman 2: Jadwal Program
Route::get('/program', function () {
    return view('program');
})->name('program');

// Halaman 3: CRUD Feedback (menggunakan Resource Controller)
// Ini otomatis membuat 7 route: index, create, store, show, edit, update, destroy
Route::resource('feedback', FeedbackController::class)->only(['index', 'store', 'destroy', 'edit']);
