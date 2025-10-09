<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\BooksController;

Route::get('/',[HomeController::class, 'index'])->name('home');
Route::get('/catalogo',[BooksController::class, 'index'])->name('books.index');
Route::view('/contacto','web.contacto')->name('contact');
Route::view('/acerca','web.acerca')->name('about');



/*
Route::get('/', function () {
    return view('welcome');
});
*/