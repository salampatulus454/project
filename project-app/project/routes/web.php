<?php

use App\Http\Controllers\HotelController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\LatestPostController;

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
    return view('index');
});

Route::get('/', [LatestPostController::class,'index'])->name('index');

Route::get('/tentang', function () {return view('tentang'); })->name('tentang');


Route::get('/hotel', [HotelController::class,'index'])->name('index');

Route::get('/detail/{id}', [HotelController::class,'show'])->name('detail');

Route::get('/kontak', function () {return view('kontak'); })->name('kontak');


Route::get('/blogs', [BlogController::class,'index'])->name('blogs.index');

Route::get('/blogs/create', [BlogController::class,'create'])->name('blogs.create');
Route::post('/blogs/store', [BlogController::class,'store'])->name('blogs.store');

Route::get('/blogs/{id}/edit', [BlogController::class,'edit'])->name('blogs.edit');
Route::put('/blogs/{id}', [BlogController::class,'update'])->name('blogs.update');

Route::delete('/blogs/{id}', [BlogController::class,'destroy'])->name('blogs.destroy');

Route::get('/run-storage-link', function () {
    Artisan::call('storage:link');
    return "storage:link berhasil dijalankan!";
});
