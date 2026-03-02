<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Livewire\Counter;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/counter', Counter::class);

Route::get('prodotti', [ProductController::class, 'index'])->name('product.index');
