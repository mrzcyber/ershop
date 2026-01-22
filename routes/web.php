<?php

use App\Http\Controllers\ershop\produk;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('main');
});

Route::get('/produk',[produk::class,'produk'])->name('produk');

Route::get('/dashboard',[produk::class,'index'])->name('dashboard');

Route::get('/dashboard/create',[produk::class,'create']);

Route::post('/dashboard/create',[produk::class,'store']);

Route::get('/dashboard/edit/{id}',[produk::class,'edit']);
Route::put('/dashboard/edit/{id}',[produk::class,'update'])->name('update.produk');
Route::delete('/dashboard/edit/{id}',[produk::class,'destroy'])->name('delete.produk');
