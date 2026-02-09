<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\UmurController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::get('user/{id?}', function($user = 'fahmi'){
    return "Ini adalah detail : ". $user;
})->name('halaman.user');

// Membuat group pada sebuah routes
Route::prefix('dosen')->group(function(){
    
Route::get('data-mahasiswa-saya', function(){
        return "ini adalah data mahasiswa saya";
    });

    Route::get('data-matkul-saya', function(){
        return "ini adalah data mata kuliah saya";

    });
});


// cara memanggil functuin yang ada di controller : 

Route::get('login', [HalamanController::class, 'masuk'])->name('login');
Route::get('users/{param}', [HalamanController::class, 'users']);

// index => get
// create => get
// kirim data => post
//detail/edit => put/patch/get
//delete => delete

// resource controller
Route::resource('barang', BarangController::class);

Route::get('form', [UmurController::class, 'form'])->name('halaman-umur');
Route::post('kirim-umur', [UmurController::class, 'kirim'])->name('kirim-umur');
Route::middleware('umur')->get('dashboard', [UmurController::class, 'dashboard'])->name('dashboard');



